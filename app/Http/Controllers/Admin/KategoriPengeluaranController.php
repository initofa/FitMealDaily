<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MengelolaCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriPengeluaranRequest;
use App\Models\KategoriPengeluaran;

class KategoriPengeluaranController extends Controller
{
    use MengelolaCrud;

    public function index()
    {
        return view('admin.kategori-pengeluaran.index', ['items' => KategoriPengeluaran::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.kategori-pengeluaran.create');
    }

    public function store(KategoriPengeluaranRequest $request)
    {
        KategoriPengeluaran::create($request->validated());

        return redirect()->route('admin.kategori-pengeluaran.index')->with('success', 'Kategori Pengeluaran berhasil ditambahkan.');
    }

    public function edit(KategoriPengeluaran $kategoriPengeluaran)
    {
        return view('admin.kategori-pengeluaran.edit', ['kategori' => $kategoriPengeluaran]);
    }

    public function update(KategoriPengeluaranRequest $request, KategoriPengeluaran $kategoriPengeluaran)
    {
        $kategoriPengeluaran->update($request->validated());

        return redirect()->route('admin.kategori-pengeluaran.index')->with('success', 'Kategori Pengeluaran berhasil diperbarui.');
    }

    public function destroy(KategoriPengeluaran $kategoriPengeluaran)
    {
        return $this->hapusAman($kategoriPengeluaran);
    }
}
