<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsIfMissing;
use Illuminate\Database\Seeder;

/** Pilihan pengganti yang bisa dipilih pelanggan (tambahan harga per hari). */
class OpsiKustomisasiSeeder extends Seeder
{
    use SeedsIfMissing;

    public function run(): void
    {
        // [kelompok, nama, tambahan_harga, aktif]
        $opsi = [
            ['Karbohidrat', 'Nasi putih', 0, true],
            ['Karbohidrat', 'Nasi merah', 0, true],
            ['Karbohidrat', 'Quinoa', 8000, true],
            ['Karbohidrat', 'Ubi rebus', 0, true],
            ['Karbohidrat', 'Kentang panggang', 3000, true],
            ['Karbohidrat', 'Roti gandum', 2000, true],
            ['Karbohidrat', 'Pasta gandum', 4000, true],
            ['Karbohidrat', 'Tanpa karbohidrat', 0, true],

            ['Protein', 'Dada ayam', 0, true],
            ['Protein', 'Ikan dori', 5000, true],
            ['Protein', 'Telur', 0, true],
            ['Protein', 'Tempe & tahu', 0, true],
            ['Protein', 'Tuna', 8000, true],
            ['Protein', 'Udang', 12000, true],
            ['Protein', 'Daging sapi slice', 15000, true],
            ['Protein', 'Salmon', 20000, true],
            ['Protein', 'Ikan kakap', 10000, false], // contoh opsi nonaktif (stok tidak tersedia)

            ['Sayuran', 'Brokoli', 0, true],
            ['Sayuran', 'Buncis & wortel', 0, true],
            ['Sayuran', 'Bayam', 0, true],
            ['Sayuran', 'Salad segar', 0, true],
            ['Sayuran', 'Jamur', 3000, true],
            ['Sayuran', 'Asparagus', 6000, true],

            ['Lainnya', 'Tanpa sambal', 0, true],
            ['Lainnya', 'Extra buah', 6000, true],
            ['Lainnya', 'Extra telur rebus', 4000, true],
            ['Lainnya', 'Dressing dipisah', 0, true],
            ['Lainnya', 'Tanpa minyak tambahan', 0, true],
            ['Lainnya', 'Extra alpukat', 7000, true],
        ];

        foreach ($opsi as [$kelompok, $nama, $harga, $aktif]) {
            $this->firstOrInsert('opsi_kustomisasi', ['kelompok' => $kelompok, 'nama' => $nama], [
                'tambahan_harga' => $harga,
                'aktif'          => $aktif,
            ]);
        }
    }
}
