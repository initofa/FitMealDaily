<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class HargaMenuContohSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('menus')->where('jenis', 'makanan')->where('harga', 0)->update(['harga' => 28000]);
        DB::table('menus')->where('jenis', 'minuman')->where('harga', 0)->update(['harga' => 14000]);
    }
}
