@extends('layouts.dashboard')
@section('title', 'Form Pendaftaran')
@section('heading', 'Form Pendaftaran Seminar')
@section('subheading', 'Periksa data Anda lalu konfirmasi pendaftaran')
@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <form method="POST" action="{{ route('user.registrations.store', $seminar) }}" class="card-edu p-4">
            @csrf
            <h5 class="mb-3">Data Peserta</h5>
            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label">Nama</label><input class="form-control" value="{{ auth()->user()->name }}" disabled></div>
                <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" value="{{ auth()->user()->email }}" disabled></div>
                <div class="col-md-6"><label class="form-label">Telepon</label><input class="form-control" value="{{ auth()->user()->phone ?: '-' }}" disabled></div>
            </div>
            <div class="small text-muted mb-4">Ingin mengubah data? <a href="{{ route('profile.edit') }}">Perbarui profil</a> terlebih dahulu.</div>

            <div class="form-check mb-4">
                <input class="form-check-input @error('agree') is-invalid @enderror" type="checkbox" name="agree" id="agree" value="1">
                <label class="form-check-label" for="agree">Saya menyatakan data di atas benar dan bersedia mengikuti seminar sesuai jadwal.</label>
                @error('agree')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-edu px-4"><i class="bi bi-send-check me-1"></i>Kirim Pendaftaran</button>
                <a href="{{ route('seminars.show', $seminar) }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
    <div class="col-lg-5">
        <div class="seminar-card">
            @include('partials.poster', ['seminar' => $seminar, 'height' => 160])
            <div class="p-4">
                <h5>{{ $seminar->title }}</h5>
                <div class="meta"><i class="bi bi-calendar-event"></i><span>{{ $seminar->seminar_date->translatedFormat('l, d F Y') }}</span></div>
                <div class="meta"><i class="bi bi-clock"></i><span>{{ $seminar->time_range }}</span></div>
                <div class="meta"><i class="bi bi-geo-alt"></i><span>{{ $seminar->location }}</span></div>
                <div class="meta mb-0"><i class="bi bi-people"></i><span>Sisa kuota: <b>{{ $seminar->remaining_quota }}</b></span></div>
            </div>
        </div>
    </div>
</div>
@endsection
