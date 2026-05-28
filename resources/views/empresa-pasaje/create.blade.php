@extends('layouts.app')
@section('title', 'Registro de Empresas de Pasajes')

@section('content')
@php
$venezuelanStates = [
    'Amazonas', 'Anzoátegui', 'Apure', 'Aragua', 'Barinas',
    'Bolívar', 'Carabobo', 'Cojedes', 'Delta Amacuro', 'Distrito Capital',
    'Falcón', 'Guárico', 'Lara', 'La Guaira', 'Mérida',
    'Miranda', 'Monagas', 'Nueva Esparta', 'Portuguesa', 'Sucre',
    'Táchira', 'Trujillo', 'Yaracuy', 'Zulia',
];
@endphp

<script>window.__formConfig = @json(['serverErrors' => $errors->any() ? $errors->messages() : []], JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);</script>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">

        <div class="wizard-wrapper">

            <div class="mb-4">
                <h2 class="h4 fw-semibold mb-1">Registro de Empresas de Pasajes</h2>
                <p class="text-muted mb-0">Complete los datos de la empresa y agregue entradas por cada estado donde opere</p>
            </div>

            <div x-data="wizard({
            totalSteps: 4,
            currentStep: {{ $errors->any() ? 4 : 1 }},
            transitionDirection: 'forward',
            showSuccessModal: {{ session('registered_success') ? 'true' : 'false' }},
            hasServerErrors: {{ $errors->any() ? 'true' : 'false' }},
            serverErrors: window.__formConfig.serverErrors || {},
            formData: {},
            stateEntries: [],
            sectionsWithErrors: [],
            steps: [
                { id: 1, title: 'Generales', fields: ['company_name'] },
                { id: 2, title: 'Estados', fields: [] },
                { id: 3, title: 'Observaciones', fields: [] },
                { id: 4, title: 'Revisión', fields: [] }
            ]
        })"
        x-init="initWizard()"
        @form-data-sync.window="syncFormData()"
        class="wizard-container">

            <form action="{{ route('empresa-pasaje.store') }}" method="POST" @submit.prevent="submitForm" @input="syncFormData()" novalidate>
                @csrf

                <x-ui.wizard.progress :steps="[['title'=>''],['title'=>''],['title'=>''],['title'=>'']]" />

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
                            <h5 class="card-title mb-0">1. Datos Generales de la Empresa</h5>
                            <small class="text-muted">Información básica de la empresa de pasajes</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <x-ui.input name="company_name" label="Nombre de la Empresa" placeholder="Ej: Spidi" required />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="contact_name" label="Persona de Contacto" placeholder="Nombre del representante" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="contact_phone" label="Teléfono de Contacto" placeholder="Ej: 04127778899" maxlength="11" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 2: Entradas por Estado -->
                    <div class="card step-card"
                         x-show="currentStep === 2"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">2. Entradas por Estado</h5>
                            <small class="text-muted">Agregue una entrada por cada estado donde opere la empresa</small>
                        </div>
                        <div class="card-body">
                            <template x-for="(entry, index) in stateEntries" :key="index">
                                <div class="border rounded-3 p-3 mb-3 position-relative" style="background-color: #F8F9FA;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="fw-semibold mb-0" x-text="'Entrada #' + (index + 1)"></h6>
                                        <button type="button" class="btn btn-outline-danger btn-sm" @click="removeStateEntry(index)" x-show="stateEntries.length > 1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/></svg>
                                            Eliminar
                                        </button>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'state_' + index">
                                                    Estado <span class="text-danger">*</span>
                                                </label>
                                                <div class="position-relative">
                                                    <select x-bind:name="'state_entries[' + index + '][state]'" x-bind:id="'state_' + index" x-model="entry.state" class="form-select" style="padding-right: 2.5rem;">
                                                        <option value="" disabled selected>Seleccione un estado</option>
                                                        @foreach($venezuelanStates as $st)
                                                        <option value="{{ $st }}">{{ $st }}</option>
                                                        @endforeach
                                                    </select>
                                                    <svg class="position-absolute" style="right: 12px; top: 50%; transform: translateY(-50%); pointer-events: none; color: #6c757d;" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                                        <path d="M4.427 6.427l3.396 3.396a.25.25 0 0 0 .354 0l3.396-3.396A.25.25 0 0 0 11.396 6H4.604a.25.25 0 0 0-.177.427z"/>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'transport_units_' + index">Unidades de Transporte</label>
                                                <input type="number" min="0" class="form-control" x-bind:name="'state_entries[' + index + '][transport_units]'" x-bind:id="'transport_units_' + index" x-model="entry.transport_units" placeholder="0">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'affiliated_lines_' + index">Líneas Afiliadas</label>
                                                <input type="text" class="form-control" x-bind:name="'state_entries[' + index + '][affiliated_lines]'" x-bind:id="'affiliated_lines_' + index" x-model="entry.affiliated_lines" placeholder="Ej: 12 rutas">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'registered_passengers_' + index">Pasajeros Registrados</label>
                                                <input type="number" min="0" class="form-control" x-bind:name="'state_entries[' + index + '][registered_passengers]'" x-bind:id="'registered_passengers_' + index" x-model="entry.registered_passengers" placeholder="0">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'daily_passengers_' + index">Pasajeros Diarios</label>
                                                <input type="text" class="form-control" x-bind:name="'state_entries[' + index + '][daily_passengers]'" x-bind:id="'daily_passengers_' + index" x-model="entry.daily_passengers" placeholder="Ej: 1800-2000">
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-3" style="border-color: #DEE2E6;">

                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label fw-medium">Método de Pago</label>
                                            <div class="d-flex flex-wrap gap-4">
                                                <div class="form-check form-switch mb-0">
                                                    <input type="checkbox" role="switch" class="form-check-input" x-bind:id="'payment_qr_' + index" x-bind:name="'state_entries[' + index + '][payment_qr]'" x-model="entry.payment_qr" value="1">
                                                    <label class="form-check-label fw-medium" x-bind:for="'payment_qr_' + index">QR</label>
                                                </div>
                                                <div class="form-check form-switch mb-0">
                                                    <input type="checkbox" role="switch" class="form-check-input" x-bind:id="'payment_bluetooth_' + index" x-bind:name="'state_entries[' + index + '][payment_bluetooth]'" x-model="entry.payment_bluetooth" value="1">
                                                    <label class="form-check-label fw-medium" x-bind:for="'payment_bluetooth_' + index">Bluetooth</label>
                                                </div>
                                                <div class="form-check form-switch mb-0">
                                                    <input type="checkbox" role="switch" class="form-check-input" x-bind:id="'payment_nfc_' + index" x-bind:name="'state_entries[' + index + '][payment_nfc]'" x-model="entry.payment_nfc" value="1">
                                                    <label class="form-check-label fw-medium" x-bind:for="'payment_nfc_' + index">NFC</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3 mt-2">
                                        <div class="col-md-4">
                                            <div class="form-check form-switch mb-0">
                                                <input type="checkbox" role="switch" class="form-check-input" x-bind:id="'supports_offline_' + index" x-bind:name="'state_entries[' + index + '][supports_offline]'" x-model="entry.supports_offline" value="1">
                                                <label class="form-check-label fw-medium" x-bind:for="'supports_offline_' + index">Soporta Modo Offline</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3 mt-2">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium" x-bind:for="'description_' + index">Descripción del Negocio en este Estado</label>
                                                <textarea class="form-control" rows="2" x-bind:name="'state_entries[' + index + '][description]'" x-bind:id="'description_' + index" x-model="entry.description" placeholder="Describa el modelo de negocio en este estado"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <button type="button" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center gap-2" @click="addStateEntry">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z"/></svg>
                                Agregar Estado
                            </button>
                        </div>
                    </div>

                    <!-- Paso 3: Observaciones y Reunión -->
                    <div class="card step-card"
                         x-show="currentStep === 3"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">3. Observaciones y Reunión</h5>
                            <small class="text-muted">Notas adicionales e información de la reunión</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <x-ui.textarea name="observations" label="Observaciones" placeholder="Notas adicionales sobre la empresa" rows="3" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.select name="meeting_attendance" label="Asistencia a reunión del 26 de mayo" :options="[1=>'Confirmó asistencia',0=>'No asistió']" placeholder="Seleccione" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="attendee_count" label="Cantidad de Personas" type="number" min="0" placeholder="0" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 4: Revisión y Confirmación -->
                    <div class="card step-card"
                         x-show="currentStep === 4"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">4. Revisión y Confirmación</h5>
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
                                            <div class="mb-2"><strong>Empresa:</strong> <span x-text="formData.company_name || 'No proporcionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>Contacto:</strong> <span x-text="formData.contact_name || 'No proporcionado'" class="text-muted"></span></div>
                                            <div class="mb-0"><strong>Teléfono:</strong> <span x-text="formData.contact_phone || 'No proporcionado'" class="text-muted"></span></div>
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
                                            <div class="mb-2"><strong>Asistió Reunión:</strong> <span x-text="formData.meeting_attendance === '1' ? 'Sí' : 'No'" :class="formData.meeting_attendance === '1' ? 'text-success' : 'text-muted'"></span></div>
                                            <div class="mb-2"><strong>Personas:</strong> <span x-text="formData.attendee_count || 'No especificado'" class="text-muted"></span></div>
                                            <div class="mb-0"><strong>Observaciones:</strong> <span x-text="formData.observations || 'Sin observaciones'" class="text-muted"></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.5 4.5a.5.5 0 0 0-1 0v3.362l-1.429 2.38a.5.5 0 1 0 .858.516l1.5-2.5A.5.5 0 0 0 8.5 8V4.5z"/></svg>
                                    Entradas por Estado (<span x-text="stateEntries.length"></span>)
                                </h6>
                                <template x-if="stateEntries.length === 0">
                                    <div class="alert alert-warning mb-0">No ha agregado ninguna entrada de estado.</div>
                                </template>
                                <template x-for="(entry, index) in stateEntries" :key="index">
                                    <div class="border rounded-3 p-3 mb-2" style="background-color: #F8F9FA;">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <strong class="text-primary" x-text="'#' + (index + 1) + ': ' + (entry.state || 'Estado no especificado')"></strong>
                                        </div>
                                        <div class="small row g-2">
                                            <div class="col-md-4"><strong>Unidades:</strong> <span x-text="entry.transport_units || '—'" class="text-muted"></span></div>
                                            <div class="col-md-4"><strong>Líneas:</strong> <span x-text="entry.affiliated_lines || '—'" class="text-muted"></span></div>
                                            <div class="col-md-4"><strong>Pasajeros Reg.:</strong> <span x-text="entry.registered_passengers || '—'" class="text-muted"></span></div>
                                            <div class="col-md-4"><strong>Pasajeros Diarios:</strong> <span x-text="entry.daily_passengers || '—'" class="text-muted"></span></div>
                                            <div class="col-md-4"><strong>Pago:</strong>
                                                <span x-show="entry.payment_qr" class="badge bg-primary-subtle text-primary-emphasis me-1">QR</span>
                                                <span x-show="entry.payment_bluetooth" class="badge bg-primary-subtle text-primary-emphasis me-1">BT</span>
                                                <span x-show="entry.payment_nfc" class="badge bg-primary-subtle text-primary-emphasis me-1">NFC</span>
                                                <span x-show="!entry.payment_qr && !entry.payment_bluetooth && !entry.payment_nfc" class="text-muted">—</span>
                                            </div>
                                            <div class="col-md-4"><strong>Offline:</strong> <span x-text="entry.supports_offline ? 'Sí' : 'No'" :class="entry.supports_offline ? 'text-success' : 'text-muted'"></span></div>
                                            <div class="col-12" x-show="entry.description"><strong>Descripción:</strong> <span x-text="entry.description" class="text-muted"></span></div>
                                        </div>
                                    </div>
                                </template>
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
                            <a href="{{ route('empresa-pasaje.create') }}" class="btn btn-success px-5">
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
</div>
@endsection

@push('scripts')
<script>
function wizard(config) {
    return {
        ...config,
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
            if (this.stateEntries.length === 0) {
                this.addStateEntry();
            }
            if (this.showSuccessModal) {
                const modalEl = document.getElementById('successModal');
                if (modalEl) {
                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            }
        },
        addStateEntry() {
            this.stateEntries.push({
                state: '',
                transport_units: '',
                affiliated_lines: '',
                registered_passengers: '',
                daily_passengers: '',
                payment_qr: false,
                payment_bluetooth: false,
                payment_nfc: false,
                supports_offline: false,
                description: ''
            });
            this.$nextTick(() => this.syncFormData());
        },
        removeStateEntry(index) {
            this.stateEntries.splice(index, 1);
            this.$nextTick(() => this.syncFormData());
        },
        syncFormData() {
            const fields = ['company_name', 'contact_name', 'contact_phone', 'observations', 'meeting_attendance', 'attendee_count'];
            fields.forEach(name => {
                const el = document.querySelector(`[name="${name}"]`);
                if (el) {
                    this.formData[name] = el.value;
                    if (el.tagName === 'SELECT' && el.selectedIndex >= 0) {
                        this.formData[name + '_text'] = el.options[el.selectedIndex].text;
                    }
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
            if (this.currentStep === 2) {
                if (this.stateEntries.length === 0) {
                    if (window.showToast) {
                        showToast('Entradas requeridas', 'Debe agregar al menos una entrada de estado', 'warning');
                    }
                    return false;
                }
                let valid = true;
                this.stateEntries.forEach((entry, index) => {
                    const stateEl = document.querySelector(`[name="state_entries[${index}][state]"]`);
                    if (stateEl && !entry.state) {
                        stateEl.classList.add('is-invalid');
                        valid = false;
                    } else if (stateEl) {
                        stateEl.classList.remove('is-invalid');
                    }
                });
                if (!valid && window.showToast) {
                    showToast('Campos requeridos', 'Complete el estado en todas las entradas', 'warning');
                }
                return valid;
            }
            if (this.currentStep === 1) {
                const nameEl = document.querySelector('[name="company_name"]');
                if (nameEl && !nameEl.value.trim()) {
                    nameEl.classList.add('is-invalid');
                    if (window.showToast) {
                        showToast('Campos requeridos', 'El nombre de la empresa es obligatorio', 'warning');
                    }
                    return false;
                }
                if (nameEl) nameEl.classList.remove('is-invalid');
            }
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
