<a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <i class="ph ph-house"></i>
    <span>Dashboard</span>
</a>

@if (auth()->user()?->isAdmin())
    <a href="{{ route('suppliers.index') }}" class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
        <i class="ph ph-buildings"></i>
        <span>Data Supplier</span>
    </a>
@endif

<a href="{{ route('kriteria.index') }}" class="sidebar-link {{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
    <i class="ph ph-sliders-horizontal"></i>
    <span>Kriteria &amp; Bobot</span>
</a>

@if (auth()->user()?->isAdmin())
    <a href="{{ route('penilaian.index') }}" class="sidebar-link {{ request()->routeIs('penilaian.*') ? 'active' : '' }}">
        <i class="ph ph-clipboard-text"></i>
        <span>Penilaian TOPSIS</span>
    </a>
@endif

<a href="{{ route('hasil.index') }}" class="sidebar-link {{ request()->routeIs('hasil.*') ? 'active' : '' }}">
    <i class="ph ph-chart-bar"></i>
    <span>Hasil &amp; Laporan</span>
</a>

@if (auth()->user()?->isAdmin())
    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="ph ph-users"></i>
        <span>Kelola Akun</span>
    </a>
@endif
