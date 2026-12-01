<?php

namespace App\Support;

use Carbon\Carbon;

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
}
