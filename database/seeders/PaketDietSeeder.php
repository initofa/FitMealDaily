<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsIfMissing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Paket katering beserta isi menunya (tabel paket_diets dan detail_paket). */
class PaketDietSeeder extends Seeder
{
    use SeedsIfMissing;

    public function run(): void
    {
        foreach ($this->paket() as $p) {
            $kategoriId = DB::table('kategoris')->where('nama', $p['kategori'])->value('id');

            $paketId = $this->firstOrInsert('paket_diets', ['nama' => $p['nama']], [
                'kategori_id'    => $kategoriId,
                'deskripsi'      => $p['deskripsi'],
                'harga_per_hari' => $p['harga'],
                'kalori'         => $p['kalori'],
                'durasi_default' => $p['durasi'],
                'aktif'          => $p['aktif'] ?? true,
            ]);

            foreach ($p['menus'] as $namaMenu) {
                $menuId = DB::table('menus')->where('nama', $namaMenu)->value('id');

                if ($menuId) {
                    DB::table('detail_paket')->insertOrIgnore(['paket_diet_id' => $paketId, 'menu_id' => $menuId]);
                }
            }
        }
    }

    private function paket(): array
    {
        return [
            [
                'nama' => 'Diet Healthy', 'kategori' => 'Weight Loss', 'harga' => 55000, 'kalori' => 1300, 'durasi' => 7,
                'deskripsi' => 'Paket diet seimbang 1.200-1.400 kkal per hari.',
                'menus' => ['Nasi merah + dada ayam panggang', 'Salad ayam + dressing yogurt', 'Oatmeal buah + telur rebus', 'Sup ayam bening + sayuran', 'Telur dadar sayur + ubi rebus'],
            ],
            [
                'nama' => 'Lean & Light', 'kategori' => 'Weight Loss', 'harga' => 52000, 'kalori' => 1200, 'durasi' => 7,
                'deskripsi' => 'Porsi ringan dengan banyak sayur dan ikan, untuk target turun berat badan bertahap.',
                'menus' => ['Ikan dori panggang + sayur kukus', 'Pepes tahu + nasi merah', 'Udang tumis bawang putih + brokoli', 'Salad ayam + dressing yogurt', 'Sup ayam bening + sayuran'],
            ],
            [
                'nama' => 'Muscle Protein', 'kategori' => 'High Protein', 'harga' => 75000, 'kalori' => 2000, 'durasi' => 7,
                'deskripsi' => 'Tinggi protein, porsi besar untuk aktivitas fisik.',
                'menus' => ['Salmon bakar + quinoa', 'Nasi merah + dada ayam panggang', 'Beef teriyaki + nasi merah', 'Dada ayam lada hitam + kentang panggang'],
            ],
            [
                'nama' => 'Bulking Power', 'kategori' => 'High Protein', 'harga' => 85000, 'kalori' => 2400, 'durasi' => 14,
                'deskripsi' => 'Kalori dan protein tinggi untuk program menambah massa otot.',
                'menus' => ['Beef teriyaki + nasi merah', 'Dada ayam lada hitam + kentang panggang', 'Salmon bakar + quinoa', 'Pasta gandum + saus tomat sayur', 'Omelet jamur + roti gandum'],
            ],
            [
                'nama' => 'Green Veggie', 'kategori' => 'Vegetarian', 'harga' => 50000, 'kalori' => 1200, 'durasi' => 7,
                'deskripsi' => 'Paket vegetarian kaya serat.',
                'menus' => ['Tumis tahu tempe + brokoli', 'Oatmeal buah + telur rebus', 'Capcay tahu + nasi merah', 'Gado-gado lontong rendah kalori', 'Pepes tahu + nasi merah'],
            ],
            [
                'nama' => 'Plant Power', 'kategori' => 'Vegetarian', 'harga' => 58000, 'kalori' => 1500, 'durasi' => 7,
                'deskripsi' => 'Vegetarian dengan protein nabati lebih tinggi dari kacang-kacangan dan biji-bijian.',
                'menus' => ['Bowl kacang arab + quinoa', 'Pasta gandum + saus tomat sayur', 'Smoothie bowl pisang + granola', 'Gado-gado lontong rendah kalori', 'Tumis tahu tempe + brokoli'],
            ],
            [
                'nama' => 'Low Carb Fit', 'kategori' => 'Low Carb', 'harga' => 65000, 'kalori' => 1400, 'durasi' => 7,
                'deskripsi' => 'Karbohidrat rendah dengan protein dan lemak sehat.',
                'menus' => ['Steak sapi + sayur panggang', 'Salad tuna alpukat', 'Udang tumis bawang putih + brokoli', 'Omelet jamur + roti gandum', 'Salad ayam + dressing yogurt'],
            ],
            [
                'nama' => 'Balanced Daily', 'kategori' => 'Balanced', 'harga' => 60000, 'kalori' => 1700, 'durasi' => 7,
                'deskripsi' => 'Gizi seimbang untuk keseharian: karbohidrat, protein, dan sayur dalam porsi pas.',
                'menus' => ['Ayam suwir bumbu kuning + sayur', 'Nasi merah + dada ayam panggang', 'Ikan dori panggang + sayur kukus', 'Tuna salad wrap gandum', 'Gado-gado lontong rendah kalori', 'Capcay tahu + nasi merah'],
            ],
            [
                'nama' => 'Paket Spesial Ramadan', 'kategori' => 'Balanced', 'harga' => 68000, 'kalori' => 1600, 'durasi' => 7, 'aktif' => false,
                'deskripsi' => 'Paket musiman untuk sahur dan berbuka (nonaktif di luar musimnya).',
                'menus' => ['Sup ayam bening + sayuran', 'Pepes tahu + nasi merah', 'Smoothie bowl pisang + granola'],
            ],
        ];
    }
}
