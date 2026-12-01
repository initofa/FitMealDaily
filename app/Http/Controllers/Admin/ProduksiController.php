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
        $rekapPaket = $jadwal->groupBy(fn ($j) => $j->pesanan->details->first()->nama_item ?? '-')->map->count();

        // Rekap jumlah per pilihan kustomisasi.
        $rekapOpsi = $jadwal
            ->flatMap(fn ($j) => $j->pesanan->details->flatMap->kustomisasi)
            ->groupBy(fn ($k) => $k->kelompok . ': ' . $k->nama)
            ->map->count()
            ->sortKeys();

        // Rekap memakai seluruh jadwal; daftar rincian dipaginasi agar ringan di layar kecil.
        $jadwalPage = $jadwal->paginateFm(8);

        return view('admin.produksi', compact('tanggal', 'jadwal', 'jadwalPage', 'rekapPaket', 'rekapOpsi'));
    }
}
