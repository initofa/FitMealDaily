<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpsiKustomisasi extends Model
{
    use HasFactory;

    protected $table = 'opsi_kustomisasi';
    /** Hanya kolom ini yang boleh diisi massal (Modul 3: mass assignment protection). */
    protected $fillable = ['kelompok', 'nama', 'tambahan_harga', 'aktif'];

    protected function casts(): array
    {
        return ['tambahan_harga' => 'float', 'aktif' => 'boolean'];
    }

    /** Pencarian sederhana pada kolom teks (Modul 2: query scope). */
    public function scopeCari($query, ?string $kata)
    {
        $kata = trim((string) $kata);

        return $kata === '' ? $query : $query->where(function ($q) use ($kata) {
            foreach (['nama', 'kelompok'] as $kolom) {
                $q->orWhere($kolom, 'like', "%{$kata}%");
            }
        });
    }

    /** Hanya data yang aktif ditampilkan ke pelanggan. */
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }
}
