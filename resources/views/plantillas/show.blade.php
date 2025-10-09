@extends('layouts.app')

@section('title', $plantilla->nombre . ' - MyClub')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.index') }}">
            <i class="fas fa-shield-alt me-1"></i>Mis Equipos
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.show', $equipo) }}">
            <i class="fas fa-shield-alt me-1"></i>{{ $equipo->nombre }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.plantillas.index', $equipo) }}">
            <i class="fas fa-clipboard-list me-1"></i>Plantillas
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-clipboard-list me-1"></i>{{ $plantilla->nombre }}
    </li>
@endsection

@section('sidebar')
    <x-sidebar :equipo="$equipo" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4>{{ $plantilla->nombre }}</h4>
                        <small class="text-muted">{{ $equipo->nombre }} - Fútbol {{ $plantilla->formato }}</small>
                    </div>
                    <div>
                        @if($plantilla->activa)
                            <span class="badge bg-success fs-6 me-2">Plantilla Activa</span>
                        @endif
                        <a href="{{ route('equipos.plantillas.index', $equipo) }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        <a href="{{ route('equipos.plantillas.edit', [$equipo, $plantilla]) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if($plantilla->descripcion)
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> {{ $plantilla->descripcion }}
                        </div>
                    @endif

                    <!-- Información del Partido -->
                    @if($plantilla->fecha_partido || $plantilla->rival || $plantilla->competencia)
                        <div class="row mb-4">
                            @if($plantilla->fecha_partido)
                                <div class="col-md-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <i class="fas fa-calendar fa-2x text-primary mb-2"></i>
                                            <h6>Fecha del Partido</h6>
                                            <p class="mb-0">{{ $plantilla->fecha_partido->format('d/m/Y') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if($plantilla->rival)
                                <div class="col-md-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <i class="fas fa-users fa-2x text-warning mb-2"></i>
                                            <h6>Rival</h6>
                                            <p class="mb-0">{{ $plantilla->rival }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if($plantilla->competencia)
                                <div class="col-md-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <i class="fas fa-trophy fa-2x text-success mb-2"></i>
                                            <h6>Competencia</h6>
                                            <p class="mb-0">{{ $plantilla->competencia }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Formación Visual -->
                    <div class="row">
                        <div class="col-12">
                            <h5 class="champions-section-title">Formación: Fútbol {{ $plantilla->formato }}</h5>
                            <div class="formation-display mb-4">
                                @php
                                    $posiciones = [];
                                    foreach($plantilla->alineacion as $posicion => $jugadorId) {
                                        $jugador = $jugadoresAlineacion->firstWhere('id', $jugadorId);
                                        if($jugador) {
                                            $posiciones[$posicion] = $jugador;
                                        }
                                    }
                                @endphp
                                
                                <!-- Campo de Fútbol -->
                                <div class="field-container champions-formation" style="position: relative; background-image: url('{{ base64_encode(Storage::disk('public')->get('images/fields/champions-field.svg')) }}'); background-size: cover; background-position: center; background-repeat: no-repeat; border-radius: 15px; padding: 30px; min-height: 400px; box-shadow: 0 8px 32px rgba(0,0,0,0.3);">
                                    @if(count($posiciones) > 0)
                                        <!-- Formación Horizontal -->
                                        <div class="formation-horizontal">
                                            <!-- Portero -->
                                            @if(isset($posiciones['POR']))
                                                <div class="formation-line goalkeeper-line">
                                                    <div class="players-row">
                                                        <div class="champions-player-card">
                                                            <div class="player-photo-container">
                                                                @if($posiciones['POR']->foto && file_exists(public_path('storage/' . $posiciones['POR']->foto)))
                                                                    <img src="{{ base64_encode(Storage::disk('public')->get('storage/' . $posiciones['POR']->foto)) }}" 
                                                                         alt="{{ $posiciones['POR']->nombre }}" 
                                                                         class="champions-photo">
                                                                @else
                                                                    <img src="{{ base64_encode(Storage::disk('public')->get('images/fields/default-avatar.svg')) }}" 
                                                                         alt="Avatar por defecto" 
                                                                         class="champions-photo default-avatar">
                                                                @endif
                                                            </div>
                                                            <div class="player-name">{{ strtoupper($posiciones['POR']->nombre . ' ' . $posiciones['POR']->apellido) }}</div>
                                                            @if($posiciones['POR']->numero_camiseta)
                                                                <div class="player-number">#{{ $posiciones['POR']->numero_camiseta }}</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            <!-- Defensas -->
                                            @php
                                                $defensas = collect($posiciones)->filter(function($jugador, $pos) {
                                                    return str_starts_with($pos, 'DEF');
                                                });
                                            @endphp
                                            @if($defensas->count() > 0)
                                                <div class="formation-line defenders-line">
                                                    <div class="players-row">
                                                        @foreach($defensas as $jugador)
                                                            <div class="champions-player-card">
                                                                <div class="player-photo-container">
                                                                    @if($jugador->foto && file_exists(public_path('storage/' . $jugador->foto)))
                                                                        <img src="{{ base64_encode(Storage::disk('public')->get('storage/' . $jugador->foto)) }}" 
                                                                             alt="{{ $jugador->nombre }}" 
                                                                             class="champions-photo">
                                                                    @else
                                                                        <img src="{{ base64_encode(Storage::disk('public')->get('images/fields/default-avatar.svg')) }}" 
                                                                             alt="Avatar por defecto" 
                                                                             class="champions-photo default-avatar">
                                                                    @endif
                                                                </div>
                                                                <div class="player-name">{{ strtoupper($jugador->nombre . ' ' . $jugador->apellido) }}</div>
                                                                @if($jugador->numero_camiseta)
                                                                    <div class="player-number">#{{ $jugador->numero_camiseta }}</div>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            <!-- Mediocampistas -->
                                            @php
                                                $mediocampistas = collect($posiciones)->filter(function($jugador, $pos) {
                                                    return str_starts_with($pos, 'MED');
                                                });
                                            @endphp
                                            @if($mediocampistas->count() > 0)
                                                <div class="formation-line midfielders-line">
                                                    <div class="players-row">
                                                        @foreach($mediocampistas as $jugador)
                                                            <div class="champions-player-card">
                                                                <div class="player-photo-container">
                                                                    @if($jugador->foto && file_exists(public_path('storage/' . $jugador->foto)))
                                                                        <img src="{{ base64_encode(Storage::disk('public')->get('storage/' . $jugador->foto)) }}" 
                                                                             alt="{{ $jugador->nombre }}" 
                                                                             class="champions-photo">
                                                                    @else
                                                                        <img src="{{ base64_encode(Storage::disk('public')->get('images/fields/default-avatar.svg')) }}" 
                                                                             alt="Avatar por defecto" 
                                                                             class="champions-photo default-avatar">
                                                                    @endif
                                                                </div>
                                                                <div class="player-name">{{ strtoupper($jugador->nombre . ' ' . $jugador->apellido) }}</div>
                                                                @if($jugador->numero_camiseta)
                                                                    <div class="player-number">#{{ $jugador->numero_camiseta }}</div>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            <!-- Delanteros -->
                                            @php
                                                $delanteros = collect($posiciones)->filter(function($jugador, $pos) {
                                                    return str_starts_with($pos, 'DEL');
                                                });
                                            @endphp
                                            @if($delanteros->count() > 0)
                                                <div class="formation-line forwards-line">
                                                    <div class="players-row">
                                                        @foreach($delanteros as $jugador)
                                                            <div class="champions-player-card">
                                                                <div class="player-photo-container">
                                                                    @if($jugador->foto && file_exists(public_path('storage/' . $jugador->foto)))
                                                                        <img src="{{ base64_encode(Storage::disk('public')->get('storage/' . $jugador->foto)) }}" 
                                                                             alt="{{ $jugador->nombre }}" 
                                                                             class="champions-photo">
                                                                    @else
                                                                        <img src="{{ base64_encode(Storage::disk('public')->get('images/fields/default-avatar.svg')) }}" 
                                                                             alt="Avatar por defecto" 
                                                                             class="champions-photo default-avatar">
                                                                    @endif
                                                                </div>
                                                                <div class="player-name">{{ strtoupper($jugador->nombre . ' ' . $jugador->apellido) }}</div>
                                                                @if($jugador->numero_camiseta)
                                                                    <div class="player-number">#{{ $jugador->numero_camiseta }}</div>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="text-center text-white">
                                            <i class="fas fa-users fa-3x mb-3"></i>
                                            <h5>No hay jugadores en la alineación</h5>
                                            <p>Esta plantilla no tiene jugadores asignados.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    

                    <!-- Jugadores Suplentes -->
                    @if($jugadoresSuplentes->count() > 0)
                        <div class="mt-4">
                            <h5 class="champions-section-title">Jugadores Suplentes ({{ $jugadoresSuplentes->count() }})</h5>
                            <div class="champions-substitutes-container">
                                @foreach($jugadoresSuplentes as $jugador)
                                    <div class="champions-player-card substitutes-card">
                                        <div class="player-photo-container">
                                            @if($jugador->foto && file_exists(public_path('storage/' . $jugador->foto)))
                                                <img src="{{ base64_encode(Storage::disk('public')->get('storage/' . $jugador->foto)) }}" 
                                                     alt="{{ $jugador->nombre }}" 
                                                     class="champions-photo">
                                            @else
                                                <img src="{{ base64_encode(Storage::disk('public')->get('images/fields/default-avatar.svg')) }}" 
                                                     alt="Avatar por defecto" 
                                                     class="champions-photo default-avatar">
                                            @endif
                                        </div>
                                        <div class="player-name">{{ strtoupper($jugador->nombre . ' ' . $jugador->apellido) }}</div>
                                        <div class="player-position">{{ $jugador->posicion }}</div>
                                        @if($jugador->numero_camiseta)
                                            <div class="player-number">#{{ $jugador->numero_camiseta }}</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Acciones -->
                    <div class="mt-4">
                        <div class="btn-group w-100">
                            <a href="{{ route('equipos.plantillas.edit', [$equipo, $plantilla]) }}" class="btn btn-outline-primary">
                                <i class="fas fa-edit"></i> Editar Plantilla
                            </a>
                            @if(!$plantilla->activa)
                                <form action="{{ route('equipos.plantillas.activate', [$equipo, $plantilla]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-success">
                                        <i class="fas fa-check"></i> Activar Plantilla
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('equipos.plantillas.destroy', [$equipo, $plantilla]) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirmDelete('¿Estás seguro de que quieres eliminar esta plantilla?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Estilos Champions League Formation */
.champions-formation {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #334155 100%);
}

/* Formación Horizontal */
.formation-horizontal {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 20px;
    min-height: 300px;
}

.formation-line {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    flex: 1;
    min-width: 0;
}

.position-label {
    background: rgba(0, 0, 0, 0.6);
    color: #FFD700;
    font-weight: 700;
    font-size: 0.9rem;
    padding: 8px 15px;
    border-radius: 20px;
    border: 1px solid rgba(255, 215, 0, 0.3);
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(10px);
    text-align: center;
    white-space: nowrap;
}

.players-row {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 20px;
    width: 100%;
}

.champions-formation::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 50% 50%, rgba(255, 215, 0, 0.1) 0%, transparent 70%);
    z-index: 1;
}

.champions-formation > * {
    position: relative;
    z-index: 2;
}

.champions-player-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 18px;
    transition: all 0.4s ease;
    min-width: 185px;
    max-width: 185px;
    margin: 8px;
}

.champions-player-card:hover {
    transform: translateY(-8px) scale(1.05);
}

.position-row {
    margin-bottom: 30px;
    text-align: center;
}

.position-row:last-child {
    margin-bottom: 0;
}

.position-row h6 {
    color: #FFD700;
    font-weight: 700;
    font-size: 1.1rem;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    background: rgba(0, 0, 0, 0.4);
    padding: 8px 20px;
    border-radius: 25px;
    display: inline-block;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 215, 0, 0.3);
    margin-bottom: 20px;
}

/* Fotos de jugadores estilo Champions League */
.player-photo-container {
    position: relative;
    margin-bottom: 18px;
}

.champions-photo {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #FFD700;
    box-shadow: 0 8px 24px rgba(255, 215, 0, 0.4);
    transition: all 0.4s ease;
    position: relative;
}

.champions-photo.default-avatar {
    border: 4px solid #1E293B;
    box-shadow: 0 8px 24px rgba(30, 41, 59, 0.4);
}

.champions-photo:hover {
    transform: scale(1.15);
    box-shadow: 0 12px 36px rgba(255, 215, 0, 0.6);
}

.champions-photo.default-avatar:hover {
    box-shadow: 0 12px 36px rgba(30, 41, 59, 0.6);
}

/* Efecto de brillo dorado */
.champions-photo:not(.default-avatar)::before {
    content: '';
    position: absolute;
    top: -4px;
    left: -4px;
    right: -4px;
    bottom: -4px;
    border-radius: 50%;
    background: linear-gradient(45deg, #FFD700, #FFA500, #FFD700, #FF8C00);
    z-index: -1;
    opacity: 0;
    transition: opacity 0.4s ease;
    animation: rotate 3s linear infinite;
}

.champions-photo:not(.default-avatar):hover::before {
    opacity: 0.8;
}

@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Nombres de jugadores */
.player-name {
    color: #ffffff;
    font-weight: 700;
    font-size: 0.9rem;
    text-align: center;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    margin-bottom: 8px;
    letter-spacing: 0.8px;
    line-height: 1.2;
}

.player-number {
    color: #FFD700;
    font-weight: 600;
    font-size: 0.8rem;
    text-align: center;
    background: rgba(0, 0, 0, 0.4);
    padding: 4px 12px;
    border-radius: 15px;
    border: 1px solid rgba(255, 215, 0, 0.3);
    backdrop-filter: blur(5px);
}

/* Estilos para jugadores suplentes */
.champions-section-title {
    color: #FFD700;
    font-weight: 700;
    font-size: 1.2rem;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    background: rgba(0, 0, 0, 0.4);
    padding: 10px 25px;
    border-radius: 25px;
    display: inline-block;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 215, 0, 0.3);
    margin-bottom: 25px;
}

.champions-substitutes-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
    padding: 20px;
    background: rgba(0, 0, 0, 0.2);
    border-radius: 20px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 215, 0, 0.1);
}

.substitutes-card {
    transition: all 0.4s ease;
    min-width: 140px;
    margin: 0;
}

.substitutes-card:hover {
    transform: translateY(-8px) scale(1.05);
}

.player-position {
    color: #ffffff;
    font-weight: 500;
    font-size: 0.75rem;
    text-align: center;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.8);
    margin-bottom: 8px;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Responsive design */
@media (max-width: 768px) {
    .champions-formation {
        min-height: 350px;
        padding: 15px;
    }
    
    .formation-horizontal {
        flex-direction: column;
        gap: 15px;
        padding: 15px 0;
        min-height: auto;
    }
    
    .formation-line {
        flex: none;
        width: 100%;
    }
    
    .position-label {
        font-size: 0.9rem;
        padding: 6px 15px;
    }
    
    .players-row {
        flex-direction: row;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .champions-player-card {
        min-width: 100px;
        max-width: 100px;
        padding: 10px;
        margin: 0;
    }
    
    .champions-photo {
        width: 70px;
        height: 70px;
    }
    
    .player-name {
        font-size: 0.7rem;
    }
    
    .player-number {
        font-size: 0.65rem;
        padding: 2px 6px;
    }
    
    .champions-section-title {
        font-size: 1.1rem;
        padding: 8px 20px;
    }
    
    .champions-substitutes-container {
        padding: 15px;
        gap: 12px;
    }
    
    .substitutes-card {
        min-width: 120px;
    }
    
    .player-position {
        font-size: 0.7rem;
    }
}

@media (max-width: 576px) {
    .champions-formation {
        min-height: 280px;
        padding: 10px;
    }
    
    .formation-horizontal {
        gap: 12px;
        padding: 10px 0;
    }
    
    .position-label {
        font-size: 0.75rem;
        padding: 4px 12px;
    }
    
    .players-row {
        gap: 8px;
    }
    
    .champions-player-card {
        min-width: 85px;
        max-width: 85px;
        padding: 8px;
        margin: 0;
    }
    
    .champions-photo {
        width: 85px;
        height: 85px;
    }
    
    .player-name {
        font-size: 0.65rem;
        letter-spacing: 0.4px;
    }
    
    .player-number {
        font-size: 0.6rem;
        padding: 2px 5px;
    }
    
    .champions-section-title {
        font-size: 1rem;
        padding: 6px 16px;
    }
    
    .champions-substitutes-container {
        padding: 12px;
        gap: 10px;
    }
    
    .substitutes-card {
        min-width: 100px;
    }
    
    .player-position {
        font-size: 0.65rem;
    }
}
</style>
@endsection
