<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data inti: aman untuk produksi dan aman dijalankan berulang (tidak menimpa data yang sudah ada).
        $this->call([
            RolePermissionSeeder::class,     // role & permission (harus pertama)
            UserSeeder::class,               // admin & staf dapur
            KategoriSeeder::class,
            MenuSeeder::class,
            PaketDietSeeder::class,
            OpsiKustomisasiSeeder::class,
            DiskonSeeder::class,
            KategoriPengeluaranSeeder::class,
        ]);

        // Data contoh (pelanggan, pesanan, pembayaran, jadwal, pengeluaran): hanya untuk lokal/staging.
        if (! app()->isProduction()) {
            $this->call([
                PelangganSeeder::class,
                PesananSeeder::class,
                PengeluaranSeeder::class,
            ]);
        }
    }
}
