@props([
    'submitText' => 'Enviar Diagnóstico',
    'prevText' => 'Anterior',
    'nextText' => 'Siguiente'
])

<div class="d-flex justify-content-between align-items-center pt-3 mt-3">

    <template x-if="currentStep > 1">
        <button type="button"
                class="btn d-flex align-items-center gap-2"
                style="background-color: #e9ecef; border-color: #dee2e6; color: #212529; transition: all 0.2s;"
                @mouseenter="$el.style.backgroundColor = '#6c757d'; $el.style.borderColor = '#6c757d'; $el.style.color = '#fff';"
                @mouseleave="$el.style.backgroundColor = '#e9ecef'; $el.style.borderColor = '#dee2e6'; $el.style.color = '#212529';"
                @click="prevStep">
            <span>←</span>
            <span class="d-none d-sm-inline">{{ $prevText }}</span>
        </button>
    </template>
    <template x-if="currentStep <= 1">
        <div></div>
    </template>

    <div class="step-counter px-3 py-1 rounded-pill small"
         style="background: var(--color-bg); color: var(--color-text-muted);">
        <span x-text="currentStep"></span> / <span x-text="totalSteps"></span>
    </div>

    <template x-if="currentStep < totalSteps">
        <button type="button"
                class="btn btn-primary d-flex align-items-center gap-2"
                @click="nextStep">
            <span class="d-none d-sm-inline">{{ $nextText }}</span>
            <span>→</span>
        </button>
    </template>

    <template x-if="currentStep >= totalSteps">
        <button type="submit"
                class="btn btn-primary px-4 d-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l2.755 2.906a.74.74 0 0 0 1.08.02L12.736 4.97a.733.733 0 0 1 1.047 0l-3.768 4.326a.757.757 0 0 1 0 1.06z"/>
            </svg>
            <span>{{ $submitText }}</span>
        </button>
    </template>
</div>
