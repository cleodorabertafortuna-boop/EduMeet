<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — EduMeet</title>
    @include('partials.head')
</head>
<body>
@php $isAdmin = auth()->user()->isAdmin(); @endphp
<div class="dash">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ route('home') }}"><div class="brand-mark"><i class="bi bi-mortarboard-fill"></i></div><span>Edu<em>Meet</em></span></a>

        @if($isAdmin)
            <div class="side-label">Menu Admin</div>
            <a class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a class="side-link {{ request()->routeIs('admin.seminars.*') ? 'active' : '' }}" href="{{ route('admin.seminars.index') }}"><i class="bi bi-calendar2-event-fill"></i> Manajemen Seminar</a>
            <a class="side-link {{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}" href="{{ route('admin.registrations.index') }}"><i class="bi bi-people-fill"></i> Data Peserta & Verifikasi</a>
            <a class="side-link {{ request()->routeIs('admin.certificates.*') ? 'active' : '' }}" href="{{ route('admin.certificates.index') }}"><i class="bi bi-award-fill"></i> Manajemen Sertifikat</a>
            <a class="side-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}"><i class="bi bi-bar-chart-line-fill"></i> Laporan Seminar</a>
        @else
            <div class="side-label">Menu Peserta</div>
            <a class="side-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a class="side-link {{ request()->routeIs('seminars.*') ? 'active' : '' }}" href="{{ route('seminars.index') }}"><i class="bi bi-search"></i> Daftar Seminar</a>
            <a class="side-link {{ request()->routeIs('user.registrations.*') ? 'active' : '' }}" href="{{ route('user.registrations.index') }}"><i class="bi bi-clipboard2-check-fill"></i> Status Pendaftaran</a>
            <a class="side-link {{ request()->routeIs('user.history') ? 'active' : '' }}" href="{{ route('user.history') }}"><i class="bi bi-clock-history"></i> Riwayat Seminar</a>
            <a class="side-link {{ request()->routeIs('user.certificates.*') ? 'active' : '' }}" href="{{ route('user.certificates.index') }}"><i class="bi bi-award-fill"></i> Sertifikat Saya</a>
        @endif

        <div class="side-label">Akun</div>
        <a class="side-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear"></i> Pengaturan Profil</a>
        <a class="side-link" href="{{ route('home') }}"><i class="bi bi-house-door-fill"></i> Ke Website</a>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">@csrf
            <button class="side-link w-100 border-0 bg-transparent text-start"><i class="bi bi-box-arrow-left"></i> Keluar</button>
        </form>
    </aside>

    <div class="dash-main">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none" id="sidebarToggle"><i class="bi bi-list fs-4"></i></button>
                <div>
                    <h5 class="mb-0">@yield('heading', 'Dashboard')</h5>
                    <small class="text-muted d-none d-md-block">@yield('subheading', 'Selamat datang kembali, ' . auth()->user()->name)</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-bold small">{{ auth()->user()->name }}</div>
                    <span class="status-badge {{ $isAdmin ? 'status-accepted' : 'status-open' }}" style="padding:.1rem .5rem">{{ $isAdmin ? 'Administrator' : 'Peserta' }}</span>
                </div>
                <a href="{{ route('profile.edit') }}"><img class="avatar" src="{{ auth()->user()->photo_url }}" alt="Foto profil"></a>
            </div>
        </header>
        <div class="dash-content">
            @include('partials.flash')
            @yield('content')
        </div>
    </div>
</div>
@include('partials.scripts')
</body>
</html>
