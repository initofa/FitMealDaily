<?php

namespace App\Policies;

use App\Models\Pembayaran;
use App\Models\User;

class PembayaranPolicy
{
    /** Sinkron status pembayaran hanya untuk pemilik pesanan. */
    public function sinkron(User $user, Pembayaran $pembayaran): bool
    {
        return $pembayaran->pesanan->user_id === $user->id;
    }
}
