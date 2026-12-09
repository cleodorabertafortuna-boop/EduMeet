@extends('layouts.dashboard')
@section('title', 'Data Peserta & Verifikasi')
@section('heading', 'Data Peserta & Verifikasi')
@section('subheading', 'Terima atau tolak pendaftaran peserta')
@section('content')
<div class="card-edu">
    <div class="card-head">
        <form method="GET" class="row g-2 w-100">
            <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / email peserta"></div>
            <div class="col-md-3">
                <select name="seminar" class="form-select"><option value="">Semua Seminar</option>
                    @foreach($seminars as $s)<option value="{{ $s->id }}" @selected(request('seminar') == $s->id)>{{ Str::limit($s->title, 40) }}</option>@endforeach
                </select></div>
            <div class="col-md-3">
                <select name="status" class="form-select"><option value="">Semua Status</option>
                    @foreach(['pending'=>'Menunggu','accepted'=>'Diterima','rejected'=>'Ditolak'] as $v=>$l)<option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>@endforeach
                </select></div>
            <div class="col-md-2 d-grid"><button class="btn btn-navy">Filter</button></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-edu">
            <thead><tr><th>Peserta</th><th>Seminar</th><th>Kode</th><th>Tgl Daftar</th><th>Status</th><th class="text-end">Verifikasi</th></tr></thead>
            <tbody>
            @forelse($registrations as $r)
                <tr>
                    <td style="min-width:210px"><div class="d-flex align-items-center gap-2"><img class="avatar" src="{{ $r->user->photo_url }}" alt=""><div><div class="fw-bold">{{ $r->user->name }}</div><div class="small text-muted">{{ $r->user->email }}</div><div class="small text-muted">{{ $r->user->phone }}</div></div></div></td>
                    <td style="min-width:200px">{{ Str::limit($r->seminar->title, 42) }}</td>
                    <td class="fw-bold text-nowrap">{{ $r->registration_code }}</td>
                    <td class="text-nowrap small">{{ $r->registration_date->translatedFormat('d M Y H:i') }}</td>
                    <td>@include('partials.status-badge', ['status' => $r->status, 'label' => $r->status_label])</td>
                    <td class="text-end text-nowrap">
                        <form method="POST" action="{{ route('admin.registrations.update', $r) }}" class="d-inline">
                            @csrf @method('PATCH')
                            @if($r->status !== 'accepted')<button name="status" value="accepted" class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Terima</button>@endif
                            @if($r->status !== 'rejected')<button name="status" value="rejected" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> Tolak</button>@endif
                            @if($r->status !== 'pending')<button name="status" value="pending" class="btn btn-sm btn-light" title="Kembalikan ke menunggu"><i class="bi bi-arrow-counterclockwise"></i></button>@endif
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6"><div class="empty"><i class="bi bi-inbox"></i><p class="mb-0">Tidak ada data pendaftaran.</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $registrations->links('pagination::bootstrap-5') }}</div>
@endsection
