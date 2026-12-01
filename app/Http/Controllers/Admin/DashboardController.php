<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalHarian;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $awal  = now()->startOfMonth();
        $akhir = now()->endOfMonth();

        $masukBulan  = (float) Pembayaran::where('status', 'berhasil')->whereBetween('paid_at', [$awal, $akhir])->sum('nominal');
        $keluarBulan = (float) Pengeluaran::whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])->sum('nominal');

        // Grafik arus kas 6 bulan terakhir (Chart.js di view).
        $labels = $serieMasuk = $serieKeluar = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->startOfMonth()->subMonths($i);
            $labels[]      = $m->translatedFormat('M Y');
            $serieMasuk[]  = (float) Pembayaran::where('status', 'berhasil')->whereBetween('paid_at', [$m->copy()->startOfMonth(), $m->copy()->endOfMonth()])->sum('nominal');
            $serieKeluar[] = (float) Pengeluaran::whereBetween('tanggal', [$m->copy()->startOfMonth()->toDateString(), $m->copy()->endOfMonth()->toDateString()])->sum('nominal');
        }

        $hariIni = JadwalHarian::whereDate('tanggal', today())->whereHas('pesanan', fn ($q) => $q->where('status_pesanan', 'diproses'));

        return view('admin.dashboard', [
            // Langkah 1: pesanan baru yang sudah dibayar, menunggu konfirmasi Admin.
            'perluKonfirmasi' => Pesanan::with(['user', 'details'])->where('status_pesanan', 'menunggu_konfirmasi')->oldest('updated_at')->get(),
            // Langkah 3: Dapur sudah menekan Pesanan Selesai, tinggal dikabari lewat WhatsApp.
            'siapDiantar'     => JadwalHarian::with(['pesanan.user', 'pesanan.details'])->where('status', 'siap_diantar')->orderBy('siap_pada')->get(),
            'masakHariIni'    => (clone $hariIni)->whereIn('status', ['menunggu', 'dimasak'])->count(),
            'totalHariIni'    => (clone $hariIni)->count(),
            'pesananAktif'    => Pesanan::where('status_pesanan', 'diproses')->count(),
            'pelanggan'       => User::where('role', 'pelanggan')->count(),
            'bayarHariIni'    => (float) Pembayaran::where('status', 'berhasil')->whereDate('paid_at', today())->sum('nominal'),
            'labels' => $labels, 'serieMasuk' => $serieMasuk, 'serieKeluar' => $serieKeluar,
            'masukBulan'      => $masukBulan,
            'keluarBulan'     => $keluarBulan,
            'kasBulan'        => $masukBulan - $keluarBulan,
            'terbaru'         => Pesanan::with('user')->latest('id')->take(30)->get(),
        ]);
    }
}
