@extends('layouts.dashboard')
@section('title', 'Sertifikat Saya')
@section('heading', 'Sertifikat Saya')
@section('subheading', 'E-sertifikat dari seminar yang Anda ikuti')
@section('content')
<div class="row g-4">
    @forelse($certificates as $c)
        <div class="col-md-6 col-xl-4">
            <div class="feature">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-box ic-sky"><i class="bi bi-award-fill"></i></div>
                    <span class="status-badge status-accepted"><i class="bi bi-patch-check-fill"></i>Terbit</span>
                </div>
                <h6 class="fw-bold">{{ $c->registration->seminar->title }}</h6>
                <div class="meta"><i class="bi bi-hash"></i><span>{{ $c->certificate_number }}</span></div>
                <div class="meta mb-3"><i class="bi bi-calendar-check"></i><span>Diterbitkan {{ $c->issued_at->translatedFormat('d F Y') }}</span></div>
                <a href="{{ route('certificates.download', $c) }}" class="btn btn-edu w-100"><i class="bi bi-download me-1"></i>Unduh Sertifikat</a>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="empty card-edu"><i class="bi bi-award"></i><h5 class="mt-2">Belum ada sertifikat</h5><p class="mb-0">Sertifikat akan muncul di sini setelah diterbitkan oleh penyelenggara.</p></div></div>
    @endforelse
</div>
<div class="d-flex justify-content-center mt-4">{{ $certificates->links('pagination::bootstrap-5') }}</div>
@endsection
