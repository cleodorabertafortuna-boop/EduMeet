@php $pct = $seminar->quota ? min(100, round($seminar->used_quota / $seminar->quota * 100)) : 0; @endphp
<div class="seminar-card">
    @include('partials.poster', ['seminar' => $seminar])
    <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
        <h5 class="mb-3"><a href="{{ route('seminars.show', $seminar) }}" class="text-reset">{{ $seminar->title }}</a></h5>
        <div class="meta"><i class="bi bi-calendar-event"></i><span>{{ $seminar->seminar_date->translatedFormat('l, d F Y') }} · {{ substr($seminar->start_time, 0, 5) }} WIB</span></div>
        <div class="meta"><i class="bi bi-geo-alt"></i><span>{{ $seminar->location }}</span></div>
        <div class="meta"><i class="bi bi-person-badge"></i><span>{{ $seminar->speaker }}</span></div>
        <div class="mt-auto pt-3">
            <div class="d-flex justify-content-between small fw-semibold mb-1">
                <span class="text-muted">Kuota</span>
                <span>{{ $seminar->used_quota }}/{{ $seminar->quota }}</span>
            </div>
            <div class="quota-bar mb-3"><div style="width: {{ $pct }}%"></div></div>
            <a href="{{ route('seminars.show', $seminar) }}" class="btn btn-edu w-100">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
</div>
