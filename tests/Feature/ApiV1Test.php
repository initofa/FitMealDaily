<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\PaketDiet;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** Modul 4: REST API + autentikasi token (Sanctum). */
class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_daftar_paket_publik_hanya_yang_aktif(): void
    {
        $kategori = Kategori::factory()->create();
        PaketDiet::factory()->create(['kategori_id' => $kategori->id, 'nama' => 'Paket Tampil']);
        PaketDiet::factory()->nonaktif()->create(['kategori_id' => $kategori->id, 'nama' => 'Paket Sembunyi']);

        $this->getJson('/api/v1/paket')
            ->assertOk()
            ->assertJsonFragment(['nama' => 'Paket Tampil'])
            ->assertJsonMissing(['nama' => 'Paket Sembunyi']);
    }

    public function test_login_mengembalikan_token(): void
    {
        User::factory()->pelanggan()->create(['email' => 'a@contoh.test']);

        $this->postJson('/api/v1/login', ['email' => 'a@contoh.test', 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['token_type', 'token', 'user' => ['id', 'name', 'role']]);

        $this->postJson('/api/v1/login', ['email' => 'a@contoh.test', 'password' => 'salah'])->assertUnauthorized();
    }

    public function test_pesanan_tanpa_token_ditolak(): void
    {
        $this->getJson('/api/v1/pesanan')->assertUnauthorized();
    }

    public function test_pelanggan_tidak_boleh_menambah_kategori(): void
    {
        Sanctum::actingAs(User::factory()->pelanggan()->create());

        $this->postJson('/api/v1/kategori', ['nama' => 'X'])->assertForbidden();
    }

    public function test_admin_menambah_kategori_lewat_api(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson('/api/v1/kategori', ['nama' => 'Keto'])->assertCreated()->assertJsonPath('data.nama', 'Keto');
        $this->postJson('/api/v1/kategori', ['nama' => ''])->assertUnprocessable();
    }
}
