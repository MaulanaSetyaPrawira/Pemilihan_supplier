<?php

namespace Tests\Feature;

use App\Models\JenisIkan;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([UserSeeder::class, MasterDataSeeder::class]);
        $this->admin = User::where('role', 'admin')->firstOrFail();
    }

    public function test_halaman_daftar_supplier_menampilkan_pagination_dan_pencarian_server(): void
    {
        $response = $this->actingAs($this->admin)->get('/suppliers');
        $response->assertStatus(200);
        $response->assertSee('S01');

        $search = $this->actingAs($this->admin)->get('/suppliers?cari=Andrian');
        $search->assertStatus(200);
        $search->assertSee('S04');
        $search->assertSee('PT AH (Andrian Halim)');
        $search->assertDontSee('S01');

        $suggest = $this->actingAs($this->admin)->getJson('/suppliers/suggest?q=mitr');
        $suggest->assertStatus(200);
        $suggest->assertJsonFragment(['kode_supplier' => 'S02']);
    }

    public function test_crud_supplier_berjalan_lengkap(): void
    {
        $ikan = JenisIkan::firstOrFail();

        // Create
        $store = $this->actingAs($this->admin)->post('/suppliers', [
            'kode_supplier' => 'S26',
            'nama_supplier' => 'PT Uji Coba Bahari',
            'alamat' => 'Jl. Muara Baru Blok Z No. 1',
            'no_telepon' => '081234567890',
            'status' => 'aktif',
            'jenis_ikan_ids' => [$ikan->id],
        ]);
        $store->assertRedirect('/suppliers');
        $this->assertDatabaseHas('suppliers', ['kode_supplier' => 'S26']);

        $supplier = Supplier::where('kode_supplier', 'S26')->firstOrFail();

        // Duplicate code validation
        $dup = $this->actingAs($this->admin)->from('/suppliers/create')->post('/suppliers', [
            'kode_supplier' => 'S26',
            'nama_supplier' => 'Duplikat',
            'alamat' => 'Alamat',
            'no_telepon' => '0812',
            'status' => 'aktif',
            'jenis_ikan_ids' => [$ikan->id],
        ]);
        $dup->assertSessionHasErrors('kode_supplier');

        // Update
        $update = $this->actingAs($this->admin)->put("/suppliers/{$supplier->id}", [
            'kode_supplier' => 'S26',
            'nama_supplier' => 'PT Uji Coba Diperbarui',
            'alamat' => 'Jl. Muara Baru Blok Z No. 2',
            'no_telepon' => '081234567891',
            'status' => 'nonaktif',
            'jenis_ikan_ids' => [$ikan->id],
        ]);
        $update->assertRedirect('/suppliers');
        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'nama_supplier' => 'PT Uji Coba Diperbarui',
            'status' => 'nonaktif',
        ]);

        // Delete
        $delete = $this->actingAs($this->admin)->delete("/suppliers/{$supplier->id}");
        $delete->assertRedirect('/suppliers');
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }
}
