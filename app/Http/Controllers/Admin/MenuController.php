<?php

namespace App\Http\Controllers\Admin;

use App\Models\Menu;
use App\Support\Fmt;

class MenuController extends CrudController
{
    protected string $model = Menu::class;
    protected string $title = 'Menu Makanan';
    protected string $route = 'admin.menu';

    protected function fields(): array
    {
        return [
            'nama'      => ['label' => 'Nama menu', 'type' => 'text', 'rules' => 'required|string|max:150'],
            'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
            'bahan_takaran' => ['label' => 'Bahan & takaran per porsi (satu bahan per baris, mis. "Dada ayam - 120 g")', 'type' => 'textarea', 'rules' => 'nullable|string|max:3000'],
            'langkah_pembuatan' => ['label' => 'Langkah memasak (satu langkah per baris, berurutan)', 'type' => 'textarea', 'rules' => 'nullable|string|max:5000'],
            'estimasi_waktu_masak' => ['label' => 'Estimasi waktu masak (menit)', 'type' => 'number', 'rules' => 'nullable|integer|min:1|max:600'],
            'catatan_koki' => ['label' => 'Catatan koki', 'type' => 'textarea', 'rules' => 'nullable|string|max:2000'],
            'kalori'    => ['label' => 'Kalori (kkal) - referensi, bukan saran medis', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:10000'],
            'harga'     => ['label' => 'Harga/biaya menu (opsional)', 'type' => 'number', 'rules' => 'nullable|numeric|min:0', 'default' => 0],
            'foto'      => ['label' => 'Foto', 'type' => 'image', 'dir' => 'menu', 'rules' => 'nullable|image|max:2048'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Foto'   => fn ($m) => $this->thumb($m->foto_url),
            'Nama'   => fn ($m) => $m->nama,
            'Kalori' => fn ($m) => $m->kalori ? $m->kalori . ' kkal' : '-',
            'Harga'  => fn ($m) => Fmt::rp($m->harga),
        ];
    }
}
