<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpsiKustomisasi extends Model
{
    protected $table = 'opsi_kustomisasi';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['tambahan_harga' => 'float', 'aktif' => 'boolean'];
    }
}
