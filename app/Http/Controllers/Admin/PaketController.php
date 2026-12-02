<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MengelolaCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaketRequest;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\PaketDiet;
use Illuminate\Support\Arr;

class PaketController extends Controller
{
    use MengelolaCrud;

    public function index()
    {
        // Eager loading: kategori & menu diambil sekaligus agar tidak N+1 saat daftar dirender.
        return view('admin.paket.index', [
            'items' => PaketDiet::with(['kategori', 'menus'])->latest('id')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.paket.create', $this->pilihan());
    }

    public function store(PaketRequest $request)
    {
        $data = Arr::except($request->validated(), ['gambar', 'menu_ids']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanBerkas($request, 'gambar', 'paket');
        }

        $paket = PaketDiet::create($data);
        $paket->menus()->sync($request->input('menu_ids', []));

        return redirect()->route('admin.paket.index')->with('success', 'Paket Katering berhasil ditambahkan.');
    }

    public function edit(PaketDiet $paket)
    {
        return view('admin.paket.edit', $this->pilihan() + [
            'paket'     => $paket,
            'menuDipilih' => $paket->menus()->pluck('menus.id')->all(),
        ]);
    }

    public function update(PaketRequest $request, PaketDiet $paket)
    {
        $data = Arr::except($request->validated(), ['gambar', 'menu_ids']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanBerkas($request, 'gambar', 'paket', $paket->gambar);
        }

        $paket->update($data);
        $paket->menus()->sync($request->input('menu_ids', []));

        return redirect()->route('admin.paket.index')->with('success', 'Paket Katering berhasil diperbarui.');
    }

    public function destroy(PaketDiet $paket)
    {
        return $this->hapusAman($paket, ['gambar']);
    }

    /** Pilihan untuk dropdown kategori dan daftar menu. */
    private function pilihan(): array
    {
        return [
            'kategoris' => Kategori::orderBy('nama')->pluck('nama', 'id')->all(),
            'menus'     => Menu::orderBy('nama')->pluck('nama', 'id')->all(),
        ];
    }
}
