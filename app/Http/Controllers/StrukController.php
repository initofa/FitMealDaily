<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StrukController extends Controller
{
    public function show(Request $request, Pesanan $pesanan)
    {
        Gate::authorize('view', $pesanan);

        if (! $pesanan->sudahLunas()) {
            return back()->with('error', 'Struk tersedia setelah pembayaran lunas.');
        }

        $pesanan->load(['user', 'details.kustomisasi', 'pembayarans' => fn ($q) => $q->where('status', 'berhasil')->orderBy('paid_at')]);

        $ukuran = in_array($request->query('ukuran'), ['80', 'a5', 'a4'], true) ? $request->query('ukuran') : '80';

        return view('struk.show', compact('pesanan', 'ukuran'));
    }
}
