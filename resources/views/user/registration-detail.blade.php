@extends('layouts.dashboard')
@section('title', 'Detail Pendaftaran')
@section('heading', 'Detail Pendaftaran')
@section('content')
@php $s = $registration->seminar; @endphp
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-edu p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div><small class="text-muted fw-semibold">KODE PENDAFTARAN</small><h3 class="mb-0">{{ $registration->registration_code }}</h3></div>
                @include('partials.status-badge', ['status' => $registration->status, 'label' => $registration->status_label])
            </div>
            <hr>
            <h5>{{ $s->title }}</h5>
            <div class="meta"><i class="bi bi-calendar-event"></i><span>{{ $s->seminar_date->translatedFormat('l, d F Y') }} · {{ $s->time_range }}</span></div>
            <div class="meta"><i class="bi bi-geo-alt"></i><span>{{ $s->location }}</span></div>
            <div class="meta"><i class="bi bi-person-badge"></i><span>{{ $s->speaker }}</span></div>
            <div class="meta"><i class="bi bi-send"></i><span>Didaftarkan pada {{ $registration->registration_date->translatedFormat('d F Y, H:i') }}</span></div>

            <div class="mt-4">
                @if($registration->status === 'pending')
                    <div class="alert alert-warning border-0 rounded-4 mb-0"><i class="bi bi-hourglass-split me-1"></i>Pendaftaran Anda sedang menunggu verifikasi penyelenggara.</div>
                @elseif($registration->status === 'accepted')
                    <div class="alert alert-success border-0 rounded-4 mb-0"><i class="bi bi-check-circle-fill me-1"></i>Selamat! Pendaftaran Anda diterima. Sampai jumpa di seminar.</div>
                @else
                    <div class="alert alert-danger border-0 rounded-4 mb-0"><i class="bi bi-x-circle-fill me-1"></i>Mohon maaf, pendaftaran Anda tidak dapat diterima.</div>
                @endif
            </div>
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <a href="{{ route('user.registrations.index') }}" class="btn btn-light">Kembali</a>
                <a href="{{ route('seminars.show', $s) }}" class="btn btn-outline-edu">Lihat Seminar</a>
                @if($registration->certificate)
                    <a href="{{ route('certificates.download', $registration->certificate) }}" class="btn btn-edu"><i class="bi bi-download me-1"></i>Unduh Sertifikat</a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-edu p-4">
            <h5 class="mb-3">Alur Pendaftaran</h5>
            @php $step = ['pending' => 1, 'accepted' => 3, 'rejected' => 2][$registration->status]; @endphp
            <div class="d-grid gap-3">
                <div class="d-flex gap-3 align-items-center"><div class="step-num" style="width:38px;height:38px">1</div><div><b>Pendaftaran dikirim</b><div class="small text-muted">Data diterima sistem</div></div></div>
                <div class="d-flex gap-3 align-items-center"><div class="step-num" style="width:38px;height:38px;{{ $step >= 2 ? '' : 'background:#cbd5e1' }}">2</div><div><b>Verifikasi admin</b><div class="small text-muted">{{ $registration->status === 'pending' ? 'Sedang diproses' : 'Selesai diverifikasi' }}</div></div></div>
                <div class="d-flex gap-3 align-items-center"><div class="step-num" style="width:38px;height:38px;{{ $registration->certificate ? 'background:#16a34a' : 'background:#cbd5e1' }}">3</div><div><b>E-sertifikat</b><div class="small text-muted">{{ $registration->certificate ? 'Tersedia untuk diunduh' : 'Belum diterbitkan' }}</div></div></div>
            </div>
        </div>
    </div>
</div>
@endsection
