<?php

namespace App\Http\Controllers\Admin;

use App\Models\KategoriPengeluaran;

class KategoriPengeluaranController extends CrudController
{
    protected string $model = KategoriPengeluaran::class;
    protected string $title = 'Kategori Pengeluaran';
    protected string $route = 'admin.kategori-pengeluaran';

    protected function fields(): array
    {
        return [
            'nama' => ['label' => 'Nama kategori biaya', 'type' => 'text', 'rules' => 'required|string|max:100'],
        ];
    }

    protected function columns(): array
    {
        return ['Nama' => fn ($m) => $m->nama];
    }
}
