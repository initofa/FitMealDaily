<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Services\OngkirService;
use Illuminate\Http\Request;

class OngkirController extends Controller
{
    /** Pratinjau titik peta + jarak + ongkir dari ALAMAT (angka final dihitung ulang saat checkout). */
    public function hitung(Request $request, OngkirService $ongkir)
    {
        $d = $request->validate(['alamat' => ['required', 'string', 'min:10', 'max:500']]);

        $hasil = $ongkir->dariAlamat($d['alamat'], $request->user());

        if (! $hasil) {
            return response()->json([
                'error' => 'Alamat belum ditemukan di peta. Tulis lebih lengkap: nama jalan, kelurahan/desa, kecamatan, dan kota.',
            ], 422);
        }

        return response()->json($hasil);
    }
}
