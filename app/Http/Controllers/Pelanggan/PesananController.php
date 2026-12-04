<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\JadwalHarian;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PesananController extends Controller
{
    /** Tab seperti marketplace: Semua, Belum Bayar, Diproses, Selesai, Dibatalkan. */
    public const TAB = [
        ''        => 'Semua',
        'bayar'   => 'Belum Bayar',
        'proses'  => 'Diproses',
        'selesai' => 'Selesai',
        'batal'   => 'Dibatalkan',
    ];

    public function index(Request $request)
    {
        // Seluruh pesanan milik pelanggan ini dikirim; filter status, live search, dan pagination berjalan di browser.
        $pesanans = Pesanan::with(['details', 'jadwal'])
            ->where('user_id', $request->user()->id)
            ->latest('id')->get();

        $jumlah = $pesanans->groupBy(fn ($p) => self::kelompok($p->status_pesanan))->map->count();

        return view('pelanggan.pesanan.index', ['pesanans' => $pesanans, 'tabs' => self::TAB, 'jumlah' => $jumlah]);
    }

    /** Kelompok tab: bayar / proses / selesai / batal. */
    public static function kelompok(string $status): string
    {
        return match ($status) {
            'menunggu_pembayaran'                => 'bayar',
            'menunggu_konfirmasi', 'diproses'    => 'proses',
            'selesai'                            => 'selesai',
            default                              => 'batal',
        };
    }

    public function show(Pesanan $pesanan)
    {
        Gate::authorize('view', $pesanan);
        $pesanan->load(['details.kustomisasi', 'pembayarans', 'jadwal']);

        $snapUrl = config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';

        return view('pelanggan.pesanan.show', compact('pesanan', 'snapUrl'));
    }

    /** Membuat token Snap (nominal dihitung di server). */
    public function token(Pesanan $pesanan, PaymentService $payments)
    {
        Gate::authorize('bayar', $pesanan);

        try {
            $pay = $payments->buatPembayaran($pesanan);
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Gagal membuat transaksi Midtrans. Periksa MIDTRANS_SERVER_KEY di file .env.'], 500);
        }

        return response()->json([
            'snap_token'  => $pay->snap_token,
            'sinkron_url' => route('pembayaran.sinkron', $pay),
        ]);
    }

    /** Dipanggil browser setelah popup Snap selesai: server menanyakan status resmi ke Midtrans. */
    public function sinkron(Pembayaran $pembayaran, PaymentService $payments)
    {
        Gate::authorize('sinkron', $pembayaran);

        $pay = $payments->sinkron($pembayaran);

        return response()->json(['status' => $pay->status]);
    }

    /** Pelanggan menekan Pesanan Diterima untuk satu hari makan. */
    public function terima(JadwalHarian $jadwal)
    {
        Gate::authorize('terima', $jadwal);

        if ($jadwal->status !== 'diantar') {
            return back()->with('error', 'Pesanan hari ini belum berstatus Sedang Diantar.');
        }

        $jadwal->update(['status' => 'diterima', 'diterima_pada' => now()]);
        $jadwal->pesanan->selesaikanBilaSemuaHari();

        return back()->with('success', 'Terima kasih! Pesanan hari ini ditandai diterima.');
    }

    public function batal(Pesanan $pesanan)
    {
        Gate::authorize('batalkan', $pesanan);

        if ($pesanan->status_pesanan !== 'menunggu_pembayaran' || $pesanan->status_pembayaran !== 'belum_bayar') {
            return back()->with('error', 'Pesanan yang sudah dibayar tidak dapat dibatalkan sendiri. Hubungi admin.');
        }

        $pesanan->update(['status_pesanan' => 'dibatalkan']);
        $pesanan->jadwal()->update(['status' => 'dibatalkan']);
        $pesanan->kembalikanKuotaDiskon();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan dibatalkan.');
    }
}
