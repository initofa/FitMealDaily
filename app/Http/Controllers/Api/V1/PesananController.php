<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PesananResource;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PesananController extends Controller
{
    /** Pesanan milik pengguna yang sedang login (bukan milik orang lain). */
    public function index(Request $request)
    {
        return PesananResource::collection(
            Pesanan::with('paket')->where('user_id', $request->user()->id)->latest('id')->paginate(10)
        );
    }

    public function show(Pesanan $pesanan)
    {
        Gate::authorize('view', $pesanan); // cegah IDOR: pesanan orang lain => 403

        return new PesananResource($pesanan->load('paket'));
    }
}
