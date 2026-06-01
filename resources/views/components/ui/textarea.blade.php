@props([
    'name', 
    'label' => null, 
    'value' => null, 
    'placeholder' => null, 
    'required' => false,
    'disabled' => false,
    'help' => null,
    'errorKey' => null,
    'rows' => 3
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
    
    <textarea 
        name="{{ $name }}" 
        id="{{ $name }}" 
        x-ref="{{ $name }}"
        class="form-control @error($errorKey) is-invalid @enderror"
        rows="{{ $rows }}"
        @if($placeholder) placeholder="{{ $placeholder }}" @endif
        @if($required) required @endif
        @if($disabled) disabled @endif
        aria-describedby="{{ $name }}-help {{ $name }}-error"
        {{ $attributes }}
    >{{ old($name, $value) }}</textarea>
    
    @if($help)
        <div id="{{ $name }}-help" class="form-text">{{ $help }}</div>
    @endif
    
    @error($errorKey)
        <div id="{{ $name }}-error" class="invalid-feedback d-block" role="alert">
            {{ $message }}
        </div>
    @enderror
</div>
