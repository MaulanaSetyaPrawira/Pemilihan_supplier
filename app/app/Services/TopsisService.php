<?php

namespace App\Services;

use InvalidArgumentException;

class TopsisService
{
    /**
     * Menjalankan seluruh tahapan perhitungan metode TOPSIS secara berurutan.
     *
     * @param  array<int|string, array<string, float|int>>  $matriksX  Matriks keputusan [supplierKey => [kodeKriteria => nilai]]
     * @param  array<int, array{kode_kriteria: string, nama_kriteria?: string, tipe: string, bobot_normalisasi: float}>  $kriterias
     * @param  array<int|string, array{id?: int, kode_supplier: string, nama_supplier: string}>  $suppliers
     * @return array<string, mixed>
     */
    public function hitung(array $matriksX, array $kriterias, array $suppliers): array
    {
        if (empty($matriksX) || empty($kriterias) || empty($suppliers)) {
            throw new InvalidArgumentException('Data matriks keputusan, kriteria, dan supplier tidak boleh kosong.');
        }

        if (count($suppliers) < 2) {
            throw new InvalidArgumentException('Minimal diperlukan 2 supplier aktif untuk melakukan perhitungan TOPSIS.');
        }

        $normalisasi = $this->normalisasi($matriksX, $kriterias);
        $matriksR = $normalisasi['matriksR'];
        $matriksY = $this->terbobotNormalisasi($matriksR, $kriterias);
        $solusiIdeal = $this->solusiIdeal($matriksY, $kriterias);
        $jarakSolusi = $this->jarakSolusi($matriksY, $solusiIdeal, $kriterias);
        $nilaiPreferensi = $this->nilaiPreferensi($jarakSolusi);
        $hasil = $this->peringkat($nilaiPreferensi, $jarakSolusi, $suppliers);

        return [
            'matriksX' => $matriksX,
            'pembagi' => $normalisasi['pembagi'],
            'matriksR' => $matriksR,
            'matriksY' => $matriksY,
            'a_plus' => $solusiIdeal['a_plus'],
            'a_minus' => $solusiIdeal['a_minus'],
            'd_plus' => $jarakSolusi['d_plus'],
            'd_minus' => $jarakSolusi['d_minus'],
            'nilai_preferensi' => $nilaiPreferensi,
            'hasil' => $hasil,
        ];
    }

    /**
     * Tahap 1: Normalisasi Matriks Keputusan (R).
     * Rumus: r_ij = x_ij / sqrt(sum_i (x_ij^2))
     *
     * @return array{pembagi: array<string, float>, matriksR: array<int|string, array<string, float>>}
     */
    public function normalisasi(array $matriksX, array $kriterias): array
    {
        $pembagi = [];

        foreach ($kriterias as $kriteria) {
            $kode = $kriteria['kode_kriteria'];
            $sumSquares = 0.0;

            foreach ($matriksX as $row) {
                $val = (float) ($row[$kode] ?? 0);
                $sumSquares += $val * $val;
            }

            $pembagi[$kode] = sqrt($sumSquares);
        }

        $matriksR = [];
        foreach ($matriksX as $supplierKey => $row) {
            $matriksR[$supplierKey] = [];
            foreach ($kriterias as $kriteria) {
                $kode = $kriteria['kode_kriteria'];
                $divisor = $pembagi[$kode];
                $matriksR[$supplierKey][$kode] = $divisor > 0.0
                    ? ((float) ($row[$kode] ?? 0)) / $divisor
                    : 0.0;
            }
        }

        return [
            'pembagi' => $pembagi,
            'matriksR' => $matriksR,
        ];
    }

    /**
     * Tahap 2: Matriks Keputusan Ternormalisasi Terbobot (Y).
     * Rumus: y_ij = w_j * r_ij
     *
     * @return array<int|string, array<string, float>>
     */
    public function terbobotNormalisasi(array $matriksR, array $kriterias): array
    {
        $matriksY = [];

        foreach ($matriksR as $supplierKey => $row) {
            $matriksY[$supplierKey] = [];
            foreach ($kriterias as $kriteria) {
                $kode = $kriteria['kode_kriteria'];
                $bobot = (float) $kriteria['bobot_normalisasi'];
                $matriksY[$supplierKey][$kode] = $bobot * ((float) ($row[$kode] ?? 0));
            }
        }

        return $matriksY;
    }

    /**
     * Tahap 3: Menentukan Solusi Ideal Positif (A+) dan Solusi Ideal Negatif (A-).
     * Benefit: A+ = max(y_ij), A- = min(y_ij)
     * Cost:    A+ = min(y_ij), A- = max(y_ij)
     *
     * @return array{a_plus: array<string, float>, a_minus: array<string, float>}
     */
    public function solusiIdeal(array $matriksY, array $kriterias): array
    {
        $aPlus = [];
        $aMinus = [];

        foreach ($kriterias as $kriteria) {
            $kode = $kriteria['kode_kriteria'];
            $tipe = strtolower($kriteria['tipe']);
            $kolom = array_map(
                static fn (array $row): float => (float) ($row[$kode] ?? 0),
                $matriksY
            );

            $maxVal = max($kolom);
            $minVal = min($kolom);

            // Cost criteria uses minimum as positive ideal (lower price is better)
            if ($tipe === 'cost') {
                $aPlus[$kode] = $minVal;
                $aMinus[$kode] = $maxVal;
            } else {
                $aPlus[$kode] = $maxVal;
                $aMinus[$kode] = $minVal;
            }
        }

        return [
            'a_plus' => $aPlus,
            'a_minus' => $aMinus,
        ];
    }

    /**
     * Tahap 4: Menghitung Jarak Solusi Ideal Positif (D+) dan Negatif (D-).
     * Rumus:
     * D_i+ = sqrt(sum_j (y_ij - A_j+)^2)
     * D_i- = sqrt(sum_j (y_ij - A_j-)^2)
     *
     * @return array{d_plus: array<int|string, float>, d_minus: array<int|string, float>}
     */
    public function jarakSolusi(array $matriksY, array $solusiIdeal, array $kriterias): array
    {
        $dPlus = [];
        $dMinus = [];

        foreach ($matriksY as $supplierKey => $row) {
            $sumPlus = 0.0;
            $sumMinus = 0.0;

            foreach ($kriterias as $kriteria) {
                $kode = $kriteria['kode_kriteria'];
                $y = (float) ($row[$kode] ?? 0);
                $diffPlus = $y - $solusiIdeal['a_plus'][$kode];
                $diffMinus = $y - $solusiIdeal['a_minus'][$kode];

                $sumPlus += $diffPlus * $diffPlus;
                $sumMinus += $diffMinus * $diffMinus;
            }

            $dPlus[$supplierKey] = sqrt($sumPlus);
            $dMinus[$supplierKey] = sqrt($sumMinus);
        }

        return [
            'd_plus' => $dPlus,
            'd_minus' => $dMinus,
        ];
    }

    /**
     * Tahap 5: Menghitung Nilai Preferensi (V_i).
     * Rumus: V_i = D_i- / (D_i- + D_i+)
     *
     * @return array<int|string, float>
     */
    public function nilaiPreferensi(array $jarakSolusi): array
    {
        $nilaiV = [];

        foreach ($jarakSolusi['d_plus'] as $supplierKey => $dPlus) {
            $dMinus = $jarakSolusi['d_minus'][$supplierKey] ?? 0.0;
            $penyebut = $dMinus + $dPlus;

            $nilaiV[$supplierKey] = $penyebut > 0.0
                ? $dMinus / $penyebut
                : 0.0;
        }

        return $nilaiV;
    }

    /**
     * Tahap 6: Mengurutkan alternatif berdasarkan Nilai Preferensi (V_i) tertinggi.
     *
     * @return array<int, array{
     *     supplier_key: int|string,
     *     supplier_id: int|null,
     *     kode_supplier: string,
     *     nama_supplier: string,
     *     d_plus: float,
     *     d_minus: float,
     *     nilai_preferensi: float,
     *     peringkat: int
     * }>
     */
    public function peringkat(array $nilaiPreferensi, array $jarakSolusi, array $suppliers): array
    {
        $rows = [];

        foreach ($nilaiPreferensi as $supplierKey => $v) {
            $supplier = $suppliers[$supplierKey] ?? [];
            $rows[] = [
                'supplier_key' => $supplierKey,
                'supplier_id' => $supplier['id'] ?? null,
                'kode_supplier' => $supplier['kode_supplier'] ?? (string) $supplierKey,
                'nama_supplier' => $supplier['nama_supplier'] ?? '',
                'd_plus' => $jarakSolusi['d_plus'][$supplierKey] ?? 0.0,
                'd_minus' => $jarakSolusi['d_minus'][$supplierKey] ?? 0.0,
                'nilai_preferensi' => $v,
                'peringkat' => 0,
            ];
        }

        usort($rows, static function (array $a, array $b): int {
            $cmp = $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
            if ($cmp !== 0) {
                return $cmp;
            }

            return strcmp($a['kode_supplier'], $b['kode_supplier']);
        });

        foreach ($rows as $index => &$row) {
            $row['peringkat'] = $index + 1;
        }

        return $rows;
    }
}
