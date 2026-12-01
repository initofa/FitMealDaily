<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['harga_satuan' => 'float', 'subtotal' => 'float'];
    }

    public function pesanan()     { return $this->belongsTo(Pesanan::class, 'pesanan_id'); }
    public function kustomisasi() { return $this->hasMany(KustomisasiMenu::class, 'detail_pesanan_id'); }
}
