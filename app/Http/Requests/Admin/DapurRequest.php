<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validasi akun staf dapur. Role selalu "dapur" dan ditetapkan server, bukan dari input. */
class DapurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'aktif' => $this->boolean('aktif'),
            'email' => strtolower((string) $this->input('email')),
        ]);
    }

    public function rules(): array
    {
        $dapur = $this->route('dapur'); // null saat tambah

        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($dapur)],
            'password' => [$dapur ? 'nullable' : 'required', 'string', 'min:8'],
            'aktif'    => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Nama staf wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi untuk akun baru.',
            'password.min'      => 'Password minimal :min karakter.',
        ];
    }
}
