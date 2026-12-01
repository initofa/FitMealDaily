<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Nomor WhatsApp wajib berawalan 62 (format 62xxxxxxxxxx) agar tautan wa.me langsung bisa dipakai. */
class NomorWa62 implements ValidationRule
{
    /** Buang spasi, tanda + dan strip. Awalan TIDAK diubah, supaya "08..." tetap ditolak. */
    public static function bersihkan(?string $v): ?string
    {
        return $v === null ? null : preg_replace('/\D/', '', $v);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! preg_match('/^62[1-9][0-9]{7,12}$/', (string) $value)) {
            $fail('Nomor WhatsApp harus diawali 62 (bukan 0 atau +), hanya angka, tanpa angka 0 setelah 62. Contoh: 6281234567890.');
        }
    }
}
