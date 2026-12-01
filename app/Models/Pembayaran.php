<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['nominal' => 'float', 'paid_at' => 'datetime', 'respons' => 'array'];
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function getMetodeLabelAttribute(): string
    {
        return $this->metode ? strtoupper(str_replace('_', ' ', $this->metode)) : '-';
    }
}
