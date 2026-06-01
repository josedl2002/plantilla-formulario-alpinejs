@props([
    'name', 
    'label', 
    'checked' => false,
    'help' => null,
    'disabled' => false
])

<div class="form-check form-switch mb-3">
    <input 
        class="form-check-input" 
        type="checkbox" 
        role="switch" 
        id="{{ $name }}" 
        name="{{ $name }}" 
        value="1"
        @checked(old($name, $checked))
        @if($disabled) disabled @endif
        {{ $attributes }}
    >
    <label class="form-check-label fw-medium" for="{{ $name }}">{{ $label }}</label>
    @if($help)
        <div class="form-text ms-4">{{ $help }}</div>
    @endif
</div>
