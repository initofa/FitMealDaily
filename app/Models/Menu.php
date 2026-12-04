<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    use HasFactory;

    public const JENIS_MAKANAN = 'makanan';
    public const JENIS_MINUMAN = 'minuman';

    protected $table = 'menus';

    /** Hanya kolom ini yang boleh diisi massal (mass assignment protection). */
    protected $fillable = [
        'nama',
        'jenis',
        'deskripsi',
        'bahan_takaran',
        'langkah_pembuatan',
        'estimasi_waktu_masak',
        'catatan_koki',
        'kalori',
        'harga',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'float',
            'kalori' => 'integer',
            'estimasi_waktu_masak' => 'integer',
        ];
    }

    public static function daftarJenis(): array
    {
        return [
            self::JENIS_MAKANAN => 'Makanan',
            self::JENIS_MINUMAN => 'Minuman',
        ];
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    public function getLabelJenisAttribute(): string
    {
        return $this->jenis === self::JENIS_MINUMAN ? 'Minuman' : 'Makanan';
    }

    public function getIsMinumanAttribute(): bool
    {
        return $this->jenis === self::JENIS_MINUMAN;
    }

    /** Filter berdasarkan jenis menu (makanan / minuman). */
    public function scopeJenis($query, ?string $jenis)
    {
        return in_array($jenis, [self::JENIS_MAKANAN, self::JENIS_MINUMAN], true)
            ? $query->where('jenis', $jenis)
            : $query;
    }

    /** Pencarian sederhana pada kolom teks. */
    public function scopeCari($query, ?string $kata)
    {
        $kata = trim((string) $kata);

        return $kata === '' ? $query : $query->where(function ($q) use ($kata) {
            foreach (['nama', 'deskripsi', 'bahan_takaran'] as $kolom) {
                $q->orWhere($kolom, 'like', "%{$kata}%");
            }
        });
    }
}
