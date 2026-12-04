<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $guarded = [];

    /**
     * Alur pesanan (induk), mirip pesanan marketplace:
     * Menunggu Pembayaran -> Menunggu Konfirmasi (sudah bayar) -> Diproses (dikonfirmasi Admin) -> Selesai.
     * Status masak dan antar per hari ada di JadwalHarian.
     */
    public const STATUS = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'diproses'            => 'Diproses',
        'selesai'             => 'Selesai',
        'dibatalkan'          => 'Dibatalkan',
    ];

    public const BAYAR = [
        'belum_bayar' => 'Belum Bayar',
        'lunas'       => 'Lunas',
        'kadaluarsa'  => 'Kedaluwarsa',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai'     => 'date',
            'dikonfirmasi_pada' => 'datetime',
            'selesai_pada'      => 'datetime',
            'subtotal'          => 'float',
            'biaya_ongkir'      => 'float',
            'jarak_km'          => 'float',
            'lat_tujuan'        => 'float',
            'lng_tujuan'        => 'float',
            'nominal_diskon'    => 'float',
            'total_harga'       => 'float',
            'total_dibayar'     => 'float',
        ];
    }

    public function user()        { return $this->belongsTo(User::class); }
    public function paket()       { return $this->belongsTo(PaketDiet::class, 'paket_diet_id'); }
    public function diskon()      { return $this->belongsTo(Diskon::class, 'diskon_id'); }
    /** Paket selalu di urutan pertama, sehingga details->first() = item utama (paket bila ada). */
    public function details()     { return $this->hasMany(DetailPesanan::class, 'pesanan_id')->orderByRaw("case when jenis_item = 'paket' then 0 else 1 end")->orderBy('id'); }
    public function pembayarans() { return $this->hasMany(Pembayaran::class, 'pesanan_id'); }
    public function jadwal()      { return $this->hasMany(JadwalHarian::class, 'pesanan_id')->orderBy('tanggal'); }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status_pesanan] ?? $this->status_pesanan;
    }

    public function getBayarLabelAttribute(): string
    {
        return self::BAYAR[$this->status_pembayaran] ?? $this->status_pembayaran;
    }

    /** Tautan titik antar di peta (untuk Admin). Null bila pesanan lama tanpa koordinat. */
    public function linkPeta(): ?string
    {
        return ($this->lat_tujuan && $this->lng_tujuan)
            ? "https://www.google.com/maps?q={$this->lat_tujuan},{$this->lng_tujuan}"
            : null;
    }

    /** Nominal yang harus dibayar di Midtrans = total akhir (lunas 100%). */
    public function nominalBayar(): float
    {
        return $this->total_harga;
    }

    public function sudahLunas(): bool
    {
        return $this->status_pembayaran === 'lunas';
    }

    /** Jadwal paling relevan untuk ditampilkan: hari ini, kalau tidak ada yang terdekat yang belum selesai. */
    public function jadwalSekarang(): ?JadwalHarian
    {
        $semua = $this->relationLoaded('jadwal') ? $this->jadwal : $this->jadwal()->get();

        return $semua->first(fn ($j) => $j->tanggal->isToday())
            ?? $semua->first(fn ($j) => ! in_array($j->status, ['diterima', 'dibatalkan'], true));
    }

    /** Pesanan menjadi Selesai bila semua hari sudah Diterima atau Dibatalkan. */
    public function selesaikanBilaSemuaHari(): void
    {
        if ($this->status_pesanan !== 'diproses') {
            return;
        }
        $masihJalan = $this->jadwal()->whereNotIn('status', ['diterima', 'dibatalkan'])->exists();
        if (! $masihJalan) {
            $this->update(['status_pesanan' => 'selesai', 'selesai_pada' => now()]);
        }
    }

    public static function kodeBaru(): string
    {
        $prefix = 'FM-' . now()->format('Ymd') . '-';
        $n = static::where('kode_pesanan', 'like', $prefix . '%')->count() + 1;

        do {
            $kode = $prefix . str_pad((string) $n++, 3, '0', STR_PAD_LEFT);
        } while (static::where('kode_pesanan', $kode)->exists());

        return $kode;
    }

    public function labelPaket(): string
    {
        $utama = $this->details->first();
        $lain = max(0, $this->details->count() - 1);

        if (! $utama) {
            return "Paket Katering {$this->durasi_hari} Hari";
        }

        $label = $utama->is_paket ? "{$utama->nama_item} {$this->durasi_hari} Hari" : $utama->nama_item;

        return $lain > 0 ? "{$label} + {$lain} item lain" : $label;
    }

    /**
     * Item yang harus disiapkan pada hari ke-N: paket setiap hari, makanan/minuman satuan hanya di hari ke-1
     * (dikirim sekali, selaras dengan penagihan satuan).
     */
    public function itemHari(int $hariKe): \Illuminate\Support\Collection
    {
        $items = $this->relationLoaded('details') ? $this->details : $this->details()->with('kustomisasi')->get();

        return $items->filter(fn ($d) => $d->is_paket || $hariKe === 1)->values();
    }

    /** Item hari ke-N selain item utama (yang sudah tampil di kartu dapur). */
    public function itemTambahanHari(int $hariKe): \Illuminate\Support\Collection
    {
        $utamaId = $this->details->first()?->id;

        return $this->itemHari($hariKe)->reject(fn ($d) => $d->id === $utamaId)->values();
    }

    /** Kembalikan 1 kuota promo saat pesanan dibatalkan/kedaluwarsa (kuota diambil saat checkout). */
    public function kembalikanKuotaDiskon(): void
    {
        if ($this->diskon_id) {
            \App\Models\Diskon::whereKey($this->diskon_id)->where('jumlah_terpakai', '>', 0)->decrement('jumlah_terpakai');
        }
    }

    /** WhatsApp ke pelanggan setelah Admin mengonfirmasi pesanan (belum mulai dimasak). */
    public function waKonfirmasiLink(): string
    {
        $nama = config('fitmeal.nama');
        $teks = "{$nama}\n\nHalo Kak {$this->user->name},\n\n"
            . "Pesanan Anda sudah kami konfirmasi dan akan mulai dimasak pada " . Fmt::tgl($this->tanggal_mulai, 'l, d F Y') . ".\n\n"
            . "Detail pesanan:\n- Kode pesanan: {$this->kode_pesanan}\n- Paket: {$this->labelPaket()}\n- Alamat tujuan: {$this->alamat_pengiriman}\n\n"
            . "Terima kasih telah memilih {$nama}.";

        return 'https://wa.me/' . Fmt::normalisasiWa($this->user->no_wa) . '?text=' . rawurlencode($teks);
    }
}
