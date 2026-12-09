@extends('layouts.dashboard')
@section('title', 'Manajemen Sertifikat')
@section('heading', 'Manajemen Sertifikat')
@section('subheading', 'Unggah e-sertifikat untuk peserta yang diterima')
@section('content')
<div class="card-edu">
    <div class="card-head">
        <form method="GET" class="d-flex gap-2">
            <select name="seminar" class="form-select"><option value="">Semua Seminar</option>
                @foreach($seminars as $s)<option value="{{ $s->id }}" @selected(request('seminar') == $s->id)>{{ Str::limit($s->title, 45) }}</option>@endforeach
            </select>
            <button class="btn btn-navy">Filter</button>
        </form>
        <small class="text-muted">Hanya peserta berstatus <b>Diterima</b> yang tampil di sini.</small>
    </div>
    <div class="table-responsive">
        <table class="table table-edu">
            <thead><tr><th>Peserta</th><th>Seminar</th><th>Sertifikat</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($registrations as $r)
                <tr>
                    <td><div class="fw-bold">{{ $r->user->name }}</div><div class="small text-muted">{{ $r->registration_code }}</div></td>
                    <td>{{ Str::limit($r->seminar->title, 45) }}</td>
                    <td>
                        @if($r->certificate)
                            <span class="status-badge status-accepted"><i class="bi bi-patch-check-fill"></i>Terbit</span>
                            <div class="small text-muted mt-1">{{ $r->certificate->certificate_number }}</div>
                        @else
                            <span class="status-badge status-pending"><i class="bi bi-dash-circle"></i>Belum ada</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-edu" data-bs-toggle="modal" data-bs-target="#cert{{ $r->id }}"><i class="bi bi-upload me-1"></i>{{ $r->certificate ? 'Ganti' : 'Unggah' }}</button>
                        @if($r->certificate)
                            <a href="{{ route('certificates.download', $r->certificate) }}" class="btn btn-sm btn-light" title="Unduh"><i class="bi bi-download"></i></a>
                            <form method="POST" action="{{ route('admin.certificates.destroy', $r->certificate) }}" class="d-inline" data-confirm="Hapus sertifikat ini?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif

                        <div class="modal fade text-start" id="cert{{ $r->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
                                <form method="POST" action="{{ route('admin.certificates.store', $r) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header border-0"><h5 class="modal-title">Sertifikat — {{ $r->user->name }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">
                                        <p class="small text-muted">{{ $r->seminar->title }}</p>
                                        <div class="mb-3"><label class="form-label">File Sertifikat (PDF/JPG/PNG, maks. 5 MB)</label>
                                            <input type="file" name="certificate_file" accept=".pdf,.jpg,.jpeg,.png" class="form-control" required></div>
                                        <div><label class="form-label">Nomor Sertifikat <span class="text-muted fw-normal">(opsional, otomatis jika kosong)</span></label>
                                            <input type="text" name="certificate_number" value="{{ $r->certificate->certificate_number ?? '' }}" class="form-control"></div>
                                    </div>
                                    <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-edu">Simpan</button></div>
                                </form>
                            </div></div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4"><div class="empty"><i class="bi bi-award"></i><p class="mb-0">Belum ada peserta yang diterima.</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $registrations->links('pagination::bootstrap-5') }}</div>
@endsection
