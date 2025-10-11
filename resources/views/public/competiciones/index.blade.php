@extends('layouts.public')

@section('title', 'Competiciones - MyClub')

@section('description', 'Descubre todas las competiciones de fútbol activas en MyClub. Liga, copa, torneos y más.')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-trophy me-1"></i>Competiciones
    </li>
@endsection

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-5 text-center text-white">
                    <h1 class="display-5 mb-3 fw-bold">
                        <i class="fas fa-trophy me-3 text-warning"></i>Competiciones Activas
                    </h1>
                    <p class="lead mb-0 opacity-90">Descubre las competiciones más emocionantes del momento</p>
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
                                <i class="fas fa-filter me-2 text-primary"></i>Filtrar Competiciones
                            </h5>
                        </div>
                        <div class="col-md-6">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <select class="form-select" id="filterTipo">
                                        <option value="">Todos los tipos</option>
                                        <option value="liga">Liga</option>
                                        <option value="copa">Copa</option>
                                        <option value="torneo">Torneo</option>
                                        <option value="amistoso">Amistoso</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" id="filterFormato">
                                        <option value="">Todos los formatos</option>
                                        <option value="todos_contra_todos">Todos contra todos</option>
                                        <option value="eliminacion_directa">Eliminación directa</option>
                                        <option value="grupos">Grupos</option>
                                        <option value="mixto">Mixto</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" id="searchInput" placeholder="Buscar competición...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-trophy fa-2x mb-2"></i>
                    <h4 class="mb-0">{{ $competiciones->total() }}</h4>
                    <small>Competiciones Activas</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h4 class="mb-0">{{ $competiciones->sum(function($c) { return $c->equipos->count(); }) }}</h4>
                    <small>Equipos Participando</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-alt fa-2x mb-2"></i>
                    <h4 class="mb-0">{{ $competiciones->where('fecha_inicio', '<=', now())->where('fecha_fin', '>=', now())->count() }}</h4>
                    <small>En Curso</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-2x mb-2"></i>
                    <h4 class="mb-0">{{ $competiciones->where('fecha_inicio', '>', now())->count() }}</h4>
                    <small>Próximas</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Competiciones -->
    <div class="row" id="competicionesContainer">
        @forelse($competiciones as $competicion)
            <div class="col-lg-4 col-md-6 mb-4 competicion-card" 
                 data-tipo="{{ $competicion->tipo }}" 
                 data-formato="{{ $competicion->formato }}"
                 data-nombre="{{ strtolower($competicion->nombre) }}">
                <div class="card h-100 shadow-sm hover-shadow">
                    <div class="card-header bg-gradient-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-trophy me-2"></i>{{ $competicion->nombre }}
                            </h5>
                            <span class="badge bg-light text-dark">
                                {{ ucfirst($competicion->tipo) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <p class="text-muted mb-3">{{ $competicion->descripcion }}</p>
                        
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <div class="border-end">
                                    <h6 class="text-primary mb-0">{{ $competicion->equipos->count() }}</h6>
                                    <small class="text-muted">Equipos</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border-end">
                                    <h6 class="text-success mb-0">{{ $competicion->jornadas->count() }}</h6>
                                    <small class="text-muted">Jornadas</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <h6 class="text-warning mb-0">{{ $competicion->partidos->count() }}</h6>
                                <small class="text-muted">Partidos</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                @if($competicion->fecha_inicio)
                                    {{ $competicion->fecha_inicio->format('d/m/Y') }}
                                    @if($competicion->fecha_fin)
                                        - {{ $competicion->fecha_fin->format('d/m/Y') }}
                                    @endif
                                @else
                                    Sin fecha definida
                                @endif
                            </small>
                        </div>
                        
                        @if($competicion->ubicacion)
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $competicion->ubicacion }}
                                </small>
                            </div>
                        @endif
                        
                        <div class="mb-3">
                            <span class="badge bg-secondary">
                                {{ ucfirst(str_replace('_', ' ', $competicion->formato)) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-transparent">
                        <div class="d-grid gap-2">
                            <a href="{{ route('public.competiciones.show', $competicion) }}" 
                               class="btn btn-primary">
                                <i class="fas fa-eye me-2"></i>Ver Detalles
                            </a>
                            
                            <div class="btn-group" role="group">
                                <a href="{{ route('public.competiciones.tabla-posiciones', $competicion) }}" 
                                   class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-table me-1"></i>Tabla
                                </a>
                                <a href="{{ route('public.competiciones.calendario', $competicion) }}" 
                                   class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-calendar me-1"></i>Calendario
                                </a>
                                <a href="{{ route('public.competiciones.estadisticas', $competicion) }}" 
                                   class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-chart-bar me-1"></i>Stats
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card text-center py-5">
                    <div class="card-body">
                        <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No hay competiciones disponibles</h4>
                        <p class="text-muted">Actualmente no hay competiciones activas para mostrar.</p>
                        @auth
                            <a href="{{ route('admin.competiciones.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Crear Competición
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                <i class="fas fa-user-plus me-2"></i>Registrarse para Crear
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    @if($competiciones->hasPages())
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $competiciones->links() }}
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterTipo = document.getElementById('filterTipo');
    const filterFormato = document.getElementById('filterFormato');
    const searchInput = document.getElementById('searchInput');
    const competicionesContainer = document.getElementById('competicionesContainer');
    
    function filterCompeticiones() {
        const tipo = filterTipo.value.toLowerCase();
        const formato = filterFormato.value.toLowerCase();
        const searchTerm = searchInput.value.toLowerCase();
        
        const cards = competicionesContainer.querySelectorAll('.competicion-card');
        
        cards.forEach(card => {
            const cardTipo = card.dataset.tipo;
            const cardFormato = card.dataset.formato;
            const cardNombre = card.dataset.nombre;
            
            const tipoMatch = !tipo || cardTipo === tipo;
            const formatoMatch = !formato || cardFormato === formato;
            const searchMatch = !searchTerm || cardNombre.includes(searchTerm);
            
            if (tipoMatch && formatoMatch && searchMatch) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    filterTipo.addEventListener('change', filterCompeticiones);
    filterFormato.addEventListener('change', filterCompeticiones);
    searchInput.addEventListener('input', filterCompeticiones);
});
</script>
@endpush
@endsection
