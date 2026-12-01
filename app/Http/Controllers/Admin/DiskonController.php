<?php

namespace App\Http\Controllers\Admin;

use App\Models\Diskon;
use App\Support\Fmt;
use Illuminate\Validation\Rule;

class DiskonController extends CrudController
{
    protected string $model = Diskon::class;
    protected string $title = 'Diskon Harian / Custom';
    protected string $route = 'admin.diskon';

    protected function fields(): array
    {
        return [
            'nama_promo' => ['label' => 'Nama promo (mis. Diskon Hari Ini 15%)', 'type' => 'text', 'rules' => 'required|string|max:150'],
            'kode_promo' => ['label' => 'Kode promo (kosongkan jika otomatis)', 'type' => 'text',
                'rules' => ['nullable', 'string', 'max:50', Rule::unique('diskons', 'kode_promo')->ignore(request()->route('diskon'))]],
            'tipe_diskon' => ['label' => 'Tipe potongan', 'type' => 'select', 'options' => ['persen' => 'Persentase (%)', 'nominal' => 'Nominal tetap (Rp)'], 'rules' => 'required|in:persen,nominal'],
            'nilai_diskon' => ['label' => 'Nilai (angka % atau rupiah)', 'type' => 'number',
                'rules' => ['required', 'numeric', 'min:1', function ($attr, $v, $fail) {
                    if (request('tipe_diskon') === 'persen' && $v > 100) {
                        $fail('Persentase maksimal 100.');
                    }
                }]],
            'maksimal_diskon'   => ['label' => 'Maksimal potongan Rp (untuk persen, opsional)', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
            'minimal_transaksi' => ['label' => 'Minimal transaksi (Rp)', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 0],
            'is_otomatis'       => ['label' => 'Otomatis berlaku untuk semua transaksi (tanpa kode)', 'type' => 'checkbox', 'default' => true],
            'tanggal_mulai'     => ['label' => 'Tanggal mulai', 'type' => 'date', 'rules' => 'required|date', 'default' => now()->toDateString()],
            'tanggal_selesai'   => ['label' => 'Tanggal selesai (sama dengan mulai = promo 1 hari)', 'type' => 'date', 'rules' => 'required|date|after_or_equal:tanggal_mulai', 'default' => now()->toDateString()],
            'is_active'         => ['label' => 'Aktif', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Promo'   => fn ($m) => $m->nama_promo,
            'Potongan' => fn ($m) => $m->labelNilai() . ($m->maksimal_diskon ? ' (maks ' . Fmt::rp($m->maksimal_diskon) . ')' : ''),
            'Mode'    => fn ($m) => $m->is_otomatis ? 'Otomatis' : 'Kode: ' . ($m->kode_promo ?: '-'),
            'Periode' => fn ($m) => Fmt::tgl($m->tanggal_mulai, 'd M Y') . ' - ' . Fmt::tgl($m->tanggal_selesai, 'd M Y'),
            'Minimal' => fn ($m) => Fmt::rp($m->minimal_transaksi),
            'Status'  => fn ($m) => ! $m->is_active ? 'Nonaktif' : ($m->berlakuSekarang() ? 'Berlaku sekarang' : 'Di luar periode'),
        ];
    }

    public function toggle(Diskon $diskon)
    {
        $diskon->update([
            'is_active' => ! (bool) $diskon->is_active,
        ]);

        return back()->with(
            'success',
            'Status promo "' . $diskon->nama_promo . '" berhasil diubah menjadi ' . ($diskon->is_active ? 'Aktif.' : 'Nonaktif.')
        );
    }
}
