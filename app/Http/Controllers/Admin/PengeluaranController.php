<?php

namespace App\Http\Controllers\Admin;

use App\Models\KategoriPengeluaran;
use App\Models\Pengeluaran;
use App\Support\Fmt;
use Illuminate\Support\HtmlString;

class PengeluaranController extends CrudController
{
    protected string $model = Pengeluaran::class;
    protected string $title = 'Pengeluaran';
    protected string $route = 'admin.pengeluaran';

    protected function query()
    {
        return Pengeluaran::with('kategori')->orderByDesc('tanggal')->orderByDesc('id');
    }

    protected function fields(): array
    {
        return [
            'kategori_pengeluaran_id' => ['label' => 'Kategori', 'type' => 'select', 'options' => KategoriPengeluaran::orderBy('nama')->pluck('nama', 'id')->all(), 'rules' => 'required|exists:kategori_pengeluaran,id'],
            'nama_biaya' => ['label' => 'Nama biaya', 'type' => 'text', 'rules' => 'required|string|max:150'],
            'nominal'    => ['label' => 'Nominal (Rp)', 'type' => 'number', 'rules' => 'required|numeric|min:1'],
            'tanggal'    => ['label' => 'Tanggal', 'type' => 'date', 'rules' => 'required|date', 'default' => now()->toDateString()],
            'deskripsi'  => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
            'bukti'      => ['label' => 'Bukti nota (jpg/png/pdf, opsional)', 'type' => 'file', 'dir' => 'bukti', 'rules' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Tanggal'  => fn ($m) => Fmt::tgl($m->tanggal, 'd M Y'),
            'Biaya'    => fn ($m) => $m->nama_biaya,
            'Kategori' => fn ($m) => $m->kategori->nama ?? '-',
            'Nominal'  => fn ($m) => Fmt::rp($m->nominal),
            'Bukti'    => fn ($m) => $m->bukti_url
                ? new HtmlString('<a href="' . e($m->bukti_url) . '" target="_blank" style="color:#047857;text-decoration:underline">Lihat</a>')
                : '-',
        ];
    }
}
