<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OpsiRequest extends FormRequest
{
    public const KELOMPOK = ['Karbohidrat', 'Protein', 'Sayuran', 'Lainnya'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'aktif' => $this->boolean('aktif'),
            'tambahan_kalori' => in_array($this->input('tambahan_kalori'), [null, ''], true) ? 0 : $this->input('tambahan_kalori'),
        ]);
    }

    public function rules(): array
    {
        return [
            'kelompok'       => ['required', Rule::in(self::KELOMPOK)],
            'nama'           => ['required', 'string', 'max:100'],
            'tambahan_harga' => ['required', 'numeric', 'min:0'],
            'tambahan_kalori' => ['required', 'integer', 'between:-2000,2000'],
            'aktif'          => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kelompok.required' => 'Kelompok pilihan wajib dipilih.',
            'kelompok.in'       => 'Kelompok tidak valid.',
            'nama.required'     => 'Nama pilihan wajib diisi.',
            'tambahan_kalori.integer' => 'Tambahan kalori harus berupa bilangan bulat (boleh negatif).',
            'tambahan_kalori.between' => 'Tambahan kalori maksimal ±2.000 kkal.',
            'tambahan_harga.required' => 'Tambahan harga wajib diisi (isi 0 bila gratis).',
        ];
    }
}
