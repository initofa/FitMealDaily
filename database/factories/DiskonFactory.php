<?php

namespace Database\Factories;

use App\Models\Diskon;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Diskon> */
class DiskonFactory extends Factory
{
    protected $model = Diskon::class;

    public function definition(): array
    {
        return [
            'nama_promo'        => 'Promo ' . fake()->unique()->word(),
            'kode_promo'        => null,
            'tipe_diskon'       => 'persen',
            'nilai_diskon'      => fake()->randomElement([5, 10, 15, 20]),
            'maksimal_diskon'   => 50000,
            'minimal_transaksi' => 100000,
            'is_otomatis'       => true,
            'tanggal_mulai'     => today()->subDay()->toDateString(),
            'tanggal_selesai'   => today()->addMonth()->toDateString(),
            'is_active'         => true,
        ];
    }

    public function kode(string $kode): static
    {
        return $this->state(fn () => ['kode_promo' => $kode, 'is_otomatis' => false]);
    }
}
