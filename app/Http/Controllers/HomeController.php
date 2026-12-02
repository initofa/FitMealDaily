<?php

namespace App\Http\Controllers;

use App\Models\Diskon;
use App\Models\PaketDiet;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'promos' => Diskon::berlaku()->where('is_otomatis', true)->get(),
            'mulai'  => PaketDiet::where('aktif', true)->min('harga_per_hari'),
            'pakets' => PaketDiet::with('kategori')->where('aktif', true)->latest('id')->take(6)->get(),
        ]);
    }
}
