@extends('layouts.guest')

@section('title', '404 Halaman Tidak Ditemukan')

@section('content')
<div class="error-card">
    <i class="ph-duotone ph-magnifying-glass mb-2" style="font-size: 56px; color: var(--color-primary);"></i>
    <div class="error-code">404</div>
    <h1 class="h2-section mt-2 mb-2">Halaman Tidak Ditemukan</h1>
    <p class="text-muted mb-4">
        Halaman atau data yang Anda cari tidak tersedia atau telah dipindahkan.
    </p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        <i class="ph ph-house"></i> Kembali ke Dashboard
    </a>
</div>
@endsection
