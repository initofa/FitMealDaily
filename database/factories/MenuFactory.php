<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Menu> */
class MenuFactory extends Factory
{
    protected $model = Menu::class;

    public function definition(): array
    {
        return [
            'nama'                 => fake()->unique()->words(3, true),
            'deskripsi'            => fake()->sentence(),
            'bahan_takaran'        => "Bahan A - 100 g\nBahan B - 50 g",
            'langkah_pembuatan'    => "Siapkan bahan.\nMasak hingga matang.",
            'estimasi_waktu_masak' => fake()->numberBetween(10, 60),
            'catatan_koki'         => fake()->sentence(),
            'kalori'               => fake()->numberBetween(250, 600),
            'harga'                => 0,
        ];
    }
}
