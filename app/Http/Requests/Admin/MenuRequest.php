<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'                 => ['required', 'string', 'max:150'],
            'deskripsi'            => ['nullable', 'string', 'max:1000'],
            'bahan_takaran'        => ['nullable', 'string', 'max:3000'],
            'langkah_pembuatan'    => ['nullable', 'string', 'max:5000'],
            'estimasi_waktu_masak' => ['nullable', 'integer', 'min:1', 'max:600'],
            'catatan_koki'         => ['nullable', 'string', 'max:2000'],
            'kalori'               => ['nullable', 'integer', 'min:0', 'max:10000'],
            'harga'                => ['nullable', 'numeric', 'min:0'],
            'foto'                 => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama menu wajib diisi.',
            'foto.image'    => 'Foto harus berupa gambar.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
