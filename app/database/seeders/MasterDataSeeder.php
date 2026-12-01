<?php

namespace Database\Seeders;

use App\Models\JenisIkan;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $dataset = json_decode(
            file_get_contents(database_path('seeders/data/topsis_dataset.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        // 1. Seed 8 Jenis Ikan
        $ikanByName = [];
        foreach ($dataset['fish_types'] as $fish) {
            $ikan = JenisIkan::updateOrCreate(
                ['kode_ikan' => $fish['code']],
                ['nama_ikan' => $fish['name']]
            );
            $ikanByName[$fish['name']] = $ikan->id;
        }

        // 2. Seed 25 Supplier & relasi ketersediaan jenis ikan
        foreach ($dataset['suppliers'] as $sup) {
            $supplier = Supplier::updateOrCreate(
                ['kode_supplier' => $sup['code']],
                [
                    'nama_supplier' => $sup['name'],
                    'alamat' => $sup['address'],
                    'no_telepon' => $sup['phone'],
                    'status' => 'aktif',
                ]
            );

            $ikanIds = array_values(array_filter(array_map(
                static fn (string $fishName): ?int => $ikanByName[$fishName] ?? null,
                $sup['fish_types']
            )));

            $supplier->jenisIkans()->sync($ikanIds);
        }

        // 3. Seed 5 Kriteria & 25 Sub-Kriteria
        foreach ($dataset['criteria'] as $crit) {
            $kriteria = Kriteria::updateOrCreate(
                ['kode_kriteria' => $crit['code']],
                [
                    'nama_kriteria' => $crit['name'],
                    'tipe' => $crit['type'],
                    'skor_kepentingan' => $crit['likert'],
                    'bobot_normalisasi' => $crit['weight'],
                ]
            );

            foreach ($dataset['sub_criteria'][$crit['code']] as $sub) {
                SubKriteria::updateOrCreate(
                    [
                        'kriteria_id' => $kriteria->id,
                        'nilai' => $sub['score'],
                    ],
                    ['keterangan' => $sub['description']]
                );
            }
        }
    }
}
