<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\OpsiKustomisasi;
use App\Models\PaketDiet;
use App\Models\Pesanan;
use App\Rules\NomorWa62;
use App\Services\DiskonService;
use App\Services\OngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function create(Request $request, PaketDiet $paket)
    {
        abort_unless($paket->aktif, 404);

        $paket->load('menus');
        $opsi = OpsiKustomisasi::where('aktif', true)->orderBy('kelompok')->orderBy('nama')->get()->groupBy('kelompok');

        return view('checkout.create', compact('paket', 'opsi'));
    }

    public function store(Request $request, PaketDiet $paket, DiskonService $diskonService, OngkirService $ongkirService)
    {
        abort_unless($paket->aktif, 404);

        // Nomor WA: buang spasi/+/strip, lalu WAJIB berawalan 62.
        $request->merge(['no_wa' => NomorWa62::bersihkan($request->input('no_wa'))]);

        $data = $request->validate([
            'no_wa'             => ['required', new NomorWa62],
            'durasi_hari'       => ['required', 'integer', 'min:1', 'max:60'],
            'tanggal_mulai'     => ['required', 'date', 'after:today'],
            'alamat_pengiriman' => ['required', 'string', 'max:500'],
            'catatan'           => ['nullable', 'string', 'max:500'],
            'kode_promo'        => ['nullable', 'string', 'max:50'],
            'opsi'              => ['nullable', 'array'],
            'opsi.*'            => ['nullable', 'integer'],
        ], [
            'tanggal_mulai.after' => 'Tanggal mulai paling cepat besok, agar pesanan sempat dikonfirmasi admin dan dimasak dapur.',
        ]);

        // Kustomisasi dari DB (harga tidak dipercaya dari browser).
        $ids = collect($data['opsi'] ?? [])->filter()->unique()->values();
        $dipilih = OpsiKustomisasi::where('aktif', true)->whereIn('id', $ids)->get();

        if ($dipilih->count() !== $ids->count()) {
            return back()->withInput()->withErrors(['opsi' => 'Ada pilihan kustomisasi yang tidak valid.']);
        }
        if ($dipilih->pluck('kelompok')->duplicates()->isNotEmpty()) {
            return back()->withInput()->withErrors(['opsi' => 'Pilih maksimal satu opsi per kelompok.']);
        }

        $hari     = (int) $data['durasi_hari'];
        $perHari  = $paket->harga_per_hari + $dipilih->sum('tambahan_harga');
        $subtotal = $perHari * $hari;

        // Diskon dihitung di server: total akhir = subtotal - potongan (dibayar lunas 100%).
        [$diskon, $potongan, $errorPromo] = $diskonService->tentukan($subtotal, $data['kode_promo'] ?? null);
        if ($errorPromo) {
            return back()->withInput()->withErrors(['kode_promo' => $errorPromo]);
        }

        // Titik antar dicari SERVER dari teks alamat, lalu jarak rute dihitung (OSRM / Haversine).
        // Koordinat atau angka ongkir dari browser tidak dipakai sama sekali.
        $rute = $ongkirService->dariAlamat($data['alamat_pengiriman'], $request->user());
        if (! $rute) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'alamat_pengiriman' => 'Alamat belum ditemukan di peta. Tulis lebih lengkap: nama jalan, kelurahan/desa, kecamatan, dan kota.',
            ]);
        }
        // Ongkir per pengiriman x jumlah hari (contoh: Rp20.000 x 7 hari = Rp140.000).
        $ongkir = $rute['ongkir'] * $hari;

        // Total akhir = subtotal + ongkir - diskon (diskon hanya atas subtotal paket), dibayar lunas 100%.
        $total = max(0, $subtotal + $ongkir - $potongan);

        $paket->load('menus');
        $request->user()->update(['no_wa' => $data['no_wa']]);

        $pesanan = DB::transaction(function () use ($request, $paket, $data, $dipilih, $hari, $perHari, $subtotal, $potongan, $total, $diskon, $ongkir, $rute) {
            $pesanan = Pesanan::create([
                'kode_pesanan'      => Pesanan::kodeBaru(),
                'user_id'           => $request->user()->id,
                'paket_diet_id'     => $paket->id,
                'diskon_id'         => $diskon?->id,
                'tanggal_mulai'     => $data['tanggal_mulai'],
                'durasi_hari'       => $hari,
                'alamat_pengiriman' => $data['alamat_pengiriman'],
                'catatan'           => $data['catatan'] ?? null,
                'subtotal'          => $subtotal,
                'biaya_ongkir'      => $ongkir,       // snapshot hasil hitung server
                'jarak_km'          => $rute['jarak_km'],
                'lat_tujuan'        => $rute['lat'],
                'lng_tujuan'        => $rute['lng'],
                'nominal_diskon'    => $potongan,     // snapshot
                'total_harga'       => $total,        // total akhir
                'total_dibayar'     => 0,
                'status_pesanan'    => 'menunggu_pembayaran',
                'status_pembayaran' => 'belum_bayar',
            ]);

            $detail = $pesanan->details()->create([
                'paket_diet_id' => $paket->id,
                'nama_item'     => $paket->nama,
                'isi_menu'      => $paket->menus->pluck('nama')->implode(', '),
                'harga_satuan'  => $paket->harga_per_hari,
                'qty'           => $hari,
                'subtotal'      => $subtotal,
            ]);

            foreach ($dipilih as $o) {
                $detail->kustomisasi()->create([
                    'opsi_kustomisasi_id' => $o->id,
                    'kelompok'            => $o->kelompok,
                    'nama'                => $o->nama,
                    'tambahan_harga'      => $o->tambahan_harga,
                ]);
            }

            // Satu baris jadwal per tanggal makan: Dapur memasak dan Admin mengabari per hari.
            $mulai = \Carbon\Carbon::parse($data['tanggal_mulai']);
            for ($i = 0; $i < $hari; $i++) {
                $pesanan->jadwal()->create([
                    'hari_ke' => $i + 1,
                    'tanggal' => $mulai->copy()->addDays($i)->toDateString(),
                    'status'  => 'menunggu',
                ]);
            }

            return $pesanan;
        });

        return redirect()->route('pesanan.show', $pesanan)->with('auto_bayar', true);
    }
}
