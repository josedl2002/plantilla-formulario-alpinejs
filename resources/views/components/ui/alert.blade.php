@props([
    'type' => 'info', // success, danger, warning, info
    'dismissible' => false,
    'icon' => null
])

@php
    $alertClass = match($type) {
        'success' => 'alert-success',
        'danger' => 'alert-danger',
        'warning' => 'alert-warning',
        default => 'alert-info'
    };
    $icon = $icon ?? match($type) {
        'success' => '✅',
        'danger' => '⚠️',
        'warning' => '⚡',
        default => 'ℹ️'
    };
@endphp

<div class="alert {{ $alertClass }} d-flex align-items-start gap-2" role="{{ $attributes->get('role', 'alert') }}">
    <span class="fs-5">{{ $icon }}</span>
    <div class="flex-grow-1">
        {{ $slot }}
    </div>
    @if($dismissible)
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    @endif
</div>