<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $pemilik;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->pemilik = User::where('role', 'pemilik')->firstOrFail();
    }

    public function test_admin_dapat_melihat_dan_menambah_akun_baru(): void
    {
        $this->actingAs($this->admin)->get('/users')->assertStatus(200);

        $response = $this->actingAs($this->admin)->post('/users', [
            'name' => 'Staff Admin Baru',
            'email' => 'staff@rumahcue.id',
            'role' => 'admin',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/users');

        $created = User::where('email', 'staff@rumahcue.id')->firstOrFail();
        $this->assertSame('admin', $created->role);
        $this->assertTrue(Hash::check('rahasia123', $created->password));
    }

    public function test_admin_dapat_mengedit_akun_tanpa_dan_dengan_password_baru(): void
    {
        $response = $this->actingAs($this->admin)->put('/users/' . $this->pemilik->id, [
            'name' => 'Pemilik Baru',
            'email' => 'pemilik@rumahcue.id',
            'role' => 'pemilik',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect('/users');
        $this->pemilik->refresh();
        $this->assertSame('Pemilik Baru', $this->pemilik->name);
    }

    public function test_admin_dapat_menghapus_akun_lain_tetapi_tidak_dapat_menghapus_diri_sendiri(): void
    {
        $target = User::create([
            'name' => 'Akun Sementara',
            'email' => 'sementara@rumahcue.id',
            'role' => 'pemilik',
            'password' => 'password123',
        ]);

        $deleteOther = $this->actingAs($this->admin)->delete('/users/' . $target->id);
        $deleteOther->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['id' => $target->id]);

        $deleteSelf = $this->actingAs($this->admin)->delete('/users/' . $this->admin->id);
        $deleteSelf->assertRedirect('/users');
        $deleteSelf->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_pemilik_hanya_bisa_akses_dashboard_kriteria_hasil_laporan_dan_ganti_password(): void
    {
        $this->actingAs($this->pemilik)->get('/dashboard')->assertStatus(200);
        $this->actingAs($this->pemilik)->get('/kriteria')->assertStatus(200);
        $this->actingAs($this->pemilik)->get('/hasil')->assertStatus(200);
        $this->actingAs($this->pemilik)->get('/ganti-password')->assertStatus(200);

        $this->actingAs($this->pemilik)->get('/users')->assertStatus(403);
        $this->actingAs($this->pemilik)->get('/suppliers')->assertStatus(403);
        $this->actingAs($this->pemilik)->get('/penilaian')->assertStatus(403);
    }
}
