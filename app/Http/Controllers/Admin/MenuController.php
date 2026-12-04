<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\MengelolaCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuRequest;
use App\Models\Menu;
use Illuminate\Support\Arr;

class MenuController extends Controller
{
    use MengelolaCrud;

    public function index()
    {
        return view('admin.menu.index', [
            'items' => Menu::latest('id')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.menu.create');
    }

    public function store(MenuRequest $request)
    {
        $data = Arr::except($request->validated(), 'foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanBerkas($request, 'foto', 'menu');
        }

        $menu = Menu::create($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('success', "Menu {$menu->label_jenis} \"{$menu->nama}\" berhasil ditambahkan.");
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    public function update(MenuRequest $request, Menu $menu)
    {
        $data = Arr::except($request->validated(), 'foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanBerkas($request, 'foto', 'menu', $menu->foto);
        }

        $menu->update($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('success', "Menu {$menu->label_jenis} \"{$menu->nama}\" berhasil diperbarui.");
    }

    public function destroy(Menu $menu)
    {
        return $this->hapusAman($menu, ['foto']);
    }
}
