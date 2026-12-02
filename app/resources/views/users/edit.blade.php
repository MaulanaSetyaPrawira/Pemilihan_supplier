@extends('layouts.app')

@section('title', 'Edit Akun')
@section('page_title', 'Edit Akun Pengguna')

@section('content')
<div class="surface-card p-4" style="max-width: 640px;">
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text"
                   name="name"
                   id="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $user->name) }}"
                   required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
            <input type="email"
                   name="email"
                   id="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $user->email) }}"
                   required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">Role Akses <span class="text-danger">*</span></label>
            <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (Akses Penuh &amp; Kelola Akun)</option>
                <option value="pemilik" @selected(old('role', $user->role) === 'pemilik')>Pemilik (Lihat Hasil TOPSIS &amp; Laporan)</option>
            </select>
            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <hr class="my-4">
        <p class="text-caption mb-3">
            Kosongkan kolom password di bawah jika tidak ingin mengubah password akun ini.
        </p>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <label for="password" class="form-label">Password Baru</label>
                <input type="password"
                       name="password"
                       id="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12 col-md-6">
                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                <input type="password"
                       name="password_confirmation"
                       id="password_confirmation"
                       class="form-control">
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="ph ph-floppy-disk"></i> Simpan Perubahan
            </button>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
