<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriRequest;
use App\Http\Resources\KategoriResource;
use App\Models\Kategori;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;

class KategoriController extends Controller
{
    public function index()
    {
        return KategoriResource::collection(Kategori::orderBy('nama')->get());
    }

    public function show(Kategori $kategori)
    {
        return new KategoriResource($kategori);
    }

    public function store(KategoriRequest $request): JsonResponse
    {
        $kategori = Kategori::create($request->validated());

        return (new KategoriResource($kategori))->response()->setStatusCode(201);
    }

    public function update(KategoriRequest $request, Kategori $kategori)
    {
        $kategori->update($request->validated());

        return new KategoriResource($kategori);
    }

    public function destroy(Kategori $kategori): JsonResponse
    {
        try {
            $kategori->delete();
        } catch (QueryException) {
            return response()->json(['message' => 'Kategori masih dipakai paket.'], 409);
        }

        return response()->json(null, 204);
    }
}
