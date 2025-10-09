@extends('layouts.app')

@section('title', $equipo->nombre . ' - MyClub')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.index') }}">
            <i class="fas fa-shield-alt me-1"></i>Mis Equipos
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-shield-alt me-1"></i>{{ $equipo->nombre }}
    </li>
@endsection

@section('sidebar')
    <x-sidebar :equipo="$equipo" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <!-- Header del Equipo -->
            <div class="card border-0 shadow-lg mb-4 team-header-card">
                <div class="card-body p-0">
                    <div class="team-header-bg" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); padding: 30px;">
                        <div class="row align-items-center text-white">
                            <div class="col-md-3 text-center">
                                @if($equipo->escudo)
                                    <div class="team-logo-container">
                                        <img src="{{ base64_encode(Storage::disk('public')->get('storage/' . $equipo->escudo)) }}" alt="Escudo de {{ $equipo->nombre }}" 
                                             class="team-logo">
                                    </div>
                                @else
                                    <div class="team-logo-placeholder">
                                        <i class="fas fa-shield-alt fa-4x"></i>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="col-md-6">
                                <h1 class="team-name mb-2">{{ $equipo->nombre }}</h1>
                                @if($equipo->descripcion)
                                    <p class="team-description mb-3">{{ $equipo->descripcion }}</p>
                                @endif
                                
                                <div class="row team-info">
                                    @if($equipo->ciudad)
                                        <div class="col-6 mb-2">
                                            <div class="info-item">
                                                <i class="fas fa-map-marker-alt me-2"></i>
                                                <span>{{ $equipo->ciudad }}</span>
                                            </div>
                                        </div>
                                    @endif
                                    @if($equipo->estadio)
                                        <div class="col-6 mb-2">
                                            <div class="info-item">
                                                <i class="fas fa-building me-2"></i>
                                                <span>{{ $equipo->estadio }}</span>
                                            </div>
                                        </div>
                                    @endif
                                    @if($equipo->fecha_fundacion)
                                        <div class="col-6 mb-2">
                                            <div class="info-item">
                                                <i class="fas fa-calendar-alt me-2"></i>
                                                <span>{{ $equipo->fecha_fundacion->format('Y') }}</span>
                                            </div>
                                        </div>
                                    @endif
                                    @if($equipo->colores_principales)
                                        <div class="col-6 mb-2">
                                            <div class="info-item">
                                                <i class="fas fa-palette me-2"></i>
                                                <span>{{ $equipo->colores_principales }}</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="col-md-3 text-end">
                                <div class="team-actions">
                                    <a href="{{ route('equipos.edit', $equipo) }}" class="btn btn-light btn-sm mb-2">
                                        <i class="fas fa-edit me-1"></i> Editar
                                    </a>
                                    <a href="{{ route('equipos.jugadores.create', $equipo) }}" class="btn btn-warning btn-sm mb-2">
                                        <i class="fas fa-user-plus me-1"></i> Agregar Jugador
                                    </a>
                                    <a href="{{ route('equipos.plantillas.create', $equipo) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-clipboard-list me-1"></i> Nueva Plantilla
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas del Equipo -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stats-content">
                            <h3 class="stats-number">{{ $equipo->jugadores->count() }}</h3>
                            <p class="stats-label">Jugadores</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="stats-content">
                            <h3 class="stats-number">{{ $equipo->plantillas->count() }}</h3>
                            <p class="stats-label">Plantillas</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stats-content">
                            <h3 class="stats-number">{{ $equipo->jugadores->where('activo', true)->count() }}</h3>
                            <p class="stats-label">Activos</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stats-content">
                            <h3 class="stats-number">{{ $equipo->plantillas->where('activa', true)->count() }}</h3>
                            <p class="stats-label">Plantilla Activa</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navegación por Pestañas -->
            <div class="modern-tabs">
                <ul class="nav nav-pills" id="equipoTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="jugadores-tab" data-bs-toggle="tab" data-bs-target="#jugadores" type="button" role="tab">
                            <i class="fas fa-users me-2"></i> 
                            <span class="tab-text">Jugadores</span>
                            <span class="tab-badge">{{ $equipo->jugadores->count() }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="plantillas-tab" data-bs-toggle="tab" data-bs-target="#plantillas" type="button" role="tab">
                            <i class="fas fa-clipboard-list me-2"></i> 
                            <span class="tab-text">Plantillas</span>
                            <span class="tab-badge">{{ $equipo->plantillas->count() }}</span>
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="equipoTabsContent">
                <!-- Pestaña de Jugadores -->
                <div class="tab-pane fade show active" id="jugadores" role="tabpanel">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold">Jugadores del Equipo</h5>
                                <a href="{{ route('equipos.jugadores.create', $equipo) }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-user-plus me-1"></i> Agregar Jugador
                                </a>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            @if($equipo->jugadores->count() > 0)
                                @php
                                    $jugadoresPorPosicion = $equipo->jugadores->groupBy('posicion');
                                    $posiciones = ['Portero', 'Defensa', 'Mediocampista', 'Delantero'];
                                @endphp
                                
                                @foreach($posiciones as $posicion)
                                    @if($jugadoresPorPosicion->has($posicion))
                                        <div class="position-section mb-4">
                                            <div class="position-header-modern">
                                                <h6 class="position-title-modern">
                                                    <i class="fas fa-{{ $posicion === 'Portero' ? 'shield-alt' : ($posicion === 'Defensa' ? 'shield-alt' : ($posicion === 'Mediocampista' ? 'users' : 'running')) }} me-2"></i>
                                                    {{ $posicion }}
                                                </h6>
                                                <span class="position-count">{{ $jugadoresPorPosicion[$posicion]->count() }}</span>
                                            </div>
                                            <div class="players-grid">
                                                @foreach($jugadoresPorPosicion[$posicion] as $jugador)
                                                    <div class="player-item {{ !$jugador->activo ? 'inactive' : '' }}">
                                                        <div class="player-info">
                                                            <div class="player-name">{{ $jugador->nombre_completo }}</div>
                                                            @if($jugador->numero_camiseta)
                                                                <div class="player-number">#{{ $jugador->numero_camiseta }}</div>
                                                            @endif
                                                        </div>
                                                        <div class="player-actions">
                                                            <a href="{{ route('equipos.jugadores.show', [$equipo, $jugador]) }}" class="btn-action">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fas fa-user-slash"></i>
                                    </div>
                                    <h6 class="empty-title">No hay jugadores registrados</h6>
                                    <p class="empty-text">Agrega jugadores a tu equipo para comenzar a gestionar la plantilla.</p>
                                    <a href="{{ route('equipos.jugadores.create', $equipo) }}" class="btn btn-success">
                                        <i class="fas fa-user-plus me-1"></i> Agregar Primer Jugador
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Pestaña de Plantillas -->
                <div class="tab-pane fade" id="plantillas" role="tabpanel">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5>Plantillas del Equipo</h5>
                            <a href="{{ route('equipos.plantillas.create', $equipo) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-clipboard-list"></i> Nueva Plantilla
                            </a>
                        </div>
                        <div class="card-body">
                            @if($equipo->plantillas->count() > 0)
                                <div class="row">
                                    @foreach($equipo->plantillas as $plantilla)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card {{ $plantilla->activa ? 'border-success' : '' }}">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <h6 class="card-title mb-0">{{ $plantilla->nombre }}</h6>
                                                        @if($plantilla->activa)
                                                            <span class="badge bg-success">Activa</span>
                                                        @endif
                                                    </div>
                                                    <p class="card-text text-muted small">{{ $plantilla->descripcion }}</p>
                                                    <div class="small text-muted mb-2">
                                                        <div>Formato: {{ $plantilla->formato }} jugadores</div>
                                                        @if($plantilla->fecha_partido)
                                                            <div>Partido: {{ $plantilla->fecha_partido->format('d/m/Y') }}</div>
                                                        @endif
                                                        @if($plantilla->rival)
                                                            <div>vs {{ $plantilla->rival }}</div>
                                                        @endif
                                                    </div>
                                                    <div class="btn-group w-100">
                                                        <a href="{{ route('equipos.plantillas.show', [$equipo, $plantilla]) }}" class="btn btn-outline-primary btn-sm">
                                                            <i class="fas fa-eye"></i> Ver
                                                        </a>
                                                        <a href="{{ route('equipos.plantillas.edit', [$equipo, $plantilla]) }}" class="btn btn-outline-secondary btn-sm">
                                                            <i class="fas fa-edit"></i> Editar
                                                        </a>
                                                        @if(!$plantilla->activa)
                                                            <form action="{{ route('equipos.plantillas.activate', [$equipo, $plantilla]) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-outline-success btn-sm">
                                                                    <i class="fas fa-check"></i> Activar
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-clipboard-list fa-2x text-muted mb-3"></i>
                                    <p class="text-muted">No hay plantillas creadas para este equipo.</p>
                                    <a href="{{ route('equipos.plantillas.create', $equipo) }}" class="btn btn-warning">
                                        <i class="fas fa-clipboard-list"></i> Crear Primera Plantilla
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

<style>
/* Header del Equipo */
.team-header-card {
    border-radius: 20px;
    overflow: hidden;
}

.team-logo-container {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    padding: 20px;
    display: inline-block;
    backdrop-filter: blur(10px);
}

.team-logo {
    width: 120px;
    height: 120px;
    object-fit: contain;
    border-radius: 50%;
    border: 3px solid rgba(255, 255, 255, 0.3);
}

.team-logo-placeholder {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    padding: 30px;
    display: inline-block;
    backdrop-filter: blur(10px);
    border: 3px solid rgba(255, 255, 255, 0.3);
}

.team-name {
    font-size: 2.5rem;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.team-description {
    font-size: 1.1rem;
    opacity: 0.9;
    font-weight: 300;
}

.info-item {
    display: flex;
    align-items: center;
    font-size: 0.9rem;
    opacity: 0.9;
}

.info-item i {
    color: #ffd700;
    width: 16px;
}

.team-actions .btn {
    border-radius: 25px;
    font-weight: 500;
    padding: 8px 16px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
}

.team-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* Estadísticas */
.stats-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 20px;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}

.stats-card:nth-child(1) .stats-icon { background: linear-gradient(135deg, #007bff, #0056b3); }
.stats-card:nth-child(2) .stats-icon { background: linear-gradient(135deg, #28a745, #1e7e34); }
.stats-card:nth-child(3) .stats-icon { background: linear-gradient(135deg, #17a2b8, #117a8b); }
.stats-card:nth-child(4) .stats-icon { background: linear-gradient(135deg, #ffc107, #e0a800); }

.stats-content {
    flex: 1;
}

.stats-number {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
    color: #2c3e50;
}

.stats-label {
    font-size: 0.9rem;
    color: #6c757d;
    margin: 0;
    font-weight: 500;
}

/* Pestañas Modernas */
.modern-tabs {
    background: white;
    border-radius: 15px;
    padding: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}

.modern-tabs .nav-pills .nav-link {
    border-radius: 25px;
    padding: 12px 24px;
    font-weight: 500;
    color: #6c757d;
    border: 2px solid transparent;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.modern-tabs .nav-pills .nav-link:hover {
    background: #f8f9fa;
    color: #495057;
}

.modern-tabs .nav-pills .nav-link.active {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    border-color: #28a745;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.tab-badge {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.modern-tabs .nav-pills .nav-link:not(.active) .tab-badge {
    background: #e9ecef;
    color: #6c757d;
}

/* Secciones de Posición */
.position-section {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 20px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.position-section:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.position-header-modern {
    background: linear-gradient(135deg, #6c757d, #495057);
    color: white;
    padding: 12px 20px;
    border-radius: 10px;
    margin: -20px -20px 20px -20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.position-title-modern {
    font-weight: 600;
    font-size: 1rem;
    margin: 0;
}

.position-title-modern i {
    color: #ffd700;
}

.position-count {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.players-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 15px;
}

.player-item {
    background: white;
    border-radius: 10px;
    padding: 15px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.player-item:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.player-item.inactive {
    opacity: 0.6;
    background: #f8f9fa;
}

.player-info {
    flex: 1;
}

.player-name {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 4px;
}

.player-number {
    font-size: 0.8rem;
    color: #6c757d;
    background: #e9ecef;
    padding: 2px 8px;
    border-radius: 10px;
    display: inline-block;
}

.player-actions {
    margin-left: 15px;
}

.btn-action {
    background: #007bff;
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 0.8rem;
}

.btn-action:hover {
    background: #0056b3;
    color: white;
    transform: scale(1.1);
}

/* Estado Vacío */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-title {
    color: #6c757d;
    font-weight: 600;
    margin-bottom: 10px;
}

.empty-text {
    color: #6c757d;
    margin-bottom: 30px;
}

/* Responsive */
@media (max-width: 768px) {
    .team-name {
        font-size: 2rem;
    }
    
    .team-logo, .team-logo-placeholder {
        width: 80px;
        height: 80px;
    }
    
    .stats-card {
        padding: 20px;
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .stats-icon {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
    }
    
    .stats-number {
        font-size: 1.5rem;
    }
    
    .players-grid {
        grid-template-columns: 1fr;
    }
    
    .modern-tabs .nav-pills .nav-link {
        padding: 10px 16px;
        font-size: 0.9rem;
    }
    
    .tab-text {
        display: none;
    }
}
</style>
@endsection
