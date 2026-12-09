@extends('layouts.dashboard')
@section('title', 'Dashboard Peserta')
@section('heading', 'Dashboard Peserta')
@section('content')
<div class="row g-3 mb-4">
    @foreach([['Total Pendaftaran',$stats['total'],'bi-clipboard2-data','ic-blue'],['Menunggu Verifikasi',$stats['pending'],'bi-hourglass-split','ic-amber'],['Diterima',$stats['accepted'],'bi-check2-circle','ic-green'],['Sertifikat',$stats['certificates'],'bi-award','ic-sky']] as [$l,$n,$i,$c])
        <div class="col-6 col-xl-3"><div class="stat-card"><div class="icon-box {{ $c }}"><i class="bi {{ $i }}"></i></div><div><div class="num">{{ $n }}</div><small>{{ $l }}</small></div></div></div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="card-edu">
            <div class="card-head"><h5>Pendaftaran Terbaru</h5><a href="{{ route('user.registrations.index') }}" class="small fw-bold">Lihat semua</a></div>
            <div class="table-responsive">
                <table class="table table-edu">
                    <thead><tr><th>Seminar</th><th>Tanggal</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($myRegistrations as $r)
                        <tr>
                            <td><a href="{{ route('user.registrations.show', $r) }}" class="fw-bold text-reset">{{ Str::limit($r->seminar->title, 48) }}</a><div class="small text-muted">{{ $r->registration_code }}</div></td>
                            <td class="text-nowrap">{{ $r->seminar->seminar_date->translatedFormat('d M Y') }}</td>
                            <td>@include('partials.status-badge', ['status' => $r->status, 'label' => $r->status_label])</td>
                        </tr>
                    @empty
                        <tr><td colspan="3"><div class="empty"><i class="bi bi-inbox"></i><p class="mb-2">Anda belum mendaftar seminar apa pun.</p><a href="{{ route('seminars.index') }}" class="btn btn-edu btn-sm">Cari Seminar</a></div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card-edu">
            <div class="card-head"><h5>Rekomendasi Seminar</h5><a href="{{ route('seminars.index') }}" class="small fw-bold">Lihat semua</a></div>
            <div class="p-3 d-grid gap-3">
                @forelse($recommended as $s)
                    <a href="{{ route('seminars.show', $s) }}" class="d-flex gap-3 text-reset align-items-center">
                        <div style="width:84px;flex-shrink:0" class="rounded-3 overflow-hidden">@include('partials.poster', ['seminar' => $s, 'height' => 68, 'badges' => false])</div>
                        <div class="min-w-0"><div class="fw-bold small">{{ Str::limit($s->title, 52) }}</div><div class="small text-muted"><i class="bi bi-calendar-event me-1"></i>{{ $s->seminar_date->translatedFormat('d M Y') }}</div></div>
                    </a>
                @empty
                    <div class="text-muted small text-center py-3">Tidak ada seminar baru yang bisa didaftar.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
