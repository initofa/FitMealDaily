<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MengelolaCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DapurRequest;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

/** Kelola akun role Dapur (dibuat & dinonaktifkan oleh Admin). {dapur} hanya bisa menunjuk user ber-role dapur. */
class DapurController extends Controller
{
    use MengelolaCrud;

    public function index()
    {
        return view('admin.dapur.index', ['items' => User::role('dapur')->latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.dapur.create');
    }

    public function store(DapurRequest $request)
    {
        $akun = User::create($request->safe()->only(['name', 'email', 'password', 'aktif']));
        $akun->assignRole('dapur'); // role ditetapkan server

        return redirect()->route('admin.dapur.index')->with('success', 'Akun Dapur berhasil ditambahkan.');
    }

    public function edit(User $dapur)
    {
        Gate::authorize('ubah-akun-dapur', $dapur);

        return view('admin.dapur.edit', compact('dapur'));
    }

    public function update(DapurRequest $request, User $dapur)
    {
        Gate::authorize('ubah-akun-dapur', $dapur);

        $data = $request->safe()->only(['name', 'email', 'aktif']);
        if ($request->filled('password')) {
            $data['password'] = $request->input('password');
        }

        $dapur->update($data);

        return redirect()->route('admin.dapur.index')->with('success', 'Akun Dapur berhasil diperbarui.');
    }

    public function destroy(User $dapur)
    {
        Gate::authorize('ubah-akun-dapur', $dapur);

        return $this->hapusAman($dapur);
    }
}
