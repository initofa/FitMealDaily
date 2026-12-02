<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Data contoh pengeluaran operasional selama 60 hari terakhir. Dilewati jika tabel sudah berisi data. */
class PengeluaranSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('pengeluarans')->exists()) {
            return;
        }

        mt_srand(20261130);

        $kategori = DB::table('kategori_pengeluaran')->pluck('id', 'nama')->all();
        $baris = [];

        $tambah = function (string $kat, string $nama, int $nominal, int $hariLalu, ?string $deskripsi = null) use (&$baris, $kategori) {
            if (! isset($kategori[$kat])) {
                return;
            }
            $tanggal = today()->subDays($hariLalu);
            $baris[] = [
                'kategori_pengeluaran_id' => $kategori[$kat],
                'nama_biaya'              => $nama,
                'nominal'                 => $nominal,
                'tanggal'                 => $tanggal->toDateString(),
                'deskripsi'               => $deskripsi,
                'bukti'                   => null,
                'created_at'              => $tanggal->copy()->setTime(mt_rand(8, 17), mt_rand(0, 59)),
                'updated_at'              => $tanggal->copy()->setTime(mt_rand(8, 17), mt_rand(0, 59)),
            ];
        };

        // [nama, minimum, maksimum]
        $bahanBaku = [
            ['Belanja ayam & daging', 800000, 2500000],
            ['Belanja sayur & buah', 300000, 900000],
            ['Belanja ikan & seafood', 500000, 1800000],
            ['Belanja beras merah, oat & quinoa', 250000, 700000],
            ['Belanja telur & susu', 200000, 600000],
            ['Belanja bumbu & minyak zaitun', 150000, 450000],
        ];
        $kemasan = [
            ['Meal box & tutup', 300000, 800000],
            ['Stiker label & kantong plastik', 100000, 300000],
            ['Wadah saus & dressing kecil', 80000, 200000],
        ];
        $lainnya = [
            ['Biaya admin Midtrans', 50000, 300000],
            ['Iklan media sosial', 100000, 500000],
            ['Pembelian alat dapur kecil', 50000, 300000],
        ];

        for ($hariLalu = 59; $hariLalu >= 0; $hariLalu--) {
            // belanja bahan baku setiap hari
            [$nama, $min, $maks] = $bahanBaku[mt_rand(0, count($bahanBaku) - 1)];
            $tambah('Bahan baku', $nama, $this->bulat($min, $maks), $hariLalu);

            // kurir hampir setiap hari
            if (mt_rand(1, 100) <= 70) {
                $tambah('Kurir Eksternal & Transportasi', 'Ongkos kurir pengantaran', $this->bulat(150000, 500000), $hariLalu, 'Pengantaran pesanan harian.');
            }
            if ($hariLalu % 4 === 0) {
                $tambah('Kurir Eksternal & Transportasi', 'Bensin motor pengantaran', $this->bulat(100000, 250000), $hariLalu);
            }

            // kemasan tiap 3 hari
            if ($hariLalu % 3 === 0) {
                [$nama, $min, $maks] = $kemasan[mt_rand(0, count($kemasan) - 1)];
                $tambah('Kemasan', $nama, $this->bulat($min, $maks), $hariLalu);
            }

            // mingguan
            if ($hariLalu % 7 === 0) {
                $tambah('Operasional dapur', 'Gas LPG 12 kg', 220000, $hariLalu);
                $tambah('Operasional dapur', 'Deterjen & sabun pencuci', $this->bulat(50000, 150000), $hariLalu);
                $tambah('Tenaga kerja', 'Upah tambahan packing', $this->bulat(100000, 250000), $hariLalu);
            }

            // bulanan
            if ($hariLalu === 55 || $hariLalu === 25) {
                $tambah('Operasional dapur', 'Listrik dapur', $this->bulat(600000, 1200000), $hariLalu, 'Tagihan listrik bulanan.');
                $tambah('Tenaga kerja', 'Gaji staf dapur', 3500000, $hariLalu, 'Gaji bulanan staf dapur.');
                $tambah('Operasional dapur', 'Perawatan kulkas & freezer', $this->bulat(150000, 400000), $hariLalu);
            }

            // lain-lain, acak
            if (mt_rand(1, 100) <= 17) {
                [$nama, $min, $maks] = $lainnya[mt_rand(0, count($lainnya) - 1)];
                $tambah('Lainnya', $nama, $this->bulat($min, $maks), $hariLalu);
            }
        }

        foreach (array_chunk($baris, 100) as $potong) {
            DB::table('pengeluarans')->insert($potong);
        }
    }

    /** Angka acak dibulatkan ke ribuan. */
    private function bulat(int $min, int $maks): int
    {
        return (int) (round(mt_rand($min, $maks) / 1000) * 1000);
    }
}
