@extends('layouts.app')

@section('title', 'Hasil & Laporan')
@section('page_title', 'Hasil Perhitungan & Peringkat TOPSIS')

@section('content')
@php
    use App\Support\FormatHelper;
    $terbaik = $hasilList->first();
@endphp

<div class="surface-card p-3 mb-3">
    <form action="{{ route('hasil.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <label for="jenis_ikan_id" class="form-label text-caption mb-1">Filter Jenis Ikan</label>
            <select id="jenis_ikan_id" name="jenis_ikan_id" class="form-select">
                <option value="">Semua Jenis Ikan</option>
                @foreach ($jenisIkans as $ikan)
                    <option value="{{ $ikan->id }}" @selected((string) $filterIkanId === (string) $ikan->id)>
                        {{ $ikan->nama_ikan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-4">
            <label for="periode" class="form-label text-caption mb-1">Filter Periode</label>
            <select id="periode" name="periode" class="form-select">
                <option value="">Semua Periode</option>
                @foreach ($semuaPeriode as $p)
                    <option value="{{ $p }}" @selected($filterPeriode === $p)>{{ $p }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-4 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-primary">
                <i class="ph ph-magnifying-glass"></i> Tampilkan
            </button>
            @if ($hasilList->isNotEmpty())
                <a href="{{ route('laporan.cetak-pdf', ['jenis_ikan_id' => $selectedIkanId, 'periode' => $selectedPeriode]) }}"
                   target="_blank"
                   rel="noopener"
                   class="btn btn-accent">
                    <i class="ph ph-printer"></i> Cetak PDF
                </a>
            @endif
        </div>
    </form>
</div>

@if ($hasilList->isEmpty())
    <div class="surface-card empty-state">
        <i class="ph-duotone ph-chart-bar mb-2 d-block"></i>
        <h3 class="h3-table mb-1">Belum Ada Hasil Perhitungan TOPSIS</h3>
        <p class="mb-3">Belum ada sesi penilaian yang sesuai filter atau belum ada perhitungan TOPSIS yang disimpan.</p>
        @if (auth()->user()?->isAdmin())
            <a href="{{ route('penilaian.index') }}" class="btn btn-primary">
                <i class="ph ph-clipboard-text"></i> Mulai Penilaian TOPSIS
            </a>
        @endif
    </div>
@else
    <!-- Kartu Kesimpulan -->
    @if ($terbaik)
        <div class="surface-card p-3 mb-3 border-start border-4" style="border-left-color: var(--color-accent) !important;">
            <div class="row align-items-center g-2">
                <div class="col-12 col-md-8">
                    <span class="badge-rank-1 mb-2 d-inline-block">Rekomendasi Terbaik #1</span>
                    <h2 class="h2-section mb-1">
                        {{ $terbaik->supplier->kode_supplier ?? '' }} - {{ $terbaik->supplier->nama_supplier ?? '-' }}
                    </h2>
                    <div class="text-caption">
                        Jenis Ikan: <strong>{{ $selectedIkan->nama_ikan ?? '-' }}</strong>
                        · Periode: <strong>{{ $selectedPeriode }}</strong>
                        · Terakhir diperbarui: {{ FormatHelper::tanggal($tanggalHitung) }}
                    </div>
                    <div class="text-caption mt-1">
                        <i class="ph ph-map-pin"></i> {{ $terbaik->supplier->alamat ?? '-' }}
                        · <i class="ph ph-phone"></i> <strong>{{ $terbaik->supplier->no_telepon ?? '-' }}</strong>
                    </div>
                </div>
                <div class="col-12 col-md-4 text-md-end">
                    <div class="text-caption">Nilai Preferensi (Vi)</div>
                    <div class="h1-page tabular-nums" style="color: var(--color-primary);">
                        {{ FormatHelper::angka($terbaik->nilai_preferensi) }}
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Tabel Peringkat Akhir -->
    <div class="surface-card mb-3">
        <div class="p-3 border-bottom">
            <h2 class="h2-section mb-0">Tabel Peringkat Akhir Supplier ({{ $selectedIkan->nama_ikan ?? '-' }} · {{ $selectedPeriode }})</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-spk align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 90px;">Peringkat</th>
                        <th>Kode</th>
                        <th>Nama Supplier</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th class="text-end">Jarak Ideal Positif (Di+)</th>
                        <th class="text-end">Jarak Ideal Negatif (Di-)</th>
                        <th class="text-end">Nilai Preferensi (Vi)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasilList as $row)
                        <tr class="{{ $row->peringkat === 1 ? 'row-rank-1' : '' }}">
                            <td class="tabular-nums">
                                @if ($row->peringkat === 1)
                                    <span class="badge-rank-1">#1</span>
                                @else
                                    #{{ $row->peringkat }}
                                @endif
                            </td>
                            <td class="tabular-nums">{{ $row->supplier->kode_supplier ?? '-' }}</td>
                            <td class="fw-semibold">{{ $row->supplier->nama_supplier ?? '-' }}</td>
                            <td class="text-caption">{{ $row->supplier->alamat ?? '-' }}</td>
                            <td class="tabular-nums text-nowrap">{{ $row->supplier->no_telepon ?? '-' }}</td>
                            <td class="text-end tabular-nums">{{ FormatHelper::angka($row->d_plus) }}</td>
                            <td class="text-end tabular-nums">{{ FormatHelper::angka($row->d_minus) }}</td>
                            <td class="text-end tabular-nums fw-bold">{{ FormatHelper::angka($row->nilai_preferensi) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Snapshot Bobot Historis -->
    @if (! empty($bobotSnapshot))
        <div class="surface-card p-3 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <h3 class="h3-table mb-0">Snapshot Bobot yang Digunakan</h3>
                <span class="text-caption">Dihitung pada: {{ FormatHelper::tanggal($tanggalHitung) }}</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($bobotSnapshot as $kode => $info)
                    <span class="badge bg-light text-dark border p-2 tabular-nums">
                        <strong>{{ $kode }}</strong> ({{ ucfirst($info['tipe'] ?? 'benefit') }}):
                        Skor {{ $info['skor_kepentingan'] ?? '-' }} / Bobot {{ FormatHelper::angka($info['bobot_normalisasi'] ?? 0) }}
                    </span>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Tahapan Perhitungan TOPSIS (Collapsible Accordion) -->
    @if ($detailTopsis)
        <div class="surface-card p-3 mb-3">
            <h2 class="h2-section mb-3">Tahapan Perhitungan Metode TOPSIS</h2>
            <div class="accordion" id="accordionTopsis">
                <!-- 1. Matriks X -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#stepMatriksX">
                            1. Matriks Keputusan (X)
                        </button>
                    </h2>
                    <div id="stepMatriksX" class="accordion-collapse collapse show" data-bs-parent="#accordionTopsis">
                        <div class="accordion-body">
                            <p class="text-caption mb-2">Matriks X berisi nilai kinerja mentah skala 1-5 setiap supplier pada masing-masing kriteria.</p>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0 tabular-nums">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Kode</th>
                                            @foreach ($detailTopsis['kriterias'] as $k)
                                                <th class="text-end">{{ $k['kode_kriteria'] }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($detailTopsis['suppliers'] as $sid => $sup)
                                            <tr>
                                                <td class="fw-semibold">{{ $sup['kode_supplier'] }}</td>
                                                @foreach ($detailTopsis['kriterias'] as $k)
                                                    <td class="text-end">{{ $detailTopsis['matriksX'][$sid][$k['kode_kriteria']] }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Matriks R -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#stepMatriksR">
                            2. Matriks Ternormalisasi (R) &amp; Pembagi
                        </button>
                    </h2>
                    <div id="stepMatriksR" class="accordion-collapse collapse" data-bs-parent="#accordionTopsis">
                        <div class="accordion-body">
                            <p class="text-caption mb-2">Setiap nilai kriteria dibagi akar jumlah kuadrat kolomnya agar seluruh kriteria memiliki skala yang sebanding.</p>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0 tabular-nums">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Kode</th>
                                            @foreach ($detailTopsis['kriterias'] as $k)
                                                <th class="text-end">{{ $k['kode_kriteria'] }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="table-secondary fw-semibold">
                                            <td>Pembagi</td>
                                            @foreach ($detailTopsis['kriterias'] as $k)
                                                <td class="text-end">{{ FormatHelper::angka($detailTopsis['pembagi'][$k['kode_kriteria']]) }}</td>
                                            @endforeach
                                        </tr>
                                        @foreach ($detailTopsis['suppliers'] as $sid => $sup)
                                            <tr>
                                                <td class="fw-semibold">{{ $sup['kode_supplier'] }}</td>
                                                @foreach ($detailTopsis['kriterias'] as $k)
                                                    <td class="text-end">{{ FormatHelper::angka($detailTopsis['matriksR'][$sid][$k['kode_kriteria']]) }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Matriks Y -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#stepMatriksY">
                            3. Matriks Ternormalisasi Terbobot (Y)
                        </button>
                    </h2>
                    <div id="stepMatriksY" class="accordion-collapse collapse" data-bs-parent="#accordionTopsis">
                        <div class="accordion-body">
                            <p class="text-caption mb-2">Matriks Y diperoleh dengan mengalikan setiap elemen matriks R terhadap bobot normalisasi kriteria (wj).</p>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0 tabular-nums">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Kode</th>
                                            @foreach ($detailTopsis['kriterias'] as $k)
                                                <th class="text-end">{{ $k['kode_kriteria'] }} ({{ FormatHelper::angka($k['bobot_normalisasi'], 2) }})</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($detailTopsis['suppliers'] as $sid => $sup)
                                            <tr>
                                                <td class="fw-semibold">{{ $sup['kode_supplier'] }}</td>
                                                @foreach ($detailTopsis['kriterias'] as $k)
                                                    <td class="text-end">{{ FormatHelper::angka($detailTopsis['matriksY'][$sid][$k['kode_kriteria']]) }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Solusi Ideal A+ dan A- -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#stepIdeal">
                            4. Solusi Ideal Positif (A+) dan Solusi Ideal Negatif (A-)
                        </button>
                    </h2>
                    <div id="stepIdeal" class="accordion-collapse collapse" data-bs-parent="#accordionTopsis">
                        <div class="accordion-body">
                            <p class="text-caption mb-2">Kriteria Benefit mengambil nilai maksimum untuk A+ dan minimum untuk A-, sedangkan kriteria Cost berlaku sebaliknya.</p>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0 tabular-nums">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Solusi Ideal</th>
                                            @foreach ($detailTopsis['kriterias'] as $k)
                                                <th class="text-end">{{ $k['kode_kriteria'] }} ({{ ucfirst($k['tipe']) }})</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-semibold">A+ (Positif)</td>
                                            @foreach ($detailTopsis['kriterias'] as $k)
                                                <td class="text-end">{{ FormatHelper::angka($detailTopsis['a_plus'][$k['kode_kriteria']]) }}</td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">A- (Negatif)</td>
                                            @foreach ($detailTopsis['kriterias'] as $k)
                                                <td class="text-end">{{ FormatHelper::angka($detailTopsis['a_minus'][$k['kode_kriteria']]) }}</td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 5. Jarak D & Nilai V -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#stepJarakV">
                            5. Jarak Solusi Ideal (Di+, Di-) &amp; Nilai Preferensi (Vi)
                        </button>
                    </h2>
                    <div id="stepJarakV" class="accordion-collapse collapse" data-bs-parent="#accordionTopsis">
                        <div class="accordion-body">
                            <p class="text-caption mb-2">Nilai preferensi Vi dihitung dari rasio jarak terhadap solusi ideal negatif dibagi jumlah jarak positif dan negatif.</p>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0 tabular-nums">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Peringkat</th>
                                            <th>Kode</th>
                                            <th>Nama Supplier</th>
                                            <th class="text-end">Di+</th>
                                            <th class="text-end">Di-</th>
                                            <th class="text-end">Vi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($detailTopsis['hasil'] as $h)
                                            <tr>
                                                <td>#{{ $h['peringkat'] }}</td>
                                                <td class="fw-semibold">{{ $h['kode_supplier'] }}</td>
                                                <td>{{ $h['nama_supplier'] }}</td>
                                                <td class="text-end">{{ FormatHelper::angka($h['d_plus']) }}</td>
                                                <td class="text-end">{{ FormatHelper::angka($h['d_minus']) }}</td>
                                                <td class="text-end fw-bold">{{ FormatHelper::angka($h['nilai_preferensi']) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Riwayat Sesi Penilaian -->
    <div class="surface-card">
        <div class="p-3 border-bottom">
            <h3 class="h3-table mb-0">Riwayat Sesi Perhitungan TOPSIS</h3>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-spk align-middle mb-0">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Jenis Ikan</th>
                        <th class="text-end">Jumlah Supplier</th>
                        <th>Terakhir Diperbarui</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayatSesi as $sesi)
                        <tr>
                            <td class="fw-semibold">{{ $sesi->periode }}</td>
                            <td>{{ $sesi->jenisIkan->nama_ikan ?? '-' }}</td>
                            <td class="text-end tabular-nums">{{ $sesi->jumlah_supplier }}</td>
                            <td>{{ FormatHelper::tanggal($sesi->terakhir_diperbarui) }}</td>
                            <td class="text-end">
                                <a href="{{ route('hasil.index', ['jenis_ikan_id' => $sesi->jenis_ikan_id, 'periode' => $sesi->periode]) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Lihat Hasil
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
