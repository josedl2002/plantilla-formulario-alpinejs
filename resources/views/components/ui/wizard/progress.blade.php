@props(['steps' => []])

@php
    $total = count($steps);
@endphp

<div class="wizard-progress-container mb-4"
     role="progressbar"
     aria-label="Progreso del diagnóstico"
     :aria-valuenow="currentStep"
     aria-valuemin="1"
     :aria-valuemax="totalSteps"
     :aria-valuetext="`Paso ${currentStep} de ${totalSteps}: ${steps[currentStep - 1]?.title || 'Actual'}`">

    <!-- Contenedor de indicadores y barra -->
    <div class="wizard-indicators-wrapper position-relative mb-3">
        
        <!-- Barra de progreso (track + fill) -->
        <div class="wizard-progress-bar position-absolute start-0 end-0" style="top: 50%; transform: translateY(14px);">
            <div class="wizard-track rounded-pill" style="height: 6px; background: #E2E8F0;"></div>
             <div class="wizard-fill position-absolute top-0 start-0 rounded-pill" 
                  style="height: 6px; background: linear-gradient(90deg, #1E40AF 0%, #3B82F6 100%); transition: width 0.4s ease;"
                  :style="{ width: progress + '%' }">
            </div>
        </div>

        <!-- Círculos indicadores sobre la barra -->
        <div class="wizard-dots position-absolute top-50 start-0 end-0 d-flex justify-content-between" 
             style="transform: translateY(0);">
            @foreach($steps as $index => $step)
                @php 
                    $stepNum = $index + 1;
                @endphp
<div class="wizard-dot-wrapper d-flex flex-column align-items-center"
                      role="button"
                      tabindex="0"
@click="if({{ $stepNum }} < currentStep) { currentStep = {{ $stepNum }}; }"
                      @keydown.enter="if({{ $stepNum }} < currentStep) { currentStep = {{ $stepNum }}; }"
                      :style="cursor = '{{ $stepNum }}' < currentStep ? 'pointer' : 'default'"
                      aria-label="Paso {{ $stepNum }}: {{ $step['title'] ?? 'Paso ' . $stepNum }}"
                      title="{{ $step['title'] ?? 'Paso ' . $stepNum }}">
                    
                    <!-- Círculo indicador -->
                    <div class="wizard-dot rounded-circle d-flex align-items-center justify-content-center"
                          :class="{
                             'wizard-dot-completed': currentStep > {{ $stepNum }},
                             'wizard-dot-active': currentStep === {{ $stepNum }},
                             'wizard-dot-pending': currentStep < {{ $stepNum }},
                             'wizard-dot-error': sectionsWithErrors.includes({{ $stepNum }})
                          }"
                         style="width: 28px; height: 28px; transition: all 0.3s ease;">
                        
                        <!-- Estado: completado (✓) -->
                        <template x-if="currentStep > {{ $stepNum }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="white" viewBox="0 0 16 16">
                                <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                            </svg>
                        </template>
                        
                        <!-- Estado: activo (número) -->
                        <template x-if="currentStep === {{ $stepNum }}">
                            <span class="text-white fw-bold" style="font-size: 0.75rem;" x-text="{{ $stepNum }}"></span>
                        </template>
                        
                        <!-- Estado: pendiente (número gris) -->
                        <template x-if="currentStep < {{ $stepNum }}">
                            <span class="text-muted fw-medium" style="font-size: 0.75rem;" x-text="{{ $stepNum }}"></span>
                        </template>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Labels de las Fases -->
    <div class="wizard-labels d-flex justify-content-between mt-2">
        @foreach($steps as $index => $step)
            @php 
                $stepNum = $index + 1;
            @endphp
            <div class="text-center flex-fill" 
                 @if($stepNum < $total)
                 role="button" tabindex="0"
@click="if({{ $stepNum }} < currentStep) { currentStep = {{ $stepNum }}; }"
                  @keydown.enter="if({{ $stepNum }} < currentStep) { currentStep = {{ $stepNum }}; }"
                 @endif
                 :style="cursor = '{{ $stepNum }}' < currentStep ? 'pointer' : 'default'">
                <span class="wizard-label d-inline-block"
                      :class="{
                         'fw-600 text-primary': currentStep === {{ $stepNum }},
                         'fw-500 text-dark': currentStep > {{ $stepNum }},
                         'fw-400 text-muted': currentStep < {{ $stepNum }},
                         'text-danger': sectionsWithErrors.includes({{ $stepNum }})
                       }"
                      style="font-size: 0.7rem; white-space: nowrap; transition: all 0.3s ease;">
                    {{ $step['title'] ?? "Paso $stepNum" }}
                </span>
            </div>
        @endforeach
    </div>

<!-- Texto accesible para screen readers -->
    <div class="visually-hidden" x-text="`Paso ${currentStep} de ${totalSteps}: ${steps[currentStep - 1]?.title || 'Actual'}`"></div>
</div>

@push('styles')
<style>
.wizard-progress-container {
    padding: 1.25rem 1.5rem;
    background: linear-gradient(135deg, #FAFAFA 0%, #F1F5F9 100%);
    border-radius: 12px;
    border: 1px solid #E2E8F0;
}

/* Centrar el wrapper completo */
.wizard-indicators-wrapper {
    position: relative;
    margin-bottom: 1.5rem;
    max-width: 100%;
    margin-left: auto;
    margin-right: auto;
}

.wizard-progress-bar {
    margin: 0 10px;
}

.wizard-dots {
    padding: 0 10px;
}

.wizard-dot-wrapper {
    z-index: 1;
}

.wizard-dot {
    border: 2px solid transparent;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.wizard-dot-completed {
    background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%);
    border-color: #1E40AF;
}

.wizard-dot-active {
    background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%);
    border-color: white;
    box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.3);
    transform: scale(1.1);
}

.wizard-dot-pending {
    background: white;
    border-color: #CBD5E1;
}

.wizard-dot-error {
    background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%) !important;
    border-color: #DC2626 !important;
}

.wizard-label {
    max-width: 80px;
    overflow: hidden;
    text-overflow: ellipsis;
}

@media (max-width: 768px) {
    .wizard-dot {
        width: 24px !important;
        height: 24px !important;
    }

    .wizard-track, .wizard-fill {
        height: 4px !important;
    }
}
</style>
@endpush