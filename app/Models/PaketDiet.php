<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PaketDiet extends Model
{
    protected $table = 'paket_diets';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['harga_per_hari' => 'float', 'aktif' => 'boolean'];
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'detail_paket', 'paket_diet_id', 'menu_id');
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? Storage::disk('public')->url($this->gambar) : null;
    }
}
