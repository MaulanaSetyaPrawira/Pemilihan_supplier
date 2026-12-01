@extends('layouts.guest')

@section('title', '403 Akses Ditolak')

@section('content')
<div class="error-card">
    <i class="ph-duotone ph-shield-warning mb-2" style="font-size: 56px; color: var(--color-danger);"></i>
    <div class="error-code">403</div>
    <h1 class="h2-section mt-2 mb-2">Akses Ditolak</h1>
    <p class="text-muted mb-4">
        Anda tidak memiliki hak akses yang sesuai untuk membuka atau mengubah halaman ini.
    </p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        <i class="ph ph-house"></i> Kembali ke Dashboard
    </a>
</div>
@endsection
