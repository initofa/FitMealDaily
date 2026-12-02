<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Pengeluaran extends Model
{
    use HasFactory;

    protected $table = 'pengeluarans';
    /** Hanya kolom ini yang boleh diisi massal (Modul 3: mass assignment protection). */
    protected $fillable = ['kategori_pengeluaran_id', 'nama_biaya', 'nominal', 'tanggal', 'deskripsi', 'bukti'];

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

    /** Pencarian sederhana pada kolom teks (Modul 2: query scope). */
    public function scopeCari($query, ?string $kata)
    {
        $kata = trim((string) $kata);

        return $kata === '' ? $query : $query->where(function ($q) use ($kata) {
            foreach (['nama_biaya', 'deskripsi'] as $kolom) {
                $q->orWhere($kolom, 'like', "%{$kata}%");
            }
        });
    }
}
