<?php

namespace Database\Factories;

use App\Models\KategoriPengeluaran;
use App\Models\Pengeluaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Pengeluaran> */
class PengeluaranFactory extends Factory
{
    protected $model = Pengeluaran::class;

    public function definition(): array
    {
        return [
            'kategori_pengeluaran_id' => KategoriPengeluaran::factory(),
            'nama_biaya'              => fake()->words(3, true),
            'nominal'                 => fake()->numberBetween(50, 2000) * 1000,
            'tanggal'                 => fake()->dateTimeBetween('-60 days')->format('Y-m-d'),
            'deskripsi'               => fake()->sentence(),
        ];
    }
}
