<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · SPK Rumah Cue</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fonts/400.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fonts/500.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fonts/600.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fonts/700.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/phosphor/regular/style.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/phosphor/duotone/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <!-- Sidebar Desktop -->
    <aside class="app-sidebar" aria-label="Navigasi Utama">
        <div class="sidebar-brand">
            <div class="sidebar-brand-title">SPK Rumah Cue</div>
            <div class="sidebar-brand-sub">Pemilihan Supplier TOPSIS</div>
        </div>
        <nav class="sidebar-nav">
            @include('layouts.partials.nav-links')
        </nav>
    </aside>

    <!-- Offcanvas Sidebar Mobile -->
    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="background-color: var(--color-primary); width: 250px;">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title fw-bold" id="mobileSidebarLabel">SPK Rumah Cue</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body p-2">
            @include('layouts.partials.nav-links')
        </div>
    </div>

    <div class="app-main-wrapper">
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka Menu">
                    <i class="ph ph-list"></i>
                </button>
                <h1 class="h1-page">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="text-caption d-none d-sm-inline">
                    <strong>{{ auth()->user()->name }}</strong>
                    ({{ auth()->user()->isPemilik() ? 'Pemilik' : 'Admin' }})
                </span>
                <a href="{{ route('password.change') }}" class="btn btn-sm btn-outline-secondary" title="Ganti Password">
                    <i class="ph ph-key"></i>
                    <span class="d-none d-md-inline">Ganti Password</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="ph ph-sign-out"></i>
                        <span class="d-none d-md-inline">Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="app-content">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong><i class="ph ph-warning-circle me-1"></i> Periksa kembali isian formulir:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if (session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: @json(session('success')),
            showConfirmButton: false,
            timer: 3200,
            timerProgressBar: true
        });
    @endif

    @if (session('error'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: @json(session('error')),
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true
        });
    @endif

    @if (session('warning'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'warning',
            title: @json(session('warning')),
            showConfirmButton: false,
            timer: 3800,
            timerProgressBar: true
        });
    @endif

    document.querySelectorAll('.form-hapus').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const label = form.dataset.label || 'data ini';
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: 'Apakah Anda yakin ingin menghapus ' + label + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#B91C1C',
                cancelButtonColor: '#64748B',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Penanda visual saat dropdown select dibuka
    document.querySelectorAll('select.form-select').forEach(function (sel) {
        sel.addEventListener('mousedown', function () {
            sel.classList.add('select-open');
        });
        sel.addEventListener('change', function () {
            sel.classList.remove('select-open');
        });
        sel.addEventListener('blur', function () {
            sel.classList.remove('select-open');
        });
    });

    // Toggle lihat/sembunyikan kata sandi
    document.querySelectorAll('.password-toggle-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.dataset.target;
            const input = document.getElementById(targetId);
            const icon = btn.querySelector('i');
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('ph-eye');
                icon.classList.add('ph-eye-slash');
                btn.setAttribute('aria-label', 'Sembunyikan kata sandi');
            } else {
                input.type = 'password';
                icon.classList.remove('ph-eye-slash');
                icon.classList.add('ph-eye');
                btn.setAttribute('aria-label', 'Lihat kata sandi');
            }
        });
    });
});
</script>
@stack('scripts')
</body>
</html>
