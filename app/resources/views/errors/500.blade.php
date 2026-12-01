@extends('layouts.guest')

@section('title', '500 Kesalahan Server')

@section('content')
<div class="error-card">
    <i class="ph-duotone ph-warning-octagon mb-2" style="font-size: 56px; color: var(--color-danger);"></i>
    <div class="error-code">500</div>
    <h1 class="h2-section mt-2 mb-2">Terjadi Gangguan Sistem</h1>
    <p class="text-muted mb-4">
        Sistem mengalami kendala saat memproses permintaan Anda, silakan coba kembali beberapa saat lagi.
    </p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        <i class="ph ph-house"></i> Kembali ke Dashboard
    </a>
</div>
@endsection
