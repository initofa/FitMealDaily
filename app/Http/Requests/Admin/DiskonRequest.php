<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DiskonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $kuota = $this->input('kuota_pesanan');
        $batasPelanggan = $this->input('batas_per_pelanggan');

        $this->merge([
            'kuota_pesanan'       => ($kuota === '' || $kuota === null) ? null : $kuota,
            'batas_per_pelanggan' => ($batasPelanggan === '' || $batasPelanggan === null) ? null : $batasPelanggan,
            'is_otomatis'         => $this->boolean('is_otomatis'),
            'is_active'           => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_promo'          => ['required', 'string', 'max:150'],
            'kode_promo'          => ['nullable', 'string', 'max:50', Rule::unique('diskons', 'kode_promo')->ignore($this->route('diskon'))],
            'tipe_diskon'         => ['required', Rule::in(['persen', 'nominal'])],
            'nilai_diskon'        => [
                'required', 'numeric', 'min:1',
                fn ($attribute, $value, $fail) => $this->input('tipe_diskon') === 'persen' && $value > 100
                    ? $fail('Persentase maksimal 100.') : null,
            ],
            'maksimal_diskon'     => ['nullable', 'numeric', 'min:0'],
            'minimal_transaksi'   => ['required', 'numeric', 'min:0'],
            'kuota_pesanan'       => ['nullable', 'integer', 'min:1'],
            'batas_per_pelanggan' => ['nullable', 'integer', 'min:1'],
            'is_otomatis'         => ['boolean'],
            'tanggal_mulai'       => ['required', 'date'],
            'tanggal_selesai'     => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_active'           => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_promo.required'        => 'Nama promo wajib diisi.',
            'kode_promo.unique'          => 'Kode promo sudah dipakai promo lain.',
            'tipe_diskon.required'       => 'Tipe potongan wajib dipilih.',
            'nilai_diskon.min'           => 'Nilai potongan minimal 1.',
            'kuota_pesanan.integer'      => 'Batas maksimal pesanan harus berupa angka bulat.',
            'kuota_pesanan.min'          => 'Batas maksimal pesanan minimal 1.',
            'batas_per_pelanggan.integer'=> 'Batas pakai per pelanggan harus berupa angka bulat.',
            'batas_per_pelanggan.min'    => 'Batas pakai per pelanggan minimal 1.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ];
    }
}
