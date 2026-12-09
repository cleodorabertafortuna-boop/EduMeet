@extends('layouts.dashboard')
@section('title', 'Status Pendaftaran')
@section('heading', 'Status Pendaftaran')
@section('subheading', 'Pantau seluruh pendaftaran seminar Anda')
@section('content')
<div class="card-edu">
    <div class="table-responsive">
        <table class="table table-edu">
            <thead><tr><th>Kode</th><th>Seminar</th><th>Tanggal Seminar</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($registrations as $r)
                <tr>
                    <td class="fw-bold text-nowrap">{{ $r->registration_code }}</td>
                    <td>{{ Str::limit($r->seminar->title, 55) }}<div class="small text-muted">{{ $r->seminar->category->name }}</div></td>
                    <td class="text-nowrap">{{ $r->seminar->seminar_date->translatedFormat('d M Y') }}</td>
                    <td>@include('partials.status-badge', ['status' => $r->status, 'label' => $r->status_label])</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('user.registrations.show', $r) }}" class="btn btn-sm btn-outline-edu">Detail</a>
                        @if($r->certificate)<a href="{{ route('certificates.download', $r->certificate) }}" class="btn btn-sm btn-edu"><i class="bi bi-download"></i></a>@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty"><i class="bi bi-inbox"></i><p class="mb-2">Belum ada pendaftaran.</p><a href="{{ route('seminars.index') }}" class="btn btn-edu btn-sm">Cari Seminar</a></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $registrations->links('pagination::bootstrap-5') }}</div>
@endsection
