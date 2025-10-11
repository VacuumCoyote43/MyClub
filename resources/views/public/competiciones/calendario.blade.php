@extends('layouts.public')

@section('title', 'Calendario - ' . $competicion->nombre . ' - MyClub')

@section('description', 'Calendario completo de partidos de la competición ' . $competicion->nombre . '.')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('public.competiciones.index') }}" class="text-decoration-none">Competiciones</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('public.competiciones.show', $competicion) }}" class="text-decoration-none">{{ $competicion->nombre }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Calendario</li>
@endsection

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-5 text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="display-5 mb-3 fw-bold">
                                <i class="fas fa-calendar me-3 text-warning"></i>Calendario de Partidos
                            </h1>
                            <h2 class="h4 mb-0">{{ $competicion->nombre }}</h2>
                            <p class="lead mb-0 opacity-90">{{ ucfirst($competicion->tipo) }} - {{ ucfirst(str_replace('_', ' ', $competicion->formato)) }}</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="row">
                                <div class="col-4">
                                    <div class="bg-white bg-opacity-90 rounded p-3 text-dark shadow-sm">
                                        <h3 class="mb-0 text-dark">{{ $partidos->where('estado', 'jugado')->count() }}</h3>
                                        <small class="text-dark">Jugados</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="bg-white bg-opacity-90 rounded p-3 text-dark shadow-sm">
                                        <h3 class="mb-0 text-dark">{{ $partidos->where('estado', 'pendiente')->count() }}</h3>
                                        <small class="text-dark">Pendientes</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="bg-white bg-opacity-90 rounded p-3 text-dark shadow-sm">
                                        <h3 class="mb-0 text-dark">{{ $partidos->count() }}</h3>
                                        <small class="text-dark">Total</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-0">
                                <i class="fas fa-filter me-2 text-primary"></i>Filtrar Partidos
                            </h5>
                        </div>
                        <div class="col-md-6">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <select class="form-select" id="filterEstado">
                                        <option value="">Todos los estados</option>
                                        <option value="jugado">Jugados</option>
                                        <option value="pendiente">Pendientes</option>
                                        <option value="cancelado">Cancelados</option>
                                        <option value="aplazado">Aplazados</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" id="filterJornada">
                                        <option value="">Todas las jornadas</option>
                                        @foreach($competicion->jornadas as $jornada)
                                            <option value="{{ $jornada->id }}">{{ $jornada->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" id="searchInput" placeholder="Buscar equipo...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendario por Jornadas -->
    <div class="row">
        <div class="col-12">
            @forelse($competicion->jornadas as $jornada)
                <div class="card mb-4 jornada-card" data-jornada="{{ $jornada->id }}">
                    <div class="card-header bg-primary text-white">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-week me-2"></i>{{ $jornada->nombre }}
                                </h5>
                                @if($jornada->fecha_inicio)
                                    <small class="opacity-75">
                                        {{ $jornada->fecha_inicio->format('d/m/Y') }}
                                        @if($jornada->fecha_fin && $jornada->fecha_fin->format('d/m/Y') !== $jornada->fecha_inicio->format('d/m/Y'))
                                            - {{ $jornada->fecha_fin->format('d/m/Y') }}
                                        @endif
                                    </small>
                                @endif
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="badge bg-light text-dark">
                                    {{ $jornada->partidos->count() }} partidos
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        @forelse($jornada->partidos as $partido)
                            <a href="{{ route('public.competiciones.partido', [$competicion, $partido]) }}" 
                               class="text-decoration-none text-dark">
                                <div class="row align-items-center py-3 border-bottom partido-card" 
                                     data-estado="{{ $partido->estado }}"
                                     data-equipo-local="{{ strtolower($partido->equipoLocal->nombre) }}"
                                     data-equipo-visitante="{{ strtolower($partido->equipoVisitante->nombre) }}">
                                <div class="col-md-1 text-center">
                                    @if($partido->estado === 'jugado')
                                        <i class="fas fa-check-circle text-success fa-lg"></i>
                                    @elseif($partido->estado === 'pendiente')
                                        <i class="fas fa-clock text-warning fa-lg"></i>
                                    @elseif($partido->estado === 'cancelado')
                                        <i class="fas fa-times-circle text-danger fa-lg"></i>
                                    @elseif($partido->estado === 'aplazado')
                                        <i class="fas fa-calendar-times text-info fa-lg"></i>
                                    @endif
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        @if($partido->equipoLocal->escudo_url)
                                            <img src="{{ $partido->equipoLocal->escudo_url }}" alt="{{ $partido->equipoLocal->nombre }}" class="me-2" style="width: 32px; height: 32px;">
                                        @else
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                <i class="fas fa-shield-alt text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <strong>{{ $partido->equipoLocal->nombre }}</strong>
                                            @if($partido->estado === 'jugado')
                                                <br><small class="text-muted">Local</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-2 text-center">
                                    @if($partido->estado === 'jugado')
                                        <div class="bg-success text-white rounded p-2">
                                            <h4 class="mb-0">{{ $partido->goles_local }} - {{ $partido->goles_visitante }}</h4>
                                        </div>
                                    @else
                                        <div class="bg-secondary text-white rounded p-2">
                                            <h5 class="mb-0">vs</h5>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center justify-content-end">
                                        <div class="text-end">
                                            <strong>{{ $partido->equipoVisitante->nombre }}</strong>
                                            @if($partido->estado === 'jugado')
                                                <br><small class="text-muted">Visitante</small>
                                            @endif
                                        </div>
                                        @if($partido->equipoVisitante->escudo_url)
                                            <img src="{{ $partido->equipoVisitante->escudo_url }}" alt="{{ $partido->equipoVisitante->nombre }}" class="ms-2" style="width: 32px; height: 32px;">
                                        @else
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center ms-2" style="width: 32px; height: 32px;">
                                                <i class="fas fa-shield-alt text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="col-md-1 text-end">
                                    @if($partido->fecha_hora)
                                        <div class="text-muted">
                                            <small>{{ $partido->fecha_hora->format('d/m') }}</small>
                                            <br><small>{{ $partido->fecha_hora->format('H:i') }}</small>
                                        </div>
                                    @endif
                                    @if($partido->latitud && $partido->longitud)
                                        <button type="button" 
                                                class="btn btn-outline-info btn-sm mt-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#mapModal{{ $partido->id }}"
                                                title="Ver ubicación">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </button>
                                    @endif
                                </div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-4">
                                <i class="fas fa-calendar-times fa-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0">No hay partidos programados para esta jornada</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @empty
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No hay jornadas programadas</h4>
                        <p class="text-muted">Esta competición aún no tiene jornadas configuradas.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Estadísticas del Calendario -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Estadísticas del Calendario
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                                    <h4>{{ $partidos->where('estado', 'jugado')->count() }}</h4>
                                    <small>Partidos Jugados</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h4>{{ $partidos->where('estado', 'pendiente')->count() }}</h4>
                                    <small>Partidos Pendientes</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-times-circle fa-2x mb-2"></i>
                                    <h4>{{ $partidos->where('estado', 'cancelado')->count() }}</h4>
                                    <small>Partidos Cancelados</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-times fa-2x mb-2"></i>
                                    <h4>{{ $partidos->where('estado', 'aplazado')->count() }}</h4>
                                    <small>Partidos Aplazados</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="mb-3">Más Información</h5>
                    <div class="btn-group" role="group">
                        <a href="{{ route('public.competiciones.show', $competicion) }}" class="btn btn-primary">
                            <i class="fas fa-eye me-2"></i>Ver Detalles Completos
                        </a>
                        <a href="{{ route('public.competiciones.tabla-posiciones', $competicion) }}" class="btn btn-success">
                            <i class="fas fa-table me-2"></i>Ver Tabla de Posiciones
                        </a>
                        <a href="{{ route('public.competiciones.estadisticas', $competicion) }}" class="btn btn-warning">
                            <i class="fas fa-chart-bar me-2"></i>Ver Estadísticas
                        </a>
                        <a href="{{ route('public.competiciones.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Volver a Competiciones
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterEstado = document.getElementById('filterEstado');
    const filterJornada = document.getElementById('filterJornada');
    const searchInput = document.getElementById('searchInput');
    
    function filterPartidos() {
        const estado = filterEstado.value;
        const jornada = filterJornada.value;
        const searchTerm = searchInput.value.toLowerCase();
        
        const jornadas = document.querySelectorAll('.jornada-card');
        
        jornadas.forEach(jornadaCard => {
            const jornadaId = jornadaCard.dataset.jornada;
            const partidos = jornadaCard.querySelectorAll('.partido-card');
            let visiblePartidos = 0;
            
            partidos.forEach(partido => {
                const partidoEstado = partido.dataset.estado;
                const equipoLocal = partido.dataset.equipoLocal;
                const equipoVisitante = partido.dataset.equipoVisitante;
                
                const estadoMatch = !estado || partidoEstado === estado;
                const jornadaMatch = !jornada || jornadaId === jornada;
                const searchMatch = !searchTerm || 
                    equipoLocal.includes(searchTerm) || 
                    equipoVisitante.includes(searchTerm);
                
                if (estadoMatch && jornadaMatch && searchMatch) {
                    partido.style.display = 'flex';
                    visiblePartidos++;
                } else {
                    partido.style.display = 'none';
                }
            });
            
            // Mostrar/ocultar jornada según si tiene partidos visibles
            if (visiblePartidos > 0) {
                jornadaCard.style.display = 'block';
            } else {
                jornadaCard.style.display = 'none';
            }
        });
    }
    
    filterEstado.addEventListener('change', filterPartidos);
    filterJornada.addEventListener('change', filterPartidos);
    searchInput.addEventListener('input', filterPartidos);
});
</script>
@endpush

<!-- Modales para mostrar ubicaciones -->
@foreach($competicion->jornadas as $jornada)
    @foreach($jornada->partidos as $partido)
        @if($partido->latitud && $partido->longitud)
            <div class="modal fade" id="mapModal{{ $partido->id }}" tabindex="-1" aria-labelledby="mapModalLabel{{ $partido->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="mapModalLabel{{ $partido->id }}">
                                <i class="fas fa-map-marker-alt me-2"></i>Ubicación del Partido
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <h6>{{ $partido->equipoLocal->nombre }} vs {{ $partido->equipoVisitante->nombre }}</h6>
                                @if($partido->ubicacion)
                                    <p class="text-muted mb-0">{{ $partido->ubicacion }}</p>
                                @endif
                            </div>
                            <div id="map{{ $partido->id }}" style="height: 400px; border-radius: 8px;"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            @if($partido->direccion_completa)
                                <a href="https://www.openstreetmap.org/directions?engine=osrm_car&route={{ $partido->latitud }},{{ $partido->longitud }}" 
                                   target="_blank" class="btn btn-primary">
                                    <i class="fas fa-directions me-2"></i>Como llegar
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endforeach

@push('scripts')
<script>
// Inicializar mapas en modales con OpenStreetMap
document.addEventListener('DOMContentLoaded', function() {
    // Cargar Leaflet CSS
    const cssLink = document.createElement('link');
    cssLink.rel = 'stylesheet';
    cssLink.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
    cssLink.integrity = 'sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=';
    cssLink.crossOrigin = '';
    document.head.appendChild(cssLink);

    // Cargar Leaflet JS
    const script = document.createElement('script');
    script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
    script.integrity = 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=';
    script.crossOrigin = '';
    document.head.appendChild(script);
    
    script.onload = function() {
        // Inicializar mapas cuando se abren los modales
        @foreach($competicion->jornadas as $jornada)
            @foreach($jornada->partidos as $partido)
                @if($partido->latitud && $partido->longitud)
                    document.getElementById('mapModal{{ $partido->id }}').addEventListener('shown.bs.modal', function() {
                        if (!window.map{{ $partido->id }}) {
                            // Inicializar mapa Leaflet
                            window.map{{ $partido->id }} = L.map('map{{ $partido->id }}').setView([{{ $partido->latitud }}, {{ $partido->longitud }}], 15);
                            
                            // Agregar capa de tiles
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                                maxZoom: 19
                            }).addTo(window.map{{ $partido->id }});
                            
                            // Agregar marcador
                            L.marker([{{ $partido->latitud }}, {{ $partido->longitud }}])
                                .addTo(window.map{{ $partido->id }})
                                .bindPopup('{{ $partido->equipoLocal->nombre }} vs {{ $partido->equipoVisitante->nombre }}')
                                .openPopup();
                        }
                    });
                @endif
            @endforeach
        @endforeach
    };
});
</script>
@endpush

@push('styles')
<style>
.partido-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.partido-card:hover {
    background-color: #f8f9fa;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.partido-card:hover .text-muted {
    color: #6c757d !important;
}
</style>
@endpush
@endsection
