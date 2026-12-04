<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\PaketDiet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

/** Menyajikan foto (data URI base64 di database) sebagai gambar biasa. */
class GambarController extends Controller
{
    public function tampil(string $tipe, int $id): Response|RedirectResponse
    {
        $model = $tipe === 'paket' ? PaketDiet::class : Menu::class;
        $record = $model::query()->find($id);
        abort_if(! $record, 404);

        $raw = null;
        foreach (['foto', 'gambar', 'foto_url', 'gambar_url', 'foto_menu', 'thumbnail', 'image'] as $kolom) {
            $nilai = $record->getAttribute($kolom);
            if (is_string($nilai) && trim($nilai) !== '') {
                $raw = trim($nilai);
                break;
            }
        }
        abort_if(! $raw, 404);

        if (Str::startsWith($raw, ['http://', 'https://'])) {
            return redirect()->away($raw);
        }

        // Hanya izinkan format gambar aman (tanpa SVG).
        if (! preg_match('#^data:(image/(?:png|jpe?g|webp|gif));base64,(.+)$#si', $raw, $m)) {
            abort(404);
        }

        $cleanBase64 = preg_replace('/\s+/', '', $m[2]);
        $biner = base64_decode($cleanBase64, true);
        abort_if($biner === false, 404);

        return response($biner, 200, [
            'Content-Type'           => strtolower($m[1]),
            'Cache-Control'          => 'public, max-age=31536000, s-maxage=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}