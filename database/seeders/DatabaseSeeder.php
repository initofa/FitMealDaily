<?php

namespace Database\Seeders;

use App\Models\Diskon;
use App\Models\Kategori;
use App\Models\KategoriPengeluaran;
use App\Models\Menu;
use App\Models\OpsiKustomisasi;
use App\Models\PaketDiet;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@fitmeal.test'], [
            'name' => 'Admin FitMeal', 'password' => 'admin123', 'role' => 'admin', 'no_wa' => '6281234567890',
        ]);
        User::firstOrCreate(['email' => 'dapur@fitmeal.test'], [
            'name' => 'Staf Dapur', 'password' => 'dapur123', 'role' => 'dapur', 'aktif' => true,
        ]);

        $wl = Kategori::firstOrCreate(['nama' => 'Weight Loss'], ['deskripsi' => 'Rendah kalori untuk program penurunan berat badan.']);
        $hp = Kategori::firstOrCreate(['nama' => 'High Protein'], ['deskripsi' => 'Tinggi protein untuk menjaga massa otot.']);
        $vg = Kategori::firstOrCreate(['nama' => 'Vegetarian'], ['deskripsi' => 'Menu nabati tanpa daging.']);

        $menus = [
            'Nasi merah + dada ayam panggang' => 420,
            'Salmon bakar + quinoa'           => 480,
            'Tumis tahu tempe + brokoli'      => 350,
            'Salad ayam + dressing yogurt'    => 300,
            'Oatmeal buah + telur rebus'      => 330,
        ];
        $resep = [
            'Nasi merah + dada ayam panggang' => [
                "Nasi merah - 120 g (matang)\nDada ayam fillet - 120 g\nBawang putih - 5 g\nMinyak zaitun - 5 ml\nGaram & lada - secukupnya\nBrokoli rebus - 80 g",
                "Marinasi ayam dengan bawang putih, garam, lada selama 15 menit.\nPanggang ayam di teflon/oven hingga matang (+-6 menit per sisi).\nKukus brokoli 3 menit, tiriskan.\nTata nasi, ayam iris, dan brokoli di meal box.",
                25, 'Jangan terlalu kering; ayam diangkat saat suhu dalam 75 C.'],
            'Salmon bakar + quinoa' => [
                "Salmon fillet - 130 g\nQuinoa matang - 100 g\nLemon - 1/4 buah\nAsparagus - 60 g\nMinyak zaitun - 5 ml",
                "Lumuri salmon dengan garam, lada, dan perasan lemon.\nBakar/panggang salmon 4 menit per sisi.\nTumis asparagus sebentar dengan minyak zaitun.\nSajikan di atas quinoa.",
                30, 'Buang tulang halus salmon sebelum dikemas.'],
            'Tumis tahu tempe + brokoli' => [
                "Tahu - 100 g\nTempe - 80 g\nBrokoli - 100 g\nBawang putih - 5 g\nSaus tiram rendah sodium - 10 ml",
                "Potong dadu tahu dan tempe, panggang hingga kecokelatan.\nTumis bawang putih, masukkan brokoli.\nMasukkan tahu tempe dan saus, aduk 2 menit.",
                20, 'Gunakan minyak minimal agar kalori terjaga.'],
            'Salad ayam + dressing yogurt' => [
                "Dada ayam rebus suwir - 100 g\nSelada & timun - 100 g\nTomat ceri - 50 g\nYogurt plain - 40 g\nPerasan lemon - 5 ml",
                "Campur yogurt dan lemon sebagai dressing.\nTata sayur, ayam suwir, tomat.\nSimpan dressing di wadah terpisah.",
                15, 'Kemas dressing terpisah agar sayur tidak layu.'],
            'Oatmeal buah + telur rebus' => [
                "Oat - 40 g\nSusu rendah lemak - 150 ml\nPisang/beri - 80 g\nTelur rebus - 1 butir",
                "Masak oat dengan susu 5 menit sambil diaduk.\nRebus telur 9 menit, kupas.\nTopping buah di atas oatmeal.",
                15, 'Telur direbus matang sempurna.'],
        ];
        $m = [];
        foreach ($menus as $nama => $kal) {
            $m[$nama] = Menu::firstOrCreate(['nama' => $nama], ['kalori' => $kal, 'harga' => 0, 'deskripsi' => 'Disiapkan segar setiap hari.']);
            if (isset($resep[$nama]) && ! $m[$nama]->bahan_takaran) {
                [$bahan, $langkah, $menit, $catatan] = $resep[$nama];
                $m[$nama]->update(['bahan_takaran' => $bahan, 'langkah_pembuatan' => $langkah, 'estimasi_waktu_masak' => $menit, 'catatan_koki' => $catatan]);
            }
        }

        $p1 = PaketDiet::firstOrCreate(['nama' => 'Diet Healthy'], [
            'kategori_id' => $wl->id, 'deskripsi' => 'Paket diet seimbang 1.200-1.400 kkal per hari.',
            'harga_per_hari' => 55000, 'kalori' => 1300, 'durasi_default' => 7, 'aktif' => true,
        ]);
        $p1->menus()->syncWithoutDetaching([$m['Nasi merah + dada ayam panggang']->id, $m['Salad ayam + dressing yogurt']->id, $m['Oatmeal buah + telur rebus']->id]);

        $p2 = PaketDiet::firstOrCreate(['nama' => 'Muscle Protein'], [
            'kategori_id' => $hp->id, 'deskripsi' => 'Tinggi protein, porsi besar untuk aktivitas fisik.',
            'harga_per_hari' => 75000, 'kalori' => 2000, 'durasi_default' => 7, 'aktif' => true,
        ]);
        $p2->menus()->syncWithoutDetaching([$m['Salmon bakar + quinoa']->id, $m['Nasi merah + dada ayam panggang']->id]);

        $p3 = PaketDiet::firstOrCreate(['nama' => 'Green Veggie'], [
            'kategori_id' => $vg->id, 'deskripsi' => 'Paket vegetarian kaya serat.',
            'harga_per_hari' => 50000, 'kalori' => 1200, 'durasi_default' => 7, 'aktif' => true,
        ]);
        $p3->menus()->syncWithoutDetaching([$m['Tumis tahu tempe + brokoli']->id, $m['Oatmeal buah + telur rebus']->id]);

        $opsi = [
            ['Karbohidrat', 'Nasi putih', 0], ['Karbohidrat', 'Nasi merah', 0], ['Karbohidrat', 'Quinoa', 8000], ['Karbohidrat', 'Ubi rebus', 0],
            ['Protein', 'Dada ayam', 0], ['Protein', 'Ikan dori', 5000], ['Protein', 'Telur', 0], ['Protein', 'Tempe & tahu', 0],
            ['Sayuran', 'Brokoli', 0], ['Sayuran', 'Buncis & wortel', 0], ['Sayuran', 'Bayam', 0],
            ['Lainnya', 'Tanpa sambal', 0], ['Lainnya', 'Extra buah', 6000],
        ];
        foreach ($opsi as [$k, $n, $h]) {
            OpsiKustomisasi::firstOrCreate(['kelompok' => $k, 'nama' => $n], ['tambahan_harga' => $h, 'aktif' => true]);
        }

        Diskon::firstOrCreate(['nama_promo' => 'Diskon Hari Ini 10%'], [
            'tipe_diskon' => 'persen', 'nilai_diskon' => 10, 'maksimal_diskon' => 50000, 'minimal_transaksi' => 100000,
            'is_otomatis' => true, 'tanggal_mulai' => today(), 'tanggal_selesai' => today()->addDays(7), 'is_active' => true,
        ]);
        Diskon::firstOrCreate(['nama_promo' => 'Voucher Hemat 25rb'], [
            'kode_promo' => 'HEMAT25', 'tipe_diskon' => 'nominal', 'nilai_diskon' => 25000, 'minimal_transaksi' => 150000,
            'is_otomatis' => false, 'tanggal_mulai' => today(), 'tanggal_selesai' => today()->addMonth(), 'is_active' => true,
        ]);

        foreach (['Bahan baku', 'Kemasan', 'Operasional dapur', 'Kurir Eksternal & Transportasi', 'Tenaga kerja', 'Lainnya'] as $k) {
            KategoriPengeluaran::firstOrCreate(['nama' => $k]);
        }
    }
}
