<?php

namespace App\Http\Controllers\Dapur;

use App\Http\Controllers\Controller;
use App\Models\JadwalHarian;
use App\Models\Menu;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Dapur hanya melihat hari ini sampai 2 hari ke depan.
        try {
            $tanggal = Carbon::parse($request->query('tanggal', today()->toDateString()))->startOfDay();
        } catch (\Throwable $e) {
            $tanggal = today();
        }
        if ($tanggal->lt(today()) || $tanggal->gt(today()->addDays(2))) {
            $tanggal = today();
        }

        // Antrean masak: hanya pesanan yang SUDAH dikonfirmasi Admin. Tanpa data keuangan dan tanpa kontak pelanggan.
        $antrean = JadwalHarian::with(['pesanan.user:id,name', 'pesanan.details.kustomisasi', 'pesanan.paket.menus'])
            ->whereDate('tanggal', $tanggal->toDateString())
            ->whereIn('status', ['menunggu', 'dimasak'])
            ->whereHas('pesanan', fn ($q) => $q->where('status_pesanan', 'diproses'))
            ->orderByRaw("case when status = 'dimasak' then 0 else 1 end")
            ->orderBy('pesanan_id')
            ->get();

        $siap = JadwalHarian::with(['pesanan.details'])
            ->where('status', 'siap_diantar')
            ->latest('siap_pada')->take(10)->get();

        // Pill paket = item utama tiap pesanan (dipakai filter kartu), dijumlah per porsi. Item tambahan tampil di kartu.
        $rekapPaket = $antrean->groupBy(fn ($j) => $j->pesanan->details->first()->nama_item ?? '-')
            ->map(fn ($g) => (int) $g->sum(fn ($j) => $j->pesanan->details->first()->qty ?? 1));
        $rekapOpsi  = $antrean->flatMap(fn ($j) => $j->pesanan->itemHari($j->hari_ke))
            ->flatMap(fn ($d) => $d->kustomisasi->map(fn ($k) => ['label' => $k->kelompok . ': ' . $k->nama, 'qty' => $d->qty]))
            ->groupBy('label')->map(fn ($g) => (int) $g->sum('qty'))->sortKeys();

        $hari = collect([0, 1, 2])->map(fn ($n) => [
            'tanggal' => today()->addDays($n),
            'label'   => ['Hari ini', 'Besok', 'Lusa'][$n],
        ]);


        return view('dapur.dashboard', compact('antrean', 'siap', 'rekapPaket', 'rekapOpsi', 'tanggal', 'hari'));
    }

    public function menu(Request $request)
    {
        $menus = Menu::orderBy('nama')->get();

        return view('dapur.menu', compact('menus'));
    }

    public function resep(Menu $menu)
    {
        return view('dapur.resep', compact('menu'));
    }

    /** Label kotak makanan harian (80mm). Tanpa harga dan tanpa nomor WA pelanggan. */
    public function label(JadwalHarian $jadwal)
    {
        $jadwal->load(['pesanan.user:id,name', 'pesanan.details.kustomisasi', 'pesanan.paket.menus']);

        abort_unless(
            $jadwal->pesanan->status_pesanan === 'diproses'
            && in_array($jadwal->status, ['menunggu', 'dimasak', 'siap_diantar'], true),
            404
        );

        return view('dapur.label', ['j' => $jadwal, 'p' => $jadwal->pesanan]);
    }

    /** Dapur mulai memasak: Menunggu Dimasak -> Sedang Dimasak. */
    public function mulai(JadwalHarian $jadwal)
    {
        if ($jadwal->status !== 'menunggu' || $jadwal->pesanan->status_pesanan !== 'diproses') {
            return back()->with('error', 'Pesanan ini belum bisa dimasak (belum dikonfirmasi Admin atau sudah berjalan).');
        }

        $jadwal->update(['status' => 'dimasak', 'mulai_masak_pada' => now()]);

        return back()->with('success', "{$jadwal->pesanan->kode_pesanan} mulai dimasak.");
    }

    /** Tombol Pesanan Selesai: masuk ke Admin sebagai Siap Diantar. */
    public function siap(JadwalHarian $jadwal)
    {
        if (! in_array($jadwal->status, ['menunggu', 'dimasak'], true) || $jadwal->pesanan->status_pesanan !== 'diproses') {
            return back()->with('error', 'Pesanan ini tidak dalam antrean masak.');
        }

        $jadwal->update([
            'status'           => 'siap_diantar',
            'siap_pada'        => now(),
            'mulai_masak_pada' => $jadwal->mulai_masak_pada ?? now(),
        ]);

        return back()->with('success', "{$jadwal->pesanan->kode_pesanan} selesai dimasak. Data sudah masuk ke Admin untuk dikabari ke pelanggan.");
    }
}
