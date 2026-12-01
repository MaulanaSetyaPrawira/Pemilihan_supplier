<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\SamplePenilaianSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_mengarahkan_tamu_ke_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');

        $loginResponse = $this->get('/login');
        $loginResponse->assertStatus(200);
        $loginResponse->assertSee('SPK Pemilihan Supplier');
    }

    public function test_dashboard_dan_halaman_hasil_dapat_diakses_setelah_login(): void
    {
        $this->seed([UserSeeder::class, MasterDataSeeder::class, SamplePenilaianSeeder::class]);
        $pemilik = User::where('role', 'pemilik')->firstOrFail();

        $dashboard = $this->actingAs($pemilik)->get('/dashboard');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('25 Gudang');
        $dashboard->assertSee('PT AH (Andrian Halim)');
        $dashboard->assertSee('0,8720');

        $hasil = $this->actingAs($pemilik)->get('/hasil');
        $hasil->assertStatus(200);
        $hasil->assertSee('Matriks Keputusan (X)');
        $hasil->assertSee('0,8720');
    }
}
