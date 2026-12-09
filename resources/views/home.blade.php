@extends('layouts.app')
@section('title', 'Platform Manajemen Seminar')
@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="hero-orb" style="width:340px;height:340px;right:-90px;top:-90px"></div>
    <div class="hero-orb" style="width:160px;height:160px;left:6%;bottom:40px;opacity:.12"></div>
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="pill mb-4"><i class="bi bi-stars"></i> Seminar online & offline dalam satu platform</span>
                <h1 class="mb-4">Temukan Seminar, <span>Tingkatkan Kompetensi</span> Anda.</h1>
                <p class="lead mb-4">EduMeet memudahkan Anda menemukan seminar terbaik, mendaftar dalam hitungan detik, memantau status pendaftaran, dan mengunduh e-sertifikat — semuanya di satu tempat.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('seminars.index') }}" class="btn btn-light-edu btn-lg px-4"><i class="bi bi-search me-2"></i>Jelajahi Seminar</a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">Buat Akun Gratis</a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="icon-box" style="background:#fff"><i class="bi bi-patch-check-fill"></i></div>
                        <div><div class="fw-bold">Pendaftaran Diterima</div><small class="text-white-50">Kode: EDM-7K2P9QXA</small></div>
                    </div>
                    <div class="bg-white bg-opacity-10 rounded-4 p-3 mb-3">
                        <div class="small text-white-50">Seminar</div>
                        <div class="fw-bold">Membangun Aplikasi Web dengan Laravel</div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-white-50"><i class="bi bi-award me-1"></i>E-sertifikat tersedia</span>
                        <span class="badge rounded-pill bg-success px-3 py-2">Diterima</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<div class="container hero-stats">
    <div class="row g-3">
        <div class="col-md-4"><div class="hero-stat"><div class="icon-box"><i class="bi bi-calendar2-event"></i></div><div><div class="num">{{ $stats['seminars'] }}+</div><small class="text-muted fw-semibold">Seminar Tersedia</small></div></div></div>
        <div class="col-md-4"><div class="hero-stat"><div class="icon-box"><i class="bi bi-people"></i></div><div><div class="num">{{ $stats['participants'] }}+</div><small class="text-muted fw-semibold">Peserta Terdaftar</small></div></div></div>
        <div class="col-md-4"><div class="hero-stat"><div class="icon-box"><i class="bi bi-grid"></i></div><div><div class="num">{{ $stats['categories'] }}</div><small class="text-muted fw-semibold">Kategori Topik</small></div></div></div>
    </div>
</div>

{{-- SEMINAR TERDEKAT --}}
<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
            <div><div class="eyebrow">Segera Berlangsung</div><h2 class="section-title mb-0">Seminar Terdekat</h2></div>
            <a href="{{ route('seminars.index') }}" class="btn btn-outline-edu">Lihat Semua <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            @forelse($upcoming as $seminar)
                <div class="col-md-6 col-lg-4">@include('partials.seminar-card', ['seminar' => $seminar])</div>
            @empty
                <div class="col-12"><div class="empty card-edu"><i class="bi bi-calendar-x"></i><p class="mt-2 mb-0">Belum ada seminar yang dibuka.</p></div></div>
            @endforelse
        </div>
    </div>
</section>

{{-- FITUR --}}
<section class="section pt-0">
    <div class="container">
        <div class="text-center mb-5"><div class="eyebrow">Mengapa EduMeet</div><h2 class="section-title">Semua yang Anda Butuhkan</h2></div>
        <div class="row g-4">
            @foreach([
                ['bi-search-heart','Cari & Filter Cepat','Temukan seminar berdasarkan judul dan kategori favorit Anda.'],
                ['bi-ui-checks-grid','Pendaftaran Mudah','Daftar dalam beberapa klik dan pantau statusnya secara real-time.'],
                ['bi-shield-check','Terverifikasi Penyelenggara','Setiap pendaftaran diverifikasi sehingga kuota terkelola dengan adil.'],
                ['bi-award','E-Sertifikat Digital','Unduh sertifikat resmi langsung dari dashboard Anda.'],
            ] as [$icon,$t,$d])
                <div class="col-md-6 col-lg-3"><div class="feature"><div class="icon-box mb-3"><i class="bi {{ $icon }}"></i></div><h5>{{ $t }}</h5><p class="text-muted mb-0">{{ $d }}</p></div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- ALUR --}}
<section class="section pt-0">
    <div class="container">
        <div class="text-center mb-5"><div class="eyebrow">Cara Kerja</div><h2 class="section-title">Empat Langkah Mudah</h2></div>
        <div class="row g-4 text-center">
            @foreach([['Buat Akun','Registrasi sebagai peserta secara gratis.'],['Pilih Seminar','Telusuri dan buka detail seminar.'],['Daftar & Tunggu','Admin memverifikasi pendaftaran Anda.'],['Ikuti & Unduh','Hadir dan unduh e-sertifikat Anda.']] as $i => [$t,$d])
                <div class="col-6 col-lg-3"><div class="step-num mx-auto mb-3">{{ $i + 1 }}</div><h6 class="fw-bold text-navy">{{ $t }}</h6><p class="text-muted small">{{ $d }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="container mb-4">
    <div class="cta text-center">
        <h2 class="mb-3">Siap Mengikuti Seminar Berikutnya?</h2>
        <p class="mb-4 opacity-75">Bergabunglah dengan ribuan peserta dan perluas jaringan serta pengetahuan Anda.</p>
        <a href="{{ auth()->check() ? route('seminars.index') : route('register') }}" class="btn btn-light-edu btn-lg px-5">{{ auth()->check() ? 'Cari Seminar' : 'Mulai Sekarang' }}</a>
    </div>
</section>
@endsection
