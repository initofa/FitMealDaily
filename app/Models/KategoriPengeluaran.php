<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriPengeluaran extends Model
{
    use HasFactory;

    protected $table = 'kategori_pengeluaran';
    /** Hanya kolom ini yang boleh diisi massal (Modul 3: mass assignment protection). */
    protected $fillable = ['nama'];

    public function pengeluarans()
    {
        return $this->hasMany(Pengeluaran::class, 'kategori_pengeluaran_id');
    }

    /** Pencarian sederhana pada kolom teks (Modul 2: query scope). */
    public function scopeCari($query, ?string $kata)
    {
        $kata = trim((string) $kata);

        return $kata === '' ? $query : $query->where(function ($q) use ($kata) {
            foreach (['nama'] as $kolom) {
                $q->orWhere($kolom, 'like', "%{$kata}%");
            }
        });
    }
}
