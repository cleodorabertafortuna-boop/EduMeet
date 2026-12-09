@extends('layouts.dashboard')
@section('title', 'Riwayat Seminar')
@section('heading', 'Riwayat Seminar')
@section('subheading', 'Seminar yang telah Anda ikuti')
@section('content')
<div class="row g-4">
    @forelse($registrations as $r)
        <div class="col-md-6 col-xl-4">
            <div class="seminar-card">
                @include('partials.poster', ['seminar' => $r->seminar, 'height' => 140])
                <div class="p-4 d-flex flex-column flex-grow-1">
                    <h6 class="fw-bold">{{ $r->seminar->title }}</h6>
                    <div class="meta"><i class="bi bi-calendar-check"></i><span>{{ $r->seminar->seminar_date->translatedFormat('d F Y') }}</span></div>
                    <div class="meta"><i class="bi bi-upc"></i><span>{{ $r->registration_code }}</span></div>
                    <div class="mt-auto pt-3">
                        @if($r->certificate)
                            <a href="{{ route('certificates.download', $r->certificate) }}" class="btn btn-edu w-100"><i class="bi bi-download me-1"></i>Unduh Sertifikat</a>
                        @else
                            <button class="btn btn-light w-100" disabled>Sertifikat belum tersedia</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="empty card-edu"><i class="bi bi-clock-history"></i><p class="mt-2 mb-0">Belum ada riwayat seminar yang selesai.</p></div></div>
    @endforelse
</div>
<div class="d-flex justify-content-center mt-4">{{ $registrations->links('pagination::bootstrap-5') }}</div>
@endsection
