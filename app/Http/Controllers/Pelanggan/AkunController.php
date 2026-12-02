<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Rules\NomorWa62;
use App\Services\GeocodeService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AkunController extends Controller
{
    /** Pin boleh digeser maksimal sekian meter dari hasil pencarian. */
    private const GESER_MAKS_METER = 1500;

    /** Alamat tertulis boleh berbeda maksimal sekian meter dari pin. */
    private const TEKS_VS_PIN_MAKS_METER = 4000;

    public function edit(Request $request)
    {
        return view('pelanggan.akun', ['user' => $request->user()]);
    }

    public function update(Request $request, GeocodeService $geo)
    {
        $request->merge(['no_wa' => NomorWa62::bersihkan($request->input('no_wa'))]);

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'no_wa'      => ['required', new NomorWa62],
            'alamat'     => ['nullable', 'string', 'max:500'],
            'lat_alamat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng_alamat' => ['nullable', 'numeric', 'between:-180,180'],
            'dasar_lat'  => ['nullable', 'numeric'],
            'dasar_lng'  => ['nullable', 'numeric'],
            'dasar_sig'  => ['nullable', 'string', 'max:128'],
        ]);

        $user   = $request->user();
        $update = [
            'name'   => $data['name'],
            'no_wa'  => $data['no_wa'],
            'alamat' => $data['alamat'] ?? null,
        ];

        $adaPin  = $request->filled('lat_alamat') && $request->filled('lng_alamat');
        $pinLama = $adaPin
            && $user->lat_alamat !== null
            && abs((float) $data['lat_alamat'] - $user->lat_alamat) < 0.000002
            && abs((float) $data['lng_alamat'] - $user->lng_alamat) < 0.000002;

        if ($adaPin && ! $pinLama) {

            // 1. Wajib centang konfirmasi
            if (! $request->boolean('konfirmasi_lokasi')) {
                throw ValidationException::withMessages([
                    'konfirmasi_lokasi' => 'Centang konfirmasi bahwa lokasi di peta sudah sesuai dengan alamat Anda.',
                ]);
            }

            $sig     = $data['dasar_sig'] ?? '';
            $baseLat = $data['dasar_lat'] ?? null;
            $baseLng = $data['dasar_lng'] ?? null;

            // ============================================================
            // Tentukan sumber titik:
            //   - 'nominatim-*'  : dari pencarian server → validasi radius
            //   - 'geo'          : dari tombol "Lokasi saya" → terima
            //   - 'manual'       : dari klik peta → terima
            //   - 'self'/kosong  : fallback → terima
            // ============================================================
            $dariPencarian = is_string($sig)
                && str_starts_with($sig, 'nominatim-')
                && is_numeric($baseLat)
                && is_numeric($baseLng);

            if ($dariPencarian) {
                // Validasi tanda tangan HMAC dari GeocodeService
                if (! GeocodeService::sahTandatangan($baseLat, $baseLng, $sig)) {
                    // Signature tidak valid → anggap user pilih manual
                    // (bisa terjadi kalau GeocodeService pakai secret berbeda)
                    $baseLat = $data['lat_alamat'];
                    $baseLng = $data['lng_alamat'];
                } else {
                    // Cek radius geser maksimal 300 m dari hasil pencarian
                    $geser = GeocodeService::jarakMeter(
                        (float) $baseLat,
                        (float) $baseLng,
                        (float) $data['lat_alamat'],
                        (float) $data['lng_alamat']
                    );
                    if ($geser > self::GESER_MAKS_METER) {
                        throw ValidationException::withMessages([
                            'lat_alamat' => 'Pin hanya boleh digeser maksimal '
                                          . self::GESER_MAKS_METER
                                          . ' meter dari hasil pencarian.',
                        ]);
                    }
                }
            }
            // else: 'geo' / 'manual' / 'self' / kosong → langsung terima

            // Validasi alamat tertulis vs pin (opsional, hanya kalau alamat bisa dikenali OSM)
            if (! empty($update['alamat'])) {
                $teks = $geo->cari($update['alamat'], 2);
                if (
                    $teks
                    && GeocodeService::jarakMeter(
                        $teks['lat'],
                        $teks['lng'],
                        (float) $data['lat_alamat'],
                        (float) $data['lng_alamat']
                    ) > self::TEKS_VS_PIN_MAKS_METER
                ) {
                    throw ValidationException::withMessages([
                        'alamat' => 'Alamat yang Anda tulis tampak berbeda lokasi dengan pin di peta. '
                                  . 'Periksa kembali alamat atau pin Anda.',
                    ]);
                }
            }

            $update += [
                'lat_alamat'            => $data['lat_alamat'],
                'lng_alamat'            => $data['lng_alamat'],
                'alamat_diverifikasi_at' => now(),
            ];
        } elseif (! $adaPin) {
            // Tanpa pin: hapus titik lama
            $update += [
                'lat_alamat'            => null,
                'lng_alamat'            => null,
                'alamat_diverifikasi_at' => null,
            ];
        }

        $baruLengkap = ! $user->no_wa;
        $user->update($update);

        return $baruLengkap
            ? redirect()->route('katalog.index')->with('success', 'Profil dilengkapi. Silakan pilih paket favorit Anda.')
            : back()->with('success', 'Profil diperbarui.');
    }
}