@foreach(['success' => 'check-circle-fill', 'error' => 'exclamation-triangle-fill', 'info' => 'info-circle-fill'] as $type => $icon)
    @if(session($type))
        <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show alert-auto d-flex align-items-center rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-{{ $icon }} me-2 fs-5"></i><div>{{ session($type) }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
@endforeach
@if($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i> Periksa kembali isian Anda:</div>
        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
