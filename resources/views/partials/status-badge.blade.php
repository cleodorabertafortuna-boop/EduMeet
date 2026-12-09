@php
    $icons = ['pending' => 'hourglass-split', 'accepted' => 'check-circle-fill', 'rejected' => 'x-circle-fill',
              'open' => 'unlock-fill', 'closed' => 'lock-fill', 'finished' => 'flag-fill', 'draft' => 'pencil-fill'];
@endphp
<span class="status-badge status-{{ $status }}"><i class="bi bi-{{ $icons[$status] ?? 'dot' }}"></i>{{ $label }}</span>
