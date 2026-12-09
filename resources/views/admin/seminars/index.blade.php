@extends('layouts.dashboard')
@section('title', 'Manajemen Seminar')
@section('heading', 'Manajemen Seminar')
@section('subheading', 'Kelola seluruh seminar dan kuotanya')
@section('content')
<div class="card-edu">
    <div class="card-head">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul seminar...">
            <button class="btn btn-navy"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.seminars.create') }}" class="btn btn-edu"><i class="bi bi-plus-lg me-1"></i>Tambah Seminar</a>
    </div>
    <div class="table-responsive">
        <table class="table table-edu">
            <thead><tr><th>Seminar</th><th>Jadwal</th><th>Kuota</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($seminars as $s)
                <tr>
                    <td style="min-width:260px">
                        <div class="d-flex gap-3 align-items-center">
                            <div style="width:70px;flex-shrink:0" class="rounded-3 overflow-hidden">@include('partials.poster', ['seminar' => $s, 'height' => 52, 'badges' => false])</div>
                            <div><div class="fw-bold">{{ Str::limit($s->title, 48) }}</div><div class="small text-muted">{{ $s->category->name }} · {{ $s->speaker }}</div></div>
                        </div>
                    </td>
                    <td class="text-nowrap"><div>{{ $s->seminar_date->translatedFormat('d M Y') }}</div><div class="small text-muted">{{ substr($s->start_time,0,5) }}–{{ substr($s->end_time,0,5) }}</div></td>
                    <td style="min-width:120px"><div class="small fw-bold">{{ $s->used_count }} / {{ $s->quota }}</div><div class="quota-bar mt-1"><div style="width: {{ $s->quota ? min(100, $s->used_count / $s->quota * 100) : 0 }}%"></div></div></td>
                    <td>@include('partials.status-badge', ['status' => $s->status, 'label' => $s->status_label])</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('seminars.show', $s) }}" class="btn btn-sm btn-light" title="Lihat"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.seminars.edit', $s) }}" class="btn btn-sm btn-outline-edu" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.seminars.destroy', $s) }}" class="d-inline" data-confirm="Hapus seminar ini beserta seluruh pendaftarannya?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty"><i class="bi bi-calendar-x"></i><p class="mb-0">Belum ada seminar.</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $seminars->links('pagination::bootstrap-5') }}</div>
@endsection
