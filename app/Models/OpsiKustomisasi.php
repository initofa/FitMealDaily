<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpsiKustomisasi extends Model
{
    use HasFactory;

    protected $table = 'opsi_kustomisasi';
    /** Hanya kolom ini yang boleh diisi massal (Modul 3: mass assignment protection). */
    protected $fillable = ['kelompok', 'nama', 'tambahan_harga', 'tambahan_kalori', 'aktif'];

    protected function casts(): array
    {
        return ['tambahan_harga' => 'float', 'tambahan_kalori' => 'integer', 'aktif' => 'boolean'];
    }

    /** Kelompok yang masuk akal untuk minuman (opsi Karbohidrat/Protein/Sayuran tidak relevan). */
    public const KELOMPOK_MINUMAN = ['Lainnya'];

    /** Daftar kelompok yang boleh dipilih untuk jenis item; null = semua kelompok. */
    public static function kelompokUntuk(string $jenis): ?array
    {
        return $jenis === 'minuman' ? self::KELOMPOK_MINUMAN : null;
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
