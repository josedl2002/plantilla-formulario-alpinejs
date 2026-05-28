@extends('layouts.app')
@section('title', 'Dashboard - Empresas de Pasajes')

@section('content')
<div class="py-3" x-data="dashboard()">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 fw-semibold mb-1">Dashboard de Empresas de Pasajes</h2>
            <p class="text-muted mb-0">Visualización agregada de los datos registrados</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('exportar.csv') }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1 px-3" title="Descargar resultados en CSV">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/><path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/></svg>
                Descargar CSV
            </a>
            <small class="text-muted" id="last-update" aria-live="polite">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/><path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/></svg>
                <span id="update-timer">--</span>
            </small>
        </div>
    </div>

    <div class="row g-3 mb-4" x-show="!loading" x-cloak>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm text-center py-3 h-100" aria-label="Total de empresas">
                <div class="card-body">
                    <div class="display-6 fw-bold mb-1" style="color: #0D6EFD" id="stat-total">0</div>
                    <small class="text-muted">Empresas Registradas</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm text-center py-3 h-100" aria-label="Total entradas por estado">
                <div class="card-body">
                    <div class="display-6 fw-bold mb-1" style="color: #198754" id="stat-entries">0</div>
                    <small class="text-muted">Entradas por Estado</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm text-center py-3 h-100" aria-label="Con soporte offline">
                <div class="card-body">
                    <div class="display-6 fw-bold mb-1" style="color: #FD7E14" id="stat-offline">0</div>
                    <small class="text-muted">Con Soporte Offline</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm text-center py-3 h-100" aria-label="Asistieron reunión">
                <div class="card-body">
                    <div class="display-6 fw-bold mb-1" style="color: #20C997" id="stat-meeting">0</div>
                    <small class="text-muted">Asistieron Reunión</small>
                </div>
            </div>
        </div>
    </div>

    <div x-show="loading" x-cloak>
        <div class="row g-3 mb-4">
            <template x-for="i in 4" :key="i">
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
                    <button class="nav-link active" id="tab-cobertura-btn" data-bs-toggle="tab" data-bs-target="#tab-cobertura" type="button" role="tab">Cobertura</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-operaciones-btn" data-bs-toggle="tab" data-bs-target="#tab-operaciones" type="button" role="tab">Operaciones</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-pago-btn" data-bs-toggle="tab" data-bs-target="#tab-pago" type="button" role="tab">Métodos de Pago</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-capacidades-btn" data-bs-toggle="tab" data-bs-target="#tab-capacidades" type="button" role="tab">Capacidades</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-participacion-btn" data-bs-toggle="tab" data-bs-target="#tab-participacion" type="button" role="tab">Participación</button>
                </li>
            </ul>

            <div class="tab-content" id="chartTabsContent">

                <div class="tab-pane fade show active" id="tab-cobertura" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-state">Empresas por Estado</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartCompaniesPerState" height="220" role="img" aria-labelledby="chart-title-state"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-entries">Entradas por Empresa</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartEntriesPerCompany" height="220" role="img" aria-labelledby="chart-title-entries"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-operaciones" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-units">Unidades de Transporte</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartTransportUnits" height="220" role="img" aria-labelledby="chart-title-units"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-lines">Líneas Afiliadas</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartAffiliatedLines" height="220" role="img" aria-labelledby="chart-title-lines"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-pass-reg">Pasajeros Registrados</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartRegisteredPassengers" height="220" role="img" aria-labelledby="chart-title-pass-reg"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-pass-daily">Pasajeros Diarios</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartDailyPassengers" height="220" role="img" aria-labelledby="chart-title-pass-daily"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-pago" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-qr">Pago QR</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartPaymentQr" height="220" role="img" aria-labelledby="chart-title-qr"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-bt">Pago Bluetooth</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartPaymentBluetooth" height="220" role="img" aria-labelledby="chart-title-bt"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-nfc">Pago NFC</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartPaymentNfc" height="220" role="img" aria-labelledby="chart-title-nfc"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-capacidades" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-offline">Soporte Modo Offline</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartOfflineSupport" height="220" role="img" aria-labelledby="chart-title-offline"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-meeting">Asistencia a Reunión</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartMeetingAttendance" height="220" role="img" aria-labelledby="chart-title-meeting"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-participacion" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3">
                                    <h6 class="fw-semibold mb-0" id="chart-title-attendees">Personas por Empresa</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartAttendeeCounts" height="220" role="img" aria-labelledby="chart-title-attendees"></canvas>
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
                        <table class="table table-hover mb-0" id="recent-table" aria-label="Últimas empresas registradas">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Empresa</th>
                                    <th scope="col">Contacto</th>
                                    <th scope="col">Entradas</th>
                                    <th scope="col">Asistió</th>
                                    <th scope="col">Fecha</th>
                                </tr>
                            </thead>
                            <tbody id="recent-body">
                                @forelse($recent as $r)
                                <tr>
                                    <td class="text-muted small">{{ $r->id }}</td>
                                    <td class="fw-medium">{{ $r->company_name }}</td>
                                    <td>{{ $r->contact_name ?? '—' }}</td>
                                    <td>{{ $r->stateEntries->count() }}</td>
                                    <td>{!! $r->meeting_attendance ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-secondary">No</span>' !!}</td>
                                    <td><small class="text-muted">{{ $r->created_at->format('d/m/Y H:i') }}</small></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No hay registros aún.</td>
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
            <p class="text-muted small mb-3">Complete al menos un formulario de empresa de pasajes para visualizar los resultados.</p>
            <a href="{{ route('empresa-pasaje.create') }}" class="btn btn-primary btn-sm">Ir al formulario</a>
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
        _eventSource: null,
        _lastHash: null,

        init() {
            const data = {
                total: {{ $total }},
                totalStateEntries: {{ $totalStateEntries }},
                totalOfflineEntries: {{ $totalOfflineEntries }},
                totalMeetingAttendance: {{ $totalMeetingAttendance }},
                companiesPerState: @json($companiesPerState),
                entriesPerCompany: @json($entriesPerCompany),
                transportUnitsPerCompany: @json($transportUnitsPerCompany),
                linesPerCompany: @json($linesPerCompany),
                registeredPassengersPerCompany: @json($registeredPassengersPerCompany),
                dailyPassengersPerCompany: @json($dailyPassengersPerCompany),
                paymentQr: @json($paymentQr),
                paymentBluetooth: @json($paymentBluetooth),
                paymentNfc: @json($paymentNfc),
                offlineSupport: @json($offlineSupport),
                meetingAttendance: @json($meetingAttendance),
                attendeeCounts: @json($attendeeCounts),
            };

            try { this.updateCards(data); } catch (e) {}
            this.loading = false;
            this.$nextTick(() => {
                try {
                    this.renderAllCharts(data);
                    this._lastHash = this._hashOf(data);
                } catch (e) {}
                this.initSSE();
            });
        },

        _hashOf(d) {
            return JSON.stringify({
                t: d.total, te: d.totalStateEntries,
                cps: d.companiesPerState, epc: d.entriesPerCompany,
                tupc: d.transportUnitsPerCompany, lpc: d.linesPerCompany,
                rppc: d.registeredPassengersPerCompany, dppc: d.dailyPassengersPerCompany,
                pq: d.paymentQr, pb: d.paymentBluetooth, pn: d.paymentNfc,
                os: d.offlineSupport, ma: d.meetingAttendance, ac: d.attendeeCounts
            });
        },

        palette: {
            blue: '#0D6EFD', green: '#198754', teal: '#20C997', orange: '#FD7E14',
            purple: '#6F42C1', pink: '#D63384', gray: '#6C757D', cyan: '#0DCAF0',
            indigo: '#6610F2', red: '#DC3545', yellow: '#FFC107', brown: '#A0522D',
        },

        getColors(n) {
            const c = Object.values(this.palette);
            return Array.from({ length: n }, (_, i) => c[i % c.length]);
        },

        updateCards(data) {
            ['total', 'entries', 'offline', 'meeting'].forEach(id => {
                const el = document.getElementById('stat-' + id);
                if (!el) return;
                const key = id === 'total' ? 'total' : id === 'entries' ? 'totalStateEntries' : id === 'offline' ? 'totalOfflineEntries' : 'totalMeetingAttendance';
                el.textContent = data[key] ?? 0;
            });
            const countEl = document.getElementById('recent-count');
            if (countEl) countEl.textContent = (data.total ?? 0) + ' registro(s)';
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
                    indexAxis: 'y',
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: ctx => ' ' + ctx.parsed.x + ' registro(s)' } }
                    },
                    scales: {
                        x: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } } },
                        y: { ticks: { font: { size: 10 } } }
                    }
                }
            });
        },

        createPieFromMap(id, map) {
            if (!map) return;
            const labels = Object.keys(map);
            const vals = Object.values(map).map(Number);
            if (vals.some(v => v > 0)) this.createPie(id, labels, vals);
        },

        createBarFromMap(id, map) {
            if (!map) return;
            const labels = Object.keys(map);
            const vals = Object.values(map).map(Number);
            if (vals.some(v => v > 0)) this.createBar(id, labels, vals);
        },

        renderAllCharts(data) {
            this.createBarFromMap('chartCompaniesPerState', data.companiesPerState);
            this.createBarFromMap('chartEntriesPerCompany', data.entriesPerCompany);
            this.createBarFromMap('chartTransportUnits', data.transportUnitsPerCompany);
            this.createBarFromMap('chartAffiliatedLines', data.linesPerCompany);
            this.createBarFromMap('chartRegisteredPassengers', data.registeredPassengersPerCompany);

            if (data.dailyPassengersPerCompany) {
                const labels = Object.keys(data.dailyPassengersPerCompany);
                const vals = Object.values(data.dailyPassengersPerCompany);
                if (vals.some(v => v)) this.createBar('chartDailyPassengers', labels, vals);
            }

            this.createPieFromMap('chartPaymentQr', data.paymentQr);
            this.createPieFromMap('chartPaymentBluetooth', data.paymentBluetooth);
            this.createPieFromMap('chartPaymentNfc', data.paymentNfc);
            this.createPieFromMap('chartOfflineSupport', data.offlineSupport);
            this.createPieFromMap('chartMeetingAttendance', data.meetingAttendance);
            this.createBarFromMap('chartAttendeeCounts', data.attendeeCounts);
        },

        initSSE() {
            if (!this.hasData) return;
            const source = new EventSource('{{ route("dashboard.sse") }}');
            this._eventSource = source;
            source.onmessage = (e) => {
                try {
                    const data = JSON.parse(e.data);
                    this.connected = true;
                    this.updateCards(data);
                    const h = this._hashOf(data);
                    if (h !== this._lastHash) {
                        this._lastHash = h;
                        this.renderAllCharts(data);
                    }
                } catch (err) {}
            };
            source.onerror = () => {
                this.connected = false;
            };
        },

        destroy() {
            if (this._eventSource) this._eventSource.close();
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
