<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsIfMissing;
use Illuminate\Database\Seeder;

/** Pilihan pengganti yang bisa dipilih pelanggan (tambahan harga & kalori per porsi). */
class OpsiKustomisasiSeeder extends Seeder
{
    use SeedsIfMissing;

    public function run(): void
    {
        // [kelompok, nama, tambahan_harga, tambahan_kalori (kkal/porsi vs menu standar), aktif]
        // Nilai kalori = CONTOH awal; sesuaikan dengan ahli gizi lewat Admin > Opsi Kustomisasi.
        $opsi = [
            ['Karbohidrat', 'Nasi putih', 0, 0, true],
            ['Karbohidrat', 'Nasi merah', 0, -10, true],
            ['Karbohidrat', 'Quinoa', 8000, 20, true],
            ['Karbohidrat', 'Ubi rebus', 0, -15, true],
            ['Karbohidrat', 'Kentang panggang', 3000, 10, true],
            ['Karbohidrat', 'Roti gandum', 2000, 25, true],
            ['Karbohidrat', 'Pasta gandum', 4000, 40, true],
            ['Karbohidrat', 'Tanpa karbohidrat', 0, -180, true],

            ['Protein', 'Dada ayam', 0, 0, true],
            ['Protein', 'Ikan dori', 5000, -30, true],
            ['Protein', 'Telur', 0, 10, true],
            ['Protein', 'Tempe & tahu', 0, 20, true],
            ['Protein', 'Tuna', 8000, 10, true],
            ['Protein', 'Udang', 12000, -20, true],
            ['Protein', 'Daging sapi slice', 15000, 60, true],
            ['Protein', 'Salmon', 20000, 90, true],
            ['Protein', 'Ikan kakap', 10000, -10, false], // contoh opsi nonaktif (stok tidak tersedia)

            ['Sayuran', 'Brokoli', 0, 0, true],
            ['Sayuran', 'Buncis & wortel', 0, 5, true],
            ['Sayuran', 'Bayam', 0, -5, true],
            ['Sayuran', 'Salad segar', 0, -10, true],
            ['Sayuran', 'Jamur', 3000, 5, true],
            ['Sayuran', 'Asparagus', 6000, 5, true],

            ['Lainnya', 'Tanpa sambal', 0, -10, true],
            ['Lainnya', 'Extra buah', 6000, 60, true],
            ['Lainnya', 'Extra telur rebus', 4000, 75, true],
            ['Lainnya', 'Dressing dipisah', 0, 0, true],
            ['Lainnya', 'Tanpa minyak tambahan', 0, -45, true],
            ['Lainnya', 'Extra alpukat', 7000, 120, true],
        ];

        foreach ($opsi as [$kelompok, $nama, $harga, $kalori, $aktif]) {
            $this->firstOrInsert('opsi_kustomisasi', ['kelompok' => $kelompok, 'nama' => $nama], [
                'tambahan_harga'  => $harga,
                'tambahan_kalori' => $kalori,
                'aktif'           => $aktif,
            ]);

            // Baris lama (dibuat sebelum kolom kalori ada) ikut diisi, tanpa menimpa nilai yang sudah diubah admin.
            if ($kalori !== 0) {
                \Illuminate\Support\Facades\DB::table('opsi_kustomisasi')
                    ->where(['kelompok' => $kelompok, 'nama' => $nama, 'tambahan_kalori' => 0])
                    ->update(['tambahan_kalori' => $kalori]);
            }
        }
    }
}
