@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'help' => null,
    'errorKey' => null,
    'maxlength' => null
])

@php
    $errorKey = $errorKey ?? $name;
    $hasError = $errors->has($errorKey);
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $name }}" class="form-label fw-medium">
            {{ $label }}
            @if($required)<span class="text-danger" aria-label="requerido">*</span>@endif
        </label>
    @endif
    
    <input 
        type="{{ $type }}" 
        name="{{ $name }}" 
        id="{{ $name }}" 
        x-ref="{{ $name }}"
        class="form-control @error($errorKey) is-invalid @enderror" 
        @if($value) value="{{ old($name, $value) }}" @else value="{{ old($name) }}" @endif
        @if($placeholder) placeholder="{{ $placeholder }}" @endif
        @if($required) required @endif
        @if($disabled) disabled @endif
        @if($maxlength) maxlength="{{ $maxlength }}" @endif
        aria-describedby="{{ $name }}-help {{ $name }}-error"
        {{ $attributes }}
    >
    
    @if($help)
        <div id="{{ $name }}-help" class="form-text">{{ $help }}</div>
    @endif
    
    @error($errorKey)
        <div id="{{ $name }}-error" class="invalid-feedback d-block" role="alert">
            {{ $message }}
        </div>
    @enderror
</div>
