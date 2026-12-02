<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MengelolaCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriRequest;
use App\Models\Kategori;

class KategoriController extends Controller
{
    use MengelolaCrud;

    public function index()
    {
        return view('admin.kategori.index', ['items' => Kategori::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(KategoriRequest $request)
    {
        Kategori::create($request->validated());

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori Diet berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(KategoriRequest $request, Kategori $kategori)
    {
        $kategori->update($request->validated());

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori Diet berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        return $this->hapusAman($kategori);
    }
}
