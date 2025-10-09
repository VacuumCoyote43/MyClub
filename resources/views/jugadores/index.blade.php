@extends('layouts.app')

@section('title', 'Jugadores de ' . $equipo->nombre . ' - MyClub')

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
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-users me-1"></i>Jugadores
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
                        <h4>Jugadores de {{ $equipo->nombre }}</h4>
                        <small class="text-muted">Total: {{ $jugadores->count() }} jugadores</small>
                    </div>
                    <div>
                        <a href="{{ route('equipos.show', $equipo) }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Volver al Equipo
                        </a>
                        <a href="{{ route('equipos.jugadores.import.index', $equipo) }}" class="btn btn-info me-2">
                            <i class="fas fa-file-excel"></i> Importar Excel
                        </a>
                        <a href="{{ route('equipos.jugadores.create', $equipo) }}" class="btn btn-success">
                            <i class="fas fa-user-plus"></i> Nuevo Jugador
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                showSuccess('¡Éxito!', '{{ session('success') }}');
                            });
                        </script>
                    @endif

                    @if($jugadores->count() > 0)
                        <!-- Filtros -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-primary active" onclick="filterByPosition('all')">
                                        Todos ({{ $jugadores->count() }})
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" onclick="filterByPosition('Portero')">
                                        Porteros ({{ $jugadores->where('posicion', 'Portero')->count() }})
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" onclick="filterByPosition('Defensa')">
                                        Defensas ({{ $jugadores->where('posicion', 'Defensa')->count() }})
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" onclick="filterByPosition('Mediocampista')">
                                        Mediocampistas ({{ $jugadores->where('posicion', 'Mediocampista')->count() }})
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" onclick="filterByPosition('Delantero')">
                                        Delanteros ({{ $jugadores->where('posicion', 'Delantero')->count() }})
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6 text-end">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-success active" onclick="filterByStatus('all')">
                                        Todos
                                    </button>
                                    <button type="button" class="btn btn-outline-success" onclick="filterByStatus('active')">
                                        Activos ({{ $jugadores->where('activo', true)->count() }})
                                    </button>
                                    <button type="button" class="btn btn-outline-success" onclick="filterByStatus('inactive')">
                                        Inactivos ({{ $jugadores->where('activo', false)->count() }})
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Lista de Jugadores por Posición -->
                        <div id="jugadores-container">
                            @php
                                $jugadoresPorPosicion = $jugadores->groupBy('posicion');
                                $posiciones = ['Portero', 'Defensa', 'Mediocampista', 'Delantero'];
                            @endphp
                            
                            @foreach($posiciones as $posicion)
                                @if($jugadoresPorPosicion->has($posicion))
                                    <div class="position-section mb-4" data-position="{{ $posicion }}">
                                        <div class="position-header d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="position-title mb-0">
                                                <i class="fas fa-{{ $posicion === 'Portero' ? 'shield-alt' : ($posicion === 'Defensa' ? 'shield-alt' : ($posicion === 'Mediocampista' ? 'users' : 'running')) }} me-2"></i>
                                                {{ $posicion }} ({{ $jugadoresPorPosicion[$posicion]->count() }})
                                            </h5>
                                            <span class="badge bg-primary">{{ $jugadoresPorPosicion[$posicion]->count() }} jugadores</span>
                                        </div>
                                        <div class="row">
                                            @foreach($jugadoresPorPosicion[$posicion] as $jugador)
                                                <x-jugador-card :jugador="$jugador" :equipo="$equipo" />
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No hay jugadores registrados</h5>
                            <p class="text-muted">Agrega jugadores a tu equipo para comenzar a gestionar la plantilla.</p>
                            <a href="{{ route('equipos.jugadores.create', $equipo) }}" class="btn btn-success">
                                <i class="fas fa-user-plus"></i> Agregar Primer Jugador
                            </a>  git config --global user.email "you@example.com"
                            git config --global user.name "Your Name"
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterByPosition(posicion) {
    const sections = document.querySelectorAll('.position-section');
    const buttons = document.querySelectorAll('[onclick^="filterByPosition"]');
    
    // Actualizar botones activos
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    sections.forEach(section => {
        if (posicion === 'all' || section.dataset.position === posicion) {
            section.style.display = 'block';
        } else {
            section.style.display = 'none';
        }
    });
}

function filterByStatus(status) {
    const cards = document.querySelectorAll('.jugador-card');
    const buttons = document.querySelectorAll('[onclick^="filterByStatus"]');
    
    // Actualizar botones activos
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    cards.forEach(card => {
        if (status === 'all' || card.dataset.status === status) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

<style>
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

.position-header {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 12px 20px;
    border-radius: 10px;
    margin: -20px -20px 20px -20px;
}

.position-title {
    font-weight: 600;
    font-size: 1.1rem;
}

.position-title i {
    color: #ffd700;
}

@media (max-width: 768px) {
    .position-section {
        padding: 15px;
    }
    
    .position-header {
        padding: 10px 15px;
        margin: -15px -15px 15px -15px;
    }
    
    .position-title {
        font-size: 1rem;
    }
}
</style>
@endsection
