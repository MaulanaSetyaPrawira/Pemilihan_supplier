@extends('layouts.guest')

@section('title', '419 Sesi Kedaluwarsa')

@section('content')
<div class="error-card">
    <i class="ph-duotone ph-clock-countdown mb-2" style="font-size: 56px; color: var(--color-warning);"></i>
    <div class="error-code">419</div>
    <h1 class="h2-section mt-2 mb-2">Sesi Halaman Kedaluwarsa</h1>
    <p class="text-muted mb-4">
        Token keamanan halaman telah berakhir, silakan muat ulang dan kirim formulir kembali.
    </p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        <i class="ph ph-house"></i> Kembali ke Dashboard
    </a>
</div>
@endsection
