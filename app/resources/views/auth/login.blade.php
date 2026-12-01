@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="login-card">
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center rounded mb-2" style="width: 48px; height: 48px; background-color: var(--color-primary); color: #FFFFFF;">
            <i class="ph ph-buildings" style="font-size: 24px;"></i>
        </div>
        <h1 class="h2-section mb-1">SPK Pemilihan Supplier</h1>
        <p class="text-caption mb-0">Rumah Cue Pasar Kebayoran Lama · Metode TOPSIS</p>
    </div>

    @if (session('warning'))
        <div class="alert alert-warning py-2 small" role="alert">
            <i class="ph ph-warning-circle me-1"></i> {{ session('warning') }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success py-2 small" role="alert">
            <i class="ph ph-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nama@rumahcue.id"
                   required
                   autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Kata Sandi</label>
            <div class="password-wrapper">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan kata sandi"
                       required>
                <button type="button" class="password-toggle-btn" data-target="password" aria-label="Lihat kata sandi">
                    <i class="ph ph-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Ingat sesi saya</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="ph ph-sign-in"></i>
            Masuk ke Sistem
        </button>
    </form>
</div>
@endsection
