@extends('layouts.dashboard')
@section('title', 'Laporan Seminar')
@section('heading', 'Laporan Seminar')
@section('subheading', 'Rekap pendaftaran per seminar')
@section('content')
<div class="row g-3 mb-4">
    @foreach([['Total Pendaftaran',$totals['total'],'ic-blue','bi-clipboard2-data'],['Menunggu',$totals['pending'],'ic-amber','bi-hourglass-split'],['Diterima',$totals['accepted'],'ic-green','bi-check-circle'],['Ditolak',$totals['rejected'],'ic-red','bi-x-circle']] as [$l,$n,$c,$i])
        <div class="col-6 col-xl-3"><div class="stat-card"><div class="icon-box {{ $c }}"><i class="bi {{ $i }}"></i></div><div><div class="num">{{ $n }}</div><small>{{ $l }}</small></div></div></div>
    @endforeach
</div>

<div class="card-edu">
    <div class="card-head no-print">
        <form method="GET" class="d-flex gap-2 flex-wrap align-items-center">
            <label class="small fw-bold">Tanggal seminar:</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-control" style="width:auto">
            <span>—</span>
            <input type="date" name="to" value="{{ request('to') }}" class="form-control" style="width:auto">
            <button class="btn btn-navy">Terapkan</button>
        </form>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.export') }}" class="btn btn-outline-edu"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Ekspor CSV</a>
            <button onclick="window.print()" class="btn btn-edu"><i class="bi bi-printer me-1"></i>Cetak</button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-edu">
            <thead><tr><th>Seminar</th><th>Tanggal</th><th>Kuota</th><th class="text-center">Total</th><th class="text-center">Menunggu</th><th class="text-center">Diterima</th><th class="text-center">Ditolak</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($seminars as $s)
                <tr>
                    <td class="fw-bold" style="min-width:220px">{{ $s->title }}<div class="small text-muted fw-normal">{{ $s->category->name }}</div></td>
                    <td class="text-nowrap">{{ $s->seminar_date->translatedFormat('d M Y') }}</td>
                    <td>{{ $s->quota }}</td>
                    <td class="text-center fw-bold">{{ $s->total_count }}</td>
                    <td class="text-center">{{ $s->pending_count }}</td>
                    <td class="text-center text-success fw-bold">{{ $s->accepted_count }}</td>
                    <td class="text-center text-danger">{{ $s->rejected_count }}</td>
                    <td>@include('partials.status-badge', ['status' => $s->status, 'label' => $s->status_label])</td>
                </tr>
            @empty
                <tr><td colspan="8"><div class="empty">Tidak ada data pada rentang ini.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
