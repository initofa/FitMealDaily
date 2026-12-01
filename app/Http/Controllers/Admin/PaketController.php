<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\PaketDiet;
use App\Support\Fmt;

class PaketController extends CrudController
{
    protected string $model = PaketDiet::class;
    protected string $title = 'Paket Katering';
    protected string $route = 'admin.paket';

    protected function query()
    {
        return PaketDiet::with('kategori')->latest('id');
    }

    protected function fields(): array
    {
        return [
            'kategori_id'    => ['label' => 'Kategori', 'type' => 'select', 'options' => Kategori::orderBy('nama')->pluck('nama', 'id')->all(), 'rules' => 'required|exists:kategoris,id'],
            'nama'           => ['label' => 'Nama paket', 'type' => 'text', 'rules' => 'required|string|max:150'],
            'deskripsi'      => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string|max:2000'],
            'harga_per_hari' => ['label' => 'Harga per hari (Rp)', 'type' => 'number', 'rules' => 'required|numeric|min:1000'],
            'kalori'         => ['label' => 'Kalori per hari (kkal) - referensi', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:10000'],
            'durasi_default' => ['label' => 'Durasi default (hari)', 'type' => 'number', 'rules' => 'required|integer|min:1|max:60', 'default' => 7],
            'menu_ids'       => ['label' => 'Menu dalam paket', 'type' => 'multiselect', 'relation' => 'menus', 'table' => 'menus', 'options' => Menu::orderBy('nama')->pluck('nama', 'id')->all(), 'rules' => 'nullable|array'],
            'gambar'         => ['label' => 'Gambar', 'type' => 'image', 'dir' => 'paket', 'rules' => 'nullable|image|max:2048'],
            'aktif'          => ['label' => 'Tampilkan di katalog', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Gambar'   => fn ($m) => $this->thumb($m->gambar_url),
            'Nama'     => fn ($m) => $m->nama,
            'Kategori' => fn ($m) => $m->kategori->nama ?? '-',
            'Harga/hari' => fn ($m) => Fmt::rp($m->harga_per_hari),
            'Status'   => fn ($m) => $m->aktif ? 'Aktif' : 'Nonaktif',
        ];
    }
}
