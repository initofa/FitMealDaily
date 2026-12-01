<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Services\GeocodeService;
use Illuminate\Http\Request;

class AlamatController extends Controller
{
    public function saran(Request $request, GeocodeService $geo)
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:200'],
        ]);

        return response()->json([
            'hasil' => $geo->saran($data['q']),
        ]);
    }
}
