<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MengelolaCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DiskonRequest;
use App\Models\Diskon;

class DiskonController extends Controller
{
    use MengelolaCrud;

    public const TIPE = ['persen' => 'Persentase (%)', 'nominal' => 'Nominal tetap (Rp)'];

    public function index()
    {
        return view('admin.diskon.index', ['items' => Diskon::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.diskon.create', ['tipe' => self::TIPE]);
    }

    public function store(DiskonRequest $request)
    {
        $data = $request->validated();
        $data['jumlah_terpakai'] = $data['jumlah_terpakai'] ?? 0;

        Diskon::create($data);

        return redirect()->route('admin.diskon.index')->with('success', 'Diskon berhasil ditambahkan.');
    }

    public function edit(Diskon $diskon)
    {
        return view('admin.diskon.edit', ['diskon' => $diskon, 'tipe' => self::TIPE]);
    }

    public function update(DiskonRequest $request, Diskon $diskon)
    {
        $data = $request->validated();
        $data['jumlah_terpakai'] = $diskon->jumlah_terpakai;

        $diskon->update($data);

        return redirect()->route('admin.diskon.index')->with('success', 'Diskon berhasil diperbarui.');
    }

    public function destroy(Diskon $diskon)
    {
        return $this->hapusAman($diskon);
    }

    public function toggle(Diskon $diskon)
    {
        $diskon->update(['is_active' => ! $diskon->is_active]);

        return back()->with(
            'success',
            'Status promo "' . $diskon->nama_promo . '" berhasil diubah menjadi ' . ($diskon->is_active ? 'Aktif.' : 'Nonaktif.')
        );
    }
}
