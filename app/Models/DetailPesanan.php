<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'harga_satuan' => 'float',
            'subtotal' => 'float',
            'qty' => 'integer',
            'kalori_satuan' => 'integer',
            'opsi_terpilih' => 'array',
        ];
    }

    public function pesanan()     { return $this->belongsTo(Pesanan::class, 'pesanan_id'); }
    public function paket()       { return $this->belongsTo(PaketDiet::class, 'paket_diet_id'); }
    public function menu()        { return $this->belongsTo(Menu::class, 'menu_id'); }
    public function kustomisasi() { return $this->hasMany(KustomisasiMenu::class, 'detail_pesanan_id'); }

    public function getIsPaketAttribute(): bool
    {
        return ($this->jenis_item ?? 'paket') === 'paket';
    }

    /** Pengali baris: paket = qty x durasi hari; makanan/minuman = qty saja. */
    public function pengali(?int $durasi = null): int
    {
        return $this->qty * ($this->is_paket ? max(1, (int) ($durasi ?? $this->pesanan?->durasi_hari ?? 1)) : 1);
    }

    /** Harga dasar per porsi (harga_satuan sudah termasuk tambahan opsi). */
    public function hargaDasar(): float
    {
        return max(0, $this->harga_satuan - (float) $this->kustomisasi->sum('tambahan_harga'));
    }

    /** "2 porsi × 7 hari" untuk paket, "2 porsi" untuk makanan/minuman. */
    public function labelJumlah(?int $durasi = null): string
    {
        $teks = $this->qty . ' porsi';

        if ($this->is_paket) {
            $teks .= ' × ' . max(1, (int) ($durasi ?? $this->pesanan?->durasi_hari ?? 1)) . ' hari';
        }

        return $teks;
    }
}
