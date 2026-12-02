@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Utama')

@section('content')
@php
    use App\Support\FormatHelper;
@endphp

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="surface-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-caption mb-1">Total Supplier</div>
                    <div class="h1-page tabular-nums">{{ $totalSupplier }} Gudang</div>
                    <div class="text-caption mt-1">{{ $totalSupplierAktif }} aktif beroperasi</div>
                </div>
                <i class="ph ph-buildings" style="font-size: 26px; color: var(--color-primary);"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="surface-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-caption mb-1">Kriteria Penilaian</div>
                    <div class="h1-page tabular-nums">{{ $totalKriteria }} Kriteria</div>
                    <div class="text-caption mt-1">Skala Likert 1-5</div>
                </div>
                <i class="ph ph-sliders-horizontal" style="font-size: 26px; color: var(--color-primary);"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="surface-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-caption mb-1">Jenis Ikan Baku</div>
                    <div class="h1-page tabular-nums">{{ $totalJenisIkan }} Jenis</div>
                    <div class="text-caption mt-1">Kebutuhan ~3,5 ton/hari</div>
                </div>
                <i class="ph ph-clipboard-text" style="font-size: 26px; color: var(--color-primary);"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="surface-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-caption mb-1">Total Riwayat</div>
                    <div class="h1-page tabular-nums">{{ $totalSesi }} Sesi</div>
                    <div class="text-caption mt-1">
                        Terakhir diperbarui: {{ FormatHelper::tanggal($terakhirDiperbarui) }}
                    </div>
                </div>
                <i class="ph ph-chart-bar" style="font-size: 26px; color: var(--color-accent);"></i>
            </div>
        </div>
    </div>
</div>

<div class="surface-card">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h2-section mb-0">Ringkasan Rekomendasi Supplier Terbaru per Jenis Ikan</h2>
            <span class="text-caption">Terakhir diperbarui: {{ FormatHelper::tanggal($terakhirDiperbarui) }}</span>
        </div>
        @if (auth()->user()?->isAdmin())
            <a href="{{ route('penilaian.index') }}" class="btn btn-primary btn-sm">
                <i class="ph ph-plus"></i> Mulai Penilaian Baru
            </a>
        @else
            <a href="{{ route('hasil.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="ph ph-chart-bar"></i> Lihat Hasil &amp; Laporan
            </a>
        @endif
    </div>

    @if ($rekomendasiTerbaru->isEmpty())
        <div class="empty-state">
            <i class="ph-duotone ph-clipboard-text mb-2 d-block"></i>
            <h3 class="h3-table mb-1">Belum Ada Hasil Penilaian TOPSIS</h3>
            @if (auth()->user()?->isAdmin())
                <p class="mb-3">Mulai penilaian supplier berdasarkan jenis ikan untuk melihat rekomendasi peringkat terbaik.</p>
                <a href="{{ route('penilaian.index') }}" class="btn btn-primary">
                    <i class="ph ph-clipboard-text"></i> Input Penilaian TOPSIS
                </a>
            @else
                <p class="mb-0">Belum ada hasil perhitungan TOPSIS yang tersedia. Silakan hubungi Admin untuk melakukan penilaian.</p>
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover table-spk align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Jenis Ikan</th>
                        <th>Supplier Terbaik (Peringkat 1)</th>
                        <th class="text-end">Nilai Preferensi (Vi)</th>
                        <th>Periode</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rekomendasiTerbaru as $index => $item)
                        <tr>
                            <td class="tabular-nums">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $item->jenisIkan->nama_ikan ?? '-' }}</td>
                            <td>
                                <span class="badge-rank-1 me-1">#1</span>
                                <span class="fw-semibold">{{ $item->supplier->kode_supplier ?? '' }}</span>
                                {{ $item->supplier->nama_supplier ?? '-' }}
                            </td>
                            <td class="text-end tabular-nums fw-bold">{{ FormatHelper::angka($item->nilai_preferensi) }}</td>
                            <td>{{ $item->periode }}</td>
                            <td class="text-end">
                                <a href="{{ route('hasil.index', ['jenis_ikan_id' => $item->jenis_ikan_id, 'periode' => $item->periode]) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Lihat Peringkat
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
