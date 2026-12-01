<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Ongkir berbasis jarak rute dari dapur ke titik antar.
 * Jarak rute dari OSRM publik; bila gagal/sibuk dipakai Haversine x 1,25.
 * Dipanggil ulang di server saat checkout, jadi nominal tidak bisa dimanipulasi dari browser.
 */
class OngkirService
{
    public function __construct(private GeocodeService $geo)
    {
    }

    /**
     * Titik antar ditentukan SERVER dari teks alamat (bukan dari pin buatan pelanggan).
     * @return array{lat: float, lng: float, nama: string, jarak_km: float, ongkir: int, sumber: string}|null  null bila alamat tidak ditemukan/terlalu umum
     */
    public function dariAlamat(string $alamat, ?\App\Models\User $user = null): ?array
    {
        // Alamat sama persis dengan alamat profil yang sudah diverifikasi lewat peta: pakai titik tersimpan.
        if ($user && $user->punyaTitikAlamat() && $this->samaAlamat($alamat, (string) $user->alamat)) {
            $g = ['lat' => (float) $user->lat_alamat, 'lng' => (float) $user->lng_alamat, 'nama' => 'Titik tersimpan di profil Anda'];

            return $g + $this->hitung($g['lat'], $g['lng']) + ['dari_profil' => true];
        }

        $g = $this->geo->cari($alamat);

        return $g ? $g + $this->hitung($g['lat'], $g['lng']) : null;
    }

    /** @return array{jarak_km: float, ongkir: int, sumber: string} */
    public function hitung(float $lat, float $lng): array
    {
        $dLat = (float) config('fitmeal.dapur_lat', -7.2575);
        $dLng = (float) config('fitmeal.dapur_lng', 112.7521);

        $km     = null;
        $sumber = 'osrm';

        try {
            $res = Http::timeout(6)->acceptJson()->get(
                "https://router.project-osrm.org/route/v1/driving/{$dLng},{$dLat};{$lng},{$lat}",
                ['overview' => 'false']
            );
            $meter = $res->json('routes.0.distance');
            if ($res->ok() && is_numeric($meter)) {
                $km = $meter / 1000;
            }
        } catch (\Throwable $e) {
            Log::info('OSRM tidak tersedia, pakai Haversine: ' . $e->getMessage());
        }

        if ($km === null) {
            $km     = $this->haversine($dLat, $dLng, $lat, $lng) * 1.25;
            $sumber = 'haversine';
        }

        $km = round($km, 2);

        return ['jarak_km' => $km, 'ongkir' => self::tarif($km), 'sumber' => $sumber];
    }

    private function samaAlamat(string $a, string $b): bool
    {
        $n = fn (string $s) => mb_strtolower(trim(preg_replace('/\s+/', ' ', $s)));

        return $n($a) !== '' && $n($a) === $n($b);
    }

    /** max(0, ceil(jarak - gratis)) x tarif per km. */
    public static function tarif(float $jarakKm): int
    {
        $gratis = (float) config('fitmeal.gratis_km', 5);
        $tarif  = (int) config('fitmeal.tarif_per_km', 2000);

        return max(0, (int) ceil($jarakKm - $gratis)) * $tarif;
    }

    private function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371.0;
        $a = sin(deg2rad($lat2 - $lat1) / 2) ** 2
           + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin(deg2rad($lng2 - $lng1) / 2) ** 2;

        return 2 * $r * asin(min(1, sqrt($a)));
    }
}
