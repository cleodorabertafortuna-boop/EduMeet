@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')
@section('subheading', 'Ringkasan aktivitas seminar EduMeet')
@section('content')
<div class="row g-3 mb-4">
    @foreach([
        ['Total Seminar',$stats['seminars'],'bi-calendar2-event-fill','ic-blue'],
        ['Peserta Terdaftar',$stats['participants'],'bi-people-fill','ic-navy'],
        ['Total Pendaftaran',$stats['registrations'],'bi-clipboard2-data-fill','ic-sky'],
        ['Menunggu Verifikasi',$stats['pending'],'bi-hourglass-split','ic-amber'],
        ['Diterima',$stats['accepted'],'bi-check-circle-fill','ic-green'],
        ['Ditolak',$stats['rejected'],'bi-x-circle-fill','ic-red'],
        ['Seminar Dibuka',$stats['open'],'bi-unlock-fill','ic-blue'],
        ['Sertifikat Terbit',$stats['certificates'],'bi-award-fill','ic-sky'],
    ] as [$l,$n,$i,$c])
        <div class="col-6 col-xl-3"><div class="stat-card"><div class="icon-box {{ $c }}"><i class="bi {{ $i }}"></i></div><div><div class="num">{{ $n }}</div><small>{{ $l }}</small></div></div></div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card-edu">
            <div class="card-head"><h5>Pendaftaran Terbaru</h5><a href="{{ route('admin.registrations.index') }}" class="small fw-bold">Kelola semua</a></div>
            <div class="table-responsive">
                <table class="table table-edu">
                    <thead><tr><th>Peserta</th><th>Seminar</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($latest as $r)
                        <tr>
                            <td><div class="d-flex align-items-center gap-2"><img class="avatar" src="{{ $r->user->photo_url }}" alt=""><div><div class="fw-bold">{{ $r->user->name }}</div><div class="small text-muted">{{ $r->user->email }}</div></div></div></td>
                            <td>{{ Str::limit($r->seminar->title, 40) }}</td>
                            <td>@include('partials.status-badge', ['status' => $r->status, 'label' => $r->status_label])</td>
                        </tr>
                    @empty
                        <tr><td colspan="3"><div class="empty">Belum ada pendaftaran.</div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card-edu">
            <div class="card-head"><h5>Seminar Terpopuler</h5></div>
            <div class="p-3 d-grid gap-3">
                @forelse($popular as $s)
                    <div>
                        <div class="d-flex justify-content-between small fw-bold mb-1"><span>{{ Str::limit($s->title, 34) }}</span><span>{{ $s->total_registrations }}/{{ $s->quota }}</span></div>
                        <div class="quota-bar"><div style="width: {{ $s->quota ? min(100, $s->total_registrations / $s->quota * 100) : 0 }}%"></div></div>
                    </div>
                @empty
                    <div class="text-muted small">Belum ada data.</div>
                @endforelse
            </div>
        </div>
        <a href="{{ route('admin.seminars.create') }}" class="btn btn-edu w-100 mt-3 py-2"><i class="bi bi-plus-circle me-1"></i>Tambah Seminar Baru</a>
    </div>
</div>
@endsection
