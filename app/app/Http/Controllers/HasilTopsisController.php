<?php

namespace App\Http\Controllers;

use App\Models\HasilTopsis;
use App\Models\JenisIkan;
use App\Models\Penilaian;
use App\Services\TopsisService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HasilTopsisController extends Controller
{
    public function index(Request $request, TopsisService $topsisService): View
    {
        $jenisIkans = JenisIkan::orderBy('kode_ikan')->get();

        $riwayatQuery = HasilTopsis::with('jenisIkan')
            ->selectRaw('periode, jenis_ikan_id, MAX(updated_at) as terakhir_diperbarui, COUNT(*) as jumlah_supplier')
            ->groupBy('periode', 'jenis_ikan_id')
            ->orderByDesc('terakhir_diperbarui');

        $filterIkanId = $request->query('jenis_ikan_id');
        $filterPeriode = trim((string) $request->query('periode', ''));

        $riwayatSesi = (clone $riwayatQuery)
            ->when(! empty($filterIkanId), fn ($q) => $q->where('jenis_ikan_id', $filterIkanId))
            ->when($filterPeriode !== '', fn ($q) => $q->where('periode', 'like', "%{$filterPeriode}%"))
            ->get();

        $semuaPeriode = HasilTopsis::select('periode')
            ->distinct()
            ->orderByDesc('periode')
            ->pluck('periode');

        // Tentukan sesi aktif untuk ditampilkan
        $sesiAktif = $riwayatSesi->first();
        $selectedIkanId = $filterIkanId ?: $sesiAktif?->jenis_ikan_id;
        $selectedPeriode = $filterPeriode !== '' ? ($sesiAktif?->periode ?? $filterPeriode) : $sesiAktif?->periode;

        $hasilList = collect();
        $detailTopsis = null;
        $bobotSnapshot = [];
        $tanggalHitung = null;
        $selectedIkan = null;

        if ($selectedIkanId && $selectedPeriode) {
            $selectedIkan = JenisIkan::find($selectedIkanId);
            $hasilList = HasilTopsis::with('supplier')
                ->where('jenis_ikan_id', $selectedIkanId)
                ->where('periode', $selectedPeriode)
                ->orderBy('peringkat')
                ->get();

            if ($hasilList->isNotEmpty()) {
                $firstRow = $hasilList->first();
                $bobotSnapshot = $firstRow->bobot_snapshot ?? [];
                $tanggalHitung = $firstRow->updated_at;

                $detailTopsis = $this->bangunTahapanTopsis(
                    (int) $selectedIkanId,
                    $selectedPeriode,
                    $bobotSnapshot,
                    $topsisService
                );
            }
        }

        return view('hasil.index', compact(
            'jenisIkans',
            'semuaPeriode',
            'riwayatSesi',
            'filterIkanId',
            'filterPeriode',
            'selectedIkan',
            'selectedIkanId',
            'selectedPeriode',
            'hasilList',
            'detailTopsis',
            'bobotSnapshot',
            'tanggalHitung'
        ));
    }

    /**
     * Merekonstruksi seluruh tahapan matriks TOPSIS dari data penilaian tersimpan dan bobot snapshot.
     *
     * @param  array<string, array<string, mixed>>  $bobotSnapshot
     * @return array<string, mixed>|null
     */
    private function bangunTahapanTopsis(
        int $jenisIkanId,
        string $periode,
        array $bobotSnapshot,
        TopsisService $topsisService
    ): ?array {
        $penilaians = Penilaian::with(['supplier', 'kriteria'])
            ->where('jenis_ikan_id', $jenisIkanId)
            ->where('periode', $periode)
            ->get();

        if ($penilaians->isEmpty() || empty($bobotSnapshot)) {
            return null;
        }

        $kriterias = [];
        foreach ($bobotSnapshot as $kode => $info) {
            $kriterias[] = [
                'kode_kriteria' => $kode,
                'nama_kriteria' => $info['nama_kriteria'] ?? $kode,
                'tipe' => $info['tipe'] ?? 'benefit',
                'bobot_normalisasi' => (float) ($info['bobot_normalisasi'] ?? 0),
            ];
        }

        $matriksX = [];
        $suppliers = [];

        foreach ($penilaians as $p) {
            if (! $p->supplier || ! $p->kriteria) {
                continue;
            }
            $sid = $p->supplier_id;
            $suppliers[$sid] = [
                'id' => $sid,
                'kode_supplier' => $p->supplier->kode_supplier,
                'nama_supplier' => $p->supplier->nama_supplier,
            ];
            $matriksX[$sid][$p->kriteria->kode_kriteria] = (int) $p->nilai;
        }

        if (empty($matriksX)) {
            return null;
        }

        ksort($suppliers);
        $orderedMatriksX = [];
        foreach ($suppliers as $sid => $sup) {
            $orderedMatriksX[$sid] = $matriksX[$sid];
        }

        $result = $topsisService->hitung($orderedMatriksX, $kriterias, $suppliers);
        $result['kriterias'] = $kriterias;
        $result['suppliers'] = $suppliers;

        return $result;
    }
}
