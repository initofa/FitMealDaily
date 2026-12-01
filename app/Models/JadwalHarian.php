<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

/**
 * Satu baris = satu tanggal makan dalam sebuah pesanan.
 * Dapur memasak per baris ini, Admin mengabari pelanggan per baris ini.
 */
class JadwalHarian extends Model
{
    protected $table = 'jadwal_harian';
    protected $guarded = [];

    /** Urutan status satu hari makan. */
    public const STATUS = [
        'menunggu'     => 'Menunggu Dimasak',
        'dimasak'      => 'Sedang Dimasak',
        'siap_diantar' => 'Siap Diantar',
        'diantar'      => 'Sedang Diantar',
        'diterima'     => 'Diterima',
        'dibatalkan'   => 'Dibatalkan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal'          => 'date',
            'mulai_masak_pada' => 'datetime',
            'siap_pada'        => 'datetime',
            'diantar_pada'     => 'datetime',
            'diterima_pada'    => 'datetime',
        ];
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    /** Hari ini = tanggal makan sama dengan hari ini. */
    public function getHariIniAttribute(): bool
    {
        return $this->tanggal->isToday();
    }

    /** Teks WhatsApp: pesanan hari ini sudah selesai dimasak dan siap diantar. */
    public function waPesan(): string
    {
        $p    = $this->pesanan;
        $nama = config('fitmeal.nama');

        return "{$nama}\n\n"
            . "Halo Kak {$p->user->name},\n\n"
            . "Kabar baik! Pesanan katering Anda untuk " . Fmt::tgl($this->tanggal, 'l, d F Y')
            . " (hari ke-{$this->hari_ke} dari {$p->durasi_hari}) sudah selesai dimasak dan siap diantar ke alamat Anda.\n\n"
            . "Detail pesanan:\n"
            . "- Kode pesanan: {$p->kode_pesanan}\n"
            . "- Paket: {$p->labelPaket()}\n"
            . "- Alamat tujuan: {$p->alamat_pengiriman}\n\n"
            . "Mohon pastikan nomor Anda aktif. Terima kasih telah memilih {$nama}.";
    }

    public function waLink(): string
    {
        return 'https://wa.me/' . Fmt::normalisasiWa($this->pesanan->user->no_wa) . '?text=' . rawurlencode($this->waPesan());
    }

    /** Pesan dari Dapur ke Admin (opsional) setelah hari ini selesai dimasak. */
    public function waAdminLink(): string
    {
        $teks = config('fitmeal.nama') . "\n\nPesanan {$this->pesanan->kode_pesanan} untuk " . Fmt::tgl($this->tanggal, 'd M Y')
            . " sudah selesai dimasak dan SIAP DIANTAR. Mohon dikabari ke pelanggan.";

        return 'https://wa.me/' . Fmt::normalisasiWa(config('fitmeal.wa')) . '?text=' . rawurlencode($teks);
    }
}
