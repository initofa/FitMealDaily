<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/** Data contoh pelanggan (dengan alamat dan titik peta). Semua password: "password". */
class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // [nama, email, no_wa, alamat, lat, lng, akun Google?, diverifikasi?]
        $pelanggan = [
            ['Indriana',          'pelanggan@fitmeal.test',   '6281234567891', 'Jl. Trunojoyo No. 12, Bangkalan',               -7.0451000, 112.7352000, false, true],
            ['Rina Wulandari',    'rina.wulandari@contoh.test','6281234560001', 'Jl. Soekarno Hatta No. 45, Bangkalan',          -7.0398000, 112.7421000, false, true],
            ['Budi Santoso',      'budi.santoso@contoh.test', '6281234560002', 'Jl. Halim Perdanakusuma No. 8, Bangkalan',      -7.0487000, 112.7296000, false, true],
            ['Siti Aminah',       'siti.aminah@contoh.test',  '6281234560003', 'Jl. KH. Moh. Kholil No. 77, Bangkalan',         -7.0423000, 112.7388000, false, true],
            ['Ahmad Fauzi',       'ahmad.fauzi@contoh.test',  '6281234560004', 'Jl. Pahlawan No. 21, Bangkalan',                -7.0512000, 112.7334000, false, true],
            ['Dewi Lestari',      'dewi.lestari@contoh.test', '6281234560005', 'Perumahan Graha Indah Blok C-7, Bangkalan',     -7.0366000, 112.7459000, false, true],
            ['Eko Prasetyo',      'eko.prasetyo@contoh.test', '6281234560006', 'Jl. Diponegoro No. 30, Bangkalan',              -7.0469000, 112.7371000, false, true],
            ['Nurul Hidayah',     'nurul.hidayah@contoh.test','6281234560007', 'Jl. Teuku Umar No. 14, Bangkalan',               -7.0441000, 112.7283000, false, true],
            ['Fajar Ramadhan',    'fajar.ramadhan@contoh.test','6281234560008','Jl. Ketengan Barat No. 5, Bangkalan',            -7.0535000, 112.7410000, false, true],
            ['Maya Kusuma',       'maya.kusuma@contoh.test',  '6281234560009', 'Jl. Raya Telang No. 102, Kamal, Bangkalan',     -7.1442000, 112.7236000, false, true],
            ['Rizky Pratama',     'rizky.pratama@contoh.test','6281234560010', 'Jl. Pemuda Kaffa No. 9, Bangkalan',             -7.0404000, 112.7317000, false, true],
            ['Lina Marlina',      'lina.marlina@contoh.test', '6281234560011', 'Jl. Sultan Abdul Kadir No. 3, Bangkalan',        -7.0478000, 112.7442000, false, true],
            ['Hendra Gunawan',    'hendra.gunawan@contoh.test','6281234560012','Jl. Letnan Mestu No. 18, Bangkalan',             -7.0389000, 112.7265000, false, true],
            ['Putri Anggraini',   'putri.anggraini@contoh.test','6281234560013','Perumahan Bumi Telang Indah A-12, Bangkalan',   -7.0561000, 112.7358000, false, true],
            ['Yusuf Maulana',     'yusuf.maulana@contoh.test','6281234560014', 'Jl. Kebun Raya No. 6, Bangkalan',                -7.0432000, 112.7399000, false, true],
            ['Anisa Rahmawati',   'anisa.rahmawati@contoh.test','6281234560015','Jl. Veteran No. 27, Bangkalan',                  -7.0496000, 112.7312000, false, true],
            ['Dimas Setiawan',    'dimas.setiawan@contoh.test','6281234560016','Jl. Mayjend Sungkono No. 50, Bangkalan',          -7.0373000, 112.7348000, false, true],
            ['Wulan Sari',        'wulan.sari@contoh.test',   '6281234560017', 'Jl. Raya Burneh No. 15, Burneh, Bangkalan',     -7.0615000, 112.7500000, true,  true],
            ['Galih Permana',     'galih.permana@contoh.test','6281234560018', 'Jl. Pangeran Cakraningrat No. 2, Bangkalan',     -7.0458000, 112.7427000, true,  true],
            ['Citra Maharani',    'citra.maharani@contoh.test','6281234560019','Jl. Kemuning No. 11, Bangkalan',                  -7.0419000, 112.7276000, false, false], // alamat belum diverifikasi
            ['Tono Wijaya',       'tono.wijaya@contoh.test',  '6281234560020', null,                                             null,       null,        false, false], // belum mengisi alamat
        ];

        foreach ($pelanggan as $i => [$nama, $email, $wa, $alamat, $lat, $lng, $google, $verif]) {
            $dibuat = now()->subDays(90 - $i * 3);

            DB::table('users')->insertOrIgnore([
                'name'       => $nama,
                'email'      => $email,
                'password'   => $google ? null : $password,
                'aktif'      => true,
                'no_wa'      => $wa,
                'alamat'     => $alamat,
                'lat_alamat' => $lat,
                'lng_alamat' => $lng,
                'alamat_diverifikasi_at' => $verif ? $dibuat : null,
                'google_id'  => $google ? 'google-demo-' . md5($email) : null,
                'email_verified_at' => $dibuat,
                'created_at' => $dibuat,
                'updated_at' => $dibuat,
            ]);

            $user = User::where('email', $email)->first();
            if ($user && ! $user->hasRole('pelanggan')) {
                $user->assignRole('pelanggan');
            }
        }
    }
}
