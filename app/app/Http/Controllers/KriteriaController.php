<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKriteriaRequest;
use App\Http\Requests\UpdateBobotRequest;
use App\Http\Requests\UpdateKriteriaRequest;
use App\Http\Requests\UpdateSubKriteriaRequest;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KriteriaController extends Controller
{
    public function index(): View
    {
        $kriterias = Kriteria::with('subKriterias')
            ->orderBy('kode_kriteria')
            ->get();

        $totalSkor = $kriterias->sum('skor_kepentingan');
        $totalBobot = $kriterias->sum('bobot_normalisasi');
        $terakhirDiperbarui = Kriteria::max('updated_at');

        return view('kriteria.index', compact(
            'kriterias',
            'totalSkor',
            'totalBobot',
            'terakhirDiperbarui'
        ));
    }

    public function updateBobot(UpdateBobotRequest $request): RedirectResponse
    {
        $skorInput = $request->validated('skor');

        DB::transaction(function () use ($skorInput): void {
            $kriterias = Kriteria::all();
            foreach ($kriterias as $kriteria) {
                if (isset($skorInput[$kriteria->id])) {
                    $kriteria->skor_kepentingan = (int) $skorInput[$kriteria->id];
                    $kriteria->save();
                }
            }

            $this->recalculateWeights();
        });

        return redirect()->route('kriteria.index')
            ->with('success', 'Bobot kriteria berhasil diperbarui dan dinormalisasi.');
    }

    public function store(StoreKriteriaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $kriteria = Kriteria::create([
                'kode_kriteria' => strtoupper($data['kode_kriteria']),
                'nama_kriteria' => $data['nama_kriteria'],
                'tipe' => $data['tipe'],
                'skor_kepentingan' => (int) $data['skor_kepentingan'],
                'bobot_normalisasi' => 0,
            ]);

            foreach (range(1, 5) as $nilai) {
                SubKriteria::create([
                    'kriteria_id' => $kriteria->id,
                    'nilai' => $nilai,
                    'keterangan' => "Skala {$nilai} untuk {$kriteria->nama_kriteria}",
                ]);
            }

            $this->recalculateWeights();
        });

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria baru berhasil ditambahkan dan bobot dinormalisasi ulang.');
    }

    public function update(UpdateKriteriaRequest $request, Kriteria $kriteria): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($kriteria, $data): void {
            $kriteria->update([
                'kode_kriteria' => strtoupper($data['kode_kriteria']),
                'nama_kriteria' => $data['nama_kriteria'],
                'tipe' => $data['tipe'],
                'skor_kepentingan' => (int) $data['skor_kepentingan'],
            ]);

            $this->recalculateWeights();
        });

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria ' . $kriteria->kode_kriteria . ' berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria): RedirectResponse
    {
        if (Kriteria::count() <= 1) {
            return redirect()->route('kriteria.index')
                ->with('error', 'Minimal harus ada satu kriteria penilaian.');
        }

        $kode = $kriteria->kode_kriteria;

        DB::transaction(function () use ($kriteria): void {
            $kriteria->delete();
            $this->recalculateWeights();
        });

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria ' . $kode . ' berhasil dihapus.');
    }

    public function updateSubKriteria(UpdateSubKriteriaRequest $request, Kriteria $kriteria): RedirectResponse
    {
        $keteranganInput = $request->validated('keterangan');

        foreach ($keteranganInput as $subId => $keterangan) {
            SubKriteria::where('id', $subId)
                ->where('kriteria_id', $kriteria->id)
                ->update(['keterangan' => $keterangan]);
        }

        return redirect()->route('kriteria.index')
            ->with('success', 'Rubrik sub-kriteria ' . $kriteria->kode_kriteria . ' berhasil diperbarui.');
    }

    private function recalculateWeights(): void
    {
        $kriterias = Kriteria::all();
        $totalSkor = $kriterias->sum('skor_kepentingan');

        if ($totalSkor <= 0) {
            return;
        }

        foreach ($kriterias as $kriteria) {
            $kriteria->bobot_normalisasi = round($kriteria->skor_kepentingan / $totalSkor, 4);
            $kriteria->save();
        }
    }
}
