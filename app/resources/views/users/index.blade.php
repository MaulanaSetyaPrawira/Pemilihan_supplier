@extends('layouts.app')

@section('title', 'Kelola Akun')
@section('page_title', 'Pengelolaan Akun Pengguna')

@section('content')
<div class="surface-card mb-3 p-3">
    <form action="{{ route('users.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-12 col-md-5">
            <label for="cari" class="form-label mb-1">Cari Akun</label>
            <input type="text"
                   name="cari"
                   id="cari"
                   class="form-control form-control-sm"
                   value="{{ $cari }}"
                   placeholder="Cari nama atau email...">
        </div>
        <div class="col-6 col-md-3">
            <label for="role" class="form-label mb-1">Filter Role</label>
            <select name="role" id="role" class="form-select form-select-sm">
                <option value="">Semua Role</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
                <option value="pemilik" @selected($role === 'pemilik')>Pemilik</option>
            </select>
        </div>
        <div class="col-6 col-md-4 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-outline-primary btn-sm">
                <i class="ph ph-magnifying-glass"></i> Cari
            </button>
            @if ($cari !== '' || ! empty($role))
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
                    Reset
                </a>
            @endif
            <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
                <i class="ph ph-user-plus"></i> Tambah Akun
            </a>
        </div>
    </form>
</div>

<div class="surface-card">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h2 class="h2-section mb-0">Daftar Akun Terdaftar</h2>
            <span class="text-caption">Total {{ $users->total() }} akun · Pengelolaan penuh oleh Admin</span>
        </div>
    </div>

    @if ($users->isEmpty())
        <div class="empty-state">
            <i class="ph-duotone ph-users mb-2 d-block"></i>
            <h3 class="h3-table mb-1">Tidak Ada Akun Ditemukan</h3>
            <p class="mb-3">Belum ada akun yang sesuai dengan kata kunci pencarian.</p>
            <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
                <i class="ph ph-user-plus"></i> Tambah Akun Baru
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover table-spk align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th style="width: 130px;">Role</th>
                        <th class="text-end" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $index => $user)
                        <tr>
                            <td class="tabular-nums">{{ $users->firstItem() + $index }}</td>
                            <td class="fw-semibold">
                                {{ $user->name }}
                                @if ($user->id === auth()->id())
                                    <span class="badge text-bg-light border ms-1">Anda</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->isAdmin())
                                    <span class="badge text-bg-primary">Admin</span>
                                @else
                                    <span class="badge text-bg-secondary">Pemilik</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Edit Akun">
                                        <i class="ph ph-pencil-simple"></i> Edit
                                    </a>
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user) }}"
                                              method="POST"
                                              class="d-inline form-hapus"
                                              data-label="akun {{ $user->name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Akun">
                                                <i class="ph ph-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="p-3 border-top">
                {{ $users->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
