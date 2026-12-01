<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kategori;

class KategoriController extends CrudController
{
    protected string $model = Kategori::class;
    protected string $title = 'Kategori Diet';
    protected string $route = 'admin.kategori';

    protected function fields(): array
    {
        return [
            'nama'      => ['label' => 'Nama kategori', 'type' => 'text', 'rules' => 'required|string|max:100'],
            'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Nama'      => fn ($m) => $m->nama,
            'Deskripsi' => fn ($m) => $m->deskripsi ?: '-',
        ];
    }
}
