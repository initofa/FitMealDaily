<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Modul 3: CRUD resource controller + Form Request. */
class KategoriCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->admin = User::factory()->admin()->create();
    }

    public function test_tambah_kategori(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/kategori', ['nama' => 'Keto', 'deskripsi' => 'Rendah karbo'])
            ->assertRedirect('/admin/kategori');

        $this->assertDatabaseHas('kategoris', ['nama' => 'Keto']);
    }

    public function test_nama_wajib_diisi(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/kategori', ['nama' => ''])
            ->assertSessionHasErrors('nama');
    }

    public function test_ubah_dan_hapus_kategori(): void
    {
        $kategori = Kategori::factory()->create();

        $this->actingAs($this->admin)->put("/admin/kategori/{$kategori->id}", ['nama' => 'Nama Baru'])->assertRedirect();
        $this->assertDatabaseHas('kategoris', ['id' => $kategori->id, 'nama' => 'Nama Baru']);

        $this->actingAs($this->admin)->delete("/admin/kategori/{$kategori->id}")->assertRedirect();
        $this->assertDatabaseMissing('kategoris', ['id' => $kategori->id]);
    }

    public function test_hapus_lewat_get_tidak_tersedia(): void
    {
        $kategori = Kategori::factory()->create();

        $this->actingAs($this->admin)->get("/admin/kategori/{$kategori->id}")->assertStatus(405);
        $this->assertDatabaseHas('kategoris', ['id' => $kategori->id]);
    }
}
