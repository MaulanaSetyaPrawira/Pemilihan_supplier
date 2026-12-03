@extends('layouts.app')

@section('title', 'Kriteria & Bobot')
@section('page_title', 'Kriteria, Bobot Pemilik & Sub-Kriteria')

@section('content')
@php
    use App\Support\FormatHelper;
    $isPemilik = auth()->user()->isAdmin() || auth()->user()->isPemilik();
@endphp

@if (! $isPemilik)
    <div class="alert alert-info d-flex align-items-center gap-2 mb-3">
        <i class="ph ph-info" style="font-size: 20px;"></i>
        <span>Mode lihat saja. Perubahan skor bobot dan kriteria hanya dapat dilakukan oleh akun <strong>Admin</strong>.</span>
    </div>
@endif

<div class="surface-card mb-4">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h2-section mb-0">Daftar Kriteria Penilaian TOPSIS</h2>
            <span class="text-caption">
                Normalisasi otomatis: wj = sj / jumlah skor · Total Skor: <strong class="tabular-nums">{{ $totalSkor }}</strong>
                · Total Bobot: <strong class="tabular-nums">{{ FormatHelper::angka($totalBobot) }}</strong>
                · Terakhir diperbarui: {{ FormatHelper::tanggal($terakhirDiperbarui) }}
            </span>
        </div>
        @if ($isPemilik)
            <button type="button" class="btn btn-accent btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKriteria">
                <i class="ph ph-plus"></i> Tambah Kriteria
            </button>
        @endif
    </div>

    <form action="{{ route('kriteria.bobot') }}" method="POST">
        @csrf
        <div class="table-responsive">
            <table class="table table-spk align-middle">
                <thead>
                    <tr>
                        <th style="width: 70px;">Kode</th>
                        <th>Nama Kriteria</th>
                        <th style="width: 100px;">Tipe</th>
                        <th style="min-width: 215px;">Skor Pemilik (1-5)</th>
                        <th class="text-end" style="width: 170px;">Bobot Normalisasi (wj)</th>
                        <th class="text-end" style="width: 72px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kriterias as $kriteria)
                        <tr>
                            <td class="fw-bold">{{ $kriteria->kode_kriteria }}</td>
                            <td class="fw-semibold">{{ $kriteria->nama_kriteria }}</td>
                            <td>
                                @if ($kriteria->tipe === 'benefit')
                                    <span class="badge-benefit">Benefit</span>
                                @else
                                    <span class="badge-cost">Cost</span>
                                @endif
                            </td>
                            <td>
                                <select name="skor[{{ $kriteria->id }}]"
                                        class="form-select form-select-sm tabular-nums"
                                        @disabled(! $isPemilik)>
                                    @for ($s = 1; $s <= 5; $s++)
                                        <option value="{{ $s }}" @selected((int) old('skor.' . $kriteria->id, $kriteria->skor_kepentingan) === $s)>
                                            {{ $s }} - {{ match($s) { 1 => 'Sangat Rendah', 2 => 'Rendah', 3 => 'Cukup', 4 => 'Penting', 5 => 'Sangat Penting' } }}
                                        </option>
                                    @endfor
                                </select>
                            </td>
                            <td class="text-end tabular-nums fw-bold">
                                {{ FormatHelper::angka($kriteria->bobot_normalisasi) }}
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn-action-dots"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            aria-label="Menu aksi {{ $kriteria->kode_kriteria }}">
                                        <i class="ph ph-dots-three-vertical" style="font-size: 18px;"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <button type="button"
                                                    class="dropdown-item"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalSub{{ $kriteria->id }}">
                                                <i class="ph ph-info text-secondary"></i> Rubrik Skala (1-5)
                                            </button>
                                        </li>
                                        @if ($isPemilik)
                                            <li>
                                                <button type="button"
                                                        class="dropdown-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalEditKriteria{{ $kriteria->id }}">
                                                    <i class="ph ph-pencil-simple text-primary"></i> Edit Kriteria
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button"
                                                        class="dropdown-item text-danger"
                                                        onclick="document.getElementById('hapus-kriteria-{{ $kriteria->id }}').requestSubmit()">
                                                    <i class="ph ph-trash"></i> Hapus Kriteria
                                                </button>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($isPemilik)
            <div class="p-3 border-top d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="ph ph-check-circle"></i> Simpan Perubahan Bobot
                </button>
            </div>
        @endif
    </form>
</div>

<!-- Modal Rubrik Sub-Kriteria & Edit Kriteria -->
@foreach ($kriterias as $kriteria)
    <div class="modal fade" id="modalSub{{ $kriteria->id }}" tabindex="-1" aria-labelledby="modalSubLabel{{ $kriteria->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalSubLabel{{ $kriteria->id }}">
                        Rubrik Skala 1-5: {{ $kriteria->kode_kriteria }} - {{ $kriteria->nama_kriteria }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('kriteria.sub.update', $kriteria) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        @foreach ($kriteria->subKriterias as $sub)
                            <div class="mb-3">
                                <label class="form-label fw-semibold mb-1">Skor {{ $sub->nilai }}</label>
                                <input type="text"
                                       name="keterangan[{{ $sub->id }}]"
                                       value="{{ $sub->keterangan }}"
                                       class="form-control"
                                       @readonly(! $isPemilik)
                                       required>
                            </div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                        @if ($isPemilik)
                            <button type="submit" class="btn btn-primary">Simpan Rubrik</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($isPemilik)
        <div class="modal fade" id="modalEditKriteria{{ $kriteria->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Edit Kriteria {{ $kriteria->kode_kriteria }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form action="{{ route('kriteria.update', $kriteria) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Kode Kriteria</label>
                                <input type="text" name="kode_kriteria" value="{{ $kriteria->kode_kriteria }}" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Kriteria</label>
                                <input type="text" name="nama_kriteria" value="{{ $kriteria->nama_kriteria }}" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tipe</label>
                                <select name="tipe" class="form-select" required>
                                    <option value="benefit" @selected($kriteria->tipe === 'benefit')>Benefit (Semakin besar semakin baik)</option>
                                    <option value="cost" @selected($kriteria->tipe === 'cost')>Cost (Semakin kecil semakin baik)</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold">Skor Kepentingan (1-5)</label>
                                <input type="number" name="skor_kepentingan" min="1" max="5" value="{{ $kriteria->skor_kepentingan }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <form id="hapus-kriteria-{{ $kriteria->id }}" action="{{ route('kriteria.destroy', $kriteria) }}" method="POST" class="form-hapus d-none" data-label="kriteria {{ $kriteria->kode_kriteria }}">
            @csrf
            @method('DELETE')
        </form>
    @endif
@endforeach

@if ($isPemilik)
    <div class="modal fade" id="modalTambahKriteria" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Kriteria Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('kriteria.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kode Kriteria</label>
                            <input type="text" name="kode_kriteria" class="form-control" placeholder="C6" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Kriteria</label>
                            <input type="text" name="nama_kriteria" class="form-control" placeholder="Nama kriteria penilaian" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tipe</label>
                            <select name="tipe" class="form-select" required>
                                <option value="benefit">Benefit</option>
                                <option value="cost">Cost</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Skor Kepentingan (1-5)</label>
                            <input type="number" name="skor_kepentingan" min="1" max="5" value="3" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Kriteria</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection
