<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Akun inti (admin & dapur). Aman dijalankan berulang: akun yang sudah ada tidak ditimpa,
 * jadi password yang sudah Anda ganti tetap aman.
 * Password awal bisa diatur lewat .env (SEED_ADMIN_PASSWORD, SEED_DAPUR_PASSWORD). GANTI setelah login pertama!
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // [nama, email, role, aktif, no_wa, password]
        $akun = [
            ['Admin FitMeal',   'admin@fitmeal.test',  'admin', true,  '6281234567890', env('SEED_ADMIN_PASSWORD', 'admin123')],
            ['Staf Dapur',      'dapur@fitmeal.test',  'dapur', true,  '6281234567801', env('SEED_DAPUR_PASSWORD', 'dapur123')],
            ['Chef Hendra',     'dapur2@fitmeal.test', 'dapur', true,  '6281234567802', env('SEED_DAPUR_PASSWORD', 'dapur123')],
            ['Staf Dapur Lama', 'dapur3@fitmeal.test', 'dapur', false, '6281234567803', env('SEED_DAPUR_PASSWORD', 'dapur123')], // contoh akun nonaktif
        ];

        foreach ($akun as [$nama, $email, $role, $aktif, $wa, $password]) {
            DB::table('users')->insertOrIgnore([
                'name' => $nama, 'email' => $email, 'password' => Hash::make($password),
                'aktif' => $aktif, 'no_wa' => $wa,
                'email_verified_at' => $now, 'created_at' => $now, 'updated_at' => $now,
            ]);

            $user = User::where('email', $email)->first();
            if ($user && ! $user->hasRole($role)) {
                $user->assignRole($role);
            }
        }
    }
}
