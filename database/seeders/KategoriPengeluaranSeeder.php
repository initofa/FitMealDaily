<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsIfMissing;
use Illuminate\Database\Seeder;

class KategoriPengeluaranSeeder extends Seeder
{
    use SeedsIfMissing;

    public function run(): void
    {
        foreach (['Bahan baku', 'Kemasan', 'Operasional dapur', 'Kurir Eksternal & Transportasi', 'Tenaga kerja', 'Lainnya'] as $nama) {
            $this->firstOrInsert('kategori_pengeluaran', ['nama' => $nama]);
        }
    }
}
