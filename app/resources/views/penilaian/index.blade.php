@extends('layouts.app')

@section('title', 'Penilaian TOPSIS')
@section('page_title', 'Input Penilaian Supplier per Jenis Ikan')

@section('content')
@php
    use App\Support\FormatHelper;
    $totalSupplier = $suppliers->count();
@endphp

<div class="surface-card p-3 mb-3">
    <form action="{{ route('penilaian.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <label for="jenis_ikan_id" class="form-label text-caption mb-1">Pilih Jenis Ikan</label>
            <select id="jenis_ikan_id" name="jenis_ikan_id" class="form-select">
                @foreach ($jenisIkans as $ikan)
                    <option value="{{ $ikan->id }}" @selected($jenisIkanId === $ikan->id)>
                        {{ $ikan->kode_ikan }} - {{ $ikan->nama_ikan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-4">
            <label for="periode" class="form-label text-caption mb-1">Periode Penilaian</label>
            <input type="text" id="periode" name="periode" value="{{ $periode }}" class="form-control" placeholder="November 2026" required>
        </div>
        <div class="col-12 col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="ph ph-magnifying-glass"></i> Muat Daftar Supplier
            </button>
        </div>
    </form>
</div>

@if ($hasilSebelumnya)
    <div class="alert alert-warning d-flex align-items-center gap-2 mb-3" role="alert">
        <i class="ph ph-warning-circle" style="font-size: 20px;"></i>
        <span>
            Periode ini sudah dinilai pada <strong>{{ FormatHelper::tanggal($hasilSebelumnya->updated_at) }}</strong>.
            Menyimpan akan menimpa data lama.
        </span>
    </div>
@endif

@if ($suppliers->isEmpty())
    <div class="surface-card empty-state">
        <i class="ph-duotone ph-buildings mb-2 d-block"></i>
        <h3 class="h3-table mb-1">Belum Ada Supplier Aktif untuk {{ $selectedIkan->nama_ikan ?? 'Jenis Ikan Ini' }}</h3>
        <p class="mb-3">Tambahkan atau aktifkan ketersediaan jenis ikan pada menu Data Supplier terlebih dahulu.</p>
        <a href="{{ route('suppliers.index') }}" class="btn btn-primary">
            <i class="ph ph-buildings"></i> Kelola Data Supplier
        </a>
    </div>
@else
    <div class="surface-card">
        <div class="p-3 border-bottom">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div>
                    <h2 class="h2-section mb-0">
                        Matriks Penilaian: {{ $selectedIkan->nama_ikan ?? '-' }} ({{ $periode }})
                    </h2>
                    <span class="text-caption">Menampilkan {{ $totalSupplier }} supplier aktif penyedia {{ $selectedIkan->nama_ikan ?? '' }}</span>
                </div>
                <span class="fw-semibold tabular-nums" id="progress-label">0 dari {{ $totalSupplier }} supplier terisi</span>
            </div>
            <div class="progress" style="height: 8px;">
                <div id="progress-bar" class="progress-bar" role="progressbar" style="width: 0%; background-color: var(--color-primary);" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>

        <form action="{{ route('penilaian.hitung') }}" method="POST" id="form-penilaian">
            @csrf
            <input type="hidden" name="jenis_ikan_id" value="{{ $jenisIkanId }}">
            <input type="hidden" name="periode" value="{{ $periode }}">

            <div class="sticky-table-wrapper">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 72px;">Kode</th>
                            <th style="min-width: 210px;">Nama Supplier</th>
                            @foreach ($kriterias as $k)
                                <th style="min-width: 155px; width: 155px;">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <span class="fw-bold">{{ $k->kode_kriteria }} ({{ ucfirst($k->tipe) }})</span>
                                        <button type="button"
                                                class="btn btn-sm btn-link text-white p-0"
                                                style="min-height: auto; line-height: 1;"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalRubrik{{ $k->id }}"
                                                title="Lihat Rubrik {{ $k->kode_kriteria }}">
                                            <i class="ph ph-info" style="font-size: 16px;"></i>
                                        </button>
                                    </div>
                                    <div class="fw-normal text-truncate" style="font-size: 11px; opacity: 0.85; max-width: 145px;" title="{{ $k->nama_kriteria }}">
                                        {{ $k->nama_kriteria }}
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($suppliers as $supplier)
                            @php
                                $savedScores = $existingPenilaians->get($supplier->id, collect());
                            @endphp
                            <tr class="supplier-row" data-supplier-id="{{ $supplier->id }}">
                                <td class="fw-bold tabular-nums">{{ $supplier->kode_supplier }}</td>
                                <td class="fw-semibold">{{ $supplier->nama_supplier }}</td>
                                @foreach ($kriterias as $k)
                                    @php
                                        $oldVal = old("nilai.{$supplier->id}.{$k->id}", $savedScores->get($k->id));
                                    @endphp
                                    <td>
                                        <select name="nilai[{{ $supplier->id }}][{{ $k->id }}]"
                                                class="form-select form-select-sm score-select"
                                                required>
                                            <option value="">Pilih (1-5)</option>
                                            @for ($v = 1; $v <= 5; $v++)
                                                <option value="{{ $v }}" @selected((string) $oldVal === (string) $v)>
                                                    {{ $v }}
                                                </option>
                                            @endfor
                                        </select>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="sticky-action-bar d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="text-caption">
                    Pastikan seluruh skor 1-5 telah terisi sebelum memproses perhitungan TOPSIS.
                </span>
                <button type="submit" id="btn-hitung" class="btn btn-primary" disabled>
                    <i class="ph ph-check-circle"></i> Hitung TOPSIS
                </button>
            </div>
        </form>
    </div>

    <!-- Modal Rubrik Skala 1-5 -->
    @foreach ($kriterias as $k)
        <div class="modal fade" id="modalRubrik{{ $k->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Rubrik Penilaian {{ $k->kode_kriteria }}: {{ $k->nama_kriteria }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 70px;">Skor</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($k->subKriterias as $sub)
                                        <tr>
                                            <td class="fw-bold text-center tabular-nums">{{ $sub->nilai }}</td>
                                            <td>{{ $sub->keterangan }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.supplier-row');
    const total = rows.length;
    const progressLabel = document.getElementById('progress-label');
    const progressBar = document.getElementById('progress-bar');
    const btnHitung = document.getElementById('btn-hitung');

    if (!rows.length || !btnHitung) return;

    function updateProgress() {
        let filledRows = 0;
        rows.forEach(function (row) {
            const selects = row.querySelectorAll('.score-select');
            const allFilled = Array.from(selects).every(function (sel) {
                return sel.value !== '';
            });
            if (allFilled) {
                filledRows++;
            }
        });

        const pct = total > 0 ? Math.round((filledRows / total) * 100) : 0;
        progressLabel.textContent = filledRows + ' dari ' + total + ' supplier terisi';
        progressBar.style.width = pct + '%';
        progressBar.setAttribute('aria-valuenow', pct);
        btnHitung.disabled = (filledRows < total);
    }

    document.querySelectorAll('.score-select').forEach(function (sel) {
        sel.addEventListener('change', updateProgress);
    });

    updateProgress();
});
</script>
@endpush
