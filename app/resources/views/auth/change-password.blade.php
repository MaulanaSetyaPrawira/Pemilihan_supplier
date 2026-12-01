@extends('layouts.app')

@section('title', 'Ganti Password')
@section('page_title', 'Ganti Password')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5">
        <div class="surface-card p-4">
            <h2 class="h2-section mb-3">Ubah Kata Sandi Akun</h2>
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="current_password" class="form-label fw-semibold">Kata Sandi Saat Ini</label>
                    <div class="password-wrapper">
                        <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="Masukkan kata sandi saat ini" required>
                        <button type="button" class="password-toggle-btn" data-target="current_password" aria-label="Lihat kata sandi">
                            <i class="ph ph-eye"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Kata Sandi Baru</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                        <button type="button" class="password-toggle-btn" data-target="password" aria-label="Lihat kata sandi">
                            <i class="ph ph-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                    <div class="password-wrapper">
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru" required>
                        <button type="button" class="password-toggle-btn" data-target="password_confirmation" aria-label="Lihat kata sandi">
                            <i class="ph ph-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="ph ph-check-circle"></i> Simpan Password
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
