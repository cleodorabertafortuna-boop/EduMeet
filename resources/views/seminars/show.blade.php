@extends('layouts.app')
@section('title', $seminar->title)
@section('content')
<div class="container py-4">
    <nav class="mb-3 small"><a href="{{ route('seminars.index') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar seminar</a></nav>
    <div class="detail-hero mb-4">@include('partials.poster', ['seminar' => $seminar, 'height' => 340])</div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="mb-2 d-flex gap-2 flex-wrap">
                <span class="status-badge status-accepted" style="background:var(--sky);color:var(--blue)">{{ $seminar->category->name }}</span>
                @include('partials.status-badge', ['status' => $seminar->status, 'label' => $seminar->status_label])
            </div>
            <h1 class="mb-4">{{ $seminar->title }}</h1>

            <div class="row g-3 mb-4">
                <div class="col-sm-6"><div class="info-tile"><i class="bi bi-calendar-event"></i><div><small>Tanggal</small><b>{{ $seminar->seminar_date->translatedFormat('l, d F Y') }}</b></div></div></div>
                <div class="col-sm-6"><div class="info-tile"><i class="bi bi-clock"></i><div><small>Waktu</small><b>{{ $seminar->time_range }}</b></div></div></div>
                <div class="col-sm-6"><div class="info-tile"><i class="bi bi-geo-alt"></i><div><small>Lokasi</small><b>{{ $seminar->location }}</b></div></div></div>
                <div class="col-sm-6"><div class="info-tile"><i class="bi bi-person-badge"></i><div><small>Pembicara</small><b>{{ $seminar->speaker }}</b></div></div></div>
            </div>

            <div class="card-edu p-4">
                <h5 class="mb-3">Tentang Seminar</h5>
                <div style="white-space:pre-line;line-height:1.8" class="text-secondary">{{ $seminar->description }}</div>
            </div>
        </div>

        <div class="col-lg-4">
            @php $pct = $seminar->quota ? min(100, round($seminar->used_quota / $seminar->quota * 100)) : 0; @endphp
            <div class="card-edu p-4 position-sticky" style="top:90px">
                <h5 class="mb-3">Pendaftaran</h5>
                <div class="d-flex justify-content-between small fw-semibold mb-1"><span class="text-muted">Sisa kuota</span><span>{{ $seminar->remaining_quota }} dari {{ $seminar->quota }}</span></div>
                <div class="quota-bar mb-3"><div style="width: {{ $pct }}%"></div></div>
                <div class="meta"><i class="bi bi-hourglass-split"></i><span>Batas pendaftaran: <b>{{ $seminar->registration_deadline->translatedFormat('d F Y') }}</b></span></div>
                <hr>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-edu w-100 mb-2">Masuk untuk Mendaftar</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-edu w-100">Buat Akun Baru</a>
                @else
                    @if(auth()->user()->isAdmin())
                        <div class="alert alert-info border-0 rounded-4 small mb-3">Anda masuk sebagai admin.</div>
                        <a href="{{ route('admin.seminars.edit', $seminar) }}" class="btn btn-navy w-100"><i class="bi bi-pencil-square me-1"></i>Edit Seminar</a>
                    @elseif($registration)
                        <div class="text-center mb-3">
                            @include('partials.status-badge', ['status' => $registration->status, 'label' => $registration->status_label])
                            <div class="small text-muted mt-2">Kode: <b>{{ $registration->registration_code }}</b></div>
                        </div>
                        <a href="{{ route('user.registrations.show', $registration) }}" class="btn btn-edu w-100">Lihat Pendaftaran Saya</a>
                    @elseif(!$seminar->isRegistrationOpen())
                        <div class="alert alert-warning border-0 rounded-4 mb-0"><i class="bi bi-lock-fill me-1"></i>Pendaftaran seminar ini sudah ditutup.</div>
                    @elseif($seminar->isFull())
                        <div class="alert alert-danger border-0 rounded-4 mb-0"><i class="bi bi-people-fill me-1"></i>Kuota seminar sudah penuh.</div>
                    @else
                        <a href="{{ route('user.registrations.create', $seminar) }}" class="btn btn-edu btn-lg w-100"><i class="bi bi-pencil-square me-2"></i>Daftar Sekarang</a>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection
