<?php

namespace App\Policies;

use App\Models\JadwalHarian;
use App\Models\User;

class JadwalHarianPolicy
{
    /** Pelanggan hanya boleh menandai "diterima" untuk jadwal makan pesanannya sendiri. */
    public function terima(User $user, JadwalHarian $jadwal): bool
    {
        return $jadwal->pesanan->user_id === $user->id;
    }
}
