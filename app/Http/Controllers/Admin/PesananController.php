<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalHarian;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /** Tab mirip marketplace: satu klik untuk melihat pesanan per tahap. */
    public const TAB = [
        ''                    => 'Semua',
        'menunggu_pembayaran' => 'Belum Bayar',
        'menunggu_konfirmasi' => 'Perlu Konfirmasi',
        'diproses'            => 'Diproses',
        'selesai'             => 'Selesai',
        'dibatalkan'          => 'Dibatalkan',
    ];

    public function index(Request $request)
    {
        // Semua pesanan dikirim; filter status, live search, dan pagination berjalan di browser.
        $pesanans = Pesanan::with(['user', 'details'])->latest('id')->get();
        $jumlah   = $pesanans->groupBy('status_pesanan')->map->count();

        return view('admin.pesanan.index', ['pesanans' => $pesanans, 'tab' => self::TAB, 'jumlah' => $jumlah, 'totalOrders' => $pesanans->count()]);
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'details.kustomisasi', 'pembayarans', 'jadwal']);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    /** Langkah 1 Admin: pesanan yang sudah dibayar dikonfirmasi, lalu masuk antrean Dapur. */
    public function konfirmasi(Pesanan $pesanan)
    {
        if ($pesanan->status_pesanan !== 'menunggu_konfirmasi' || ! $pesanan->sudahLunas()) {
            return back()->with('error', 'Hanya pesanan yang sudah dibayar dan menunggu konfirmasi yang dapat dikonfirmasi.');
        }

        $pesanan->update(['status_pesanan' => 'diproses', 'dikonfirmasi_pada' => now()]);

        return back()->with('success', "{$pesanan->kode_pesanan} dikonfirmasi dan masuk antrean Dapur sesuai tanggal makan.");
    }

    /** Pesanan yang belum diproses dapat dibatalkan Admin. Refund (bila sudah bayar) dilakukan manual di dashboard Midtrans. */
    public function batalkan(Pesanan $pesanan)
    {
        if (! in_array($pesanan->status_pesanan, ['menunggu_pembayaran', 'menunggu_konfirmasi'], true)) {
            return back()->with('error', 'Pesanan yang sudah diproses tidak dapat dibatalkan dari sini.');
        }

        $pesanan->update(['status_pesanan' => 'dibatalkan']);
        $pesanan->jadwal()->update(['status' => 'dibatalkan']);
        $pesanan->kembalikanKuotaDiskon();

        return back()->with('success', "{$pesanan->kode_pesanan} dibatalkan." . ($pesanan->sudahLunas() ? ' Pesanan sudah dibayar: lakukan refund manual lewat dashboard Midtrans.' : ''));
    }

    /**
     * Langkah akhir Admin: hari ini sudah selesai dimasak dan siap diantar.
     * Tombol WhatsApp: status hari ini menjadi Sedang Diantar lalu WhatsApp terbuka dengan pesan siap kirim.
     */
    public function kabari(JadwalHarian $jadwal)
    {
        $jadwal->load('pesanan.user');

        if ($jadwal->status === 'siap_diantar') {
            $jadwal->update(['status' => 'diantar', 'diantar_pada' => now()]);
        } elseif ($jadwal->status !== 'diantar') {
            return back()->with('error', 'Hari ini belum dikonfirmasi siap oleh Dapur.');
        }

        return redirect()->away($jadwal->waLink());
    }

    /** Admin menandai hari tertentu sudah diterima (mis. pelanggan konfirmasi lewat chat). */
    public function terima(JadwalHarian $jadwal)
    {
        if ($jadwal->status !== 'diantar') {
            return back()->with('error', 'Hanya hari berstatus Sedang Diantar yang dapat ditandai diterima.');
        }

        $jadwal->update(['status' => 'diterima', 'diterima_pada' => now()]);
        $jadwal->pesanan->selesaikanBilaSemuaHari();

        return back()->with('success', 'Hari tersebut ditandai diterima.');
    }
}
