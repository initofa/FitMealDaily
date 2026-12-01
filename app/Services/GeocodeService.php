<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Mengubah teks alamat menjadi koordinat (Nominatim / OpenStreetMap).
 */
class GeocodeService
{
    /**
     * Tipe lokasi yang terlalu kasar (hanya kota/provinsi).
     * KITA TAMBAHKAN pengecualian agar kampus/sekolah tetap muncul.
     */
    private const TERLALU_KASAR = [
        'country', 'state', 'region', 'state_district', 'province',
        'county', 'regency', 'city', 'municipality', 'town', 'administrative'
    ];

    /** @return array{lat: float, lng: float, nama: string}|null */
    public function cari(string $alamat, int $maksPercobaan = 4): ?array
    {
        $alamat = trim(preg_replace('/\s+/', ' ', $alamat));
        if (mb_strlen($alamat) < 8) {
            return null;
        }

        $key = 'geo:' . md5(mb_strtolower($alamat));
        if ($hit = Cache::get($key)) {
            return $hit;
        }

        $first = true;
        foreach (array_slice($this->kandidat($alamat), 0, $maksPercobaan) as $q) {
            if (! $first) {
                usleep(1100000); // batas Nominatim: maks 1 request per detik
            }
            $first = false;

            $r = $this->panggil($q);
            if ($r) {
                Cache::put($key, $r, now()->addDays(30));
                return $r;
            }
        }

        return null;
    }

    /**
     * Saran lokasi untuk pencarian alamat (dipicu tombol Cari).
     * @return list<array{nama: string, lat: string, lng: string, sig: string}>
     */
    public function saran(string $q, int $limit = 5): array
    {
        $q = trim(preg_replace('/\s+/', ' ', $q));
        if (mb_strlen($q) < 4) {
            return [];
        }

        $key = 'geosaran:' . md5(mb_strtolower($q));
        if (($hit = Cache::get($key)) !== null) {
            return $hit;
        }

        $lat = (float) config('fitmeal.dapur_lat', -7.2575);
        $lng = (float) config('fitmeal.dapur_lng', 112.7521);
        $out = [];

        try {
            // PERBAIKAN: Hapus 'viewbox' dan 'bounded' agar pencarian nasional (seperti Unijoyo Madura) tetap muncul
            $res = Http::withHeaders([
                'User-Agent' => config('app.name', 'FitMealDaily') . ' (' . config('app.url', 'http://localhost') . ')'
            ])
            ->timeout(8)->acceptJson()
            ->get('https://nominatim.openstreetmap.org/search', [
                'q'              => $q,
                'format'         => 'jsonv2',
                'limit'          => $limit + 5,
                'countrycodes'   => 'id',
                'accept-language'=> 'id,en'
            ]);

            foreach ($res->ok() ? $res->json() : [] as $row) {
                if (! isset($row['lat'], $row['lon'])) {
                    continue;
                }

                // Cek tipe kasar, TAPI izinkan jika itu kampus/sekolah (amenity)
                $tipe = $row['addresstype'] ?? '';
                $kategori = $row['class'] ?? '';

                if (in_array($tipe, self::TERLALU_KASAR, true) && $kategori !== 'amenity') {
                    continue;
                }

                $la = sprintf('%.6f', (float) $row['lat']);
                $lo = sprintf('%.6f', (float) $row['lon']);

                $out[] = [
                    'nama' => (string) ($row['display_name'] ?? ''),
                    'lat'  => $la,
                    'lng'  => $lo,
                    'sig'  => self::tandatangan($la, $lo)
                ];

                if (count($out) >= $limit) {
                    break;
                }
            }
        } catch (\Throwable $e) {
            Log::info('Saran alamat gagal: ' . $e->getMessage());
        }

        if ($out) {
            Cache::put($key, $out, now()->addDays(7));
        }

        return $out;
    }

    public static function tandatangan(string|float $lat, string|float $lng): string
    {
        return hash_hmac('sha256', sprintf('%.6f|%.6f', (float) $lat, (float) $lng), (string) config('app.key'));
    }

    public static function sahTandatangan(string|float $lat, string|float $lng, string $sig): bool
    {
        return hash_equals(self::tandatangan($lat, $lng), $sig);
    }

    public static function jarakMeter(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $a = sin(deg2rad($lat2 - $lat1) / 2) ** 2
           + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin(deg2rad($lng2 - $lng1) / 2) ** 2;

        return 2 * 6371000 * asin(min(1, sqrt($a)));
    }

    private function kandidat(string $alamat): array
    {
        $bersih = preg_replace('/\b(rt|rw)\.?\s*\d+(\s*\/\s*\d+)?/i', '', $alamat);
        $bersih = preg_replace('/\b(no|nomor|blok|blk)\.?\s*[\w\-\/]+/i', '', $bersih);
        $bersih = trim(preg_replace('/\s*,\s*,+/', ',', preg_replace('/\s+/', ' ', $bersih)), " ,");

        $list  = [$alamat, $bersih];
        $parts = array_values(array_filter(array_map('trim', explode(',', $bersih))));
        for ($i = 1; $i < count($parts) && count($list) < 4; $i++) {
            $list[] = implode(', ', array_slice($parts, $i));
        }

        return array_values(array_unique(array_filter($list)));
    }

    private function panggil(string $q): ?array
    {
        try {
            // PERBAIKAN: viewbox dihapus agar pencarian teks bebas tanpa batas wilayah
            $res = Http::withHeaders([
                'User-Agent' => config('app.name', 'FitMealDaily') . ' (' . config('app.url', 'http://localhost') . ')'
            ])
            ->timeout(8)->acceptJson()
            ->get('https://nominatim.openstreetmap.org/search', [
                'q'              => $q,
                'format'         => 'jsonv2',
                'limit'          => 1,
                'countrycodes'   => 'id',
                'accept-language'=> 'id,en'
            ]);

            $row = $res->ok() ? ($res->json()[0] ?? null) : null;
            if (! $row || ! isset($row['lat'], $row['lon'])) {
                return null;
            }

            $tipe = $row['addresstype'] ?? '';
            $kategori = $row['class'] ?? '';

            if (in_array($tipe, self::TERLALU_KASAR, true) && $kategori !== 'amenity') {
                return null;
            }

            return [
                'lat'  => (float) $row['lat'],
                'lng'  => (float) $row['lon'],
                'nama' => (string) ($row['display_name'] ?? '')
            ];
        } catch (\Throwable $e) {
            Log::info('Geocoding gagal: ' . $e->getMessage());
            return null;
        }
    }
}
