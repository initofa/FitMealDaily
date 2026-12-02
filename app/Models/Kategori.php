<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';
    /** Hanya kolom ini yang boleh diisi massal (Modul 3: mass assignment protection). */
    protected $fillable = ['nama', 'deskripsi'];

    public function pakets()
    {
        return $this->hasMany(PaketDiet::class, 'kategori_id');
    }

    /** Pencarian sederhana pada kolom teks (Modul 2: query scope). */
    public function scopeCari($query, ?string $kata)
    {
        $kata = trim((string) $kata);

        return $kata === '' ? $query : $query->where(function ($q) use ($kata) {
            foreach (['nama', 'deskripsi'] as $kolom) {
                $q->orWhere($kolom, 'like', "%{$kata}%");
            }
        });
    }
}
