<?php

namespace Database\Factories;

use App\Models\KategoriPengeluaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<KategoriPengeluaran> */
class KategoriPengeluaranFactory extends Factory
{
    protected $model = KategoriPengeluaran::class;

    public function definition(): array
    {
        return ['nama' => fake()->unique()->words(2, true)];
    }
}
