<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diskon extends Model
{
    protected $table = 'diskons';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'nilai_diskon'      => 'float',
            'maksimal_diskon'   => 'float',
            'minimal_transaksi' => 'float',
            'is_otomatis'       => 'boolean',
            'is_active'         => 'boolean',
            'tanggal_mulai'     => 'date',
            'tanggal_selesai'   => 'date',
        ];
    }

    public function setKodePromoAttribute($v): void
    {
        $this->attributes['kode_promo'] = $v ? strtoupper(trim($v)) : null;
    }

    /** Aktif & dalam periode (belum cek minimal transaksi). */
    public function scopeBerlaku($q)
    {
        $hari = today()->toDateString();

        return $q->where('is_active', true)
                 ->whereDate('tanggal_mulai', '<=', $hari)
                 ->whereDate('tanggal_selesai', '>=', $hari);
    }

    public function berlakuSekarang(): bool
    {
        return $this->is_active
            && today()->betweenIncluded($this->tanggal_mulai, $this->tanggal_selesai);
    }

    /** Potongan (rupiah bulat) untuk subtotal tertentu. 0 jika belum memenuhi minimal transaksi. */
    public function hitung(float $subtotal): float
    {
        if ($subtotal < $this->minimal_transaksi) {
            return 0;
        }

        $potongan = $this->tipe_diskon === 'persen'
            ? $subtotal * $this->nilai_diskon / 100
            : $this->nilai_diskon;

        if ($this->tipe_diskon === 'persen' && $this->maksimal_diskon) {
            $potongan = min($potongan, $this->maksimal_diskon);
        }

        return floor(min($potongan, $subtotal));
    }

    public function labelNilai(): string
    {
        return $this->tipe_diskon === 'persen'
            ? rtrim(rtrim(number_format($this->nilai_diskon, 2, ',', '.'), '0'), ',') . '%'
            : \App\Support\Fmt::rp($this->nilai_diskon);
    }
}
