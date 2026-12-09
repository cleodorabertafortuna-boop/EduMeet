<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EduMeet') — Seminar Management System</title>
    @include('partials.head')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-edu">
    <div class="container">
        <a class="brand navbar-brand" href="{{ route('home') }}">
            <div class="brand-mark"><i class="bi bi-mortarboard-fill"></i></div>
            <span>Edu<em>Meet</em></span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <i class="bi bi-list fs-2"></i>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-auto gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('seminars.*') ? 'active' : '' }}" href="{{ route('seminars.index') }}">Seminar</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a></li>
            </ul>
            <div class="d-flex gap-2 align-items-center mt-3 mt-lg-0">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}" class="btn btn-edu btn-sm px-3">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-outline-edu btn-sm px-3">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-edu btn-sm px-3">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-edu btn-sm px-3">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main>
    @if(!request()->routeIs('login','register'))
        <div class="container pt-3">@include('partials.flash')</div>
    @endif
    @yield('content')
</main>

<footer class="footer mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="brand mb-3" href="{{ route('home') }}"><div class="brand-mark"><i class="bi bi-mortarboard-fill"></i></div><span>Edu<em>Meet</em></span></a>
                <p class="mt-3 pe-lg-5">Platform manajemen seminar online yang menghubungkan penyelenggara dengan peserta — dari pendaftaran hingga e-sertifikat.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Jelajahi</h6>
                <ul class="list-unstyled d-grid gap-2 mt-3">
                    <li><a href="{{ route('seminars.index') }}">Daftar Seminar</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('register') }}">Buat Akun</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h6>Kontak</h6>
                <ul class="list-unstyled d-grid gap-2 mt-3">
                    <li><i class="bi bi-envelope me-2"></i>halo@edumeet.test</li>
                    <li><i class="bi bi-geo-alt me-2"></i>Surakarta, Jawa Tengah</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <div class="text-center small">&copy; {{ date('Y') }} EduMeet. Seminar Management System.</div>
    </div>
</footer>
@include('partials.scripts')
</body>
</html>
