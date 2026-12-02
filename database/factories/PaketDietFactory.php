<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\PaketDiet;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PaketDiet> */
class PaketDietFactory extends Factory
{
    protected $model = PaketDiet::class;

    public function definition(): array
    {
        return [
            'kategori_id'    => Kategori::factory(),
            'nama'           => fake()->unique()->words(2, true),
            'deskripsi'      => fake()->sentence(),
            'harga_per_hari' => fake()->numberBetween(45, 90) * 1000,
            'kalori'         => fake()->numberBetween(1200, 2400),
            'durasi_default' => 7,
            'aktif'          => true,
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(fn () => ['aktif' => false]);
    }
}
