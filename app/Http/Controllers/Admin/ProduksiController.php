<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalHarian;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProduksiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $tanggal = Carbon::parse($request->query('tanggal', today()->toDateString()))->toDateString();
        } catch (\Throwable $e) {
            $tanggal = today()->toDateString();
        }

        $jadwal = JadwalHarian::with(['pesanan.user', 'pesanan.details.kustomisasi'])
            ->whereDate('tanggal', $tanggal)
            ->where('status', '!=', 'dibatalkan')
            ->whereHas('pesanan', fn ($q) => $q->where('status_pesanan', 'diproses'))
            ->get()
            ->sortBy(fn ($j) => $j->pesanan->kode_pesanan)
            ->values();

        // Rekap jumlah porsi per paket.
        // Semua item hari itu (paket tiap hari, makanan/minuman satuan hanya hari ke-1), dijumlah per porsi (qty).
        $itemHari = $jadwal->flatMap(fn ($j) => $j->pesanan->itemHari($j->hari_ke));
        $rekapPaket = $itemHari->groupBy('nama_item')->map(fn ($g) => (int) $g->sum('qty'));

        // Rekap jumlah per pilihan kustomisasi.
        $rekapOpsi = $itemHari
            ->flatMap(fn ($d) => $d->kustomisasi->map(fn ($k) => ['label' => $k->kelompok . ': ' . $k->nama, 'qty' => $d->qty]))
            ->groupBy('label')
            ->map(fn ($g) => (int) $g->sum('qty'))
            ->sortKeys();

        // Rekap memakai seluruh jadwal; daftar rincian dipaginasi agar ringan di layar kecil.
        $jadwalPage = $jadwal->paginateFm(8);

        return view('admin.produksi', compact('tanggal', 'jadwal', 'jadwalPage', 'rekapPaket', 'rekapOpsi'));
    }
}
