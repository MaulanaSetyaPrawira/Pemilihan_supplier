@extends('layouts.app')

@section('title', 'Data Supplier')
@section('page_title', 'Data Supplier Gudang Muara Baru')

@section('content')
@php
    use App\Support\FormatHelper;
@endphp

<div class="surface-card p-3 mb-3">
    <form action="{{ route('suppliers.index') }}" method="GET" id="form-filter-supplier" class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <label for="cari" class="form-label text-caption mb-1">Cari Kode / Nama / Alamat / Telepon</label>
            <div class="search-autocomplete-wrap">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="ph ph-magnifying-glass"></i></span>
                    <input type="text"
                           id="cari"
                           name="cari"
                           value="{{ $cari }}"
                           class="form-control"
                           placeholder="Ketik kode, nama, atau alamat gudang..."
                           autocomplete="off">
                </div>
                <div id="search-suggestions" class="search-suggestions" role="listbox" aria-label="Saran supplier"></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <label for="jenis_ikan_id" class="form-label text-caption mb-1">Filter Jenis Ikan</label>
            <select id="jenis_ikan_id" name="jenis_ikan_id" class="form-select">
                <option value="">Semua Jenis Ikan</option>
                @foreach ($jenisIkans as $ikan)
                    <option value="{{ $ikan->id }}" @selected((string) $jenisIkanId === (string) $ikan->id)>
                        {{ $ikan->nama_ikan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label for="status" class="form-label text-caption mb-1">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua</option>
                <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-primary">
                <i class="ph ph-magnifying-glass"></i> Terapkan
            </button>
            <button type="button" class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#modalTambahSupplier">
                <i class="ph ph-plus"></i> Tambah Supplier
            </button>
        </div>
    </form>
</div>

<div class="surface-card">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="text-caption">
            Menampilkan <strong>{{ $suppliers->count() }}</strong> dari <strong>{{ $suppliers->total() }}</strong> supplier
            · Terakhir diperbarui: {{ FormatHelper::tanggal($terakhirDiperbarui) }}
        </div>
        @if ($cari !== '' || ! empty($jenisIkanId) || ! empty($status))
            <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-outline-secondary">Reset Filter</a>
        @endif
    </div>

    @if ($suppliers->isEmpty())
        <div class="empty-state">
            <i class="ph-duotone ph-buildings mb-2 d-block"></i>
            <h3 class="h3-table mb-1">Data Supplier Tidak Ditemukan</h3>
            <p class="mb-3">Tidak ada data supplier yang sesuai dengan filter pencarian atau belum ada data terdaftar.</p>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahSupplier">
                <i class="ph ph-plus"></i> Tambah Supplier Baru
            </button>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-spk align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Supplier</th>
                        <th>Kontak &amp; Alamat</th>
                        <th>Jenis Ikan Tersedia</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 72px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suppliers as $supplier)
                        <tr>
                            <td class="fw-bold tabular-nums">{{ $supplier->kode_supplier }}</td>
                            <td class="fw-semibold">{{ $supplier->nama_supplier }}</td>
                            <td>
                                <div>{{ $supplier->no_telepon }}</div>
                                <div class="text-caption">{{ $supplier->alamat }}</div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach ($supplier->jenisIkans as $ikan)
                                        <span class="badge bg-light text-dark border">{{ $ikan->nama_ikan }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                @if ($supplier->status === 'aktif')
                                    <span class="badge-benefit">Aktif</span>
                                @else
                                    <span class="badge-danger-soft">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn-action-dots"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            aria-label="Menu aksi {{ $supplier->nama_supplier }}">
                                        <i class="ph ph-dots-three-vertical" style="font-size: 18px;"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <button type="button"
                                                    class="dropdown-item btn-edit-supplier"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditSupplier"
                                                    data-url="{{ route('suppliers.update', $supplier) }}"
                                                    data-kode="{{ $supplier->kode_supplier }}"
                                                    data-nama="{{ $supplier->nama_supplier }}"
                                                    data-telepon="{{ $supplier->no_telepon }}"
                                                    data-alamat="{{ $supplier->alamat }}"
                                                    data-status="{{ $supplier->status }}"
                                                    data-ikans='@json($supplier->jenisIkans->pluck("id")->values())'>
                                                <i class="ph ph-pencil-simple text-primary"></i> Edit
                                            </button>
                                        </li>
                                        <li>
                                            <form action="{{ route('suppliers.destroy', $supplier) }}"
                                                  method="POST"
                                                  class="form-hapus"
                                                  data-label="supplier {{ $supplier->nama_supplier }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="ph ph-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($suppliers->hasPages())
            <div class="p-3 border-top">
                {{ $suppliers->links('pagination::bootstrap-5') }}
            </div>
        @endif
    @endif
</div>

<!-- Modal Tambah Supplier -->
<div class="modal fade" id="modalTambahSupplier" tabindex="-1" aria-labelledby="modalTambahSupplierLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTambahSupplierLabel">Tambah Supplier Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="add_kode_supplier" class="form-label fw-semibold">Kode Supplier <span class="text-danger">*</span></label>
                            <input type="text" id="add_kode_supplier" name="kode_supplier" class="form-control" placeholder="S26" maxlength="10" required>
                        </div>
                        <div class="col-12 col-md-8">
                            <label for="add_nama_supplier" class="form-label fw-semibold">Nama Supplier / Gudang <span class="text-danger">*</span></label>
                            <input type="text" id="add_nama_supplier" name="nama_supplier" class="form-control" placeholder="Nama gudang atau perusahaan supplier" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="add_no_telepon" class="form-label fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" id="add_no_telepon" name="no_telepon" class="form-control" placeholder="+62 812-xxxx-xxxx" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="add_status" class="form-label fw-semibold">Status Operasional <span class="text-danger">*</span></label>
                            <select id="add_status" name="status" class="form-select" required>
                                <option value="aktif" selected>Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="add_alamat" class="form-label fw-semibold">Alamat Gudang <span class="text-danger">*</span></label>
                            <input type="text" id="add_alamat" name="alamat" class="form-control" placeholder="Alamat lengkap gudang Muara Baru" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold d-block">Ketersediaan Jenis Ikan <span class="text-danger">*</span></label>
                            <div class="row g-2 p-3 border rounded bg-light">
                                @foreach ($jenisIkans as $ikan)
                                    <div class="col-6 col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="jenis_ikan_ids[]" value="{{ $ikan->id }}" id="add_ikan_{{ $ikan->id }}">
                                            <label class="form-check-label" for="add_ikan_{{ $ikan->id }}">{{ $ikan->nama_ikan }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ph ph-check-circle"></i> Simpan Supplier
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Supplier -->
<div class="modal fade" id="modalEditSupplier" tabindex="-1" aria-labelledby="modalEditSupplierLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalEditSupplierLabel">Edit Data Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="form-edit-supplier" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="edit_kode_supplier" class="form-label fw-semibold">Kode Supplier <span class="text-danger">*</span></label>
                            <input type="text" id="edit_kode_supplier" name="kode_supplier" class="form-control" maxlength="10" required>
                        </div>
                        <div class="col-12 col-md-8">
                            <label for="edit_nama_supplier" class="form-label fw-semibold">Nama Supplier / Gudang <span class="text-danger">*</span></label>
                            <input type="text" id="edit_nama_supplier" name="nama_supplier" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_no_telepon" class="form-label fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" id="edit_no_telepon" name="no_telepon" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_status" class="form-label fw-semibold">Status Operasional <span class="text-danger">*</span></label>
                            <select id="edit_status" name="status" class="form-select" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="edit_alamat" class="form-label fw-semibold">Alamat Gudang <span class="text-danger">*</span></label>
                            <input type="text" id="edit_alamat" name="alamat" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold d-block">Ketersediaan Jenis Ikan <span class="text-danger">*</span></label>
                            <div class="row g-2 p-3 border rounded bg-light">
                                @foreach ($jenisIkans as $ikan)
                                    <div class="col-6 col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input edit-ikan-check" type="checkbox" name="jenis_ikan_ids[]" value="{{ $ikan->id }}" id="edit_ikan_{{ $ikan->id }}">
                                            <label class="form-check-label" for="edit_ikan_{{ $ikan->id }}">{{ $ikan->nama_ikan }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ph ph-check-circle"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Live Search Autocomplete (minimal 2 karakter)
    const searchInput = document.getElementById('cari');
    const suggestBox = document.getElementById('search-suggestions');
    const filterForm = document.getElementById('form-filter-supplier');
    let debounceTimer = null;

    if (searchInput && suggestBox && filterForm) {
        searchInput.addEventListener('input', function () {
            const q = searchInput.value.trim();
            clearTimeout(debounceTimer);

            if (q.length < 2) {
                suggestBox.classList.remove('show');
                suggestBox.innerHTML = '';
                return;
            }

            debounceTimer = setTimeout(function () {
                fetch(@json(route('suppliers.suggest')) + '?q=' + encodeURIComponent(q), {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(function (res) { return res.json(); })
                    .then(function (items) {
                        if (!items.length) {
                            suggestBox.innerHTML = '<div class="search-suggestion-item text-muted">Tidak ada saran yang cocok</div>';
                            suggestBox.classList.add('show');
                            return;
                        }

                        suggestBox.innerHTML = items.map(function (item) {
                            return '<div class="search-suggestion-item" data-val="' + item.kode_supplier + '">' +
                                '<div><strong>' + item.kode_supplier + '</strong> - ' + item.nama_supplier + '</div>' +
                                '<span class="text-caption">Pilih</span>' +
                            '</div>';
                        }).join('');

                        suggestBox.querySelectorAll('.search-suggestion-item[data-val]').forEach(function (el) {
                            el.addEventListener('click', function () {
                                searchInput.value = el.dataset.val;
                                suggestBox.classList.remove('show');
                                filterForm.submit();
                            });
                        });

                        suggestBox.classList.add('show');
                    })
                    .catch(function () {
                        suggestBox.classList.remove('show');
                    });
            }, 220);
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.search-autocomplete-wrap')) {
                suggestBox.classList.remove('show');
            }
        });
    }

    // Populate Modal Edit Supplier
    const editForm = document.getElementById('form-edit-supplier');
    document.querySelectorAll('.btn-edit-supplier').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!editForm) return;
            editForm.action = btn.dataset.url;
            document.getElementById('edit_kode_supplier').value = btn.dataset.kode || '';
            document.getElementById('edit_nama_supplier').value = btn.dataset.nama || '';
            document.getElementById('edit_no_telepon').value = btn.dataset.telepon || '';
            document.getElementById('edit_alamat').value = btn.dataset.alamat || '';
            document.getElementById('edit_status').value = btn.dataset.status || 'aktif';

            let ikanIds = [];
            try {
                ikanIds = JSON.parse(btn.dataset.ikans || '[]');
            } catch (e) {
                ikanIds = [];
            }

            document.querySelectorAll('.edit-ikan-check').forEach(function (cb) {
                cb.checked = ikanIds.includes(parseInt(cb.value, 10));
            });
        });
    });
});
</script>
@endpush
