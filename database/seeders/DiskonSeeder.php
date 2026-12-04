<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsIfMissing;
use Illuminate\Database\Seeder;

class DiskonSeeder extends Seeder
{
    use SeedsIfMissing;

    public function run(): void
    {
        $promo = [
            // aktif sekarang: [$nama, $kode, $tipe, $nilai, $maks, $min, $kuota, $terpakai, $batasPerPelanggan, $otomatis, $mulai, $selesai, $aktif]
            ['Diskon Hari Ini 10%',   null,        'persen',  10, 50000,  100000, 100,  12, 1, true,  today(),              today()->addDays(7),  true],
            ['Voucher Hemat 25rb',    'HEMAT25',   'nominal', 25000, null, 150000, 50,   8,  1, false, today(),              today()->addMonth(),  true],
            ['Promo Member Baru',     'NEWFIT',    'persen',  15, 75000,  200000, 200,  34, 1, false, today()->subDays(10), today()->addDays(50), true],
            ['Diskon Akhir Pekan 5%', null,        'persen',  5,  30000,  100000, null, 19, null, true, today()->subDays(30), today()->addDays(30), true],
            ['Voucher Gajian 20%',    'GAJIAN20',  'persen',  20, 100000, 300000, 40,   40, 1, false, today(),              today()->addDays(14), true],
            ['Promo Mingguan Hemat',  'WEEK30',    'nominal', 30000, null, 250000, 75,   15, 2, false, today()->subDays(20), today()->addDays(40), true],
            // sudah berakhir / dinonaktifkan (untuk menguji tampilan admin)
            ['Promo Kemerdekaan',     'MERDEKA17', 'persen',  17, 85000,  170000, 100,  65, 1, false, today()->subMonths(4), today()->subMonths(3), false],
            ['Voucher Uji Coba',      'TESTOFF',   'nominal', 10000, null, 50000,  10,   0,  1, false, today(),              today()->addMonth(),  false],
        ];

        foreach ($promo as [
            $nama,
            $kode,
            $tipe,
            $nilai,
            $maks,
            $min,
            $kuota,
            $terpakai,
            $batasPerPelanggan,
            $otomatis,
            $mulai,
            $selesai,
            $aktif,
        ]) {
            $this->firstOrInsert('diskons', ['nama_promo' => $nama], [
                'kode_promo'          => $kode,
                'tipe_diskon'         => $tipe,
                'nilai_diskon'        => $nilai,
                'maksimal_diskon'     => $maks,
                'minimal_transaksi'   => $min,
                'kuota_pesanan'       => $kuota,
                'jumlah_terpakai'     => $terpakai,
                'batas_per_pelanggan' => $batasPerPelanggan,
                'is_otomatis'         => $otomatis,
                'tanggal_mulai'       => $mulai->toDateString(),
                'tanggal_selesai'     => $selesai->toDateString(),
                'is_active'           => $aktif,
            ]);
        }
    }
}
