<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PaketRequest extends FormRequest
{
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
            'kategori_id'    => ['required', 'exists:kategoris,id'],
            'nama'           => ['required', 'string', 'max:150'],
            'deskripsi'      => ['nullable', 'string', 'max:2000'],
            'harga_per_hari' => ['required', 'numeric', 'min:1000'],
            'kalori'         => ['nullable', 'integer', 'min:0', 'max:10000'],
            'durasi_default' => ['required', 'integer', 'min:1', 'max:60'],
            'menu_ids'       => ['nullable', 'array'],
            'menu_ids.*'     => ['exists:menus,id'],
            'gambar'         => ['nullable', 'image', 'max:2048'],
            'aktif'          => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kategori_id.required'    => 'Kategori wajib dipilih.',
            'harga_per_hari.min'      => 'Harga per hari minimal Rp1.000.',
            'durasi_default.required' => 'Durasi default wajib diisi.',
            'gambar.image'            => 'Gambar harus berupa file gambar.',
            'gambar.max'              => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
