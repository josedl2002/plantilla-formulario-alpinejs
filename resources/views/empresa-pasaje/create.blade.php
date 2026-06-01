@extends('layouts.app')
@section('title', 'Encuesta SUVE Superficial')

@section('content')
<script>window.__formConfig = @json(['serverErrors' => $errors->any() ? $errors->messages() : []], JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);</script>
<script>window.__estados = @json($states, JSON_UNESCAPED_UNICODE);</script>
<script>window.__oldStateEntries = @json(old('state_entries', []), JSON_UNESCAPED_UNICODE);</script>
<script>window.__oldEquipos = @json(old('equipos', []), JSON_UNESCAPED_UNICODE);</script>
<script>
function formatRif(input) {
    let cursor = input.selectionStart;
    let v = input.value;
    let rc = 0;
    for (let i = 0; i < cursor; i++) {
        if (/[A-Z0-9]/i.test(v[i])) rc++;
    }
    let raw = v.toUpperCase().replace(/[^JVEP0-9]/g, '').slice(0, 11);
    let f = raw;
    if (raw.length > 1) {
        if (raw.length <= 9) {
            f = raw[0] + '-' + raw.slice(1);
        } else {
            f = raw[0] + '-' + raw.slice(1, -1) + '-' + raw.slice(-1);
        }
    }
    let nc = 0, ri = 0;
    for (let i = 0; i < f.length && ri < rc; i++) {
        if (/[A-Z0-9]/.test(f[i])) ri++;
        nc = i + 1;
    }
    input.value = f;
    input.setSelectionRange(nc, nc);
}
</script>

<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">

        <div class="wizard-wrapper">

            <div class="mb-4">
                <h2 class="h4 fw-semibold mb-1">Encuesta SUVE Superficial:</h2>
                <h2 class="h4 fw-semibold mb-1">Empresas de cobro de pasaje digital</h2>
            </div>

            <div x-data="wizard({
            totalSteps: 6,
            currentStep: {{ $errors->any() ? 6 : 1 }},
            transitionDirection: 'forward',
            showSuccessModal: {{ session('registered_success') ? 'true' : 'false' }},
            showIntro: {{ (!$errors->any() && !session('registered_success')) ? 'true' : 'false' }},
            hasServerErrors: {{ $errors->any() ? 'true' : 'false' }},
            serverErrors: window.__formConfig.serverErrors || {},
            formData: {},
            stateEntries: [],
            equipos: [],
            selectedStates: [],
            stateError: false,
            sectionsWithErrors: [],
            estadosDisponibles: window.__estados,
            steps: [
                { id: 1, title: 'Datos Empresa', fields: ['nombre_empresa', 'rif'] },
                { id: 2, title: 'Datos Operativos', fields: [] },
                { id: 3, title: 'Equipos', fields: [] },
                { id: 4, title: 'Propuestas', fields: [] },
                { id: 5, title: 'Seguridad', fields: [] },
                { id: 6, title: 'Revisión', fields: [] }
            ]
        })"
        x-init="initWizard()"
        @form-data-sync.window="syncFormData()"
        class="wizard-container">

            <!-- Intro Overlay -->
            <div x-show="showIntro"
                 x-cloak
                 x-transition:enter="transition ease-out duration-1000"
                 x-transition:enter-start="opacity-0 scale-85 translate-y-8"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in-out duration-1500"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-110 -translate-y-8"
                 class="position-fixed top-0 start-0 w-100 h-100"
                 style="z-index: 1040; background: #ffffff; overflow-y: auto; transform-origin: center;">

                <div class="d-flex justify-content-center align-items-start min-vh-100 py-4 py-md-5">
                    <div class="card shadow-lg border-0 mx-3" style="max-width: 820px; width: 100%; border-radius: 1rem;">

                        <!-- Header -->
                        <div class="text-center position-relative" style="background: #1e3a5f; border-radius: 1rem 1rem 0 0; padding: 2.5rem 1.5rem 1.5rem;">
                            <div class="position-absolute top-0 start-50 translate-middle" style="z-index: 1;">
                                <div class="rounded-circle bg-white d-flex align-items-center justify-content-center shadow" style="width: 60px; height: 60px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#1e3a5f" viewBox="0 0 16 16">
                                        <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                                    </svg>
                                </div>
                            </div>
                            <h1 class="text-white fw-bold mb-1 mt-3" style="font-size: 1.75rem;">Encuesta SUVE Superficial</h1>
                            <p class="mb-0" style="color: rgba(255,255,255,0.65); font-size: 1.05rem;">Empresas de Transporte</p>
                        </div>

                        <!-- Welcome Text -->
                        <div class="px-4 mt-4 text-center" style="color: #334155; font-size: 0.95rem; line-height: 1.7;">
                            <p class="mb-3"><strong>Estimado(a) representante:</strong></p>
                            <p class="mb-3">El Ministerio del Poder Popular para el Transporte (MPPT) y el equipo de desarrollo del SUVE Superficial le dan la bienvenida a este formulario de recolecci&oacute;n de datos.</p>
                            <p class="mb-0">Su participaci&oacute;n es fundamental para el &eacute;xito de este nuevo sistema de cobro.</p>
                        </div>

                        <!-- Important Alert -->
                        <div class="mx-4 mt-4 p-3 rounded-3 text-center" style="background: #fef3c7; border: 1px solid #fde68a;">
                            <strong class="d-block mb-1" style="color: #92400e;">Importante</strong>
                            <small style="color: #78350f;">Por favor, responda todas las preguntas. Cada dato es indispensable para adaptar el sistema a las necesidades reales.</small>
                        </div>

                        <!-- Secciones del Formulario -->
                        <div class="px-4 mt-4">
                            <div class="row g-2">
                                <div class="col-12">
                                    <div class="d-flex align-items-center py-2 px-3 rounded-2" style="background: #f8fafc;">
                                        <span class="fw-semibold me-2" style="color: #1e3a5f; min-width: 1.5rem;">I.</span>
                                        <span style="color: #334155;">Datos de la Empresa</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex align-items-center py-2 px-3 rounded-2" style="background: #f8fafc;">
                                        <span class="fw-semibold me-2" style="color: #1e3a5f; min-width: 1.5rem;">II.</span>
                                        <span style="color: #334155;">Datos Operativos por Estado</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex align-items-center py-2 px-3 rounded-2" style="background: #f8fafc;">
                                        <span class="fw-semibold me-2" style="color: #1e3a5f; min-width: 1.5rem;">III.</span>
                                        <span style="color: #334155;">Inventario de Equipos de Cobro</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex align-items-center py-2 px-3 rounded-2" style="background: #f8fafc;">
                                        <span class="fw-semibold me-2" style="color: #1e3a5f; min-width: 1.5rem;">IV.</span>
                                        <span style="color: #334155;">Propuestas de Comunicaci&oacute;n y Difusi&oacute;n</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex align-items-center py-2 px-3 rounded-2" style="background: #f8fafc;">
                                        <span class="fw-semibold me-2" style="color: #1e3a5f; min-width: 1.5rem;">V.</span>
                                        <span style="color: #334155;">Seguridad Operacional</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex align-items-center py-2 px-3 rounded-2" style="background: #f8fafc;">
                                        <span class="fw-semibold me-2" style="color: #1e3a5f; min-width: 1.5rem;">VI.</span>
                                        <span style="color: #334155;">Revisi&oacute;n y Confirmaci&oacute;n</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CTA Button -->
                        <div class="text-center px-4 pb-4 mt-4">
                            <button type="button" @click="showIntro = false"
                                    class="btn fw-semibold rounded-3 text-white border-0"
                                    style="background: #1e3a5f; font-size: 0.95rem; padding: 0.4rem 3rem; transition: background 0.2s;"
                                    @mouseenter="$el.style.background = '#152d45'"
                                    @mouseleave="$el.style.background = '#1e3a5f'">
                                Comenzar Encuesta
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <form action="{{ route('empresa-pasaje.store') }}" method="POST" @submit.prevent="submitForm" @input="syncFormData()" novalidate>
                @csrf

                <x-ui.wizard.progress :steps="[['title'=>''],['title'=>''],['title'=>''],['title'=>''],['title'=>''],['title'=>'']]" />

                <div class="wizard-step-wrapper" x-ref="stepWrapper">

                    <!-- Paso 1: Datos de la Empresa -->
                    <div class="card step-card"
                         x-show="currentStep === 1"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">1. Datos de la Empresa</h5>
                            <small class="text-muted">Información básica de la empresa de transporte</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <x-ui.input name="nombre_empresa" label="Nombre de la Empresa / Razón Social" placeholder="Ej: Transportes XYZ C.A." required />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="rif" label="RIF" placeholder="J-00000000-0" maxlength="12" required oninput="formatRif(this)" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="nombre_comercial" label="Nombre Comercial / Línea de Transporte" placeholder="Nombre comercial" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="contacto" label="Persona de Contacto" placeholder="Nombre del representante" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="telefono" label="Teléfono de Contacto" placeholder="Ej: 04127778899" maxlength="11" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="correo_electronico" label="Correo Electrónico" type="email" placeholder="correo@ejemplo.com" />
                                </div>
                            </div>

                            <hr class="my-4">
                            <h6 class="fw-semibold mb-3">Estados en donde tiene presencia</h6>
                            <div class="row g-2">
                                <template x-for="estado in estadosDisponibles" :key="estado">
                                    <div class="col-md-4 col-lg-3">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" x-bind:id="'chk_' + estado" @change="toggleState(estado)" :checked="selectedStates.includes(estado)">
                                            <label class="form-check-label" x-bind:for="'chk_' + estado" x-text="estado"></label>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <div x-show="selectedStates.length === 0 && !stateError" class="text-primary fw-bold small mt-2">
                                Seleccione al menos un estado donde opere la empresa.
                            </div>
                            <div x-show="selectedStates.length === 0 && stateError" class="text-danger fw-bold small mt-2 d-flex align-items-center gap-1" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M8 4a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0v-3A.5.5 0 0 1 8 4zm0 8a1 1 0 1 0 0-2 1 1 0 0 0 0 2zM8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm0-1A7 7 0 1 1 8 1a7 7 0 0 1 0 14z"/></svg>
                                Debe seleccionar al menos un estado para continuar con la siguiente sección.
                            </div>
                        </div>
                    </div>

                    <!-- Paso 2: Datos Operativos por Estado -->
                    <div class="card step-card"
                         x-show="currentStep === 2"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">2. Datos Operativos por Estado</h5>
                            <small class="text-muted">Complete los datos operativos para cada estado seleccionado</small>
                        </div>
                        <div class="card-body">
                            <template x-if="selectedStates.length === 0">
                                <div class="alert alert-warning">No ha seleccionado estados en el paso anterior.</div>
                            </template>
                            <template x-for="(estado, idx) in selectedStates" :key="estado">
                                <div class="border rounded-3 p-3 mb-4 position-relative" style="background-color: #F8F9FA;">
                                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                                        <span x-text="estado"></span>
                                    </h6>
                                    <input type="hidden" x-bind:name="'state_entries[' + idx + '][estado_presencia]'" x-bind:value="selectedStates[idx]">

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'lineas_afiliadas_' + idx">Cantidad de Líneas Afiliadas</label>
                                                <input type="number" min="0" class="form-control" x-bind:name="'state_entries[' + idx + '][lineas_afiliadas]'" x-bind:id="'lineas_afiliadas_' + idx" x-model="stateEntries[idx].lineas_afiliadas" placeholder="0">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'unidades_transporte_' + idx">Cantidad de Unidades de Transporte</label>
                                                <input type="number" min="0" class="form-control" x-bind:name="'state_entries[' + idx + '][unidades_transporte]'" x-bind:id="'unidades_transporte_' + idx" x-model="stateEntries[idx].unidades_transporte" placeholder="0">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'pasajeros_diarios_' + idx">Pasajeros Movilizados Diariamente</label>
                                                <input type="number" min="0" class="form-control" x-bind:name="'state_entries[' + idx + '][pasajeros_diarios]'" x-bind:id="'pasajeros_diarios_' + idx" x-model="stateEntries[idx].pasajeros_diarios" placeholder="0">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-12">
                                            <label class="form-label fw-medium">Tecnologías Utilizadas</label>
                                            <div class="d-flex flex-wrap gap-4">
                                                <div class="form-check form-switch mb-0">
                                                    <input type="checkbox" role="switch" class="form-check-input" x-bind:id="'metodo_qr_' + idx" x-bind:name="'state_entries[' + idx + '][metodo_qr]'" x-model="stateEntries[idx].metodo_qr" value="1">
                                                    <label class="form-check-label fw-medium" x-bind:for="'metodo_qr_' + idx">QR</label>
                                                </div>
                                                <div class="form-check form-switch mb-0">
                                                    <input type="checkbox" role="switch" class="form-check-input" x-bind:id="'metodo_bluetooth_' + idx" x-bind:name="'state_entries[' + idx + '][metodo_bluetooth]'" x-model="stateEntries[idx].metodo_bluetooth" value="1">
                                                    <label class="form-check-label fw-medium" x-bind:for="'metodo_bluetooth_' + idx">Bluetooth</label>
                                                </div>
                                                <div class="form-check form-switch mb-0">
                                                    <input type="checkbox" role="switch" class="form-check-input" x-bind:id="'metodo_nfc_' + idx" x-bind:name="'state_entries[' + idx + '][metodo_nfc]'" x-model="stateEntries[idx].metodo_nfc" value="1">
                                                    <label class="form-check-label fw-medium" x-bind:for="'metodo_nfc_' + idx">NFC</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <label class="form-label fw-medium mb-0">Rutas que Opera en este Estado</label>
                                            <button type="button" class="btn btn-outline-primary btn-sm" @click="addRuta(idx)">
                                                + Agregar Ruta
                                            </button>
                                        </div>
                                        <template x-for="(ruta, rIdx) in stateEntries[idx].rutas" :key="rIdx">
                                            <div class="border rounded-2 p-2 mb-2" style="background-color: white;">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <small class="fw-medium" x-text="'Ruta #' + (rIdx + 1)"></small>
                                                    <button type="button" class="btn btn-outline-danger btn-sm py-0 px-1" @click="removeRuta(idx, rIdx)">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1H2.5zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5zM8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5zm3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0z"/></svg>
                                                    </button>
                                                </div>
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control form-control-sm" placeholder="Nombre/código" x-bind:name="'state_entries[' + idx + '][rutas][' + rIdx + '][nombre_codigo]'" x-model="ruta.nombre_codigo">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control form-control-sm" placeholder="Origen" x-bind:name="'state_entries[' + idx + '][rutas][' + rIdx + '][origen]'" x-model="ruta.origen">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control form-control-sm" placeholder="Destino" x-bind:name="'state_entries[' + idx + '][rutas][' + rIdx + '][destino]'" x-model="ruta.destino">
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="(!stateEntries[idx].rutas || stateEntries[idx].rutas.length === 0)">
                                            <small class="text-muted">No ha agregado rutas. Haga clic en "+ Agregar Ruta" para añadir una.</small>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Paso 3: Equipos de Cobro -->
                    <div class="card step-card"
                         x-show="currentStep === 3"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">3. Inventario de Equipos de Cobro</h5>
                            <small class="text-muted">Registre los equipos de cobro electrónico</small>
                        </div>
                        <div class="card-body">
                            <template x-for="(equipo, index) in equipos" :key="index">
                                <div class="border rounded-3 p-3 mb-3 position-relative" style="background-color: #F8F9FA;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="fw-semibold mb-0" x-text="'Equipo #' + (index + 1)"></h6>
                                        <button type="button" class="btn btn-outline-danger btn-sm" @click="removeEquipo(index)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/></svg>
                                            Eliminar
                                        </button>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'equipo_marca_' + index">Marca <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" x-bind:name="'equipos[' + index + '][marca]'" x-bind:id="'equipo_marca_' + index" x-model="equipo.marca" placeholder="Marca del equipo">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'equipo_modelo_' + index">Modelo <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" x-bind:name="'equipos[' + index + '][modelo]'" x-bind:id="'equipo_modelo_' + index" x-model="equipo.modelo" placeholder="Modelo">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'equipo_serie_' + index">Número de Serie <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" x-bind:name="'equipos[' + index + '][numero_serie]'" x-bind:id="'equipo_serie_' + index" x-model="equipo.numero_serie" placeholder="Número de serie">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'equipo_id_interno_' + index">ID Interno / Código Asignado</label>
                                                <input type="text" class="form-control" x-bind:name="'equipos[' + index + '][id_interno]'" x-bind:id="'equipo_id_interno_' + index" x-model="equipo.id_interno" placeholder="Código interno">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <button type="button" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center gap-2" @click="addEquipo">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z"/></svg>
                                Agregar Equipo
                            </button>

                        
                        </div>
                    </div>

                    <!-- Paso 4: Propuestas de Comunicación y Difusión -->
                    <div class="card step-card"
                         x-show="currentStep === 4"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">4. Propuestas de Comunicación y Difusión</h5>
                            <small class="text-muted">Con el objetivo de diseñar una estrategia de lanzamiento que logre un alto impacto y una excelente aceptación por parte de los pasajeros, ¿qué tipo de acciones propondría para alcanzar los siguientes fines?</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <x-ui.textarea name="estrategias_comunicacion" label="Estrategias de Comunicación" placeholder="Ej: Informar eficazmente al pasajero sobre las características del nuevo sistema. (especifique)" rows="4" />
                                </div>
                                <div class="col-12">
                                    <x-ui.textarea name="estrategias_comerciales" label="Estrategias Comerciales" placeholder="Ej: Impulsar la adopción, uso y rentabilidad del servicio. (especifique)" rows="4" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 5: Seguridad Operacional -->
                    <div class="card step-card"
                         x-show="currentStep === 5"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">5. Seguridad Operacional</h5>
                            <small class="text-muted">Con base en el planteamiento presentado por el MPPT, para el nuevo sistema de cobro de pasaje</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <x-ui.textarea name="seguridad_operacional" label="Aportes para blindar la solución" placeholder="¿Cuáles serían los principales aportes de su organización para blindar la solución ante escenarios de fraude y debilidades operativas?" rows="5" />
                                </div>
                                <div class="col-12">
                                    <x-ui.textarea name="observacion" label="Observaciones adicionales (opcional)" placeholder="Notas adicionales sobre la empresa..." rows="3" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 6: Revisión y Confirmación -->
                    <div class="card step-card"
                         x-show="currentStep === 6"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">6. Revisión y Confirmación</h5>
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

                            <template x-if="hasServerErrors">
                                <div class="alert alert-danger d-flex align-items-start gap-3 mb-4" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="flex-shrink-0 mt-1" viewBox="0 0 16 16">
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4zm.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
                                    </svg>
                                    <div>
                                        <strong>Errores de validación</strong>
                                        <ul class="mb-0 mt-1 small">
                                            <template x-for="(messages, field) in serverErrors" :key="field">
                                                <li><strong x-text="getFieldLabel(field)"></strong>: <span x-text="messages.join(', ')"></span></li>
                                            </template>
                                        </ul>
                                    </div>
                                </div>
                            </template>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <h6 class="text-primary fw-bold mb-3 d-flex align-items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2z"/></svg>
                                            Datos de la Empresa
                                        </h6>
                                        <div class="small">
                                            <div class="mb-2"><strong>Empresa:</strong> <span x-text="formData.nombre_empresa || 'No proporcionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>RIF:</strong> <span x-text="formData.rif || 'No proporcionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>Comercial:</strong> <span x-text="formData.nombre_comercial || 'No proporcionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>Contacto:</strong> <span x-text="formData.contacto || 'No proporcionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>Teléfono:</strong> <span x-text="formData.telefono || 'No proporcionado'" class="text-muted"></span></div>
                                            <div class="mb-0"><strong>Correo:</strong> <span x-text="formData.correo_electronico || 'No proporcionado'" class="text-muted"></span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <h6 class="text-primary fw-bold mb-3 d-flex align-items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M6 12.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zM3 8.062C3 6.76 4.76 5.5 6.5 5.5c.27 0 .514.044.756.15l1.69 1.69c.205.205.294.472.294.752 0 .28-.09.547-.294.753l-1.69 1.69c-.242.242-.51.35-.756.35-1.74 0-3.5-1.26-3.5-3.5zm2.03-2.708c.208-.106.447-.192.71-.192.53 0 1.03.236 1.39.648l1.35 1.35c-.65.68-1.49 1.12-2.41 1.12-1.11 0-2.14-.55-2.8-1.38l-1.35-1.35c.65-.72 1.49-1.18 2.41-1.18.27 0 .5.08.71.22z"/></svg>
                                            Propuestas de Comunicación
                                        </h6>
                                        <div class="small">
                                            <div class="mb-2"><strong>Estrategias de Comunicación:</strong> <span x-text="(formData.estrategias_comunicacion || '').substring(0, 120) + ((formData.estrategias_comunicacion || '').length > 120 ? '...' : '') || 'No especificado'" class="text-muted"></span></div>
                                            <div class="mb-0"><strong>Estrategias Comerciales:</strong> <span x-text="(formData.estrategias_comerciales || '').substring(0, 120) + ((formData.estrategias_comerciales || '').length > 120 ? '...' : '') || 'No especificado'" class="text-muted"></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.5 4.5a.5.5 0 0 0-1 0v3.362l-1.429 2.38a.5.5 0 1 0 .858.516l1.5-2.5A.5.5 0 0 0 8.5 8V4.5z"/></svg>
                                    Estados y Datos Operativos (<span x-text="selectedStates.length"></span>)
                                </h6>
                                <template x-if="selectedStates.length === 0">
                                    <div class="alert alert-warning mb-0">No ha seleccionado ningún estado.</div>
                                </template>
                                <template x-for="(estado, idx) in selectedStates" :key="estado">
                                    <div class="border rounded-3 p-3 mb-2" style="background-color: #F8F9FA;">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <strong class="text-primary" x-text="estado"></strong>
                                        </div>
                                        <div class="small row g-2">
                                            <div class="col-md-4"><strong>Líneas Afiliadas:</strong> <span x-text="stateEntries[idx]?.lineas_afiliadas || '—'" class="text-muted"></span></div>
                                            <div class="col-md-4"><strong>Unidades:</strong> <span x-text="stateEntries[idx]?.unidades_transporte || '—'" class="text-muted"></span></div>
                                            <div class="col-md-4"><strong>Pasajeros Diarios:</strong> <span x-text="stateEntries[idx]?.pasajeros_diarios || '—'" class="text-muted"></span></div>
                                            <div class="col-md-4"><strong>Tecnologías:</strong>
                                                <span x-show="stateEntries[idx]?.metodo_qr" class="badge bg-primary-subtle text-primary-emphasis me-1">QR</span>
                                                <span x-show="stateEntries[idx]?.metodo_bluetooth" class="badge bg-primary-subtle text-primary-emphasis me-1">BT</span>
                                                <span x-show="stateEntries[idx]?.metodo_nfc" class="badge bg-primary-subtle text-primary-emphasis me-1">NFC</span>
                                                <span x-show="!stateEntries[idx]?.metodo_qr && !stateEntries[idx]?.metodo_bluetooth && !stateEntries[idx]?.metodo_nfc" class="text-muted">—</span>
                                            </div>
                                            <div class="col-md-4"><strong>Rutas:</strong> <span x-text="(stateEntries[idx]?.rutas?.length || 0) + ' rutas'" class="text-muted"></span></div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div class="mt-4" x-show="equipos.length > 0">
                                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.5 4.5a.5.5 0 0 0-1 0v3.362l-1.429 2.38a.5.5 0 1 0 .858.516l1.5-2.5A.5.5 0 0 0 8.5 8V4.5z"/></svg>
                                    Equipos de Cobro (<span x-text="equipos.length"></span>)
                                </h6>
                                <template x-for="(equipo, index) in equipos" :key="index">
                                    <div class="border rounded-3 p-2 mb-1 small" style="background-color: #F8F9FA;">
                                        <strong>#<span x-text="index + 1"></span>:</strong>
                                        <span x-text="equipo.marca + ' / ' + equipo.modelo + ' (Serie: ' + equipo.numero_serie + ')'"></span>
                                    </div>
                                </template>
                            </div>

                            <div class="mt-4" x-show="formData.seguridad_operacional">
                                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/></svg>
                                    Seguridad Operacional
                                </h6>
                                <div class="border rounded-3 p-3 mb-2 small" style="background-color: #F8F9FA;">
                                    <div class="mb-0"><strong>Aportes:</strong> <span x-text="(formData.seguridad_operacional || '').substring(0, 200) + ((formData.seguridad_operacional || '').length > 200 ? '...' : '') || 'No especificado'" class="text-muted"></span></div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M6 12.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zM3 8.062C3 6.76 4.76 5.5 6.5 5.5c.27 0 .514.044.756.15l1.69 1.69c.205.205.294.472.294.752 0 .28-.09.547-.294.753l-1.69 1.69c-.242.242-.51.35-.756.35-1.74 0-3.5-1.26-3.5-3.5zm2.03-2.708c.208-.106.447-.192.71-.192.53 0 1.03.236 1.39.648l1.35 1.35c-.65.68-1.49 1.12-2.41 1.12-1.11 0-2.14-.55-2.8-1.38l-1.35-1.35c.65-.72 1.49-1.18 2.41-1.18.27 0 .5.08.71.22z"/></svg>
                                    Observaciones adicionales
                                </h6>
                                <div class="small">
                                    <span x-text="formData.observacion || 'Sin observaciones'" class="text-muted"></span>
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
                            <a href="https://www.mppt.gob.ve/" class="btn btn-success px-5">
                                Ir a la página del MPPT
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
            nombre_empresa: 'Nombre de la Empresa / Razón Social',
            rif: 'RIF',
            nombre_comercial: 'Nombre Comercial / Línea de Transporte',
            contacto: 'Persona de Contacto',
            telefono: 'Teléfono de Contacto',
            correo_electronico: 'Correo Electrónico',
            observacion: 'Observaciones',
            propuesta_comunicacion: 'Propuesta de Comunicación',
            estrategias_comunicacion: 'Estrategias de Comunicación',
            estrategias_comerciales: 'Estrategias Comerciales',
            seguridad_operacional: 'Seguridad Operacional',
            'state_entries.*.lineas_afiliadas': 'Cantidad de Líneas Afiliadas',
            'state_entries.*.unidades_transporte': 'Cantidad de Unidades de Transporte',
            'state_entries.*.pasajeros_diarios': 'Pasajeros Movilizados Diariamente',
            'state_entries.*.rutas.*.nombre_codigo': 'Nombre/código de la ruta',
            'state_entries.*.rutas.*.origen': 'Origen de la ruta',
            'state_entries.*.rutas.*.destino': 'Destino de la ruta',
            'equipos.*.marca': 'Marca del equipo',
            'equipos.*.modelo': 'Modelo del equipo',
            'equipos.*.numero_serie': 'Número de serie del equipo',
            'equipos.*.id_interno': 'ID Interno / Código Asignado',
            state_entries: 'Entradas por Estado',
            equipos: 'Equipos de Cobro',
        },
        getFieldLabel(field) {
            const normalized = field.replace(/\.\d+/g, '.*');
            return this.fieldLabels[normalized] || this.fieldLabels[field] || field;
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
            if (window.__oldStateEntries && window.__oldStateEntries.length > 0) {
                this.selectedStates = window.__oldStateEntries.map(e => e.estado_presencia);
                this.stateEntries = window.__oldStateEntries.map(e => ({
                    estado_presencia: e.estado_presencia,
                    lineas_afiliadas: e.lineas_afiliadas || '',
                    unidades_transporte: e.unidades_transporte || '',
                    pasajeros_diarios: e.pasajeros_diarios || '',
                    metodo_qr: e.metodo_qr === '1' || e.metodo_qr === true,
                    metodo_bluetooth: e.metodo_bluetooth === '1' || e.metodo_bluetooth === true,
                    metodo_nfc: e.metodo_nfc === '1' || e.metodo_nfc === true,
                    rutas: e.rutas || []
                }));
            }
            if (window.__oldEquipos && window.__oldEquipos.length > 0) {
                this.equipos = window.__oldEquipos;
            }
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
        toggleState(state) {
            const idx = this.selectedStates.indexOf(state);
            if (idx >= 0) {
                this.selectedStates.splice(idx, 1);
                this.stateError = false;
                this.stateEntries.splice(
                    this.stateEntries.findIndex(e => e.estado_presencia === state), 1
                );
            } else {
                this.selectedStates.push(state);
                this.stateError = false;
                this.stateEntries.push({
                    estado_presencia: state,
                    lineas_afiliadas: '',
                    unidades_transporte: '',
                    pasajeros_diarios: '',
                    metodo_qr: false,
                    metodo_bluetooth: false,
                    metodo_nfc: false,
                    rutas: []
                });
            }
        },
        addRuta(stateIdx) {
            if (!this.stateEntries[stateIdx].rutas) {
                this.stateEntries[stateIdx].rutas = [];
            }
            this.stateEntries[stateIdx].rutas.push({
                nombre_codigo: '',
                origen: '',
                destino: ''
            });
        },
        removeRuta(stateIdx, rutaIdx) {
            this.stateEntries[stateIdx].rutas.splice(rutaIdx, 1);
            this.$nextTick(() => this.syncFormData());
        },
        addEquipo() {
            this.equipos.push({
                marca: '',
                modelo: '',
                numero_serie: '',
                id_interno: ''
            });
            this.$nextTick(() => this.syncFormData());
        },
        removeEquipo(index) {
            this.equipos.splice(index, 1);
            this.$nextTick(() => this.syncFormData());
        },
        syncFormData() {
            const fields = ['nombre_empresa', 'rif', 'nombre_comercial', 'contacto', 'telefono', 'correo_electronico', 'observacion', 'propuesta_comunicacion', 'estrategias_comunicacion', 'estrategias_comerciales', 'seguridad_operacional'];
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
                if (this.currentStep === 1) this.stateError = false;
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
            if (this.currentStep === 1) {
                const nameEl = document.querySelector('[name="nombre_empresa"]');
                if (nameEl && !nameEl.value.trim()) {
                    nameEl.classList.add('is-invalid');
                    if (window.showToast) {
                        showToast('Campos requeridos', 'El nombre de la empresa es obligatorio', 'warning');
                    }
                    return false;
                }
                if (nameEl) nameEl.classList.remove('is-invalid');

                const rifEl = document.querySelector('[name="rif"]');
                if (rifEl && !rifEl.value.trim()) {
                    rifEl.classList.add('is-invalid');
                    if (window.showToast) {
                        showToast('Campos requeridos', 'El RIF es obligatorio', 'warning');
                    }
                    return false;
                }
                if (rifEl) rifEl.classList.remove('is-invalid');

                if (this.selectedStates.length === 0) {
                    this.stateError = true;
                    if (window.showToast) {
                        showToast('Campos requeridos', 'Debe seleccionar al menos un estado para continuar', 'warning');
                    }
                    return false;
                }
                this.stateError = false;
                return true;
            }
            if (this.currentStep === 2) {
                if (this.selectedStates.length === 0) {
                    if (window.showToast) {
                        showToast('Campos requeridos', 'Debe seleccionar al menos un estado en el paso anterior', 'warning');
                    }
                    return false;
                }
                let valid = true;
                this.selectedStates.forEach((state, idx) => {
                    const entry = this.stateEntries[idx];
                    if (entry) {
                        ['lineas_afiliadas', 'unidades_transporte', 'pasajeros_diarios'].forEach(f => {
                            const el = document.querySelector(`[name="state_entries[${idx}][${f}]"]`);
                            if (el) el.classList.remove('is-invalid');
                        });
                        if (entry.rutas && entry.rutas.length > 0) {
                            entry.rutas.forEach((ruta, rIdx) => {
                                ['nombre_codigo', 'origen', 'destino'].forEach(f => {
                                    const el = document.querySelector(`[name="state_entries[${idx}][rutas][${rIdx}][${f}]"]`);
                                    if (!ruta[f] || !ruta[f].trim()) {
                                        if (el) el.classList.add('is-invalid');
                                        valid = false;
                                    } else {
                                        if (el) el.classList.remove('is-invalid');
                                    }
                                });
                            });
                        }
                    }
                });
                if (!valid && window.showToast) {
                    showToast('Campos requeridos', 'Complete nombre/código, origen y destino en todas las rutas agregadas', 'warning');
                }
                return valid;
            }
            if (this.currentStep === 3) {
                if (this.equipos.length > 0) {
                    let valid = true;
                    this.equipos.forEach((eq, idx) => {
                        ['marca', 'modelo', 'numero_serie'].forEach(f => {
                            const el = document.querySelector(`[name="equipos[${idx}][${f}]"]`);
                            if (!eq[f] || !eq[f].trim()) {
                                if (el) el.classList.add('is-invalid');
                                valid = false;
                            } else {
                                if (el) el.classList.remove('is-invalid');
                            }
                        });
                    });
                    if (!valid && window.showToast) {
                        showToast('Campos requeridos', 'Complete marca, modelo y número de serie en todos los equipos', 'warning');
                    }
                    return valid;
                }
                return true;
            }
            return true;
        },
        goToStep(step) {
            this.lockWrapperHeight();
            this.transitionDirection = step < this.currentStep ? 'backward' : 'forward';
            this.currentStep = step;
            if (step === 1) this.stateError = false;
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

[x-cloak] { display: none !important; }
</style>
@endpush
