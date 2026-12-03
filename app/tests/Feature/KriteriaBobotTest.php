<?php

namespace Tests\Feature;

use App\Models\Kriteria;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KriteriaBobotTest extends TestCase
{
    use RefreshDatabase;

    private User $pemilik;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([UserSeeder::class, MasterDataSeeder::class]);
        $this->pemilik = User::where('role', 'pemilik')->firstOrFail();
        $this->admin = User::where('role', 'admin')->firstOrFail();
    }

    public function test_admin_dapat_memperbarui_bobot_dan_normalisasi_otomatis(): void
    {
        $kriterias = Kriteria::orderBy('kode_kriteria')->get();
        $skorInput = [];
        foreach ($kriterias as $k) {
            $skorInput[$k->id] = 4; // Semua skor 4 -> masing-masing bobot 0.2000
        }

        $response = $this->actingAs($this->admin)->post('/kriteria/bobot', [
            'skor' => $skorInput,
        ]);

        $response->assertRedirect('/kriteria');

        foreach (Kriteria::all() as $k) {
            $this->assertEqualsWithDelta(0.2000, $k->bobot_normalisasi, 0.0001);
        }
    }

    public function test_pemilik_juga_dapat_mengakses_dan_mengubah_kriteria_serta_bobot(): void
    {
        $kriteria = Kriteria::firstOrFail();

        $this->actingAs($this->pemilik)->get('/kriteria')->assertStatus(200);

        $response = $this->actingAs($this->pemilik)->post('/kriteria/bobot', [
            'skor' => [$kriteria->id => 5],
        ]);
        $response->assertRedirect('/kriteria');

        $store = $this->actingAs($this->pemilik)->post('/kriteria', [
            'kode_kriteria' => 'C6',
            'nama_kriteria' => 'Uji Pemilik',
            'tipe' => 'benefit',
            'skor_kepentingan' => 3,
        ]);
        $store->assertRedirect('/kriteria');
        $this->assertDatabaseHas('kriterias', ['kode_kriteria' => 'C6']);
    }
}
