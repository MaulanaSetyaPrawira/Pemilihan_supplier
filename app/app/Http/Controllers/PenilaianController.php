<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePenilaianRequest;
use App\Models\HasilTopsis;
use App\Models\JenisIkan;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Supplier;
use App\Services\TopsisService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function index(Request $request): View
    {
        $jenisIkans = JenisIkan::orderBy('kode_ikan')->get();
        $kriterias = Kriteria::with('subKriterias')->orderBy('kode_kriteria')->get();

        $defaultIkan = $jenisIkans->firstWhere('nama_ikan', 'Salem') ?? $jenisIkans->first();
        $jenisIkanId = (int) $request->query('jenis_ikan_id', $defaultIkan?->id ?? 0);
        $periode = trim((string) $request->query(
            'periode',
            Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('F Y')
        ));

        $selectedIkan = $jenisIkans->firstWhere('id', $jenisIkanId);

        $suppliers = $selectedIkan
            ? Supplier::where('status', 'aktif')
                ->whereHas('jenisIkans', fn ($q) => $q->where('jenis_ikans.id', $selectedIkan->id))
                ->orderBy('kode_supplier')
                ->get()
            : collect();

        $existingPenilaians = Penilaian::where('periode', $periode)
            ->where('jenis_ikan_id', $jenisIkanId)
            ->get()
            ->groupBy('supplier_id')
            ->map(fn ($items) => $items->pluck('nilai', 'kriteria_id'));

        $hasilSebelumnya = HasilTopsis::where('periode', $periode)
            ->where('jenis_ikan_id', $jenisIkanId)
            ->orderByDesc('updated_at')
            ->first();

        return view('penilaian.index', compact(
            'jenisIkans',
            'kriterias',
            'selectedIkan',
            'jenisIkanId',
            'periode',
            'suppliers',
            'existingPenilaians',
            'hasilSebelumnya'
        ));
    }

    public function hitungTopsis(StorePenilaianRequest $request, TopsisService $topsisService): RedirectResponse
    {
        $data = $request->validated();
        $jenisIkanId = (int) $data['jenis_ikan_id'];
        $periode = trim($data['periode']);
        $nilaiInput = $data['nilai'];

        $kriterias = Kriteria::orderBy('kode_kriteria')->get();
        $suppliers = Supplier::where('status', 'aktif')
            ->whereHas('jenisIkans', fn ($q) => $q->where('jenis_ikans.id', $jenisIkanId))
            ->orderBy('kode_supplier')
            ->get();

        if ($suppliers->isEmpty() || $kriterias->isEmpty()) {
            return back()->withInput()->with('error', 'Supplier penyedia ikan atau kriteria belum tersedia.');
        }

        if ($suppliers->count() < 2) {
            return back()->withInput()->with('error', 'Minimal diperlukan 2 supplier aktif untuk melakukan perhitungan TOPSIS.');
        }

        // Validasi kelengkapan seluruh supplier & kriteria pada sesi ini
        foreach ($suppliers as $supplier) {
            foreach ($kriterias as $kriteria) {
                if (! isset($nilaiInput[$supplier->id][$kriteria->id])) {
                    return back()->withInput()->with(
                        'error',
                        "Nilai {$kriteria->kode_kriteria} untuk {$supplier->kode_supplier} ({$supplier->nama_supplier}) wajib diisi."
                    );
                }
            }
        }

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
        $supplierPayload = [];
        foreach ($suppliers as $supplier) {
            $supplierPayload[$supplier->id] = [
                'id' => $supplier->id,
                'kode_supplier' => $supplier->kode_supplier,
                'nama_supplier' => $supplier->nama_supplier,
            ];
            $matriksX[$supplier->id] = [];
            foreach ($kriterias as $k) {
                $matriksX[$supplier->id][$k->kode_kriteria] = (int) $nilaiInput[$supplier->id][$k->id];
            }
        }

        $topsisResult = $topsisService->hitung($matriksX, $kriteriaPayload, $supplierPayload);

        DB::transaction(function () use ($periode, $jenisIkanId, $suppliers, $kriterias, $nilaiInput, $topsisResult, $bobotSnapshot): void {
            Penilaian::where('periode', $periode)
                ->where('jenis_ikan_id', $jenisIkanId)
                ->delete();

            HasilTopsis::where('periode', $periode)
                ->where('jenis_ikan_id', $jenisIkanId)
                ->delete();

            $userId = Auth::id();
            foreach ($suppliers as $supplier) {
                foreach ($kriterias as $k) {
                    Penilaian::create([
                        'periode' => $periode,
                        'jenis_ikan_id' => $jenisIkanId,
                        'supplier_id' => $supplier->id,
                        'kriteria_id' => $k->id,
                        'user_id' => $userId,
                        'nilai' => (int) $nilaiInput[$supplier->id][$k->id],
                    ]);
                }
            }

            foreach ($topsisResult['hasil'] as $row) {
                HasilTopsis::create([
                    'periode' => $periode,
                    'jenis_ikan_id' => $jenisIkanId,
                    'supplier_id' => $row['supplier_id'],
                    'd_plus' => $row['d_plus'],
                    'd_minus' => $row['d_minus'],
                    'nilai_preferensi' => $row['nilai_preferensi'],
                    'peringkat' => $row['peringkat'],
                    'bobot_snapshot' => $bobotSnapshot,
                ]);
            }
        });

        return redirect()->route('hasil.index', [
            'jenis_ikan_id' => $jenisIkanId,
            'periode' => $periode,
        ])->with('success', 'Perhitungan TOPSIS berhasil diproses dan disimpan.');
    }
}
