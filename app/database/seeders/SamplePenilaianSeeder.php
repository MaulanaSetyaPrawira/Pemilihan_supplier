<?php

namespace Database\Seeders;

use App\Models\HasilTopsis;
use App\Models\JenisIkan;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Supplier;
use App\Models\User;
use App\Services\TopsisService;
use Illuminate\Database\Seeder;

class SamplePenilaianSeeder extends Seeder
{
    public function run(): void
    {
        $dataset = json_decode(
            file_get_contents(database_path('seeders/data/topsis_dataset.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $periode = $dataset['period'];
        $sample = $dataset['sample_calculations'];

        $jenisIkan = JenisIkan::where('nama_ikan', $sample['fish_type'])->firstOrFail();
        $user = User::where('role', 'pemilik')->first() ?? User::firstOrFail();
        $kriterias = Kriteria::orderBy('kode_kriteria')->get();

        $kriteriaPayload = [];
        $bobotSnapshot = [];
        foreach ($kriterias as $k) {
            $kriteriaPayload[] = [
                'id' => $k->id,
                'kode_kriteria' => $k->kode_kriteria,
                'nama_kriteria' => $k->nama_kriteria,
                'tipe' => $k->tipe,
                'bobot_normalisasi' => (float) $k->bobot_normalisasi,
            ];
            $bobotSnapshot[$k->kode_kriteria] = [
                'nama_kriteria' => $k->nama_kriteria,
                'tipe' => $k->tipe,
                'skor_kepentingan' => (int) $k->skor_kepentingan,
                'bobot_normalisasi' => (float) $k->bobot_normalisasi,
            ];
        }

        $matriksX = [];
        $suppliers = [];

        foreach ($sample['alternatives'] as $alt) {
            $supplier = Supplier::where('kode_supplier', $alt['code'])->firstOrFail();
            $suppliers[$supplier->id] = [
                'id' => $supplier->id,
                'kode_supplier' => $supplier->kode_supplier,
                'nama_supplier' => $supplier->nama_supplier,
            ];
            $matriksX[$supplier->id] = [];

            foreach ($kriterias as $idx => $k) {
                $nilai = (int) $alt['scores'][$idx];
                $matriksX[$supplier->id][$k->kode_kriteria] = $nilai;

                Penilaian::updateOrCreate(
                    [
                        'periode' => $periode,
                        'jenis_ikan_id' => $jenisIkan->id,
                        'supplier_id' => $supplier->id,
                        'kriteria_id' => $k->id,
                    ],
                    [
                        'user_id' => $user->id,
                        'nilai' => $nilai,
                    ]
                );
            }
        }

        $topsisResult = app(TopsisService::class)->hitung($matriksX, $kriteriaPayload, $suppliers);

        foreach ($topsisResult['hasil'] as $row) {
            HasilTopsis::updateOrCreate(
                [
                    'periode' => $periode,
                    'jenis_ikan_id' => $jenisIkan->id,
                    'supplier_id' => $row['supplier_id'],
                ],
                [
                    'd_plus' => $row['d_plus'],
                    'd_minus' => $row['d_minus'],
                    'nilai_preferensi' => $row['nilai_preferensi'],
                    'peringkat' => $row['peringkat'],
                    'bobot_snapshot' => $bobotSnapshot,
                ]
            );
        }
    }
}
