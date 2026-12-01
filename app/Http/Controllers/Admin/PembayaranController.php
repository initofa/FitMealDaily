<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $items = Pembayaran::with('pesanan.user')->latest('id')->get();

        return view('admin.pembayaran', compact('items'));
    }
}
