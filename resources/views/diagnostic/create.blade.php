@extends('layouts.app')
@section('title', 'Diagnóstico de Transporte')

@section('content')
@php
$fieldSectionMap = [
    'entity_name' => 1, 'transport_type' => 1, 'country_region' => 1,
    'authority_name' => 1, 'authority_position' => 1, 'authority_email' => 1,
    'authority_phone' => 1, 'entity_email' => 1, 'entity_phone' => 1,
    'geo_distribution' => 1, 'has_situational_room_general' => 1,
    'situational_room_locations' => 1, 'room_responsible_name' => 1,
    'room_responsible_phone' => 1, 'room_responsible_email' => 1,
    'entity_logo_path' => 1,

    'has_situational_room' => 2, 'room_name' => 2, 'room_year' => 2,
    'room_operates_24_7' => 2,

    'continuous_monitoring' => 3, 'update_frequency' => 3,
    'monitored_data_types' => 3,

    'has_indicators' => 4, 'indicator_types' => 4, 'indicator_examples' => 4,
    'indicators_standardized' => 4, 'indicators' => 4,
    'dashboard_visualization' => 4,

    'systems_used' => 5, 'integration_level' => 5, 'technologies_used' => 5,
    'data_centralized' => 5, 'tech_data_real_time' => 5,
    'langs_frameworks' => 5, 'has_public_api' => 5,
    'api_documentation_url' => 5, 'metadata_automation' => 5,
    'has_etl' => 5, 'etl_tools' => 5, 'electricity_status' => 5,
    'internet_status' => 5, 'has_generator' => 5, 'bandwidth' => 5,

    'shares_data' => 6, 'interop_standards' => 6,
    'interop_standards_list' => 6, 'interop_limitations' => 6,
    'interop_knowledge_level' => 6,

    'backend_count' => 7, 'backend_level' => 7, 'frontend_count' => 7,
    'frontend_level' => 7, 'database_count' => 7, 'database_level' => 7,
    'fullstack_count' => 7, 'fullstack_level' => 7,
    'cybersecurity_count' => 7, 'cybersecurity_level' => 7,
    'training_availability' => 7,

    'data_policies' => 8, 'governance_notes' => 8,
];
@endphp

<script>window.__formConfig = @json(['fieldSectionMap' => $fieldSectionMap] + ($errors->any() ? ['serverErrors' => $errors->messages()] : []), JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);</script>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">

        <div class="wizard-wrapper">

            <div class="mb-4">
                <h2 class="h4 fw-semibold mb-1">Formulario de Diagnóstico de Transporte</h2>
                <p class="text-muted mb-0">Complete cada sección para evaluar la gestión de datos</p>
            </div>

            <div x-data="wizard({
            totalSteps: 9,
            currentStep: {{ $errors->any() ? 9 : 1 }},
            hasRoom: {{ old('has_situational_room') == '1' ? 'true' : 'false' }},
            hasRoomGeneral: {{ old('has_situational_room_general') == '1' ? 'true' : 'false' }},
            hasIndicators: {{ old('has_indicators') == '1' ? 'true' : 'false' }},
            hasApi: {{ old('has_public_api') == '1' ? 'true' : 'false' }},
            hasEtl: {{ old('has_etl') == '1' ? 'true' : 'false' }},
            interopStandards: {{ old('interop_standards') == '1' ? 'true' : 'false' }},
            transitionDirection: 'forward',
            showSuccessModal: {{ session('registered_success') ? 'true' : 'false' }},
            hasServerErrors: {{ $errors->any() ? 'true' : 'false' }},
            serverErrors: window.__formConfig.serverErrors || {},
            fieldSectionMap: window.__formConfig.fieldSectionMap,
            formData: {},
            steps: [
                { id: 1, title: 'General', fields: ['entity_name','transport_type','country_region','authority_name','authority_position','authority_email','authority_phone','entity_email','entity_phone','geo_distribution','has_situational_room_general','situational_room_locations','room_responsible_name','room_responsible_phone','room_responsible_email','entity_logo_path'] },
                { id: 2, title: 'Sala', fields: ['has_situational_room','room_name','room_year','room_operates_24_7'] },
                { id: 3, title: 'Gestión', fields: ['continuous_monitoring','update_frequency','monitored_data_types'] },
                { id: 4, title: 'Indicadores', fields: ['has_indicators','indicator_types','indicator_examples','indicators_standardized','indicators','dashboard_visualization'] },
                { id: 5, title: 'Tecnología', fields: ['systems_used','integration_level','technologies_used','data_centralized','tech_data_real_time','langs_frameworks','has_public_api','api_documentation_url','metadata_automation','has_etl','etl_tools'] },
                { id: 6, title: 'Interoperabilidad', fields: ['shares_data','interop_standards','interop_standards_list','interop_limitations'] },
                { id: 7, title: 'Talento', fields: ['backend_count','backend_level','frontend_count','frontend_level','database_count','database_level','fullstack_count','fullstack_level','cybersecurity_count','cybersecurity_level','training_availability'] },
                { id: 8, title: 'Gobernanza', fields: ['data_policies','governance_notes'] },
                { id: 9, title: 'Revisión', fields: [] }
            ]
        })"
        x-init="initWizard()"
        @form-data-sync.window="syncFormData()"
        class="wizard-container">

            <form action="{{ route('diagnostic.store') }}" method="POST" enctype="multipart/form-data" @submit.prevent="submitForm" @input="syncFormData()" novalidate>
                @csrf

                <x-ui.wizard.progress :steps="[
                    ['title'=>''], ['title'=>''], ['title'=>''],
                    ['title'=>''], ['title'=>''],
                    ['title'=>''], ['title'=>''],
                    ['title'=>''], ['title'=>'']
                ]" />

                <div class="wizard-step-wrapper" x-ref="stepWrapper">

                    <!-- Paso 1: Información General -->
                    <div class="card step-card"
                         x-show="currentStep === 1"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">1. Información General de la Entidad</h5>
                            <small class="text-muted">Datos básicos para identificar la organización</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <x-ui.select name="entity_name" label="Nombre de la Entidad" :options="$entities" placeholder="Seleccione una entidad" required />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.select name="transport_type" label="Tipo de Transporte" :options="['Terrestre'=>'Terrestre','Aéreo'=>'Aéreo','Acuático'=>'Acuático','Multimodal'=>'Multimodal']" placeholder="Seleccione" required />
                                </div>
                                <div class="col-md-4">
                                    <x-ui.select name="country_region" label="País / Región" :options="config('countries')" placeholder="Seleccione un país" required />
                                </div>
                                <div class="col-md-4">
                                    <x-ui.input name="authority_name" label="Máxima Autoridad" required />
                                </div>
                                <div class="col-md-4">
                                    <x-ui.input name="authority_position" label="Cargo" placeholder="Ej: Ministro" />
                                </div>
                                <div class="col-md-4">
                                    <x-ui.input name="authority_email" label="Correo de Autoridad" type="email" />
                                </div>
                                <div class="col-md-4">
                                    <x-ui.input name="authority_phone" label="Teléfono de Autoridad" placeholder="Ej: 04127778899" maxlength="11" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                                </div>
                                <div class="col-md-4">
                                    <x-ui.input name="entity_email" label="Correo Institucional" type="email" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="entity_phone" label="Teléfono Institucional" placeholder="Ej: 04127778899" maxlength="11" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.input name="entity_logo_path" label="Logo de la Entidad" type="file" accept="image/png,image/jpeg" help="PNG, JPG o JPEG. Máx 2MB" />
                                </div>
                                <div class="col-12">
                                    <x-ui.textarea name="geo_distribution" label="Distribución Geográfica" placeholder="Describa la cobertura geográfica de la entidad" rows="2" />
                                </div>
                            </div>
                            <hr class="my-4" style="border-color: #DEE2E6;">
                            <div class="mb-3">
                                <x-ui.select name="has_situational_room_general" label="¿Poseen Sala Situacional?" :options="[1=>'Sí',0=>'No']" @change="hasRoomGeneral = $el.value === '1'; $nextTick(() => syncFormData())" />
                            </div>
                            <template x-if="hasRoomGeneral">
                                <div class="border rounded-3 p-3" style="background-color: #F8F9FA;">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <x-ui.textarea name="situational_room_locations" label="Ubicaciones de Salas Situacionales" placeholder="Liste ubicaciones o coordenadas" rows="2" />
                                        </div>
                                        <div class="col-md-4">
                                            <x-ui.input name="room_responsible_name" label="Responsable de Sala" />
                                        </div>
                                        <div class="col-md-4">
                                            <x-ui.input name="room_responsible_phone" label="Teléfono del Responsable" placeholder="Ej: 04127778899" maxlength="11" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                                        </div>
                                        <div class="col-md-4">
                                            <x-ui.input name="room_responsible_email" label="Correo del Responsable" type="email" />
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Paso 2: Existencia de Sala Situacional -->
                    <div class="card step-card"
                         x-show="currentStep === 2"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">2. Existencia de Sala Situacional</h5>
                            <small class="text-muted">Infraestructura de monitoreo</small>
                        </div>
                        <div class="card-body">
                            <x-ui.select name="has_situational_room" label="¿Cuentan con Sala Situacional activa?" :options="[1=>'Sí',0=>'No']" @change="hasRoom = $el.value === '1'; $nextTick(() => syncFormData())" />
                            <template x-if="hasRoom">
                                <div class="mt-3">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <x-ui.input name="room_name" label="Nombre de la Sala" />
                                        </div>
                                        <div class="col-md-4">
                                            <x-ui.input name="room_year" label="Año de Implementación" type="number" min="1990" max="2030" />
                                        </div>
                                        <div class="col-md-4">
                                            <x-ui.select name="room_operates_24_7" label="¿Opera 24/7?" :options="[0=>'No',1=>'Sí']" />
                                        </div>
                                    </div>
                                    
                                </div>
                            </template>
                            <template x-if="!hasRoom">
                                <div class="alert alert-info mt-3 mb-0">
                                    <small>No cuentan con sala situacional activa. Continúe a la siguiente sección.</small>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Paso 3: Gestión y Seguimiento -->
                    <div class="card step-card"
                         x-show="currentStep === 3"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">3. Gestión y Seguimiento</h5>
                            <small class="text-muted">Prácticas operativas</small>
                        </div>
                        <div class="card-body">
                            <x-ui.select name="continuous_monitoring" label="¿Se realiza monitoreo continuo de datos?" :options="[1=>'Sí',0=>'No']" />
                            <div class="row g-3 mt-3">
                                <div class="col-md-6">
                                    <x-ui.select name="update_frequency" label="Frecuencia de Actualización" :options="['Tiempo real'=>'Tiempo real','Cada hora'=>'Cada hora','Diaria'=>'Diaria','Semanal'=>'Semanal','Mensual'=>'Mensual','Otra'=>'Otra']" placeholder="Seleccione" />
                                </div>
                                <div class="col-md-6">
                                    <x-ui.textarea name="monitored_data_types" label="Tipos de Datos Monitoreados" placeholder="Ej: Flota, incidentes, GPS" rows="2" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 4: Indicadores -->
                    <div class="card step-card"
                         x-show="currentStep === 4"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">4. Indicadores de Gestión</h5>
                            <small class="text-muted">Métricas y visualización</small>
                        </div>
                        <div class="card-body">
                            <x-ui.select name="has_indicators" label="¿Cuentan con indicadores de gestión?" :options="[1=>'Sí',0=>'No']" @change="hasIndicators = $el.value === '1'; $nextTick(() => syncFormData())" />
                            <template x-if="hasIndicators">
                                <div class="mt-3">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <x-ui.textarea name="indicator_types" label="Tipos de Indicadores" placeholder="Ej: Tiempos de respuesta, disponibilidad" rows="2" />
                                        </div>
                                        <div class="col-md-6">
                                            <x-ui.textarea name="indicator_examples" label="Ejemplos de Indicadores" placeholder="Ej: KPIs utilizados actualmente" rows="2" />
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-3">
                                        <div class="col-md-6">
                                            <x-ui.select name="indicators_standardized" label="¿Indicadores Estandarizados?" :options="['Sí'=>'Sí','No'=>'No','Parcial'=>'Parcial']" />
                                        </div>
                                        <div class="col-md-6">
                                            <x-ui.select name="dashboard_visualization" label="¿Se Visualización en dashboards?" :options="[1=>'Sí',0=>'No']" />
                                        </div>
                                    </div>
                                    <div class="mt-3 w-100">
                                        <x-ui.tags-input name="indicators" label="Detalle de Indicadores" placeholder="Escribe un indicador y presiona Enter" :required-when="'hasIndicators'" />
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Paso 5: Tecnología -->
                    <div class="card step-card"
                         x-show="currentStep === 5"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">5. Tecnología</h5>
                            <small class="text-muted">Stack técnico e integración</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <x-ui.textarea name="systems_used" label="Principales Sistemas utilizados" placeholder="Coloque solo sus sistemas más importantes utilizados" rows="2" />
                                </div>
                                <div class="col-md-4">
                                    <x-ui.select name="integration_level" label="Nivel de Integración" :options="['Nulo'=>'Nulo','Bajo'=>'Bajo','Medio'=>'Medio','Alto'=>'Alto','Total'=>'Total']" />
                                </div>
                                <div class="col-md-4">
                                    <x-ui.select name="tech_data_real_time" label="¿Datos en tiempo real?" :options="['Sí'=>'Sí','No'=>'No','Parcial'=>'Parcial']" />
                                </div>
                                <div class="col-12">
                                    <x-ui.textarea name="technologies_used" label="Tecnologías Utilizadas" placeholder="Ej: Python, PostgreSQL, Docker" rows="2" />
                                </div>
                                <div class="col-12">
                                    <x-ui.textarea name="langs_frameworks" label="Lenguajes y Frameworks" placeholder="Frontend y Backend utilizados" rows="2" />
                                </div>
                            </div>
                            <hr class="my-4" style="border-color: #DEE2E6;">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <x-ui.select name="data_centralized" label="¿Datos centralizados?" :options="[1=>'Sí',0=>'No']" />
                                </div>
                                <div class="col-md-4">
                                    <x-ui.select name="metadata_automation" label="¿Automatización de metadatos?" :options="[1=>'Sí',0=>'No']" />
                                </div>
                                <div class="col-md-4">
                                    <x-ui.select name="has_public_api" label="¿API pública?" :options="[1=>'Sí',0=>'No']" @change="hasApi = $el.value === '1'; $nextTick(() => syncFormData())" />
                                </div>
                            </div>
                            <template x-if="hasApi">
                                <div class="row g-3 mt-3">
                                    <div class="col-md-6">
                                        <x-ui.input name="api_documentation_url" label="URL de Documentación API" type="url" placeholder="https://..." />
                                    </div>
                                </div>
                            </template>
                            <hr class="my-4" style="border-color: #DEE2E6;">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <x-ui.select name="has_etl" label="¿Tienen procesos ETL?" :options="[1=>'Sí',0=>'No']" @change="hasEtl = $el.value === '1'; $nextTick(() => syncFormData())" help="ETL (Extract, Transform, Load): Procesos de extracción, transformación y carga de datos desde múltiples fuentes hacia un repositorio centralizado." />
                                </div>
                            </div>
                            <template x-if="hasEtl">
                                <div class="row g-3 mt-3">
                                    <div class="col-md-6">
                                        <x-ui.input name="etl_tools" label="Herramientas ETL" placeholder="Ej: Apache Airflow, Talend" />
                                    </div>
                                </div>
                            </template>
                            <hr class="my-4" style="border-color: #DEE2E6;">
                            <h6 class="mb-3">Infraestructura</h6>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <x-ui.select name="electricity_status" label="Estado de Electricidad" :options="['Mala'=>'Mala','Regular'=>'Regular','Buena'=>'Buena']" placeholder="Seleccione" />
                                </div>
                                <div class="col-md-3">
                                    <x-ui.select name="internet_status" label="Estado del Internet" :options="['Mala'=>'Mala','Regular'=>'Regular','Buena'=>'Buena']" placeholder="Seleccione" />
                                </div>
                                <div class="col-md-3">
                                    <x-ui.select name="has_generator" label="Posee Planta Eléctrica" :options="[1=>'Sí',0=>'No']" />
                                </div>
                                <div class="col-md-3">
                                    <x-ui.input name="bandwidth" label="Ancho de Banda" placeholder="Ej: 10 Mbps" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 6: Interoperabilidad -->
                    <div class="card step-card"
                         x-show="currentStep === 6"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">6. Interoperabilidad</h5>
                            <small class="text-muted">Intercambio de datos</small>
                        </div>
                        <div class="card-body">
                            <x-ui.select name="shares_data" label="¿Comparten datos con otras entidades?" :options="[1=>'Sí',0=>'No']" />
                            <hr class="my-4" style="border-color: #DEE2E6;">
                            <div class="mb-3">
                                <x-ui.select name="interop_standards" label="¿Existen estándares de interoperabilidad aplicados?" :options="[1=>'Sí',0=>'No']" @change="interopStandards = $el.value === '1'; $nextTick(() => syncFormData())" />
                            </div>
                            <template x-if="interopStandards">
                                <div class="row g-3 mt-3">
                                    <div class="col-12">
                                        <x-ui.textarea name="interop_standards_list" label="Lista de Estándares" placeholder="Ej: API REST, FHIR, GTFS" rows="2" />
                                    </div>
                                </div>
                            </template>
                            <hr class="my-4" style="border-color: #DEE2E6;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <x-ui.select name="interop_knowledge_level" label="Nivel de conocimiento en interoperabilidad" :options="['Nulo'=>'Nulo','Básico'=>'Básico','Intermedio'=>'Intermedio','Avanzado'=>'Avanzado']" />
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <x-ui.textarea name="interop_limitations" label="Limitaciones de Interoperabilidad" placeholder="Barreras técnicas, legales u operativas" rows="3" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 7: Talento Humano -->
                    <div class="card step-card"
                         x-show="currentStep === 7"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">7. Talento Humano</h5>
                            <small class="text-muted">Equipo técnico y capacidades</small>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 120px;">Cantidad</th>
                                            <th>Rol</th>
                                            <th style="width: 200px;">Nivel de Conocimiento</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><x-ui.input name="backend_count" type="number" min="0" placeholder="0" /></td>
                                            <td class="fw-medium">Backend</td>
                                            <td><x-ui.select name="backend_level" :options="['Nulo'=>'Nulo','Básico'=>'Básico','Intermedio'=>'Intermedio','Avanzado'=>'Avanzado']" placeholder="Seleccione" /></td>
                                        </tr>
                                        <tr>
                                            <td><x-ui.input name="frontend_count" type="number" min="0" placeholder="0" /></td>
                                            <td class="fw-medium">Frontend</td>
                                            <td><x-ui.select name="frontend_level" :options="['Nulo'=>'Nulo','Básico'=>'Básico','Intermedio'=>'Intermedio','Avanzado'=>'Avanzado']" placeholder="Seleccione" /></td>
                                        </tr>
                                        <tr>
                                            <td><x-ui.input name="database_count" type="number" min="0" placeholder="0" /></td>
                                            <td class="fw-medium">Base de Datos</td>
                                            <td><x-ui.select name="database_level" :options="['Nulo'=>'Nulo','Básico'=>'Básico','Intermedio'=>'Intermedio','Avanzado'=>'Avanzado']" placeholder="Seleccione" /></td>
                                        </tr>
                                        <tr>
                                            <td><x-ui.input name="fullstack_count" type="number" min="0" placeholder="0" /></td>
                                            <td class="fw-medium">Full Stack</td>
                                            <td><x-ui.select name="fullstack_level" :options="['Nulo'=>'Nulo','Básico'=>'Básico','Intermedio'=>'Intermedio','Avanzado'=>'Avanzado']" placeholder="Seleccione" /></td>
                                        </tr>
                                        <tr>
                                            <td><x-ui.input name="cybersecurity_count" type="number" min="0" placeholder="0" /></td>
                                            <td class="fw-medium">Ciberseguridad</td>
                                            <td><x-ui.select name="cybersecurity_level" :options="['Nulo'=>'Nulo','Básico'=>'Básico','Intermedio'=>'Intermedio','Avanzado'=>'Avanzado']" placeholder="Seleccione" /></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <x-ui.select name="training_availability" label="Disponibilidad para formación" :options="['Inmediata'=>'Inmediata','3-6 meses'=>'3-6 meses','6-12 meses'=>'6-12 meses','No disponible'=>'No disponible']" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 8: Gobernanza y Seguridad -->
                    <div class="card step-card"
                         x-show="currentStep === 8"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">8. Gobernanza y Seguridad</h5>
                            <small class="text-muted">Políticas y seguridad de datos</small>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <x-ui.select name="data_policies" label="¿Existen políticas de datos definidas?" :options="[1=>'Sí',0=>'No']" />
                                </div>
                                <div class="col-12">
                                    <x-ui.textarea name="governance_notes" label="Notas de Gobernanza" placeholder="Observaciones adicionales sobre políticas, seguridad o normativas" rows="3" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 9: Revisión y Confirmación -->
                    <div class="card step-card"
                         x-show="currentStep === 9"
                         x-transition:enter="anim-enter"
                         x-transition:enter-start="enterFrom"
                         x-transition:enter-end="anim-enter-to"
                         x-transition:leave="anim-leave"
                         x-transition:leave-start="anim-leave-from"
                         x-transition:leave-end="leaveTo">
                        <div class="card-header">
                            <h5 class="card-title mb-0">9. Revisión y Confirmación</h5>
                            <small class="text-muted">Verifique los datos antes de enviar</small>
                        </div>
                        <div class="card-body">
                            <template x-if="hasServerErrors">
                            <div class="alert alert-danger d-flex align-items-start gap-3 mb-4" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="flex-shrink-0 mt-1" viewBox="0 0 16 16">
                                    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zM7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                                </svg>
                                <div>
                                    <strong class="d-block mb-1">Errores de validación</strong>
                                    <p class="mb-2 small">Corrija los siguientes errores antes de enviar:</p>
                                    <ul class="mb-0 small">
                                        <template x-for="(messages, field) in serverErrors" :key="field">
                                            <template x-for="msg in messages" :key="msg">
                                                <li><strong x-text="getFieldSectionName(field)"></strong>: <span x-text="msg"></span></li>
                                            </template>
                                        </template>
                                    </ul>
                                </div>
                            </div>
                            </template>
                            <div class="alert alert-info d-flex align-items-start gap-3 mb-4" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="flex-shrink-0 mt-1" viewBox="0 0 16 16">
                                    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                                </svg>
                                <div>
                                    <strong>¿Está seguro de enviar este diagnóstico?</strong><br>
                                    <span class="small">Revise la información mostrada a continuación. Una vez enviado, no podrá modificar los datos.</span>
                                </div>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <h6 class="text-primary fw-bold mb-3 d-flex align-items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2z"/></svg>
                                            Información General
                                        </h6>
                                        <div class="small">
                                            <div class="mb-2"><strong>Entidad:</strong> <span x-text="formData.entity_name_text || 'No seleccionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>Tipo:</strong> <span x-text="formData.transport_type_text || 'No seleccionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>País:</strong> <span x-text="formData.country_region || 'No proporcionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>Máxima Autoridad:</strong> <span x-text="formData.authority_name || 'No proporcionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>Sala Situacional:</strong> <span x-text="hasRoomGeneral === true ? 'Sí' : 'No'" :class="hasRoomGeneral === true ? 'text-success' : 'text-muted'"></span></div>
                                            <div class="mb-0"><strong>Cobertura:</strong> <span x-text="formData.geo_distribution || 'No proporcionada'" class="text-muted"></span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <h6 class="text-primary fw-bold mb-3 d-flex align-items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M6 12.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zM3 8.062C3 6.76 4.76 5.5 6.5 5.5c.27 0 .514.044.756.15l1.69 1.69c.205.205.294.472.294.752 0 .28-.09.547-.294.753l-1.69 1.69c-.242.242-.51.35-.756.35-1.74 0-3.5-1.26-3.5-3.5zm2.03-2.708c.208-.106.447-.192.71-.192.53 0 1.03.236 1.39.648l1.35 1.35c-.65.68-1.49 1.12-2.41 1.12-1.11 0-2.14-.55-2.8-1.38l-1.35-1.35c.65-.72 1.49-1.18 2.41-1.18.27 0 .5.08.71.22z"/></svg>
                                            Sala y Gestión
                                        </h6>
                                        <div class="small">
                                            <div class="mb-2"><strong>Tiene Sala Activa:</strong> <span x-text="hasRoom === true ? 'Sí' : 'No'" :class="hasRoom === true ? 'text-success' : 'text-muted'"></span></div>
                                            <template x-if="hasRoom">
                                                <div>
                                                    <div class="mb-2"><strong>Nombre Sala:</strong> <span x-text="formData.room_name || 'No proporcionado'" class="text-muted"></span></div>
                                                    <div class="mb-2"><strong>Año Implementación:</strong> <span x-text="formData.room_year || 'No proporcionado'" class="text-muted"></span></div>
                                                    <div class="mb-2"><strong>Opera 24/7:</strong> <span x-text="formData.room_operates_24_7_text || 'No seleccionado'" class="text-muted"></span></div>
                                                </div>
                                            </template>
                                            <div class="mb-0"><strong>Monitoreo Continuo:</strong> <span x-text="formData.continuous_monitoring === '1' ? 'Sí' : 'No'" :class="formData.continuous_monitoring === '1' ? 'text-success' : 'text-muted'"></span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <h6 class="text-primary fw-bold mb-3 d-flex align-items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M0 0h1v15h15v1H0V0Zm14.817 3.113a.5.5 0 0 1 .07.704l-4.5 5.5a.5.5 0 0 1-.74.037L7.06 6.767l-3.656 5.027a.5.5 0 0 1-.808-.588l4-5.5a.5.5 0 0 1 .758-.06l2.609 2.61 4.15-5.073a.5.5 0 0 1 .704-.07Z"/></svg>
                                            Tecnología
                                        </h6>
                                        <div class="small">
                                            <div class="mb-2"><strong>Nivel Integración:</strong> <span x-text="formData.integration_level_text || 'No seleccionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>Datos Centralizados:</strong> <span x-text="formData.data_centralized === '1' ? 'Sí' : 'No'" :class="formData.data_centralized === '1' ? 'text-success' : 'text-muted'"></span></div>
                                            <div class="mb-2"><strong>Tiempo Real:</strong> <span x-text="formData.tech_data_real_time_text || 'No seleccionado'" class="text-muted"></span></div>
                                            <div class="mb-2"><strong>API Pública:</strong> <span x-text="hasApi === true ? 'Sí' : 'No'" :class="hasApi === true ? 'text-success' : 'text-muted'"></span></div>
                                            <div class="mb-0"><strong>Procesos ETL:</strong> <span x-text="hasEtl === true ? 'Sí' : 'No'" :class="hasEtl === true ? 'text-success' : 'text-muted'"></span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <h6 class="text-primary fw-bold mb-3 d-flex align-items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M5 10.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5z"/></svg>
                                            Resumen General
                                        </h6>
                                        <div class="small">
                                            <div class="mb-2"><strong>Comparten Datos:</strong> <span x-text="formData.shares_data === '1' ? 'Sí' : 'No'" :class="formData.shares_data === '1' ? 'text-success' : 'text-muted'"></span></div>
                                            <div class="mb-2"><strong>Estandares Interop:</strong> <span x-text="interopStandards === true ? 'Sí' : 'No'" :class="interopStandards === true ? 'text-success' : 'text-muted'"></span></div>
                                            <div class="mb-2"><strong>Tiene Indicadores:</strong> <span x-text="hasIndicators === true ? 'Sí' : 'No'" :class="hasIndicators === true ? 'text-success' : 'text-muted'"></span></div>
                                            <div class="mb-2"><strong>Políticas Datos:</strong> <span x-text="formData.data_policies === '1' ? 'Sí' : 'No'" :class="formData.data_policies === '1' ? 'text-success' : 'text-muted'"></span></div>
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

                <x-ui.wizard.navigation />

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
                            <a href="https://www.mppt.gob.ve" class="btn btn-success px-5">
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
        get sectionsWithErrors() {
            if (!this.serverErrors || !this.fieldSectionMap) return [];
            const sections = [];
            Object.keys(this.serverErrors).forEach(field => {
                const sectionId = this.fieldSectionMap[field];
                if (sectionId && !sections.includes(sectionId)) {
                    sections.push(sectionId);
                }
            });
            return sections;
        },
        getFieldSectionName(field) {
            const sectionId = this.fieldSectionMap?.[field];
            if (!sectionId) return '';
            const step = this.steps.find(s => s.id === sectionId);
            return step ? step.title : '';
        },
        initWizard() {
            this.validateStep = this.validateStep.bind(this);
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
            const fields = [
                'entity_name','transport_type','country_region','authority_name','authority_position',
                'authority_email','authority_phone','entity_email','entity_phone','geo_distribution',
                'has_situational_room_general','situational_room_locations','room_responsible_name',
                'room_responsible_phone','room_responsible_email','entity_logo_path',
                'has_situational_room','room_name','room_year','room_operates_24_7',
                'continuous_monitoring','update_frequency','monitored_data_types',
                'has_indicators','indicator_types','indicator_examples','indicators_standardized','indicators','dashboard_visualization',
                'systems_used','integration_level','technologies_used','data_centralized','tech_data_real_time',
                'langs_frameworks','has_public_api','api_documentation_url','metadata_automation','has_etl','etl_tools',
                'electricity_status','internet_status','has_generator','bandwidth',
                'shares_data','interop_standards','interop_standards_list','interop_limitations','interop_knowledge_level',
                'backend_count','backend_level','frontend_count','frontend_level','database_count','database_level',
                'fullstack_count','fullstack_level','cybersecurity_count','cybersecurity_level','training_availability',
                'data_policies','governance_notes'
            ];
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
        getOptionText(selectName) {
            const el = document.querySelector(`[name="${selectName}"]`);
            if (!el || !el.options || el.selectedIndex < 0) return '';
            return el.options[el.selectedIndex]?.text || '';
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
            const step = this.steps.find(s => s.id === this.currentStep);
            if (!step?.fields?.length) return true;
            let valid = true;
            step.fields.forEach(fieldName => {
                const field = document.querySelector(`[name="${fieldName}"]`);
                if (field && field.hasAttribute('required') && !field.value.trim()) {
                    field.classList.add('is-invalid');
                    valid = false;
                } else if (field) {
                    field.classList.remove('is-invalid');
                }
            });

            if (this.currentStep === 1 && this.hasRoomGeneral === true) {
                valid = this.validateConditionalField('situational_room_locations') && valid;
                valid = this.validateConditionalField('room_responsible_name') && valid;
                valid = this.validateConditionalField('room_responsible_phone') && valid;
                valid = this.validateConditionalField('room_responsible_email') && valid;
            }

            if (this.currentStep === 2 && this.hasRoom === true) {
                valid = this.validateConditionalField('room_name') && valid;
                valid = this.validateConditionalField('room_year') && valid;
                valid = this.validateConditionalField('room_operates_24_7') && valid;
            }

            if (this.currentStep === 4 && this.hasIndicators === true) {
                valid = this.validateConditionalField('indicator_types') && valid;
                valid = this.validateConditionalField('indicator_examples') && valid;
                valid = this.validateConditionalField('indicators_standardized') && valid;
                valid = this.validateConditionalField('dashboard_visualization') && valid;
                valid = this.validateIndicatorsField() && valid;
            }

            if (this.currentStep === 5 && this.hasApi === true) {
                valid = this.validateConditionalField('api_documentation_url') && valid;
            }

            if (this.currentStep === 5 && this.hasEtl === true) {
                valid = this.validateConditionalField('etl_tools') && valid;
            }

            if (this.currentStep === 6 && this.interopStandards === true) {
                valid = this.validateConditionalField('interop_standards_list') && valid;
            }

            if (!valid && window.showToast) {
                showToast('Campos requeridos', 'Complete los campos obligatorios para continuar', 'warning');
            }
            return valid;
        },
        validateConditionalField(fieldName) {
            const field = document.querySelector(`[name="${fieldName}"]`);
            if (!field) return true;
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                return false;
            }
            field.classList.remove('is-invalid');
            return true;
        },
        validateIndicatorsField() {
            const hiddenInput = document.querySelector('input[name="indicators"]');
            if (!hiddenInput) {
                console.log('No se encontró input de indicators');
                return true;
            }

            try {
                const tags = JSON.parse(hiddenInput.value || '[]');
                if (this.hasIndicators && (!tags || tags.length === 0)) {
                    hiddenInput.previousElementSibling.classList.add('is-invalid');
                    return false;
                }
            } catch (e) {
                if (this.hasIndicators && !hiddenInput.value.trim()) {
                    hiddenInput.previousElementSibling.classList.add('is-invalid');
                    return false;
                }
            }

            if (hiddenInput.previousElementSibling) {
                hiddenInput.previousElementSibling.classList.remove('is-invalid');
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
            const submitBtn = e.submitter;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';
            e.target.submit();
        },
        showSuccessModal() {
            const modalEl = document.getElementById('successModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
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