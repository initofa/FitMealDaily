<?php

namespace App\Policies;

use App\Models\Pesanan;
use App\Models\User;

/**
 * Otorisasi per-objek pesanan (Modul 6: Policy, pencegahan IDOR/BOLA).
 * Permission (Spatie) menjawab "boleh memakai fitur ini?", Policy menjawab "boleh menyentuh DATA ini?".
 */
class PesananPolicy
{
    /** Admin boleh melihat semua; pelanggan hanya pesanannya sendiri. Dapur tidak (data keuangan). */
    public function view(User $user, Pesanan $pesanan): bool
    {
        return $user->isAdmin() || $this->milikSendiri($user, $pesanan);
    }

    /** Membayar (token Snap) atau membatalkan pesanan: hanya pemilik. */
    public function bayar(User $user, Pesanan $pesanan): bool
    {
        return $this->milikSendiri($user, $pesanan);
    }

    public function batalkan(User $user, Pesanan $pesanan): bool
    {
        return $this->milikSendiri($user, $pesanan);
    }

    private function milikSendiri(User $user, Pesanan $pesanan): bool
    {
        return $pesanan->user_id === $user->id;
    }
}
