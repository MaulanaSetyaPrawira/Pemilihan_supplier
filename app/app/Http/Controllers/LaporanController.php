<?php

namespace App\Http\Controllers;

use App\Models\HasilTopsis;
use App\Models\JenisIkan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    public function cetakPdf(Request $request): Response
    {
        $jenisIkanId = (int) $request->query('jenis_ikan_id');
        $periode = trim((string) $request->query('periode', ''));

        $jenisIkan = JenisIkan::findOrFail($jenisIkanId);

        $hasilList = HasilTopsis::with('supplier')
            ->where('jenis_ikan_id', $jenisIkanId)
            ->where('periode', $periode)
            ->orderBy('peringkat')
            ->get();

        if ($hasilList->isEmpty()) {
            abort(404, 'Data hasil perhitungan TOPSIS untuk jenis ikan dan periode tersebut tidak ditemukan.');
        }

        $firstRow = $hasilList->first();
        $bobotSnapshot = $firstRow->bobot_snapshot ?? [];
        $tanggalHitung = $firstRow->updated_at;

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'jenisIkan',
            'periode',
            'hasilList',
            'bobotSnapshot',
            'tanggalHitung'
        ))->setPaper('a4', 'portrait');

        $filename = 'Laporan_SPK_TOPSIS_' . Str::slug($jenisIkan->nama_ikan, '_') . '_' . Str::slug($periode, '_') . '.pdf';

        if ($request->boolean('download')) {
            return $pdf->download($filename);
        }

        return $pdf->stream($filename);
    }
}
