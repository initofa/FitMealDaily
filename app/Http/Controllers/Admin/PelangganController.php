<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $items = User::where('role', 'pelanggan')->withCount('pesanans')->latest('id')->get();

        return view('admin.pelanggan', compact('items'));
    }
}
