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
        $this->merge(['aktif' => $this->boolean('aktif')]);
    }

    public function rules(): array
    {
        return [
            'kelompok'       => ['required', Rule::in(self::KELOMPOK)],
            'nama'           => ['required', 'string', 'max:100'],
            'tambahan_harga' => ['required', 'numeric', 'min:0'],
            'aktif'          => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kelompok.required' => 'Kelompok pilihan wajib dipilih.',
            'kelompok.in'       => 'Kelompok tidak valid.',
            'nama.required'     => 'Nama pilihan wajib diisi.',
            'tambahan_harga.required' => 'Tambahan harga wajib diisi (isi 0 bila gratis).',
        ];
    }
}
