<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diskon extends Model
{
    use HasFactory;

    protected $table = 'diskons';

    /** Hanya kolom ini yang boleh diisi massal (Modul 3: mass assignment protection). */
    protected $fillable = [
        'nama_promo',
        'kode_promo',
        'tipe_diskon',
        'nilai_diskon',
        'maksimal_diskon',
        'minimal_transaksi',
        'kuota_pesanan',
        'jumlah_terpakai',
        'batas_per_pelanggan',
        'is_otomatis',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'nilai_diskon'        => 'float',
            'maksimal_diskon'     => 'float',
            'minimal_transaksi'   => 'float',
            'kuota_pesanan'       => 'integer',
            'jumlah_terpakai'     => 'integer',
            'batas_per_pelanggan' => 'integer',
            'is_otomatis'         => 'boolean',
            'is_active'           => 'boolean',
            'tanggal_mulai'       => 'date',
            'tanggal_selesai'     => 'date',
        ];
    }

    public function setKodePromoAttribute($v): void
    {
        $this->attributes['kode_promo'] = $v ? strtoupper(trim($v)) : null;
    }

    public function sisaKuota(): ?int
    {
        if ($this->kuota_pesanan === null) {
            return null;
        }

        return max(0, (int) $this->kuota_pesanan - (int) $this->jumlah_terpakai);
    }

    public function kuotaHabis(): bool
    {
        $sisa = $this->sisaKuota();

        return $sisa !== null && $sisa <= 0;
    }

    public function bisaDipakai(?int $userId = null): bool
    {
        if (! $this->berlakuSekarang() || $this->kuotaHabis()) {
            return false;
        }

        if ($this->batas_per_pelanggan !== null && $this->batas_per_pelanggan > 0 && $userId !== null) {
            $terpakaiUser = Pesanan::query()
                ->where('user_id', $userId)
                ->where('diskon_id', $this->id)
                ->whereNotIn('status_pesanan', ['dibatalkan', 'kadaluarsa'])
                ->count();

            if ($terpakaiUser >= $this->batas_per_pelanggan) {
                return false;
            }
        }

        return true;
    }

    /** Aktif, dalam periode, & kuota belum habis (belum cek minimal transaksi). */
    public function scopeBerlaku($q)
    {
        $hari = today()->toDateString();

        return $q->where('is_active', true)
                 ->whereDate('tanggal_mulai', '<=', $hari)
                 ->whereDate('tanggal_selesai', '>=', $hari)
                 ->where(function ($sub) {
                     $sub->whereNull('kuota_pesanan')
                         ->orWhereColumn('jumlah_terpakai', '<', 'kuota_pesanan');
                 });
    }

    public function berlakuSekarang(): bool
    {
        return $this->is_active
            && ! $this->kuotaHabis()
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

    /** Pencarian sederhana pada kolom teks (Modul 2: query scope). */
    public function scopeCari($query, ?string $kata)
    {
        $kata = trim((string) $kata);

        return $kata === '' ? $query : $query->where(function ($q) use ($kata) {
            foreach (['nama_promo', 'kode_promo'] as $kolom) {
                $q->orWhere($kolom, 'like', "%{$kata}%");
            }
        });
    }
}
