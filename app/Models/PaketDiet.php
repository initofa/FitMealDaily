<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PaketDiet extends Model
{
    use HasFactory;

    protected $table = 'paket_diets';
    /** Hanya kolom ini yang boleh diisi massal (Modul 3: mass assignment protection). */
    protected $fillable = ['kategori_id', 'nama', 'deskripsi', 'harga_per_hari', 'kalori', 'durasi_default', 'gambar', 'aktif'];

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

    /** Hanya data yang aktif ditampilkan ke pelanggan. */
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }
}
