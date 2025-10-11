@extends('layouts.app')

@section('title', 'Grupos - ' . $competicion->nombre)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-layer-group me-2"></i>Grupos - {{ $competicion->nombre }}
                    </h1>
                    <p class="text-muted mb-0">Gestionar grupos de la competición</p>
                </div>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearGrupoModal">
                        <i class="fas fa-plus me-2"></i>Crear Grupo
                    </button>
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

            <!-- Información de la competición -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Información de la Competición
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <strong>Tipo:</strong>
                                    <span class="badge bg-primary ms-2">{{ $competicion->tipo_formateado }}</span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Formato:</strong>
                                    <span class="badge bg-secondary ms-2">{{ $competicion->formato_formateado }}</span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Equipos Inscritos:</strong>
                                    <span class="ms-2">{{ $competicion->equipos->count() }} / {{ $competicion->max_equipos }}</span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Grupos Creados:</strong>
                                    <span class="ms-2">{{ $competicion->grupos->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grupos existentes -->
            @if($competicion->grupos->count() > 0)
                <div class="row">
                    @foreach($competicion->grupos as $grupo)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card shadow h-100">
                                <div class="card-header bg-primary text-white">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">
                                            <i class="fas fa-layer-group me-2"></i>Grupo {{ $grupo->nombre }}
                                        </h5>
                                        <span class="badge bg-light text-dark">
                                            {{ $grupo->equipos->count() }} equipos
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    @if($grupo->descripcion)
                                        <p class="text-muted small mb-3">{{ $grupo->descripcion }}</p>
                                    @endif

                                    <!-- Equipos del grupo -->
                                    @if($grupo->equipos->count() > 0)
                                        <div class="mb-3">
                                            <h6 class="text-muted">Equipos:</h6>
                                            <div class="list-group list-group-flush">
                                                @foreach($grupo->equipos as $equipo)
                                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 25px; height: 25px;">
                                                                <i class="fas fa-shield-alt text-white" style="font-size: 0.7rem;"></i>
                                                            </div>
                                                            <span>{{ $equipo->nombre }}</span>
                                                        </div>
                                                        <form action="{{ route('admin.competiciones.remover-equipo-grupo', [$competicion, $grupo, $equipo]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                                    onclick="return confirm('¿Remover este equipo del grupo?')">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-center py-3">
                                            <i class="fas fa-users text-muted" style="font-size: 2rem;"></i>
                                            <p class="text-muted mt-2 mb-0">No hay equipos asignados</p>
                                        </div>
                                    @endif

                                    <!-- Agregar equipo al grupo -->
                                    <div class="mt-3">
                                        <button type="button" class="btn btn-sm btn-outline-primary w-100" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#asignarEquipoModal{{ $grupo->id }}">
                                            <i class="fas fa-plus me-2"></i>Agregar Equipo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-body text-center py-5">
                                <i class="fas fa-layer-group text-muted" style="font-size: 4rem;"></i>
                                <h4 class="text-muted mt-3">No hay grupos creados</h4>
                                <p class="text-muted">Crea grupos para organizar los equipos de la competición</p>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearGrupoModal">
                                    <i class="fas fa-plus me-2"></i>Crear Primer Grupo
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal para crear grupo -->
<div class="modal fade" id="crearGrupoModal" tabindex="-1" aria-labelledby="crearGrupoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.competiciones.crear-grupo', $competicion) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="crearGrupoModalLabel">
                        <i class="fas fa-plus me-2"></i>Crear Nuevo Grupo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Grupo *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required 
                               placeholder="Ej: A, B, C, etc." maxlength="10">
                        <div class="form-text">Usa letras mayúsculas para identificar el grupo</div>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" 
                                  placeholder="Descripción opcional del grupo..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Crear Grupo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modales para asignar equipos a grupos -->
@foreach($competicion->grupos as $grupo)
<div class="modal fade" id="asignarEquipoModal{{ $grupo->id }}" tabindex="-1" aria-labelledby="asignarEquipoModalLabel{{ $grupo->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.competiciones.asignar-equipo-grupo', [$competicion, $grupo]) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="asignarEquipoModalLabel{{ $grupo->id }}">
                        <i class="fas fa-user-plus me-2"></i>Asignar Equipo al Grupo {{ $grupo->nombre }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @php
                        $equiposEnGrupos = $competicion->grupos->pluck('equipos')->flatten()->pluck('id');
                        $equiposDisponibles = $competicion->equipos->whereNotIn('id', $equiposEnGrupos);
                    @endphp
                    
                    @if($equiposDisponibles->count() > 0)
                        <div class="mb-3">
                            <label for="equipo_id" class="form-label">Seleccionar Equipo *</label>
                            <select class="form-select" id="equipo_id" name="equipo_id" required>
                                <option value="">Seleccionar equipo...</option>
                                @foreach($equiposDisponibles as $equipo)
                                    <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2">No hay equipos disponibles para asignar</p>
                            <small class="text-muted">Todos los equipos ya están asignados a grupos</small>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    @if($equiposDisponibles->count() > 0)
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Asignar Equipo
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script type="module">
document.addEventListener('DOMContentLoaded', function() {
    // Auto-uppercase para nombres de grupos
    const nombreInput = document.getElementById('nombre');
    if (nombreInput) {
        nombreInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }
});
</script>
@endsection
