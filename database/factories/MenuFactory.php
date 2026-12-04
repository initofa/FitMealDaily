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
        $jenis = fake()->randomElement([Menu::JENIS_MAKANAN, Menu::JENIS_MINUMAN]);
        $isMinuman = $jenis === Menu::JENIS_MINUMAN;

        return [
            'nama'                 => fake()->unique()->words(3, true),
            'jenis'                => $jenis,
            'deskripsi'            => fake()->sentence(),
            'bahan_takaran'        => $isMinuman
                ? "Bahan A - 100 g\nAir Matang / Perasan - 200 ml"
                : "Bahan A - 150 g\nBahan B - 80 g",
            'langkah_pembuatan'    => $isMinuman
                ? "Cuci bersih bahan.\nProses dan tuang ke botol saji."
                : "Siapkan bahan.\nMasak hingga matang.",
            'estimasi_waktu_masak' => $isMinuman
                ? fake()->numberBetween(5, 15)
                : fake()->numberBetween(15, 45),
            'catatan_koki'         => fake()->sentence(),
            'kalori'               => $isMinuman
                ? fake()->numberBetween(45, 180)
                : fake()->numberBetween(280, 600),
            'harga'                => 0,
        ];
    }

    /** State khusus untuk menu makanan. */
    public function makanan(): static
    {
        return $this->state(fn () => [
            'jenis'                => Menu::JENIS_MAKANAN,
            'bahan_takaran'        => "Dada Ayam Fillet - 150 g\nNasi Merah - 100 g\nBrokoli Kukus - 60 g",
            'langkah_pembuatan'    => "Marinasi bahan utama dengan bumbu rendah garam.\nPanggang hingga matang merata dan tata di wadah saji.",
            'estimasi_waktu_masak' => fake()->numberBetween(15, 45),
            'kalori'               => fake()->numberBetween(320, 580),
        ]);
    }

    /** State khusus untuk menu minuman diet. */
    public function minuman(): static
    {
        return $this->state(fn () => [
            'jenis'                => Menu::JENIS_MINUMAN,
            'bahan_takaran'        => "Sayur / Buah Segar - 120 g\nAir Mineral / Kelapa - 200 ml\nPerasan Lemon - 10 ml",
            'langkah_pembuatan'    => "Cuci bersih semua bahan.\nHaluskan atau peras tanpa tambahan gula, lalu kemas dalam botol 250 ml.",
            'estimasi_waktu_masak' => fake()->numberBetween(5, 15),
            'kalori'               => fake()->numberBetween(45, 160),
        ]);
    }
}
