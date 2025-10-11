@extends('layouts.app')

@section('title', $jornada->nombre_completo . ' - Detalles')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-calendar-alt me-2"></i>{{ $jornada->nombre_completo }}
                    </h1>
                    <p class="text-muted mb-0">{{ $competicion->nombre }}</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.competiciones.jornadas.index', $competicion) }}" class="btn btn-info">
                        <i class="fas fa-list me-2"></i>Todas las Jornadas
                    </a>
                    <a href="{{ route('admin.competiciones.show', $competicion) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Información de la Jornada -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-header bg-{{ $jornada->estado === 'finalizada' ? 'success' : ($jornada->estado === 'en_curso' ? 'warning' : 'secondary') }} text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Información de la Jornada
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <strong>Número:</strong>
                                        <span class="ms-2">{{ $jornada->numero }}</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Estado:</strong>
                                        <span class="badge bg-{{ $jornada->color_estado }} ms-2">{{ $jornada->estado_formateado }}</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Fecha Inicio:</strong>
                                        <span class="ms-2">{{ $jornada->fecha_inicio->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <strong>Fecha Fin:</strong>
                                        <span class="ms-2">{{ $jornada->fecha_fin->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Duración:</strong>
                                        <span class="ms-2">{{ $jornada->fecha_inicio->diffInDays($jornada->fecha_fin) + 1 }} días</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Partidos:</strong>
                                        <span class="ms-2">{{ $jornada->partidos->count() }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            @if($jornada->descripcion)
                                <div class="mb-3">
                                    <strong>Descripción:</strong>
                                    <div class="mt-2 p-3 bg-light rounded">
                                        {{ $jornada->descripcion }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>Estadísticas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="bg-primary text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['total_partidos'] }}</h4>
                                        <small>Total</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="bg-success text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['partidos_jugados'] }}</h4>
                                        <small>Jugados</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="bg-warning text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['partidos_pendientes'] }}</h4>
                                        <small>Pendientes</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="bg-info text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['porcentaje_completado'] }}%</h4>
                                        <small>Completado</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="progress mb-3" style="height: 20px;">
                                <div class="progress-bar bg-success" 
                                     role="progressbar" 
                                     style="width: {{ $estadisticas['porcentaje_completado'] }}%"
                                     aria-valuenow="{{ $estadisticas['partidos_jugados'] }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="{{ $estadisticas['total_partidos'] }}">
                                    {{ $estadisticas['porcentaje_completado'] }}%
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones Rápidas -->
                    <div class="card shadow mt-3">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-bolt me-2"></i>Acciones
                            </h5>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('admin.jornadas.crear-partido', [$competicion, $jornada]) }}" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-plus me-2"></i>Crear Partido
                            </a>
                            
                            @if($jornada->estado === 'pendiente' && $jornada->puedeComenzar())
                                <form action="{{ route('admin.jornadas.marcar-en-curso', [$competicion, $jornada]) }}" method="POST" class="mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-warning w-100">
                                        <i class="fas fa-play me-2"></i>Marcar en Curso
                                    </button>
                                </form>
                            @endif
                            
                            @if($jornada->estado === 'en_curso' && $jornada->estaCompleta())
                                <form action="{{ route('admin.jornadas.marcar-finalizada', [$competicion, $jornada]) }}" method="POST" class="mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-check me-2"></i>Marcar Finalizada
                                    </button>
                                </form>
                            @endif
                            
                            <a href="{{ route('admin.competiciones.jornadas.edit', [$competicion, $jornada]) }}" class="btn btn-outline-warning w-100">
                                <i class="fas fa-edit me-2"></i>Editar Jornada
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Partidos de la Jornada -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-dark text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-futbol me-2"></i>Partidos de la Jornada
                                </h5>
                                <a href="{{ route('admin.jornadas.crear-partido', [$competicion, $jornada]) }}" class="btn btn-light btn-sm">
                                    <i class="fas fa-plus me-1"></i>Nuevo Partido
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($jornada->partidos->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Partido</th>
                                                <th>Fecha y Hora</th>
                                                <th>Ubicación</th>
                                                <th>Resultado</th>
                                                <th>Estado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($jornada->partidos as $partido)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="me-3">
                                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                                                    <i class="fas fa-futbol text-white" style="font-size: 0.8rem;"></i>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $partido->nombre_completo }}</h6>
                                                                @if($partido->descripcion)
                                                                    <small class="text-muted">{{ Str::limit($partido->descripcion, 50) }}</small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $partido->fecha_hora->format('d/m/Y') }}</strong>
                                                            <br>
                                                            <small class="text-muted">{{ $partido->fecha_hora->format('H:i') }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($partido->ubicacion)
                                                            <div>
                                                                <span>{{ $partido->ubicacion }}</span>
                                                                @if($partido->latitud && $partido->longitud)
                                                                    <div class="mt-1">
                                                                        <button type="button" 
                                                                                class="btn btn-outline-info btn-sm" 
                                                                                data-bs-toggle="modal" 
                                                                                data-bs-target="#mapModal{{ $partido->id }}"
                                                                                title="Ver ubicación">
                                                                            <i class="fas fa-map-marker-alt"></i>
                                                                        </button>
                                                                        @if($partido->direccion_completa)
                                                                            <a href="https://www.openstreetmap.org/directions?engine=osrm_car&route={{ $partido->latitud }},{{ $partido->longitud }}" 
                                                                               target="_blank" 
                                                                               class="btn btn-outline-primary btn-sm ms-1"
                                                                               title="Como llegar">
                                                                                <i class="fas fa-directions"></i>
                                                                            </a>
                                                                        @endif
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @else
                                                            <span class="text-muted">No definida</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($partido->estaJugado())
                                                            <div class="text-center">
                                                                <h5 class="mb-0 text-success">{{ $partido->marcador }}</h5>
                                                                @if($partido->ganador)
                                                                    <small class="text-muted">Ganador: {{ $partido->ganador->nombre }}</small>
                                                                @elseif($partido->es_empate)
                                                                    <small class="text-muted">Empate</small>
                                                                @endif
                                                            </div>
                                                        @else
                                                            <span class="text-muted">vs</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $partido->color_estado }}">
                                                            {{ $partido->estado_formateado }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            @if($partido->estado === 'pendiente')
                                                                <button type="button" 
                                                                        class="btn btn-sm btn-outline-success" 
                                                                        data-bs-toggle="modal" 
                                                                        data-bs-target="#resultadoModal{{ $partido->id }}"
                                                                        title="Actualizar resultado">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
                                                            @endif
                                                            <a href="#" class="btn btn-sm btn-outline-info" title="Ver detalles">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <div class="mb-4">
                                        <i class="fas fa-futbol text-muted" style="font-size: 4rem;"></i>
                                    </div>
                                    <h5 class="text-muted">No hay partidos</h5>
                                    <p class="text-muted">Crea partidos para esta jornada</p>
                                    <a href="{{ route('admin.jornadas.crear-partido', [$competicion, $jornada]) }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Crear Primer Partido
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modales para actualizar resultados -->
@foreach($jornada->partidos as $partido)
    @if($partido->estado === 'pendiente')
        <div class="modal fade" id="resultadoModal{{ $partido->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.competiciones.actualizar-resultado', [$competicion, $partido]) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Actualizar Resultado</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="text-center mb-3">
                                <h6>{{ $partido->equipoLocal->nombre }} vs {{ $partido->equipoVisitante->nombre }}</h6>
                                <small class="text-muted">{{ $partido->fecha_hora->format('d/m/Y H:i') }}</small>
                            </div>
                            
                            <div class="row">
                                <div class="col-5">
                                    <label for="goles_local{{ $partido->id }}" class="form-label">{{ $partido->equipoLocal->nombre }}</label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="goles_local{{ $partido->id }}" 
                                           name="goles_local" 
                                           min="0" 
                                           required>
                                </div>
                                <div class="col-2 text-center">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="mt-2">
                                        <strong>vs</strong>
                                    </div>
                                </div>
                                <div class="col-5">
                                    <label for="goles_visitante{{ $partido->id }}" class="form-label">{{ $partido->equipoVisitante->nombre }}</label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="goles_visitante{{ $partido->id }}" 
                                           name="goles_visitante" 
                                           min="0" 
                                           required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-success">Guardar Resultado</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach

<!-- Modales para mostrar ubicaciones -->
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
                            @if($partido->fecha_hora)
                                <small class="text-muted">{{ $partido->fecha_hora->format('d/m/Y H:i') }}</small>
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

@push('scripts')
<script>
// Inicializar mapas en modales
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
    };
});
</script>
@endpush
@endsection
