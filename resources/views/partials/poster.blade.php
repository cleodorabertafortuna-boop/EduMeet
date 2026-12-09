@php $h = $height ?? 180; $g = 'g' . ($seminar->category_id % 5); @endphp
<div class="poster {{ $g }}" style="height: {{ $h }}px">
    @if($seminar->poster_url)
        <img src="{{ $seminar->poster_url }}" alt="{{ $seminar->title }}">
    @else
        <i class="bi bi-easel2-fill"></i>
    @endif
    @if($badges ?? true)
        <span class="badge-cat">{{ $seminar->category->name }}</span>
        <span class="badge-state state-{{ $seminar->status }}">{{ $seminar->status_label }}</span>
    @endif
</div>
