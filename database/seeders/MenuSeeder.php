<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsIfMissing;
use Illuminate\Database\Seeder;

/** Menu beserta panduan resep untuk Dapur. Harga menu 0: harga dijual per paket. */
class MenuSeeder extends Seeder
{
    use SeedsIfMissing;

    public function run(): void
    {
        foreach ($this->menus() as $m) {
            $this->firstOrInsert('menus', ['nama' => $m['nama']], [
                'deskripsi'            => 'Disiapkan segar setiap hari.',
                'bahan_takaran'        => implode("\n", $m['bahan']),
                'langkah_pembuatan'    => implode("\n", $m['langkah']),
                'estimasi_waktu_masak' => $m['menit'],
                'catatan_koki'         => $m['catatan'],
                'kalori'               => $m['kalori'],
                'harga'                => 0,
            ]);
        }
    }

    private function menus(): array
    {
        return [
            [
                'nama' => 'Nasi merah + dada ayam panggang', 'kalori' => 420, 'menit' => 25,
                'bahan' => ['Nasi merah - 120 g (matang)', 'Dada ayam fillet - 120 g', 'Bawang putih - 5 g', 'Minyak zaitun - 5 ml', 'Garam & lada - secukupnya', 'Brokoli rebus - 80 g'],
                'langkah' => ['Marinasi ayam dengan bawang putih, garam, lada selama 15 menit.', 'Panggang ayam di teflon/oven hingga matang (+-6 menit per sisi).', 'Kukus brokoli 3 menit, tiriskan.', 'Tata nasi, ayam iris, dan brokoli di meal box.'],
                'catatan' => 'Jangan terlalu kering; ayam diangkat saat suhu dalam 75 C.',
            ],
            [
                'nama' => 'Salmon bakar + quinoa', 'kalori' => 480, 'menit' => 30,
                'bahan' => ['Salmon fillet - 130 g', 'Quinoa matang - 100 g', 'Lemon - 1/4 buah', 'Asparagus - 60 g', 'Minyak zaitun - 5 ml'],
                'langkah' => ['Lumuri salmon dengan garam, lada, dan perasan lemon.', 'Bakar/panggang salmon 4 menit per sisi.', 'Tumis asparagus sebentar dengan minyak zaitun.', 'Sajikan di atas quinoa.'],
                'catatan' => 'Buang tulang halus salmon sebelum dikemas.',
            ],
            [
                'nama' => 'Tumis tahu tempe + brokoli', 'kalori' => 350, 'menit' => 20,
                'bahan' => ['Tahu - 100 g', 'Tempe - 80 g', 'Brokoli - 100 g', 'Bawang putih - 5 g', 'Saus tiram rendah sodium - 10 ml'],
                'langkah' => ['Potong dadu tahu dan tempe, panggang hingga kecokelatan.', 'Tumis bawang putih, masukkan brokoli.', 'Masukkan tahu tempe dan saus, aduk 2 menit.'],
                'catatan' => 'Gunakan minyak minimal agar kalori terjaga.',
            ],
            [
                'nama' => 'Salad ayam + dressing yogurt', 'kalori' => 300, 'menit' => 15,
                'bahan' => ['Dada ayam rebus suwir - 100 g', 'Selada & timun - 100 g', 'Tomat ceri - 50 g', 'Yogurt plain - 40 g', 'Perasan lemon - 5 ml'],
                'langkah' => ['Campur yogurt dan lemon sebagai dressing.', 'Tata sayur, ayam suwir, tomat.', 'Simpan dressing di wadah terpisah.'],
                'catatan' => 'Kemas dressing terpisah agar sayur tidak layu.',
            ],
            [
                'nama' => 'Oatmeal buah + telur rebus', 'kalori' => 330, 'menit' => 15,
                'bahan' => ['Oat - 40 g', 'Susu rendah lemak - 150 ml', 'Pisang/beri - 80 g', 'Telur rebus - 1 butir'],
                'langkah' => ['Masak oat dengan susu 5 menit sambil diaduk.', 'Rebus telur 9 menit, kupas.', 'Beri topping buah di atas oatmeal.'],
                'catatan' => 'Telur direbus matang sempurna.',
            ],
            [
                'nama' => 'Ikan dori panggang + sayur kukus', 'kalori' => 360, 'menit' => 25,
                'bahan' => ['Fillet ikan dori - 130 g', 'Buncis & wortel - 100 g', 'Lemon - 1/4 buah', 'Bawang putih - 5 g', 'Minyak zaitun - 5 ml', 'Nasi putih - 80 g'],
                'langkah' => ['Marinasi dori dengan lemon, bawang putih, garam, dan lada 10 menit.', 'Panggang dori 5 menit per sisi.', 'Kukus buncis dan wortel 4 menit.', 'Tata bersama nasi di meal box.'],
                'catatan' => 'Pastikan dori kering sebelum dipanggang agar tidak lengket.',
            ],
            [
                'nama' => 'Sup ayam bening + sayuran', 'kalori' => 280, 'menit' => 30,
                'bahan' => ['Dada ayam - 100 g', 'Wortel - 50 g', 'Kentang - 60 g', 'Buncis - 40 g', 'Seledri & bawang putih - secukupnya', 'Air kaldu - 300 ml'],
                'langkah' => ['Rebus ayam dengan bawang putih hingga empuk, suwir.', 'Masukkan kentang dan wortel, masak 10 menit.', 'Tambahkan buncis dan seledri, masak 3 menit.', 'Koreksi rasa dengan garam dan lada.'],
                'catatan' => 'Kemas dalam wadah anti bocor.',
            ],
            [
                'nama' => 'Pepes tahu + nasi merah', 'kalori' => 340, 'menit' => 35,
                'bahan' => ['Tahu putih - 150 g', 'Daun kemangi - 10 g', 'Cabai & tomat - 30 g', 'Bawang merah & putih - 15 g', 'Daun pisang - secukupnya', 'Nasi merah - 100 g'],
                'langkah' => ['Hancurkan tahu, campur dengan bumbu iris dan kemangi.', 'Bungkus dengan daun pisang, sematkan lidi.', 'Kukus 20 menit, lalu panggang sebentar.', 'Sajikan dengan nasi merah.'],
                'catatan' => 'Kurangi cabai bila pelanggan memilih "Tanpa sambal".',
            ],
            [
                'nama' => 'Telur dadar sayur + ubi rebus', 'kalori' => 310, 'menit' => 20,
                'bahan' => ['Telur - 2 butir', 'Bayam & wortel parut - 60 g', 'Ubi rebus - 120 g', 'Minyak zaitun - 3 ml'],
                'langkah' => ['Kocok telur dengan sayur, garam, dan lada.', 'Dadar di teflon anti lengket dengan sedikit minyak.', 'Rebus ubi hingga empuk, kupas.', 'Tata di meal box.'],
                'catatan' => 'Dadar tipis agar matang merata.',
            ],
            [
                'nama' => 'Udang tumis bawang putih + brokoli', 'kalori' => 320, 'menit' => 20,
                'bahan' => ['Udang kupas - 120 g', 'Brokoli - 100 g', 'Bawang putih - 8 g', 'Minyak zaitun - 5 ml', 'Nasi merah - 80 g'],
                'langkah' => ['Tumis bawang putih hingga harum.', 'Masukkan udang, masak hingga berubah warna (+-3 menit).', 'Masukkan brokoli, aduk 2 menit.', 'Sajikan dengan nasi merah.'],
                'catatan' => 'Jangan terlalu lama agar udang tidak alot.',
            ],
            [
                'nama' => 'Beef teriyaki + nasi merah', 'kalori' => 520, 'menit' => 30,
                'bahan' => ['Daging sapi slice - 120 g', 'Nasi merah - 130 g', 'Saus teriyaki rendah gula - 20 ml', 'Paprika & bawang bombay - 60 g', 'Wijen - 2 g'],
                'langkah' => ['Marinasi daging dengan saus teriyaki 15 menit.', 'Tumis bawang bombay dan paprika sebentar.', 'Masukkan daging, masak hingga matang.', 'Sajikan dengan nasi dan taburan wijen.'],
                'catatan' => 'Gunakan api besar agar daging tidak berair.',
            ],
            [
                'nama' => 'Dada ayam lada hitam + kentang panggang', 'kalori' => 450, 'menit' => 35,
                'bahan' => ['Dada ayam - 130 g', 'Kentang - 150 g', 'Lada hitam - 2 g', 'Bawang putih - 5 g', 'Buncis - 60 g', 'Minyak zaitun - 5 ml'],
                'langkah' => ['Lumuri ayam dengan lada hitam, bawang putih, dan garam.', 'Potong kentang, panggang 20 menit di oven.', 'Panggang ayam hingga matang.', 'Kukus buncis, tata semua di meal box.'],
                'catatan' => 'Kentang dipanggang tanpa kulit tebal agar mudah dicerna.',
            ],
            [
                'nama' => 'Tuna salad wrap gandum', 'kalori' => 380, 'menit' => 15,
                'bahan' => ['Tuna kaleng (air) - 90 g', 'Tortilla gandum - 1 lembar', 'Selada & timun - 60 g', 'Yogurt plain - 30 g', 'Jagung manis - 30 g'],
                'langkah' => ['Campur tuna, yogurt, dan jagung.', 'Tata sayur dan tuna di atas tortilla.', 'Gulung rapat, potong dua.', 'Bungkus dengan kertas roti.'],
                'catatan' => 'Tiriskan tuna agar wrap tidak basah.',
            ],
            [
                'nama' => 'Gado-gado lontong rendah kalori', 'kalori' => 400, 'menit' => 30,
                'bahan' => ['Lontong - 100 g', 'Tahu & tempe rebus - 100 g', 'Kol, bayam, tauge - 120 g', 'Telur rebus - 1 butir', 'Bumbu kacang rendah gula - 40 g'],
                'langkah' => ['Rebus sayuran sebentar, tiriskan.', 'Panggang tahu dan tempe tanpa minyak.', 'Tata semua bahan di meal box.', 'Kemas bumbu kacang terpisah.'],
                'catatan' => 'Bumbu kacang dibuat tanpa gula tambahan.',
            ],
            [
                'nama' => 'Capcay tahu + nasi merah', 'kalori' => 360, 'menit' => 25,
                'bahan' => ['Tahu - 100 g', 'Wortel, kembang kol, sawi - 150 g', 'Jamur - 40 g', 'Bawang putih - 5 g', 'Saus tiram rendah sodium - 10 ml', 'Nasi merah - 100 g'],
                'langkah' => ['Tumis bawang putih, masukkan tahu dan jamur.', 'Tambahkan sayuran keras lebih dulu, lalu sayuran daun.', 'Beri saus dan sedikit air, masak 3 menit.', 'Sajikan dengan nasi merah.'],
                'catatan' => 'Sayur harus tetap renyah.',
            ],
            [
                'nama' => 'Bowl kacang arab + quinoa', 'kalori' => 430, 'menit' => 25,
                'bahan' => ['Kacang arab rebus - 80 g', 'Quinoa matang - 100 g', 'Tomat ceri & timun - 70 g', 'Alpukat - 40 g', 'Perasan lemon & minyak zaitun - 8 ml'],
                'langkah' => ['Masak quinoa hingga mengembang, dinginkan.', 'Potong sayur dan alpukat.', 'Campur semua bahan dengan lemon dan minyak zaitun.'],
                'catatan' => 'Alpukat dipotong terakhir agar tidak menghitam.',
            ],
            [
                'nama' => 'Omelet jamur + roti gandum', 'kalori' => 350, 'menit' => 15,
                'bahan' => ['Telur - 2 butir', 'Jamur champignon - 60 g', 'Roti gandum - 2 lembar', 'Bayam - 30 g', 'Minyak zaitun - 3 ml'],
                'langkah' => ['Tumis jamur dan bayam sebentar.', 'Tuang telur kocok, masak hingga setengah matang.', 'Lipat omelet, panggang roti.', 'Sajikan bersama.'],
                'catatan' => 'Pastikan roti dipanggang sesaat sebelum dikemas.',
            ],
            [
                'nama' => 'Pasta gandum + saus tomat sayur', 'kalori' => 440, 'menit' => 25,
                'bahan' => ['Pasta gandum - 80 g (kering)', 'Tomat cincang - 150 g', 'Zukini & paprika - 80 g', 'Bawang bombay - 20 g', 'Basil - secukupnya', 'Keju parut - 10 g'],
                'langkah' => ['Rebus pasta al dente, tiriskan.', 'Tumis bawang, masukkan tomat dan sayuran, masak 8 menit.', 'Campur pasta dengan saus.', 'Taburi basil dan keju.'],
                'catatan' => 'Siram pasta dengan sedikit minyak agar tidak menggumpal.',
            ],
            [
                'nama' => 'Smoothie bowl pisang + granola', 'kalori' => 380, 'menit' => 10,
                'bahan' => ['Pisang beku - 100 g', 'Yogurt plain - 100 g', 'Granola rendah gula - 30 g', 'Buah beri - 40 g', 'Chia seed - 5 g'],
                'langkah' => ['Blender pisang dan yogurt hingga kental.', 'Tuang ke mangkuk.', 'Beri topping granola, beri, dan chia.'],
                'catatan' => 'Kemas granola terpisah agar tetap renyah.',
            ],
            [
                'nama' => 'Ayam suwir bumbu kuning + sayur', 'kalori' => 410, 'menit' => 30,
                'bahan' => ['Dada ayam - 120 g', 'Bumbu kuning (kunyit, bawang, serai) - 20 g', 'Nasi merah - 100 g', 'Buncis & wortel - 80 g', 'Minyak zaitun - 5 ml'],
                'langkah' => ['Rebus ayam dengan bumbu kuning hingga meresap.', 'Suwir ayam, tumis sebentar dengan sisa bumbu.', 'Kukus sayuran.', 'Tata dengan nasi merah.'],
                'catatan' => 'Pakai santan encer atau tanpa santan untuk menjaga kalori.',
            ],
            [
                'nama' => 'Steak sapi + sayur panggang', 'kalori' => 500, 'menit' => 30,
                'bahan' => ['Tenderloin sapi - 130 g', 'Asparagus - 60 g', 'Zukini & paprika - 100 g', 'Bawang putih & rosemary - secukupnya', 'Minyak zaitun - 5 ml'],
                'langkah' => ['Keluarkan daging dari kulkas 15 menit sebelum dimasak.', 'Sear steak 3 menit per sisi (medium-well).', 'Panggang sayuran dengan sedikit minyak.', 'Istirahatkan steak 5 menit sebelum diiris.'],
                'catatan' => 'Tanpa karbohidrat tambahan; cocok untuk paket Low Carb.',
            ],
            [
                'nama' => 'Salad tuna alpukat', 'kalori' => 390, 'menit' => 15,
                'bahan' => ['Tuna kaleng (air) - 100 g', 'Alpukat - 60 g', 'Selada, timun, tomat - 120 g', 'Telur rebus - 1 butir', 'Perasan lemon & minyak zaitun - 8 ml'],
                'langkah' => ['Tiriskan tuna, suwir halus.', 'Tata sayur, alpukat, dan telur.', 'Beri dressing lemon-zaitun terpisah.'],
                'catatan' => 'Alpukat dipotong menjelang pengemasan.',
            ],
        ];
    }
}
