<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $periode = in_array($request->query('periode'), ['harian', 'mingguan', 'bulanan', 'tahunan'], true)
            ? $request->query('periode') : 'harian';

        // ---- Tentukan rentang waktu ----
        $tanggal = $this->tgl($request->query('tanggal'));
        $bulan   = $this->tgl(($request->query('bulan') ?: now()->format('Y-m')) . '-01');
        $tahun   = (int) ($request->query('tahun') ?: now()->year);
        $tahun   = ($tahun >= 2000 && $tahun <= 2100) ? $tahun : (int) now()->year;

        switch ($periode) {
            case 'mingguan':
                $awal  = $tanggal->copy()->startOfWeek(Carbon::MONDAY);
                $akhir = $tanggal->copy()->endOfWeek(Carbon::SUNDAY);
                $judul = 'Minggu ' . $awal->translatedFormat('d M') . ' - ' . $akhir->translatedFormat('d M Y');
                break;
            case 'bulanan':
                $awal  = $bulan->copy()->startOfMonth();
                $akhir = $bulan->copy()->endOfMonth();
                $judul = $awal->translatedFormat('F Y');
                break;
            case 'tahunan':
                $awal  = Carbon::create($tahun, 1, 1)->startOfDay();
                $akhir = Carbon::create($tahun, 12, 31)->endOfDay();
                $judul = 'Tahun ' . $tahun;
                break;
            default:
                $awal  = $tanggal->copy()->startOfDay();
                $akhir = $tanggal->copy()->endOfDay();
                $judul = $awal->translatedFormat('l, d F Y');
        }

        // ---- Data ----
        $masuk = Pembayaran::with('pesanan.user')
            ->where('status', 'berhasil')
            ->whereBetween('paid_at', [$awal, $akhir])
            ->orderBy('paid_at')->get();

        $keluar = Pengeluaran::with('kategori')
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->orderBy('tanggal')->get();

        // ---- Seri grafik ----
        $tahunan = $periode === 'tahunan';
        $bucket  = [];

        if ($tahunan) {
            for ($m = 1; $m <= 12; $m++) {
                $d = Carbon::create($tahun, $m, 1);
                $bucket[$d->format('Y-m')] = ['label' => $d->translatedFormat('M'), 'masuk' => 0, 'keluar' => 0];
            }
        } else {
            foreach (CarbonPeriod::create($awal->toDateString(), $akhir->toDateString()) as $d) {
                $label = $periode === 'bulanan' ? $d->format('d') : $d->translatedFormat('D d/m');
                $bucket[$d->format('Y-m-d')] = ['label' => $label, 'masuk' => 0, 'keluar' => 0];
            }
        }

        $kunci = fn ($c) => $c->format($tahunan ? 'Y-m' : 'Y-m-d');
        foreach ($masuk as $p)  { $bucket[$kunci($p->paid_at)]['masuk']  += $p->nominal; }
        foreach ($keluar as $k) { $bucket[$kunci($k->tanggal)]['keluar'] += $k->nominal; }

        $bucket = array_values($bucket);

        // Total diskon diberikan: pesanan yang sudah ada pembayaran (terkonfirmasi), dibuat pada periode ini.
        $totalDiskon = (float) Pesanan::where('status_pembayaran', '!=', 'belum_bayar')
            ->where('status_pesanan', '!=', 'dibatalkan')
            ->whereBetween('created_at', [$awal, $akhir])
            ->sum('nominal_diskon');

        $totalMasuk  = (float) $masuk->sum('nominal');
        $totalKeluar = (float) $keluar->sum('nominal');

        return view('admin.laporan', [
            'periode' => $periode, 'judul' => $judul,
            'tanggal' => $tanggal->toDateString(), 'bulan' => $bulan->format('Y-m'), 'tahun' => $tahun,
            'masuk' => $masuk, 'keluar' => $keluar,
            'masukPage'  => $masuk->paginateFm(8, 'pm'),
            'keluarPage' => $keluar->paginateFm(8, 'pk'),
            'totalDiskon' => $totalDiskon, 'totalMasuk' => $totalMasuk, 'totalKeluar' => $totalKeluar, 'kas' => $totalMasuk - $totalKeluar,
            'margin' => $totalMasuk > 0 ? round(($totalMasuk - $totalKeluar) / $totalMasuk * 100, 1) : null,
            'perKategori' => $keluar->groupBy(fn ($k) => $k->kategori->nama ?? 'Tanpa kategori')->map->sum('nominal')->sortDesc(),
            'labels' => array_column($bucket, 'label'),
            'serieMasuk' => array_column($bucket, 'masuk'),
            'serieKeluar' => array_column($bucket, 'keluar'),
        ]);
    }

    private function tgl(?string $v): Carbon
    {
        try {
            return $v ? Carbon::parse($v) : Carbon::today();
        } catch (\Throwable $e) {
            return Carbon::today();
        }
    }
}
