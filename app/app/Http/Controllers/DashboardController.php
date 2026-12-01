<?php

namespace App\Http\Controllers;

use App\Models\HasilTopsis;
use App\Models\JenisIkan;
use App\Models\Kriteria;
use App\Models\Supplier;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalSupplier = Supplier::count();
        $totalSupplierAktif = Supplier::where('status', 'aktif')->count();
        $totalKriteria = Kriteria::count();
        $totalJenisIkan = JenisIkan::count();

        $totalSesi = HasilTopsis::select('periode', 'jenis_ikan_id')
            ->distinct()
            ->get()
            ->count();

        // Ambil rekomendasi peringkat #1 terbaru untuk setiap jenis ikan
        $rekomendasiTerbaru = HasilTopsis::with(['jenisIkan', 'supplier'])
            ->where('peringkat', 1)
            ->orderByDesc('updated_at')
            ->get()
            ->unique('jenis_ikan_id')
            ->values();

        $terakhirDiperbarui = HasilTopsis::max('updated_at');

        return view('dashboard.index', compact(
            'totalSupplier',
            'totalSupplierAktif',
            'totalKriteria',
            'totalJenisIkan',
            'totalSesi',
            'rekomendasiTerbaru',
            'terakhirDiperbarui'
        ));
    }
}
