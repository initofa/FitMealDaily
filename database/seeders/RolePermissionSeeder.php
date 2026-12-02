<?php

namespace Database\Seeders;

use App\Enums\Izin;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Role (admin, dapur, pelanggan) dan permission-nya (Modul 5: Spatie Laravel Permission).
 * Daftar permission dan pembagiannya ada di App\Enums\Izin. Aman dijalankan berulang.
 */
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Izin::cases() as $izin) {
            Permission::findOrCreate($izin->value, 'web');
        }

        foreach (['admin', 'dapur', 'pelanggan'] as $nama) {
            Role::findOrCreate($nama, 'web')->syncPermissions(Izin::untuk($nama));
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
