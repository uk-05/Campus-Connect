@php
    $icon = match ($status) {
        'Pending' => 'fa-clock',
        'In Progress' => 'fa-spinner',
        'Resolved' => 'fa-circle-check',
        'Rejected' => 'fa-circle-xmark',
        default => 'fa-circle',
    };
    $class = match ($status) {
        'Pending' => 'badge-status-pending',
        'In Progress' => 'badge-status-progress',
        'Resolved' => 'badge-status-resolved',
        'Rejected' => 'badge-status-rejected',
        default => 'bg-secondary text-white',
    };
@endphp
<span class="cc-badge {{ $class }}">
    <i class="fa-solid {{ $icon }}"></i>
    {{ $status }}
</span>
