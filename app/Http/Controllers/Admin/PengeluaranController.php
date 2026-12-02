<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MengelolaCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengeluaranRequest;
use App\Models\KategoriPengeluaran;
use App\Models\Pengeluaran;
use Illuminate\Support\Arr;

class PengeluaranController extends Controller
{
    use MengelolaCrud;

    public function index()
    {
        return view('admin.pengeluaran.index', [
            'items' => Pengeluaran::with('kategori')->orderByDesc('tanggal')->orderByDesc('id')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.pengeluaran.create', ['kategoris' => $this->kategoris()]);
    }

    public function store(PengeluaranRequest $request)
    {
        $data = Arr::except($request->validated(), 'bukti');

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $this->simpanBerkas($request, 'bukti', 'bukti');
        }

        Pengeluaran::create($data);

        return redirect()->route('admin.pengeluaran.index')->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('admin.pengeluaran.edit', ['pengeluaran' => $pengeluaran, 'kategoris' => $this->kategoris()]);
    }

    public function update(PengeluaranRequest $request, Pengeluaran $pengeluaran)
    {
        $data = Arr::except($request->validated(), 'bukti');

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $this->simpanBerkas($request, 'bukti', 'bukti', $pengeluaran->bukti);
        }

        $pengeluaran->update($data);

        return redirect()->route('admin.pengeluaran.index')->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        return $this->hapusAman($pengeluaran, ['bukti']);
    }

    private function kategoris(): array
    {
        return KategoriPengeluaran::orderBy('nama')->pluck('nama', 'id')->all();
    }
}
