<?php

namespace Tests\Feature;

use App\Models\HasilTopsis;
use App\Models\JenisIkan;
use App\Models\Kriteria;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\SamplePenilaianSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenilaianDanLaporanTest extends TestCase
{
    use RefreshDatabase;

    private User $pemilik;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([UserSeeder::class, MasterDataSeeder::class, SamplePenilaianSeeder::class]);
        $this->pemilik = User::where('role', 'pemilik')->firstOrFail();
        $this->admin = User::where('role', 'admin')->firstOrFail();
    }

    public function test_halaman_penilaian_menampilkan_peringatan_duplikat_periode(): void
    {
        $salem = JenisIkan::where('nama_ikan', 'Salem')->firstOrFail();

        $response = $this->actingAs($this->admin)->get('/penilaian?jenis_ikan_id=' . $salem->id . '&periode=November+2026');
        $response->assertStatus(200);
        $response->assertSee('Periode ini sudah dinilai pada');
        $response->assertSee('S04');
        $response->assertDontSee('S01'); // S01 tidak menyediakan Salem
    }

    public function test_proses_hitung_topsis_menyimpan_hasil_dan_mengarahkan_ke_halaman_hasil(): void
    {
        $layang = JenisIkan::where('nama_ikan', 'Layang')->firstOrFail();
        $kriterias = Kriteria::orderBy('kode_kriteria')->get();
        $suppliers = Supplier::where('status', 'aktif')
            ->whereHas('jenisIkans', fn ($q) => $q->where('jenis_ikans.id', $layang->id))
            ->orderBy('kode_supplier')
            ->get();

        $nilai = [];
        foreach ($suppliers as $idx => $s) {
            foreach ($kriterias as $k) {
                $nilai[$s->id][$k->id] = ($idx === 0 && $k->tipe === 'benefit') ? 5 : 3;
            }
        }

        $response = $this->actingAs($this->admin)->post('/penilaian/hitung', [
            'jenis_ikan_id' => $layang->id,
            'periode' => 'Desember 2026',
            'nilai' => $nilai,
        ]);

        $response->assertRedirect(route('hasil.index', [
            'jenis_ikan_id' => $layang->id,
            'periode' => 'Desember 2026',
        ]));

        $this->assertDatabaseHas('hasil_topsis', [
            'jenis_ikan_id' => $layang->id,
            'periode' => 'Desember 2026',
            'peringkat' => 1,
        ]);

        $terbaik = HasilTopsis::where('jenis_ikan_id', $layang->id)
            ->where('periode', 'Desember 2026')
            ->where('peringkat', 1)
            ->firstOrFail();
        $this->assertNotEmpty($terbaik->bobot_snapshot);
    }

    public function test_cetak_laporan_pdf_mengembalikan_file_pdf(): void
    {
        $salem = JenisIkan::where('nama_ikan', 'Salem')->firstOrFail();

        $response = $this->actingAs($this->pemilik)->get('/laporan/cetak-pdf?jenis_ikan_id=' . $salem->id . '&periode=November+2026');

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }

    public function test_penilaian_ditolak_jika_hanya_tersedia_satu_supplier(): void
    {
        $cakalang = JenisIkan::where('nama_ikan', 'Cakalang')->firstOrFail();
        $kriterias = Kriteria::orderBy('kode_kriteria')->get();

        $penyedia = Supplier::where('status', 'aktif')
            ->whereHas('jenisIkans', fn ($q) => $q->where('jenis_ikans.id', $cakalang->id))
            ->orderBy('kode_supplier')
            ->get();

        // Sisakan hanya 1 supplier aktif untuk jenis ikan Cakalang
        foreach ($penyedia->slice(1) as $sup) {
            $sup->update(['status' => 'nonaktif']);
        }

        $tunggal = $penyedia->firstOrFail();
        $nilai = [];
        foreach ($kriterias as $k) {
            $nilai[$tunggal->id][$k->id] = 4;
        }

        $response = $this->actingAs($this->admin)->post('/penilaian/hitung', [
            'jenis_ikan_id' => $cakalang->id,
            'periode' => 'Januari 2027',
            'nilai' => $nilai,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Minimal diperlukan 2 supplier aktif untuk melakukan perhitungan TOPSIS.');
        $this->assertDatabaseMissing('hasil_topsis', [
            'jenis_ikan_id' => $cakalang->id,
            'periode' => 'Januari 2027',
        ]);
    }
}
