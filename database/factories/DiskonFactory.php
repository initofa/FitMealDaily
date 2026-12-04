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
            'nama_promo'          => 'Promo ' . fake()->unique()->word(),
            'kode_promo'          => null,
            'tipe_diskon'         => 'persen',
            'nilai_diskon'        => fake()->randomElement([5, 10, 15, 20]),
            'maksimal_diskon'     => 50000,
            'minimal_transaksi'   => 100000,
            'kuota_pesanan'       => null,
            'jumlah_terpakai'     => 0,
            'batas_per_pelanggan' => null,
            'is_otomatis'         => true,
            'tanggal_mulai'       => today()->subDay()->toDateString(),
            'tanggal_selesai'     => today()->addMonth()->toDateString(),
            'is_active'           => true,
        ];
    }

    public function kode(string $kode): static
    {
        return $this->state(fn () => ['kode_promo' => $kode, 'is_otomatis' => false]);
    }

    public function kuota(int $kuota, int $terpakai = 0): static
    {
        return $this->state(fn () => [
            'kuota_pesanan'   => $kuota,
            'jumlah_terpakai' => $terpakai,
        ]);
    }

    public function batasPelanggan(int $batas): static
    {
        return $this->state(fn () => ['batas_per_pelanggan' => $batas]);
    }
}
