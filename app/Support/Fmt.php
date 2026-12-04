<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Fmt
{
    public static function rp($n): string
    {
        return 'Rp' . number_format((float) $n, 0, ',', '.');
    }

    public static function tgl($d, string $format = 'd F Y'): string
    {
        return $d ? Carbon::parse($d)->translatedFormat($format) : '-';
    }

    /** 08xxx / +62xxx / 8xxx  ->  628xxx (format wa.me) */
    public static function normalisasiWa(?string $no): string
    {
        $n = preg_replace('/\D/', '', (string) $no);
        if (str_starts_with($n, '62')) return $n;
        if (str_starts_with($n, '0'))  return '62' . substr($n, 1);
        if (str_starts_with($n, '8'))  return '62' . $n;
        return $n;
    }

    /** Ubah path berkas atau data URI menjadi URL siap tampil di browser. */
    public static function urlBerkas(?string $path): ?string
    {
        $raw = trim((string) $path);
        if ($raw === '') {
            return null;
        }

        if (Str::startsWith($raw, ['data:', 'http://', 'https://', '/'])) {
            return $raw;
        }

        $clean = preg_replace('#^/?(storage|public)/#', '', ltrim($raw, '/'));
        if (! file_exists(public_path('storage/' . $clean)) && file_exists(public_path($clean))) {
            return asset($clean);
        }

        return Storage::disk('public')->url($clean);
    }

    /** Konversi unggahan menjadi data URI (kompres otomatis bila GD tersedia agar ramah database & serverless). */
    public static function simpanUnggahan(UploadedFile $file, int $maxDim = 900, int $quality = 80): string
    {
        $rawPath = $file->getRealPath();
        $bytes = $rawPath ? file_get_contents($rawPath) : false;
        if ($bytes === false) {
            throw new \RuntimeException('Berkas unggahan tidak dapat dibaca.');
        }

        $mime = $file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream';

        if (extension_loaded('gd') && in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            $kompres = self::kompresGambarGd($bytes, $mime, $maxDim, $quality);
            if ($kompres !== null) {
                return $kompres;
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($bytes);
    }

    private static function kompresGambarGd(string $bytes, string $mime, int $maxDim, int $quality): ?string
    {
        $src = @imagecreatefromstring($bytes);
        if (! $src) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        if ($w <= 0 || $h <= 0) {
            imagedestroy($src);
            return null;
        }

        $scale = min(1.0, $maxDim / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        $dst = imagecreatetruecolor($nw, $nh);
        if ($mime === 'image/png' || $mime === 'image/webp') {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $trans = imagecolorallocatealpha($dst, 255, 255, 255, 127);
            imagefilledrectangle($dst, 0, 0, $nw, $nh, $trans);
        }
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($src);

        ob_start();
        $outMime = 'image/jpeg';
        if ($mime === 'image/png') {
            $outMime = 'image/png';
            imagepng($dst, null, 6);
        } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
            $outMime = 'image/webp';
            imagewebp($dst, null, $quality);
        } else {
            imagejpeg($dst, null, $quality);
        }
        $out = ob_get_clean();
        imagedestroy($dst);

        if (! $out) {
            return null;
        }

        return 'data:' . $outMime . ';base64,' . base64_encode($out);
    }
}
