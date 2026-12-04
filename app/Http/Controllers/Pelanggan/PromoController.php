<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Services\DiskonService;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    /** Pratinjau potongan untuk checkout (perhitungan final tetap di server saat simpan pesanan). */
    public function cek(Request $request, DiskonService $diskon)
    {
        $data = $request->validate([
            'subtotal' => ['required', 'numeric', 'min:0'],
            'kode'     => ['nullable', 'string', 'max:50'],
        ]);

        [$d, $potongan, $error] = $diskon->tentukan((float) $data['subtotal'], $data['kode'] ?? null, $request->user()?->id);

        return response()->json([
            'potongan' => $potongan,
            'nama'     => $d?->nama_promo,
            'error'    => $error,
        ]);
    }
}
