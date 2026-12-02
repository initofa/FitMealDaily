<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsIfMissing;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    use SeedsIfMissing;

    public function run(): void
    {
        $data = [
            'Weight Loss'  => 'Rendah kalori untuk program penurunan berat badan.',
            'High Protein' => 'Tinggi protein untuk menjaga dan membangun massa otot.',
            'Vegetarian'   => 'Menu nabati tanpa daging, kaya serat.',
            'Low Carb'     => 'Karbohidrat rendah, cocok untuk pola makan rendah gula.',
            'Balanced'     => 'Gizi seimbang untuk menjaga berat badan ideal.',
        ];

        foreach ($data as $nama => $deskripsi) {
            $this->firstOrInsert('kategoris', ['nama' => $nama], ['deskripsi' => $deskripsi]);
        }
    }
}
