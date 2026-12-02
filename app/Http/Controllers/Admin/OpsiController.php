<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MengelolaCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OpsiRequest;
use App\Models\OpsiKustomisasi;

class OpsiController extends Controller
{
    use MengelolaCrud;

    public function index()
    {
        return view('admin.opsi.index', [
            'items' => OpsiKustomisasi::orderBy('kelompok')->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.opsi.create', ['kelompok' => OpsiRequest::KELOMPOK]);
    }

    public function store(OpsiRequest $request)
    {
        OpsiKustomisasi::create($request->validated());

        return redirect()->route('admin.opsi.index')->with('success', 'Opsi Kustomisasi berhasil ditambahkan.');
    }

    public function edit(OpsiKustomisasi $opsi)
    {
        return view('admin.opsi.edit', ['opsi' => $opsi, 'kelompok' => OpsiRequest::KELOMPOK]);
    }

    public function update(OpsiRequest $request, OpsiKustomisasi $opsi)
    {
        $opsi->update($request->validated());

        return redirect()->route('admin.opsi.index')->with('success', 'Opsi Kustomisasi berhasil diperbarui.');
    }

    public function destroy(OpsiKustomisasi $opsi)
    {
        return $this->hapusAman($opsi);
    }
}
