@extends('layouts.app')
@section('title', 'Encuesta de Diagnóstico - Metro')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">

        <div class="wizard-wrapper">

            <div class="mb-4">
                <h2 class="h4 fw-semibold mb-1">Encuesta de Diagnóstico - Metro</h2>
                <p class="text-muted mb-0">Complete el formulario de diagnóstico</p>
                @if($estacion)
                <div class="alert alert-info d-flex align-items-center gap-2 mt-3 mb-0 py-2 px-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                    </svg>
                    <span class="fw-medium">Estación: {{ $estacion }}</span>
                </div>
                @endif
            </div>

            <div x-data="wizard({
            totalSteps: 5,
            currentStep: {{ $errors->any() ? 5 : 1 }},
            transitionDirection: 'forward',
            showSuccessModal: {{ session('registered_success') ? 'true' : 'false' }},
            hasServerErrors: {{ $errors->any() ? 'true' : 'false' }},
            serverErrors: {},
            formData: {},
            sectionsWithErrors: [],
            steps: [
                { id: 1, title: 'Datos Generales', fields: ['nombre_encuestado', 'cargo'] },
                { id: 2, title: 'Información Específica', fields: [] },
                { id: 3, title: 'Detalles', fields: [] },
                { id: 4, title: 'Observaciones', fields: [] },
                { id: 5, title: 'Revisión', fields: [] }
            ]
        })"
        x-init="initWizard()"
        @form-data-sync.window="syncFormData()"
        class="wizard-container">

            <form action="{{ route('encuesta.store') }}" method="POST" @submit.prevent="submitForm" @input="syncFormData()" novalidate>
                @csrf

                @if($estacion)
                <input type="hidden" name="estacion" value="{{ $estacion }}">
                <input type="hidden" name="estacion_slug" value="{{ request()->route('estacion') }}">
                @endif

                <x-ui.wizard.progress :steps="[['title'=>'Generales'],['title'=>'Específica'],['title'=>'Detalles'],['title'=>'Observaciones'],['title'=>'Revisión']]" />

                <div class="wizard-step-wrapper" x-ref="stepWrapper">

                    <!-- Paso 1: Datos Generales -->
                    <div class="card step-card"
                         x-show="currentStep === 1"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">1. Datos Generales</h5>
                            <small class="text-muted">Información básica del encuestado</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <x-ui.input name="nombre_encuestado" label="Nombre del Encuestado" placeholder="Nombre completo" required />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="cargo" label="Cargo" placeholder="Cargo que ocupa" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="fecha" label="Fecha" type="date" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 2: Información Específica -->
                    <div class="card step-card"
                         x-show="currentStep === 2"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">2. Información Específica</h5>
                            <small class="text-muted">Complete la información solicitada</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <x-ui.textarea name="descripcion" label="Descripción" placeholder="Describa la información solicitada..." rows="5" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 3: Detalles -->
                    <div class="card step-card"
                         x-show="currentStep === 3"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">3. Detalles</h5>
                            <small class="text-muted">Detalles adicionales</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <x-ui.input name="detalle" label="Detalle" placeholder="Ingrese el detalle" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 4: Observaciones -->
                    <div class="card step-card"
                         x-show="currentStep === 4"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">4. Observaciones</h5>
                            <small class="text-muted">Notas y observaciones adicionales</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <x-ui.textarea name="observaciones" label="Observaciones" placeholder="Notas adicionales..." rows="5" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 5: Revisión y Confirmación -->
                    <div class="card step-card"
                         x-show="currentStep === 5"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">5. Revisión y Confirmación</h5>
                            <small class="text-muted">Verifique los datos antes de enviar</small>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info d-flex align-items-start gap-3 mb-4" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="flex-shrink-0 mt-1" viewBox="0 0 16 16">
                                    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                                </svg>
                                <div>
                                    <strong>¿Está seguro de enviar este registro?</strong><br>
                                    <span class="small">Revise la información a continuación. Una vez enviado, no podrá modificar los datos.</span>
                                </div>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <h6 class="text-primary fw-bold mb-3 d-flex align-items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2z"/></svg>
                                            Datos Generales
                                        </h6>
                                        <div class="small">
                                            <div class="mb-2"><strong>Nombre:</strong> <span x-text="formData.nombre_encuestado || 'No proporcionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>Cargo:</strong> <span x-text="formData.cargo || 'No proporcionado'" class="text-muted"></span></div>
                                            <div class="mb-0"><strong>Fecha:</strong> <span x-text="formData.fecha || 'No proporcionado'" class="text-muted"></span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <h6 class="text-primary fw-bold mb-3 d-flex align-items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M6 12.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zM3 8.062C3 6.76 4.76 5.5 6.5 5.5c.27 0 .514.044.756.15l1.69 1.69c.205.205.294.472.294.752 0 .28-.09.547-.294.753l-1.69 1.69c-.242.242-.51.35-.756.35-1.74 0-3.5-1.26-3.5-3.5zm2.03-2.708c.208-.106.447-.192.71-.192.53 0 1.03.236 1.39.648l1.35 1.35c-.65.68-1.49 1.12-2.41 1.12-1.11 0-2.14-.55-2.8-1.38l-1.35-1.35c.65-.72 1.49-1.18 2.41-1.18.27 0 .5.08.71.22z"/></svg>
                                            Observaciones
                                        </h6>
                                        <div class="small">
                                            <div class="mb-0"><strong>Descripción:</strong> <span x-text="(formData.descripcion || '').substring(0, 100) + ((formData.descripcion || '').length > 100 ? '...' : '') || 'No especificado'" class="text-muted"></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 p-3 rounded-3" style="background-color: #F8F9FA; border: 1px solid #DEE2E6;">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#6C757D" viewBox="0 0 16 16"><path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/></svg>
                                        <span class="small text-muted">Al confirmar, se guardarán todos los datos proporcionados.</span>
                                    </div>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" @click="goToStep(1)">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41zm-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9z"/><path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5.002 5.002 0 0 0 8 3zM3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9H3.1z"/></svg>
                                        Corregir información
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <x-ui.wizard.navigation submitText="Enviar Registro" />

            </form>

            @if(session('registered_success'))
            <div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="successModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-5">
                            <div class="mb-4 d-flex justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="72" height="72" fill="#198754" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                </svg>
                            </div>
                            <h4 class="fw-bold text-success mb-2">¡Registro completado con éxito!</h4>
                            <p class="text-muted mb-4">Los datos han sido guardados correctamente.</p>
                            @if($estacion)
                            <a href="{{ route('encuesta.create.estacion', request()->route('estacion')) }}" class="btn btn-success px-5">
                            @else
                            <a href="{{ route('encuesta.create') }}" class="btn btn-success px-5">
                            @endif
                                Aceptar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function wizard(config) {
    return {
        ...config,
        fieldLabels: {
            nombre_encuestado: 'Nombre del Encuestado',
            cargo: 'Cargo',
            fecha: 'Fecha',
            descripcion: 'Descripción',
            detalle: 'Detalle',
            observaciones: 'Observaciones',
        },
        get enterFrom() {
            return this.transitionDirection === 'forward' ? 'anim-from-right' : 'anim-from-left';
        },
        get leaveTo() {
            return this.transitionDirection === 'forward' ? 'anim-to-left' : 'anim-to-right';
        },
        get progress() {
            return ((this.currentStep - 1) / (this.totalSteps - 1)) * 100;
        },
        initWizard() {
            this.$nextTick(() => {
                this.releaseWrapperHeight();
                this.syncFormData();
            });
            if (this.showSuccessModal) {
                const modalEl = document.getElementById('successModal');
                if (modalEl) {
                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            }
        },
        syncFormData() {
            const fields = ['nombre_encuestado', 'cargo', 'fecha', 'descripcion', 'detalle', 'observaciones'];
            fields.forEach(name => {
                const el = document.querySelector(`[name="${name}"]`);
                if (el) {
                    this.formData[name] = el.value;
                }
            });
        },
        lockWrapperHeight() {
            const wrapper = this.$el.querySelector('.wizard-step-wrapper');
            const visible = wrapper?.querySelector('.step-card:not([style*="display: none"])');
            if (visible && wrapper) {
                wrapper.style.height = visible.offsetHeight + 'px';
                wrapper.style.overflow = 'hidden';
            }
        },
        releaseWrapperHeight() {
            const wrapper = this.$el.querySelector('.wizard-step-wrapper');
            if (wrapper) {
                const currentCard = wrapper.querySelector('.step-card:not([style*="display: none"])');
                if (currentCard) {
                    wrapper.style.height = currentCard.offsetHeight + 'px';
                    wrapper.style.transition = 'height 0.2s ease';
                }
                wrapper.style.overflow = '';
                setTimeout(() => { wrapper.style.transition = ''; }, 250);
            }
        },
        prevStep() {
            if (this.currentStep > 1) {
                this.syncFormData();
                this.lockWrapperHeight();
                this.transitionDirection = 'backward';
                this.currentStep--;
                window.scrollTo({ top: 0, behavior: 'smooth' });
                setTimeout(() => this.releaseWrapperHeight(), 400);
            }
        },
        nextStep() {
            if (this.validateStep()) {
                if (this.currentStep < this.totalSteps) {
                    this.syncFormData();
                    this.lockWrapperHeight();
                    this.transitionDirection = 'forward';
                    this.currentStep++;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    setTimeout(() => this.releaseWrapperHeight(), 400);
                }
            }
        },
        validateStep() {
            return true;
        },
        goToStep(step) {
            this.lockWrapperHeight();
            this.transitionDirection = step < this.currentStep ? 'backward' : 'forward';
            this.currentStep = step;
            window.scrollTo({ top: 0, behavior: 'smooth' });
            setTimeout(() => this.releaseWrapperHeight(), 400);
        },
        submitForm(e) {
            this.syncFormData();
            const submitBtn = e.submitter;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';
            e.target.submit();
        }
    };
}
</script>
@endpush

@push('styles')
<style>
.wizard-wrapper {
    background-color: transparent;
}
.wizard-step-wrapper {
    position: relative;
    min-height: 60px;
    overflow-y: auto;
}
.step-card {
    position: absolute;
    width: 100%;
    left: 0;
    top: 0;
    will-change: transform, opacity;
    background-color: #E9ECEF;
    border-radius: 8px;
}
.anim-enter { transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); }
.anim-enter-to { opacity: 1; transform: translateX(0) scale(1); }
.anim-leave { transition: all 0.2s cubic-bezier(0.55, 0, 1, 0.45); }
.anim-leave-from { opacity: 1; transform: translateX(0) scale(1); }
.anim-from-right { opacity: 0; transform: translateX(28px) scale(0.97); }
.anim-from-left { opacity: 0; transform: translateX(-28px) scale(0.97); }
.anim-to-left { opacity: 0; transform: translateX(-20px) scale(0.98); }
.anim-to-right { opacity: 0; transform: translateX(20px) scale(0.98); }
.step-card .card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #f1f3f5 100%);
    border-bottom: 1px solid #e9ecef;
}
</style>
@endpush
