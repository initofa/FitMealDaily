<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Pengeluaran extends Model
{
    protected $table = 'pengeluarans';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'nominal' => 'float'];
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriPengeluaran::class, 'kategori_pengeluaran_id');
    }

    public function getBuktiUrlAttribute(): ?string
    {
        return $this->bukti ? Storage::disk('public')->url($this->bukti) : null;
    }
}
