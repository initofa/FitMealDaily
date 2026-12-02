<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PengeluaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori_pengeluaran_id' => ['required', 'exists:kategori_pengeluaran,id'],
            'nama_biaya'              => ['required', 'string', 'max:150'],
            'nominal'                 => ['required', 'numeric', 'min:1'],
            'tanggal'                 => ['required', 'date'],
            'deskripsi'               => ['nullable', 'string', 'max:1000'],
            'bukti'                   => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'kategori_pengeluaran_id.required' => 'Kategori biaya wajib dipilih.',
            'nama_biaya.required'              => 'Nama biaya wajib diisi.',
            'nominal.min'                      => 'Nominal minimal Rp1.',
            'bukti.mimes'                      => 'Bukti harus berupa jpg, png, atau pdf.',
            'bukti.max'                        => 'Ukuran bukti maksimal 2 MB.',
        ];
    }
}
