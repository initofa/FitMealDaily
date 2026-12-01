<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Diskon;
use App\Models\Kategori;
use App\Models\PaketDiet;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::orderBy('nama')->get();

        $pakets = PaketDiet::with('kategori')
            ->where('aktif', true)
            ->orderBy('nama')
            ->get(); // seluruh paket aktif dikirim; live search + pagination berjalan di browser (fitmeal-ui.js)

        $promos = Diskon::berlaku()->where('is_otomatis', true)->get();

        return view('katalog.index', compact('kategoris', 'pakets', 'promos'));
    }

    public function show(PaketDiet $paket)
    {
        abort_unless($paket->aktif, 404);
        $paket->load(['kategori', 'menus']);
        $promos = Diskon::berlaku()->where('is_otomatis', true)->get();

        return view('katalog.show', compact('paket', 'promos'));
    }
}
