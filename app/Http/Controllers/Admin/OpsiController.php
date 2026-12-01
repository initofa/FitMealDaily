<?php

namespace App\Http\Controllers\Admin;

use App\Models\OpsiKustomisasi;
use App\Support\Fmt;

class OpsiController extends CrudController
{
    protected string $model = OpsiKustomisasi::class;
    protected string $title = 'Opsi Kustomisasi';
    protected string $route = 'admin.opsi';

    protected function query()
    {
        return OpsiKustomisasi::orderBy('kelompok')->orderBy('nama');
    }

    protected function fields(): array
    {
        $kelompok = ['Karbohidrat' => 'Karbohidrat', 'Protein' => 'Protein', 'Sayuran' => 'Sayuran', 'Lainnya' => 'Lainnya'];

        return [
            'kelompok'       => ['label' => 'Kelompok pilihan', 'type' => 'select', 'options' => $kelompok, 'rules' => 'required|in:' . implode(',', array_keys($kelompok))],
            'nama'           => ['label' => 'Nama pilihan (mis. Quinoa)', 'type' => 'text', 'rules' => 'required|string|max:100'],
            'tambahan_harga' => ['label' => 'Tambahan harga per hari (Rp)', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 0],
            'aktif'          => ['label' => 'Aktif', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Kelompok' => fn ($m) => $m->kelompok,
            'Nama'     => fn ($m) => $m->nama,
            'Tambahan/hari' => fn ($m) => Fmt::rp($m->tambahan_harga),
            'Status'   => fn ($m) => $m->aktif ? 'Aktif' : 'Nonaktif',
        ];
    }
}
