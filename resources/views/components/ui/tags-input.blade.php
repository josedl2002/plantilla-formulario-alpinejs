@props([
    'name',
    'label' => null,
    'placeholder' => 'Escribe y presiona Enter',
    'required' => false,
    'disabled' => false,
    'help' => null,
    'errorKey' => null,
    'value' => null,
    'requiredWhen' => null
])

@php
    $errorKey = $errorKey ?? $name;
    $hasError = $errors->has($errorKey);
    $initialValue = old($name, $value ?? []);
    if (is_string($initialValue) && $initialValue !== '') {
        $decoded = json_decode($initialValue, true);
        $initialValue = is_array($decoded) ? $decoded : [];
    }
    $encodedValue = is_array($initialValue) ? json_encode($initialValue) : '[]';
@endphp

<div class="mb-3" x-data="tagsInput('{{ $name }}', {{ $encodedValue }})">
    @if($label)
        <label for="{{ $name }}" class="form-label fw-medium">
            {{ $label }}
            @if($required)
                <span class="text-danger" aria-label="requerido">*</span>
            @elseif($requiredWhen)
                <span class="text-danger" aria-label="requerido" x-show="{{ $requiredWhen }}"></span>
            @endif
        </label>
    @endif

    <div class="tags-input-wrapper border rounded bg-white p-2 d-flex flex-wrap align-items-center gap-1 @error($errorKey) is-invalid @enderror"
         style="min-height: 45px; cursor: text;"
         @click="$refs.input.focus()">

        <template x-for="(tag, index) in tags" :key="index">
            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle d-inline-flex align-items-center gap-1 px-2 py-1 fs-6">
                <span x-text="tag"></span>
                <button type="button"
                        class="btn-close btn-close-sm p-0 ms-1"
                        style="font-size: 0.5rem;"
                        @click.stop="removeTag(index)"
                        aria-label="Eliminar"></button>
            </span>
        </template>

        <input type="text"
               x-ref="input"
               class="tags-input-field border-0 bg-transparent outline-none flex-grow-1"
               style="min-width: 120px;"
               x-bind:placeholder="tags.length === 0 ? '{{ $placeholder }}' : ''"
               @keydown.enter.prevent="addTag($el.value)"
               @keydown.backspace="if($el.value === '' && tags.length > 0) removeTag(tags.length - 1)"
               @blur="if($el.value.trim() !== '') addTag($el.value)"
               {{ $disabled ? 'disabled' : '' }}
               aria-describedby="{{ $name }}-help {{ $name }}-error">
    </div>

    <input type="hidden" name="{{ $name }}" :value="JSON.stringify(tags)">

    @if($help)
        <div id="{{ $name }}-help" class="form-text">{{ $help }}</div>
    @endif

    @error($errorKey)
        <div id="{{ $name }}-error" class="invalid-feedback d-block" role="alert">
            {{ $message }}
        </div>
    @enderror
</div>

@once
@push('scripts')
<script>
function tagsInput(name, initialTags = []) {
    return {
        tags: initialTags,

        init() {
            if (typeof initialTags === 'string' && initialTags) {
                try {
                    this.tags = JSON.parse(initialTags);
                } catch (e) {
                    this.tags = initialTags ? [initialTags] : [];
                }
            }
        },

        addTag(value) {
            const tag = value.trim();
            if (tag && !this.tags.includes(tag)) {
                this.tags.push(tag);
            }
            this.$refs.input.value = '';
        },

        removeTag(index) {
            this.tags.splice(index, 1);
        }
    };
}
</script>
@endpush
@endonce

<style>
.tags-input-field:focus {
    outline: none !important;
    box-shadow: none !important;
}
.tags-input-wrapper.is-invalid {
    border-color: #dc3545 !important;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
}
</style>
