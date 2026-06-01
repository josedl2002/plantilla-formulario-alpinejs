@props([
    'name', 
    'label' => null, 
    'options' => [], 
    'value' => null, 
    'required' => false,
    'help' => null,
    'errorKey' => null
])

@php
    $errorKey = $errorKey ?? $name;
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $name }}" class="form-label fw-medium">
            {{ $label }}
            @if($required)<span class="text-danger">*</span>@endif
        </label>
    @endif
    
    <div class="position-relative">
        <select 
            name="{{ $name }}" 
            id="{{ $name }}" 
            x-ref="{{ $name }}"
            class="form-select @error($errorKey) is-invalid @enderror"
            style="padding-right: 2.5rem;"
            @if($required) required @endif
            aria-describedby="{{ $name }}-help {{ $name }}-error"
            {{ $attributes }}
        >
            @if($attributes->has('placeholder'))
                <option value="" disabled selected>{{ $attributes->get('placeholder') }}</option>
            @endif
            @foreach($options as $key => $label)
                <option value="{{ $key }}" @selected(old($name, $value) == $key)>{{ $label }}</option>
            @endforeach
        </select>
        <svg class="position-absolute" style="right: 12px; top: 50%; transform: translateY(-50%); pointer-events: none; color: #6c757d;" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
            <path d="M4.427 6.427l3.396 3.396a.25.25 0 0 0 .354 0l3.396-3.396A.25.25 0 0 0 11.396 6H4.604a.25.25 0 0 0-.177.427z"/>
        </svg>
    </div>
    
    @if($help)
        <div id="{{ $name }}-help" class="form-text">{{ $help }}</div>
    @endif
    
    @error($errorKey)
        <div id="{{ $name }}-error" class="invalid-feedback d-block" role="alert">
            {{ $message }}
        </div>
    @enderror
</div>
