<?php

namespace Database\Factories;

use App\Models\OpsiKustomisasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OpsiKustomisasi> */
class OpsiKustomisasiFactory extends Factory
{
    protected $model = OpsiKustomisasi::class;

    public function definition(): array
    {
        return [
            'kelompok'       => fake()->randomElement(['Karbohidrat', 'Protein', 'Sayuran', 'Lainnya']),
            'nama'           => fake()->unique()->words(2, true),
            'tambahan_harga' => fake()->randomElement([0, 2000, 5000, 8000]),
            'tambahan_kalori' => fake()->randomElement([-40, 0, 0, 25, 60]),
            'aktif'          => true,
        ];
    }
}
