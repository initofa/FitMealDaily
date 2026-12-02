<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Modul 5 & 6: autentikasi, RBAC (Spatie), dan pembatasan akses. */
class RbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/kategori')->assertRedirect('/login');
    }

    public function test_admin_dapat_membuka_master_data(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/kategori')
            ->assertOk();
    }

    public function test_pelanggan_dan_dapur_ditolak_dari_area_admin(): void
    {
        $this->actingAs(User::factory()->pelanggan()->create())->get('/admin/kategori')->assertForbidden();
        $this->actingAs(User::factory()->dapur()->create())->get('/admin/kategori')->assertForbidden();
    }

    public function test_akun_nonaktif_dikeluarkan(): void
    {
        $this->actingAs(User::factory()->admin()->nonaktif()->create())
            ->get('/admin/kategori')
            ->assertRedirect('/login');
    }

    public function test_registrasi_tidak_bisa_memilih_role(): void
    {
        $this->post('/register', [
            'name' => 'Penyusup', 'email' => 'penyusup@contoh.test', 'no_wa' => '6281234567000',
            'password' => 'password-kuat-123', 'password_confirmation' => 'password-kuat-123',
            'role' => 'admin',
        ]);

        $user = User::where('email', 'penyusup@contoh.test')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('pelanggan'));
        $this->assertFalse($user->hasRole('admin'));
    }

    public function test_admin_tidak_bisa_mengubah_akun_non_dapur_lewat_url(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();

        $this->actingAs($admin)->get("/admin/dapur/{$pelanggan->id}/edit")->assertNotFound();
    }
}
