<?php

namespace Tests\Unit;

use App\Services\TopsisService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class TopsisServiceTest extends TestCase
{
    private TopsisService $service;

    /** @var array<string, mixed> */
    private array $dataset;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new TopsisService();

        $jsonPath = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'topsis_dataset.json';
        $this->assertFileExists($jsonPath);

        $this->dataset = json_decode(file_get_contents($jsonPath), true, 512, JSON_THROW_ON_ERROR);
    }

    public function test_perhitungan_topsis_ikan_salem_sesuai_hitung_manual(): void
    {
        $sample = $this->dataset['sample_calculations'];
        $kriterias = array_map(static fn (array $c): array => [
            'kode_kriteria' => $c['code'],
            'nama_kriteria' => $c['name'],
            'tipe' => $c['type'],
            'bobot_normalisasi' => $c['weight'],
        ], $this->dataset['criteria']);

        $matriksX = [];
        $suppliers = [];
        $kodeKriteriaList = array_column($kriterias, 'kode_kriteria');

        foreach ($sample['alternatives'] as $alt) {
            $kode = $alt['code'];
            $suppliers[$kode] = [
                'kode_supplier' => $kode,
                'nama_supplier' => $alt['name'],
            ];
            $matriksX[$kode] = array_combine($kodeKriteriaList, $alt['scores']);
        }

        $result = $this->service->hitung($matriksX, $kriterias, $suppliers);

        // 1. Uji pembagi normalisasi
        foreach ($sample['divisors'] as $kode => $expectedDivisor) {
            $this->assertEqualsWithDelta($expectedDivisor, $result['pembagi'][$kode], 0.0001, "Pembagi $kode tidak cocok");
        }

        // 2. Uji solusi ideal positif (A+) dan negatif (A-)
        foreach ($sample['ideal_positive'] as $kode => $expectedPlus) {
            $this->assertEqualsWithDelta($expectedPlus, $result['a_plus'][$kode], 0.0001, "A+ $kode tidak cocok");
        }
        foreach ($sample['ideal_negative'] as $kode => $expectedMinus) {
            $this->assertEqualsWithDelta($expectedMinus, $result['a_minus'][$kode], 0.0001, "A- $kode tidak cocok");
        }

        // 3. Uji matriks R, Y, jarak D+, D-, nilai V, dan peringkat untuk 15 supplier
        $hasilByKode = [];
        foreach ($result['hasil'] as $row) {
            $hasilByKode[$row['kode_supplier']] = $row;
        }

        $expectedRankByKode = [];
        foreach ($sample['ranking'] as $rankItem) {
            $expectedRankByKode[$rankItem['code']] = $rankItem['rank'];
        }

        foreach ($sample['alternatives'] as $alt) {
            $kode = $alt['code'];
            foreach ($kodeKriteriaList as $idx => $kriteriaKode) {
                $this->assertEqualsWithDelta($alt['r'][$idx], $result['matriksR'][$kode][$kriteriaKode], 0.0001, "R[$kode][$kriteriaKode]");
                $this->assertEqualsWithDelta($alt['y'][$idx], $result['matriksY'][$kode][$kriteriaKode], 0.0001, "Y[$kode][$kriteriaKode]");
            }

            $row = $hasilByKode[$kode];
            $this->assertEqualsWithDelta($alt['d_plus'], $row['d_plus'], 0.0001, "D+ $kode");
            $this->assertEqualsWithDelta($alt['d_minus'], $row['d_minus'], 0.0001, "D- $kode");
            $this->assertEqualsWithDelta($alt['v'], $row['nilai_preferensi'], 0.0001, "V $kode");
            $this->assertSame($expectedRankByKode[$kode], $row['peringkat'], "Peringkat $kode");
        }

        // Pastikan peringkat 1 adalah S04 (PT AH) dengan V ≈ 0.8720
        $this->assertSame('S04', $result['hasil'][0]['kode_supplier']);
        $this->assertEqualsWithDelta(0.8720, $result['hasil'][0]['nilai_preferensi'], 0.0001);
    }

    public function test_lempar_exception_jika_matriks_kosong(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->hitung([], [], []);
    }

    public function test_aman_saat_semua_supplier_bernilai_sama(): void
    {
        $kriterias = [
            ['kode_kriteria' => 'C1', 'tipe' => 'benefit', 'bobot_normalisasi' => 0.5],
            ['kode_kriteria' => 'C2', 'tipe' => 'cost', 'bobot_normalisasi' => 0.5],
        ];
        $matriksX = [
            'S01' => ['C1' => 3, 'C2' => 3],
            'S02' => ['C1' => 3, 'C2' => 3],
        ];
        $suppliers = [
            'S01' => ['kode_supplier' => 'S01', 'nama_supplier' => 'Supplier 1'],
            'S02' => ['kode_supplier' => 'S02', 'nama_supplier' => 'Supplier 2'],
        ];

        $result = $this->service->hitung($matriksX, $kriterias, $suppliers);

        $this->assertSame(0.0, $result['hasil'][0]['nilai_preferensi']);
        $this->assertSame(1, $result['hasil'][0]['peringkat']);
        $this->assertSame(2, $result['hasil'][1]['peringkat']);
    }

    public function test_lempar_exception_jika_hanya_satu_supplier(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->hitung(
            ['S01' => ['C1' => 4, 'C2' => 2]],
            [
                ['kode_kriteria' => 'C1', 'tipe' => 'benefit', 'bobot_normalisasi' => 0.5],
                ['kode_kriteria' => 'C2', 'tipe' => 'cost', 'bobot_normalisasi' => 0.5],
            ],
            ['S01' => ['kode_supplier' => 'S01', 'nama_supplier' => 'Supplier 1']]
        );
    }
}
