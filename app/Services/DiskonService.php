<?php

namespace App\Services;

use App\Models\Diskon;

class DiskonService
{
    /**
     * Menentukan diskon untuk sebuah subtotal. Maksimal SATU diskon per pesanan (tidak ditumpuk).
     * - Jika $kode diisi: hanya kode itu yang dipakai (harus valid).
     * - Jika kosong: dipilih diskon otomatis dengan potongan terbesar.
     *
     * @return array{0: ?Diskon, 1: float, 2: ?string}  [diskon, potongan, pesanError]
     */
    public function tentukan(float $subtotal, ?string $kode = null, ?int $userId = null): array
    {
        $kode = $kode ? strtoupper(trim($kode)) : null;

        if ($kode) {
            $d = Diskon::berlaku()->where('is_otomatis', false)->where('kode_promo', $kode)->first();

            if (! $d) {
                return [null, 0, 'Kode promo tidak valid atau sudah tidak berlaku.'];
            }
            if (! $d->bisaDipakai($userId)) {
                return [null, 0, 'Kode promo ini sudah mencapai batas pemakaian.'];
            }
            if ($subtotal < $d->minimal_transaksi) {
                return [null, 0, 'Minimal transaksi untuk promo ini adalah Rp' . number_format($d->minimal_transaksi, 0, ',', '.') . '.'];
            }

            return [$d, $d->hitung($subtotal), null];
        }

        $terbaik = null;
        $maks = 0;
        foreach (Diskon::berlaku()->where('is_otomatis', true)->get() as $d) {
            if (! $d->bisaDipakai($userId)) {
                continue;
            }
            $p = $d->hitung($subtotal);
            if ($p > $maks) {
                $maks = $p;
                $terbaik = $d;
            }
        }

        return [$terbaik, $maks, null];
    }
}
