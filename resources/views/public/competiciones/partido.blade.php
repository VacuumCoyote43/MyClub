@extends('layouts.public')

@section('title', $partido->equipoLocal->nombre . ' vs ' . $partido->equipoVisitante->nombre . ' - ' . $competicion->nombre)

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('public.competiciones.index') }}" class="text-decoration-none">
                            <i class="fas fa-home me-1"></i>Competiciones
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('public.competiciones.show', $competicion) }}" class="text-decoration-none">
                            {{ $competicion->nombre }}
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('public.competiciones.calendario', $competicion) }}" class="text-decoration-none">
                            Calendario
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $partido->equipoLocal->nombre }} vs {{ $partido->equipoVisitante->nombre }}
                    </li>
                </ol>
            </nav>

            <!-- Header del partido -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-center">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                @if($partido->equipoLocal->escudo_url)
                                    <img src="{{ $partido->equipoLocal->escudo_url }}" 
                                         alt="{{ $partido->equipoLocal->nombre }}" 
                                         class="escudo-equipo me-3">
                                @else
                                    <div class="escudo-placeholder me-3">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                @endif
                                <h4 class="mb-0">{{ $partido->equipoLocal->nombre }}</h4>
                            </div>
                        </div>
                        
                        <div class="col-md-4 text-center">
                            <div class="partido-info">
                                <h2 class="text-primary mb-2">VS</h2>
                                @if($partido->fecha_hora)
                                    <div class="mb-2">
                                        <i class="fas fa-calendar-alt me-2"></i>
                                        <strong>{{ $partido->fecha_hora->format('d/m/Y') }}</strong>
                                    </div>
                                    <div class="mb-2">
                                        <i class="fas fa-clock me-2"></i>
                                        <strong>{{ $partido->fecha_hora->format('H:i') }}</strong>
                                    </div>
                                @endif
                                @if($partido->ubicacion)
                                    <div class="mb-2">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        <span>{{ $partido->ubicacion }}</span>
                                    </div>
                                @endif
                                <div class="mb-2">
                                    <span class="badge bg-{{ $partido->estado === 'jugado' ? 'success' : ($partido->estado === 'en_curso' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst(str_replace('_', ' ', $partido->estado)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 text-center">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <h4 class="mb-0">{{ $partido->equipoVisitante->nombre }}</h4>
                                @if($partido->equipoVisitante->escudo_url)
                                    <img src="{{ $partido->equipoVisitante->escudo_url }}" 
                                         alt="{{ $partido->equipoVisitante->nombre }}" 
                                         class="escudo-equipo ms-3">
                                @else
                                    <div class="escudo-placeholder ms-3">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Información del partido -->
                <div class="col-md-8">
                    <!-- Resultado -->
                    @if($partido->estado === 'jugado')
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-trophy me-2"></i>Resultado Final
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-5">
                                        <h3 class="text-primary">{{ $partido->goles_local ?? 0 }}</h3>
                                        <p class="mb-0">{{ $partido->equipoLocal->nombre }}</p>
                                    </div>
                                    <div class="col-2">
                                        <h3 class="text-muted">-</h3>
                                    </div>
                                    <div class="col-5">
                                        <h3 class="text-primary">{{ $partido->goles_visitante ?? 0 }}</h3>
                                        <p class="mb-0">{{ $partido->equipoVisitante->nombre }}</p>
                                    </div>
                                </div>
                                @if($partido->ganador)
                                    <div class="text-center mt-3">
                                        <span class="badge bg-warning fs-6">
                                            <i class="fas fa-crown me-1"></i>
                                            Ganador: {{ $partido->ganador->nombre }}
                                        </span>
                                    </div>
                                @elseif($partido->es_empate)
                                    <div class="text-center mt-3">
                                        <span class="badge bg-info fs-6">
                                            <i class="fas fa-handshake me-1"></i>
                                            Empate
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Ubicación y mapa -->
                    @if($partido->ubicacion)
                        <div class="card shadow-sm mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-map-marker-alt me-2"></i>Ubicación del Partido
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <h6>{{ $partido->ubicacion }}</h6>
                                    @if($partido->direccion_completa)
                                        <p class="text-muted mb-0">{{ $partido->direccion_completa }}</p>
                                    @endif
                                </div>
                                
                                @if($partido->latitud && $partido->longitud)
                                    <div id="map-container" style="height: 400px; border-radius: 8px; border: 1px solid #dee2e6;"></div>
                                    <div class="mt-3 text-center">
                                        <a href="https://www.openstreetmap.org/directions?engine=osrm_car&route={{ $partido->latitud }},{{ $partido->longitud }}" 
                                           target="_blank" 
                                           class="btn btn-primary">
                                            <i class="fas fa-directions me-2"></i>Como llegar
                                        </a>
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Ubicación:</strong> {{ $partido->ubicacion }}
                                        <br>
                                        <small class="text-muted">No hay coordenadas específicas disponibles para mostrar el mapa.</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Información adicional -->
                    @if($partido->descripcion)
                        <div class="card shadow-sm mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-info-circle me-2"></i>Información Adicional
                                </h5>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">{{ $partido->descripcion }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-md-4">
                    <!-- Información de la jornada -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-calendar-alt me-2"></i>Información de la Jornada
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Jornada:</strong>
                                <p class="text-muted small mb-0">{{ $partido->jornada->nombre }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Período:</strong>
                                <p class="text-muted small mb-0">
                                    {{ $partido->jornada->fecha_inicio->format('d/m/Y') }} - {{ $partido->jornada->fecha_fin->format('d/m/Y') }}
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Estado:</strong>
                                <p class="text-muted small mb-0">
                                    <span class="badge bg-{{ $partido->jornada->estado === 'finalizada' ? 'success' : ($partido->jornada->estado === 'en_curso' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst(str_replace('_', ' ', $partido->jornada->estado)) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Enlaces relacionados -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-link me-2"></i>Enlaces Relacionados
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('public.competiciones.show', $competicion) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-trophy me-2"></i>Ver Competición
                                </a>
                                <a href="{{ route('public.competiciones.tabla-posiciones', $competicion) }}" class="btn btn-outline-success">
                                    <i class="fas fa-table me-2"></i>Tabla de Posiciones
                                </a>
                                <a href="{{ route('public.competiciones.calendario', $competicion) }}" class="btn btn-outline-info">
                                    <i class="fas fa-calendar-alt me-2"></i>Calendario Completo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Inicializar mapa si hay coordenadas
document.addEventListener('DOMContentLoaded', function() {
    @if($partido->latitud && $partido->longitud)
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
            // Pequeño delay para asegurar que el contenedor esté listo
            setTimeout(function() {
                const mapContainer = document.getElementById('map-container');
                if (!mapContainer) {
                    console.error('Map container not found');
                    return;
                }
                
                // Verificar que el contenedor tenga dimensiones
                if (mapContainer.offsetWidth === 0 || mapContainer.offsetHeight === 0) {
                    console.warn('Map container has no dimensions, retrying...');
                    setTimeout(function() {
                        initializeMap();
                    }, 100);
                    return;
                }
                
                function initializeMap() {
                    try {
                        // Inicializar mapa
                        const map = L.map('map-container').setView([{{ $partido->latitud }}, {{ $partido->longitud }}], 15);
                        
                        // Agregar capa de tiles
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                            maxZoom: 19
                        }).addTo(map);
                        
                        // Agregar marcador
                        L.marker([{{ $partido->latitud }}, {{ $partido->longitud }}])
                            .addTo(map)
                            .bindPopup('{{ $partido->equipoLocal->nombre }} vs {{ $partido->equipoVisitante->nombre }}')
                            .openPopup();
                        
                        // Invalidar tamaño del mapa para asegurar renderizado correcto
                        setTimeout(function() {
                            map.invalidateSize();
                        }, 100);
                        
                        console.log('Map initialized successfully');
                    } catch (error) {
                        console.error('Error initializing map:', error);
                    }
                }
                
                initializeMap();
            }, 200);
        };
    @endif
});
</script>
@endpush

@push('styles')
<style>
.escudo-equipo {
    width: 40px;
    height: 40px;
    object-fit: contain;
}

.escudo-placeholder {
    width: 40px;
    height: 40px;
    background: #f8f9fa;
    border: 2px solid #dee2e6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
}

.partido-info {
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
}

@media (max-width: 768px) {
    .partido-info h2 {
        font-size: 1.5rem;
    }
}
</style>
@endpush
@endsection
