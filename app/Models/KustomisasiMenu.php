<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KustomisasiMenu extends Model
{
    protected $table = 'kustomisasi_menu';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['tambahan_harga' => 'float', 'tambahan_kalori' => 'integer'];
    }
}
