<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaketResource;
use App\Models\PaketDiet;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    /** GET /api/v1/paket?q=kata&kategori_id=1  -  hanya paket aktif, dipaginasi. */
    public function index(Request $request)
    {
        $paket = PaketDiet::aktif()
            ->with('kategori')
            ->cari($request->query('q'))
            ->when($request->query('kategori_id'), fn ($q, $id) => $q->where('kategori_id', $id))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return PaketResource::collection($paket);
    }

    public function show(PaketDiet $paket)
    {
        abort_unless($paket->aktif, 404);

        return new PaketResource($paket->load(['kategori', 'menus']));
    }
}
