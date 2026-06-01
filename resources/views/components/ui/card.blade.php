@props(['title' => null, 'subtitle' => null, 'collapsible' => false, 'collapsed' => false])

<div class="card mb-4 shadow-sm border-0" {{ $attributes }}>
    @if($title)
    <div class="card-header bg-primary bg-gradient text-white d-flex justify-content-between align-items-center" 
         @if($collapsible) role="button" data-bs-toggle="collapse" data-bs-target="#{{ $attributes->get('id', 'card-body') }}" aria-expanded="{{ $collapsed ? 'false' : 'true' }}" @endif>
        <div>
            <h5 class="card-title mb-0">{{ $title }}</h5>
            @if($subtitle)<small class="opacity-75">{{ $subtitle }}</small>@endif
        </div>
        @if($collapsible)
            <span class="collapse-icon">{{ $collapsed ? '▶' : '▼' }}</span>
        @endif
    </div>
    @endif
    <div class="card-body {{ $collapsible && $collapsed ? 'collapse' : '' }}" 
         @if($collapsible) id="{{ $attributes->get('id', 'card-body') }}" @endif>
        {{ $slot }}
    </div>
</div>
