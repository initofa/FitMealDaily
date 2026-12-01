<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Kelola akun role Dapur (dibuat & dinonaktifkan oleh Admin). */
class DapurController extends CrudController
{
    protected string $model = User::class;
    protected string $title = 'Akun Dapur';
    protected string $route = 'admin.dapur';

    protected function query()
    {
        return User::where('role', 'dapur')->latest('id');
    }

    protected function fields(): array
    {
        return [
            'name'     => ['label' => 'Nama staf dapur', 'type' => 'text'],
            'email'    => ['label' => 'Email (untuk login)', 'type' => 'text'],
            'password' => ['label' => 'Password (kosongkan saat ubah jika tidak diganti; min. 8 karakter)', 'type' => 'password'],
            'aktif'    => ['label' => 'Akun aktif', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            'Nama'   => fn ($m) => $m->name,
            'Email'  => fn ($m) => $m->email,
            'Status' => fn ($m) => $m->aktif ? 'Aktif' : 'Nonaktif',
        ];
    }

    protected function data(Request $request, ?Model $existing = null): array
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($existing?->id)],
            'password' => [$existing ? 'nullable' : 'required', 'string', 'min:8'],
        ]);

        $d = [
            'name'  => $request->name,
            'email' => strtolower($request->email),
            'aktif' => $request->boolean('aktif'),
            'role'  => 'dapur',
        ];
        if ($request->filled('password')) {
            $d['password'] = $request->password;
        }

        return $d;
    }
}
