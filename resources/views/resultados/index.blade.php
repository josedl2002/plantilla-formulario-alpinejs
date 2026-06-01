@extends('layouts.app')
@section('title', 'Dashboard - Encuestas Metro')

@section('content')
<div class="py-3" x-data="dashboard()">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 fw-semibold mb-1">Dashboard Encuestas Metro</h2>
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
            <div class="card border-0 shadow-sm text-center py-3 h-100" aria-label="Total de registros">
                <div class="card-body">
                    <div class="display-6 fw-bold mb-1" style="color: #0D6EFD" id="stat-total">0</div>
                    <small class="text-muted">Registros Totales</small>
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
    </div>

    <template x-if="!loading && hasData">
        <div>
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h6 class="fw-semibold mb-0">Últimos Registros</h6>
                    <small class="text-muted" id="recent-count" aria-live="polite">0 registros</small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="recent-table" aria-label="Últimos registros">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Fecha</th>
                                </tr>
                            </thead>
                            <tbody id="recent-body">
                                @forelse($recent as $r)
                                <tr>
                                    <td class="text-muted small">{{ $r->id ?? '—' }}</td>
                                    <td class="fw-medium">{{ $r->nombre ?? '—' }}</td>
                                    <td><small class="text-muted">{{ $r->created_at ?? '—' }}</small></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">No hay registros aún.</td>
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
            <p class="text-muted small mb-3">Complete al menos un formulario para visualizar los resultados.</p>
            <a href="{{ route('encuesta.create') }}" class="btn btn-primary btn-sm">Ir al formulario</a>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
function dashboard() {
    return {
        loading: true,
        hasData: {{ $total > 0 ? 'true' : 'false' }},
        init() {
            this.loading = false;
            this.$nextTick(() => {});
            this.updateTimestamp();
        },
        updateTimestamp() {
            const el = document.getElementById('update-timer');
            if (el) el.textContent = new Date().toLocaleTimeString();
        },
    };
}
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
@keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
.card { border-radius: 10px; transition: box-shadow 0.2s; }
.card:hover { box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,0.08) !important; }
.card-header { border-radius: 10px 10px 0 0 !important; }
</style>
@endpush
