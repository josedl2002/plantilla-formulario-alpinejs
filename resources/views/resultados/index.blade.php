@extends('layouts.app')
@section('title', 'Dashboard - Resultados')

@section('content')
<div class="py-3" x-data="dashboard()">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 fw-semibold mb-1">Dashboard de Resultados</h2>
            <p class="text-muted mb-0">Visualización agregada de los diagnósticos de transporte</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('exportar.csv') }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1 px-3" title="Descargar resultados en CSV">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/><path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/></svg>
                Descargar CSV
            </a>
            <!--<span class="badge d-flex align-items-center gap-1 px-3 py-2"
                  :class="connected ? 'bg-success' : 'bg-danger'"
                  role="status" aria-live="polite">
                <span class="spinner-grow spinner-grow-sm" :class="connected ? '' : 'd-none'" role="status"></span>
                 <span x-text="connected ? 'En vivo' : 'Desconectado'" class="small"></span> -->
            </span>
            <small class="text-muted" id="last-update" aria-live="polite">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/><path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/></svg>
                <span id="update-timer">--</span>
            </small>
        </div>
    </div>

    <div class="row g-3 mb-4" x-show="!loading" x-cloak>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm text-center py-3 h-100" aria-label="Total de registros">
                <div class="card-body">
                    <div class="display-6 fw-bold mb-1" style="color: #0D6EFD" id="stat-total">0</div>
                    <small class="text-muted">Total Registros</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm text-center py-3 h-100" aria-label="Con sala situacional">
                <div class="card-body">
                    <div class="display-6 fw-bold mb-1" style="color: #198754" id="stat-sala">0</div>
                    <small class="text-muted">Con Sala Situacional</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm text-center py-3 h-100" aria-label="Monitoreo continuo">
                <div class="card-body">
                    <div class="display-6 fw-bold mb-1" style="color: #FD7E14" id="stat-monitoreo">0</div>
                    <small class="text-muted">Monitoreo Continuo</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm text-center py-3 h-100" aria-label="Datos centralizados">
                <div class="card-body">
                    <div class="display-6 fw-bold mb-1" style="color: #20C997" id="stat-centralizados">0</div>
                    <small class="text-muted">Datos Centralizados</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm text-center py-3 h-100" aria-label="Entes faltantes">
                <div class="card-body">
                    <div class="display-6 fw-bold mb-1" style="color: #6F42C1" id="stat-pendientes">0</div>
                    <small class="text-muted">Entes Faltantes</small>
                </div>
            </div>
        </div>
    </div>

    <div x-show="loading" x-cloak>
        <div class="row g-3 mb-4">
            <template x-for="i in 5" :key="i">
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <div class="card-body">
                            <div class="skeleton skeleton-lg mb-2 mx-auto"></div>
                            <div class="skeleton skeleton-sm mx-auto"></div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6"><div class="card border-0 shadow-sm p-4"><div class="skeleton skeleton-chart"></div></div></div>
            <div class="col-md-6"><div class="card border-0 shadow-sm p-4"><div class="skeleton skeleton-chart"></div></div></div>
        </div>
    </div>

    <template x-if="!loading && hasData">
        <div>

            <ul class="nav nav-tabs nav-fill mb-3" id="chartTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-general-btn" data-bs-toggle="tab" data-bs-target="#tab-general" type="button" role="tab">General</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-gestion-btn" data-bs-toggle="tab" data-bs-target="#tab-gestion" type="button" role="tab">Gestión</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-indicadores-btn" data-bs-toggle="tab" data-bs-target="#tab-indicadores" type="button" role="tab">Indicadores</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-tecnologia-btn" data-bs-toggle="tab" data-bs-target="#tab-tecnologia" type="button" role="tab">Tecnología</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-interop-btn" data-bs-toggle="tab" data-bs-target="#tab-interop" type="button" role="tab">Interoperabilidad</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-talento-btn" data-bs-toggle="tab" data-bs-target="#tab-talento" type="button" role="tab">Talento</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-gobernanza-btn" data-bs-toggle="tab" data-bs-target="#tab-gobernanza" type="button" role="tab">Gobernanza</button>
                </li>
            </ul>

            <div class="tab-content" id="chartTabsContent">

                <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-transport">Tipo de Transporte</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartTransportType" height="220" role="img" aria-labelledby="chart-title-transport"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-sala">Sala Situacional Activa</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartSituationalRoom" height="220" role="img" aria-labelledby="chart-title-sala"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-sala-general">Sala Situacional General</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartSalaGeneral" height="220" role="img" aria-labelledby="chart-title-sala-general"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-24-7">Opera 24/7</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chart24_7" height="220" role="img" aria-labelledby="chart-title-24-7"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-gestion" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-monitoring">Monitoreo Continuo</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartMonitoring" height="220" role="img" aria-labelledby="chart-title-monitoring"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-frequency">Frecuencia de Actualización</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartFrequency" height="220" role="img" aria-labelledby="chart-title-frequency"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-real-time">Datos en Tiempo Real</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartRealTime" height="220" role="img" aria-labelledby="chart-title-real-time"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-indicadores" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-has-indicators">Tiene Indicadores</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartHasIndicators" height="220" role="img" aria-labelledby="chart-title-has-indicators"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-ind-std">Indicadores Estandarizados</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartIndicatorsStd" height="220" role="img" aria-labelledby="chart-title-ind-std"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-tecnologia" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-integration">Nivel de Integración</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartIntegration" height="220" role="img" aria-labelledby="chart-title-integration"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-centralized">Datos Centralizados</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartCentralized" height="220" role="img" aria-labelledby="chart-title-centralized"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-public-api">API Pública</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartPublicApi" height="220" role="img" aria-labelledby="chart-title-public-api"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-etl">Tiene ETL</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartEtl" height="220" role="img" aria-labelledby="chart-title-etl"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-interop" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-shares">Comparte Datos</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartShares" height="220" role="img" aria-labelledby="chart-title-shares"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-interop">Estándares Interoperabilidad</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartInterop" height="220" role="img" aria-labelledby="chart-title-interop"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-talento" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-talent-dist">Distribución por Roles</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartTalentDist" height="220" role="img" aria-labelledby="chart-title-talent-dist"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-talent-levels">Niveles por Rol</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartTalentLevels" height="220" role="img" aria-labelledby="chart-title-talent-levels"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-training">Disponibilidad Formación</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartTraining" height="220" role="img" aria-labelledby="chart-title-training"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-gobernanza" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-data-policies">Políticas de Datos</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartDataPolicies" height="220" role="img" aria-labelledby="chart-title-data-policies"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h6 class="fw-semibold mb-0">Últimos Registros</h6>
                    <small class="text-muted" id="recent-count" aria-live="polite">0 registros</small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="recent-table" aria-label="Últimos registros de diagnóstico">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Entidad</th>
                                    <th scope="col">Tipo</th>
                                    <th scope="col">País</th>
                                    <th scope="col">Sala</th>
                                    <th scope="col">Monitoreo</th>
                                    <th scope="col">Fecha</th>
                                </tr>
                            </thead>
                            <tbody id="recent-body">
                                @forelse($recent as $r)
                                <tr>
                                    <td class="text-muted small">{{ $r->id }}</td>
                                    <td class="fw-medium">{{ $r->entity_name }}</td>
                                    <td>{{ $r->transport_type }}</td>
                                    <td>{{ $r->country_region }}</td>
                                    <td>{!! $r->has_situational_room ? '<span class="badge bg-success" aria-label="Sí">Sí</span>' : '<span class="badge bg-secondary" aria-label="No">No</span>' !!}</td>
                                    <td>{!! $r->continuous_monitoring ? '<span class="badge bg-success" aria-label="Sí">Sí</span>' : '<span class="badge bg-secondary" aria-label="No">No</span>' !!}</td>
                                    <td><small class="text-muted">{{ $r->created_at->format('d/m/Y H:i') }}</small></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No hay registros aún.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </template>

    <template x-if="!loading && !hasData">
        <div class="text-center py-5" role="status">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#DEE2E6" viewBox="0 0 16 16" aria-hidden="true">
                <path d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1V2zm8.5 2.5a.5.5 0 0 0-1 0v3.793L5.354 6.146a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 8.293V4.5z"/>
            </svg>
            <h5 class="text-muted mt-3 mb-1">No hay datos disponibles</h5>
            <p class="text-muted small mb-3">Complete al menos un formulario de diagnóstico para visualizar los resultados.</p>
            <a href="{{ route('diagnostic.create') }}" class="btn btn-primary btn-sm">Ir al formulario</a>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
function dashboard() {
    return {
        loading: true,
        connected: false,
        hasData: {{ $total > 0 ? 'true' : 'false' }},
        charts: {},
        _pollTimer: null,
        _lastHash: null,
        _pollController: null,

        init() {
            const data = {
                total: {{ $total }},
                transportTypes: @json($transportTypes),
                situationalRoom: @json($situationalRoom),
                hasSituationalRoomGeneral: @json($hasSituationalRoomGeneral),
                roomOperates24_7: @json($roomOperates24_7),
                integrationLevels: @json($integrationLevels),
                updateFrequencies: @json($updateFrequencies),
                continuousMonitoring: @json($continuousMonitoring),
                dataCentralized: @json($dataCentralized),
                techDataRealTime: @json($techDataRealTime),
                hasIndicators: @json($hasIndicators),
                indicatorsStandardized: @json($indicatorsStandardized),
                hasPublicApi: @json($hasPublicApi),
                hasEtl: @json($hasEtl),
                sharesData: @json($sharesData),
                interopStandards: @json($interopStandards),
                talentCounts: @json($talentCounts),
                talentLevels: @json($talentLevels),
                trainingAvailability: @json($trainingAvailability),
                dataPolicies: @json($dataPolicies),
                pendingEntities: @json($pendingEntities ?? 0),
            };

            try {
                this.updateCards(data);
            } catch (e) {}
            this.loading = false;
            this.$nextTick(() => {
                try {
                    this.renderAllCharts(data);
                    this._lastHash = this._hashOf(data);
                } catch (e) {}
                this.initPolling();
            });
        },

        _hashOf(d) {
            return JSON.stringify({ t: d.total, tt: d.transportTypes, sr: d.situationalRoom, il: d.integrationLevels, uf: d.updateFrequencies, cm: d.continuousMonitoring, dc: d.dataCentralized, rt: d.techDataRealTime, hi: d.hasIndicators, is: d.indicatorsStandardized, pa: d.hasPublicApi, etl: d.hasEtl, sd: d.sharesData, iop: d.interopStandards, tc: d.talentCounts, tl: d.talentLevels, ta: d.trainingAvailability, dp: d.dataPolicies, sg: d.hasSituationalRoomGeneral, op: d.roomOperates24_7, pe: d.pendingEntities });
        },

        palette: {
            blue:   '#0D6EFD',  green:  '#198754', teal:   '#20C997', orange: '#FD7E14', purple: '#6F42C1',
            pink:   '#D63384',  gray:   '#6C757D', cyan:   '#0DCAF0', indigo: '#6610F2', red:    '#DC3545',
            yellow: '#FFC107',  brown:  '#A0522D',
        },

        getColors(n) {
            const c = Object.values(this.palette);
            return Array.from({ length: n }, (_, i) => c[i % c.length]);
        },

updateCards(data) {
            ['total', 'sala', 'monitoreo', 'centralizados', 'pendientes'].forEach(id => {
                const el = document.getElementById('stat-' + id);
                if (!el) return;
                const key = id === 'total' ? 'total' : id === 'sala' ? 'situationalRoom' : id === 'monitoreo' ? 'continuousMonitoring' : id === 'centralizados' ? 'dataCentralized' : 'pendingEntities';
                el.textContent = id === 'total' ? (data.total ?? 0) : (id === 'pendientes' ? (data.pendingEntities ?? 0) : (data[key]?.['Sí'] ?? 0));
            });
            document.getElementById('recent-count').textContent = (data.total ?? 0) + ' registros';
            this.updateTimestamp();
            this.hasData = (data.total ?? 0) > 0;
        },

        updateTimestamp() {
            const el = document.getElementById('update-timer');
            if (el) el.textContent = new Date().toLocaleTimeString();
        },

        createPie(id, labels, data) {
            const ctx = document.getElementById(id);
            if (!ctx) return;
            if (this.charts[id]) { this.charts[id].destroy(); }
            if (!labels || !labels.length) { labels = ['Sin datos']; data = [1]; }
            this.charts[id] = new Chart(ctx, {
                type: 'doughnut',
                data: { labels, datasets: [{ data, backgroundColor: this.getColors(labels.length), borderWidth: 0 }] },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12, font: { size: 11 } } },
                        tooltip: {
                            callbacks: {
                                label: ctx => {
                                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                    const pct = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                                    return ' ' + ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
                                }
                            }
                        }
                    }
                }
            });
        },

        createBar(id, labels, data, label) {
            const ctx = document.getElementById(id);
            if (!ctx) return;
            if (this.charts[id]) { this.charts[id].destroy(); }
            if (!labels || !labels.length) { labels = ['Sin datos']; data = [0]; }
            this.charts[id] = new Chart(ctx, {
                type: 'bar',
                data: { labels, datasets: [{ data, backgroundColor: this.getColors(labels.length), borderRadius: 4 }] },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: ctx => ' ' + ctx.parsed.y + ' registro(s)' } }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } } },
                        x: { ticks: { font: { size: 10 } } }
                    }
                }
            });
        },

        createGroupedBar(id, labels, datasets) {
            const ctx = document.getElementById(id);
            if (!ctx) return;
            if (this.charts[id]) { this.charts[id].destroy(); }
            this.charts[id] = new Chart(ctx, {
                type: 'bar',
                data: { labels, datasets: datasets },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 8, font: { size: 10 } } },
                        tooltip: { callbacks: { label: ctx => ' ' + ctx.dataset.label + ': ' + ctx.parsed.y } }
                    },
                    scales: {
                        x: { stacked: false, ticks: { font: { size: 9 } } },
                        y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } } }
                    }
                }
            });
        },

        createPieFromMap(id, map) {
            if (!map) return;
            const labels = Object.keys(map);
            const vals = Object.values(map).map(Number);
            this.createPie(id, labels, vals);
        },

        createBarFromMap(id, map) {
            if (!map) return;
            const labels = Object.keys(map);
            const vals = Object.values(map).map(Number);
            this.createBar(id, labels, vals);
        },

        renderAllCharts(data) {
            this.createPieFromMap('chartTransportType', data.transportTypes);
            this.createPieFromMap('chartSituationalRoom', data.situationalRoom);
            this.createPieFromMap('chartSalaGeneral', data.hasSituationalRoomGeneral);
            this.createPieFromMap('chart24_7', data.roomOperates24_7);
            this.createPieFromMap('chartMonitoring', data.continuousMonitoring);
            this.createBarFromMap('chartFrequency', data.updateFrequencies);
            this.createPieFromMap('chartRealTime', data.techDataRealTime);
            this.createPieFromMap('chartHasIndicators', data.hasIndicators);
            this.createBarFromMap('chartIndicatorsStd', data.indicatorsStandardized);
            this.createBarFromMap('chartIntegration', data.integrationLevels);
            this.createPieFromMap('chartCentralized', data.dataCentralized);
            this.createPieFromMap('chartPublicApi', data.hasPublicApi);
            this.createPieFromMap('chartEtl', data.hasEtl);
            this.createPieFromMap('chartShares', data.sharesData);
            this.createPieFromMap('chartInterop', data.interopStandards);
            this.createPieFromMap('chartDataPolicies', data.dataPolicies);

            if (data.talentCounts) {
                const roles = ['backend', 'frontend', 'database', 'fullstack', 'cybersecurity'];
                const labels = ['Backend', 'Frontend', 'BD', 'Full Stack', 'Ciberseguridad'];
                const vals = roles.map(r => parseInt(data.talentCounts[r]) || 0);
                if (vals.some(v => v > 0)) this.createBar('chartTalentDist', labels, vals);
            }

            if (data.talentLevels) {
                const levelOrder = ['Nulo', 'B\u00e1sico', 'Intermedio', 'Avanzado'];
                const roleNames = Object.keys(data.talentLevels);
                const colors = ['#DC3545', '#FD7E14', '#0D6EFD', '#198754'];
                const datasets = levelOrder.map((level, li) => ({
                    label: level,
                    data: roleNames.map(r => parseInt((data.talentLevels[r] || {})[level]) || 0),
                    backgroundColor: colors[li],
                    borderRadius: 2,
                }));
                const filtered = datasets.filter(ds => ds.data.some(v => v > 0));
                if (filtered.length) this.createGroupedBar('chartTalentLevels', roleNames, filtered);
            }

            this.createBarFromMap('chartTraining', data.trainingAvailability);
        },

        initPolling() {
            const controller = new AbortController();
            this._pollController = controller;
            const poll = async () => {
                try {
                    const res = await fetch('{{ route("dashboard.poll") }}', { signal: controller.signal });
                    if (!res.ok) throw new Error();
                    const data = await res.json();
                    this.connected = true;
                    this.updateCards(data);
                    const h = this._hashOf(data);
                    if (h !== this._lastHash) {
                        this._lastHash = h;
                        this.renderAllCharts(data);
                    }
                } catch (e) {
                    if (e.name === 'AbortError') return;
                    this.connected = false;
                }
            };
            poll();
            this._pollTimer = setInterval(poll, 15000);
        },

        destroy() {
            if (this._pollTimer) clearInterval(this._pollTimer);
            if (this._pollController) this._pollController.abort();
            Object.values(this.charts).forEach(function(c) { if (c) c.destroy(); });
            this.charts = {};
        }
    };
}
</script>
<script>
document.addEventListener('shown.bs.tab', function(e) {
    document.querySelector(e.target.getAttribute('data-bs-target')).querySelectorAll('canvas').forEach(function(canvas) {
        var chart = Chart.getChart(canvas);
        if (chart) chart.resize();
    });
});
</script>
@endpush

@push('styles')
<style>
[x-cloak] { display: none !important; }
.skeleton {
    background: linear-gradient(90deg, #e9ecef 25%, #f8f9fa 50%, #e9ecef 75%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
    border-radius: 4px;
}
.skeleton-lg { width: 60px; height: 40px; }
.skeleton-sm { width: 100px; height: 14px; }
.skeleton-chart { width: 100%; height: 200px; }
@keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
.card { border-radius: 10px; transition: box-shadow 0.2s; }
.card:hover { box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,0.08) !important; }
.card-header { border-radius: 10px 10px 0 0 !important; }
</style>
@endpush
