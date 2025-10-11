@extends('layouts.app')

@section('title', 'Plantillas de ' . $equipo->nombre . ' - MyClub')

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
        <i class="fas fa-clipboard-list me-1"></i>Plantillas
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
                        <h4>Plantillas de {{ $equipo->nombre }}</h4>
                        <small class="text-muted">Total: {{ $plantillas->count() }} plantillas</small>
                    </div>
                    <div>
                        <a href="{{ route('equipos.show', $equipo) }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Volver al Equipo
                        </a>
                        <a href="{{ route('equipos.plantillas.import.index', $equipo) }}" class="btn btn-info me-2">
                            <i class="fas fa-download"></i> Importar Plantilla
                        </a>
                        <a href="{{ route('equipos.plantillas.create', $equipo) }}" class="btn btn-warning">
                            <i class="fas fa-clipboard-list"></i> Nueva Plantilla
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <script type="module">
                            document.addEventListener('DOMContentLoaded', function() {
                                showSuccess('¡Éxito!', '{{ session('success') }}');
                            });
                        </script>
                    @endif

                    @if($plantillas->count() > 0)
                        <!-- Filtros -->
                        <div class="row mb-4">
                            <div class="col-12 mb-3">
                                <div class="btn-group w-100 d-mobile-none" role="group">
                                    <button type="button" class="btn btn-outline-primary active" onclick="filterByFormat('all')">
                                        Todos los Formatos
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" onclick="filterByFormat('11')">
                                        Fútbol 11 ({{ $plantillas->where('formato', '11')->count() }})
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" onclick="filterByFormat('7')">
                                        Fútbol 7 ({{ $plantillas->where('formato', '7')->count() }})
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" onclick="filterByFormat('8')">
                                        Fútbol 8 ({{ $plantillas->where('formato', '8')->count() }})
                                    </button>
                                </div>
                                
                                <!-- Filtros para móviles -->
                                <div class="d-mobile-block d-lg-none">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <select class="form-select form-select-sm" onchange="filterByFormat(this.value)">
                                                <option value="all">Todos los Formatos</option>
                                                <option value="11">Fútbol 11 ({{ $plantillas->where('formato', '11')->count() }})</option>
                                                <option value="7">Fútbol 7 ({{ $plantillas->where('formato', '7')->count() }})</option>
                                                <option value="8">Fútbol 8 ({{ $plantillas->where('formato', '8')->count() }})</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <select class="form-select form-select-sm" onchange="filterByStatus(this.value)">
                                                <option value="all">Todas</option>
                                                <option value="active">Activas ({{ $plantillas->where('activa', true)->count() }})</option>
                                                <option value="inactive">Inactivas ({{ $plantillas->where('activa', false)->count() }})</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Lista de Plantillas -->
                        <div class="row" id="plantillas-container">
                            @foreach($plantillas as $plantilla)
                                <div class="col-md-6 col-lg-4 mb-4 plantilla-card" 
                                     data-formato="{{ $plantilla->formato }}" 
                                     data-status="{{ $plantilla->activa ? 'active' : 'inactive' }}">
                                    <div class="card h-100 {{ $plantilla->activa ? 'border-success' : '' }}">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h6 class="card-title mb-0">{{ $plantilla->nombre }}</h6>
                                            @if($plantilla->activa)
                                                <span class="badge bg-success">Activa</span>
                                            @endif
                                        </div>
                                        
                                        <div class="card-body d-flex flex-column">
                                            @if($plantilla->descripcion)
                                                <p class="card-text text-muted small mb-3">{{ $plantilla->descripcion }}</p>
                                            @endif
                                            
                                            <div class="mb-3">
                                                <div class="row text-center">
                                                    <div class="col-6">
                                                        <small class="text-muted">Formato</small>
                                                        <div class="fw-bold">Fútbol {{ $plantilla->formato }}</div>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted">Jugadores</small>
                                                        <div class="fw-bold">{{ count($plantilla->alineacion) }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            @if($plantilla->fecha_partido || $plantilla->rival || $plantilla->competencia)
                                                <div class="small text-muted mb-3">
                                                    @if($plantilla->fecha_partido)
                                                        <div><i class="fas fa-calendar"></i> {{ $plantilla->fecha_partido->format('d/m/Y') }}</div>
                                                    @endif
                                                    @if($plantilla->rival)
                                                        <div><i class="fas fa-users"></i> vs {{ $plantilla->rival }}</div>
                                                    @endif
                                                    @if($plantilla->competencia)
                                                        <div><i class="fas fa-trophy"></i> {{ $plantilla->competencia }}</div>
                                                    @endif
                                                </div>
                                            @endif
                                            
                                            <div class="mt-auto">
                                                <div class="btn-group w-100" role="group">
                                                    <a href="{{ route('equipos.plantillas.show', [$equipo, $plantilla]) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i> Ver
                                                    </a>
                                                    <a href="{{ route('equipos.plantillas.edit', [$equipo, $plantilla]) }}" class="btn btn-outline-secondary btn-sm">
                                                        <i class="fas fa-edit"></i> Editar
                                                    </a>
                                                    @if(!$plantilla->activa)
                                                        <form action="{{ route('equipos.plantillas.activate', [$equipo, $plantilla]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-success btn-sm" 
                                                                    title="Activar plantilla">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <form action="{{ route('equipos.plantillas.destroy', [$equipo, $plantilla]) }}" method="POST" class="d-inline" 
                                                          onsubmit="return confirmDelete('¿Estás seguro de que quieres eliminar esta plantilla?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No hay plantillas creadas</h5>
                            <p class="text-muted">Crea plantillas para organizar las alineaciones de tu equipo.</p>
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

<script type="module">
function filterByFormat(formato) {
    const cards = document.querySelectorAll('.plantilla-card');
    const buttons = document.querySelectorAll('[onclick^="filterByFormat"]');
    
    // Actualizar botones activos
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    cards.forEach(card => {
        if (formato === 'all' || card.dataset.formato === formato) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

function filterByStatus(status) {
    const cards = document.querySelectorAll('.plantilla-card');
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
@endsection
