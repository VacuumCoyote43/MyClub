@extends('layouts.app')

@section('title', 'Gestionar Jornadas - ' . $competicion->nombre)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-calendar-alt me-2"></i>Gestionar Jornadas - {{ $competicion->nombre }}
                    </h1>
                    <p class="text-muted mb-0">Crear y gestionar jornadas manualmente</p>
                </div>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearJornadaModal">
                        <i class="fas fa-plus me-2"></i>Crear Jornada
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
                                    <strong>Jornadas Creadas:</strong>
                                    <span class="ms-2">{{ $competicion->jornadas->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jornadas existentes -->
            @if($competicion->jornadas->count() > 0)
                <div class="row">
                    @foreach($competicion->jornadas as $jornada)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card shadow h-100">
                                <div class="card-header bg-primary text-white">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">
                                            <i class="fas fa-calendar me-2"></i>{{ $jornada->nombre }}
                                        </h5>
                                        <span class="badge bg-light text-dark">
                                            {{ $jornada->partidos->count() }} partidos
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $jornada->fecha_inicio->format('d/m/Y') }} - {{ $jornada->fecha_fin->format('d/m/Y') }}
                                        </small>
                                    </div>

                                    <!-- Partidos de la jornada -->
                                    @if($jornada->partidos->count() > 0)
                                        <div class="mb-3">
                                            <h6 class="text-muted">Partidos:</h6>
                                            <div class="list-group list-group-flush">
                                                @foreach($jornada->partidos as $partido)
                                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                        <div>
                                                            <strong>{{ $partido->equipoLocal->nombre }}</strong> vs 
                                                            <strong>{{ $partido->equipoVisitante->nombre }}</strong>
                                                            @if($partido->estado === 'jugado')
                                                                <br><small class="text-success">
                                                                    {{ $partido->goles_local }} - {{ $partido->goles_visitante }}
                                                                </small>
                                                            @else
                                                                <br><small class="text-muted">
                                                                    {{ $partido->fecha_hora->format('d/m/Y H:i') }}
                                                                    @if($partido->ubicacion)
                                                                        - {{ $partido->ubicacion }}
                                                                    @endif
                                                                </small>
                                                            @endif
                                                        </div>
                                                        <div class="btn-group btn-group-sm">
                                                            <button type="button" class="btn btn-outline-primary btn-sm" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#editarPartidoModal{{ $partido->id }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="{{ route('admin.competiciones.eliminar-partido', [$competicion, $partido]) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                                        onclick="return confirm('¿Eliminar este partido?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-center py-3">
                                            <i class="fas fa-futbol text-muted" style="font-size: 2rem;"></i>
                                            <p class="text-muted mt-2 mb-0">No hay partidos programados</p>
                                        </div>
                                    @endif

                                    <!-- Agregar partido a la jornada -->
                                    <div class="mt-3">
                                        <button type="button" class="btn btn-sm btn-outline-success w-100" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#crearPartidoModal{{ $jornada->id }}">
                                            <i class="fas fa-plus me-2"></i>Agregar Partido
                                        </button>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between">
                                        <small class="text-muted">Jornada #{{ $jornada->numero }}</small>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-warning btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editarJornadaModal{{ $jornada->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.competiciones.eliminar-jornada', [$competicion, $jornada]) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                        onclick="return confirm('¿Eliminar esta jornada y todos sus partidos?')">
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
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-body text-center py-5">
                                <i class="fas fa-calendar text-muted" style="font-size: 4rem;"></i>
                                <h4 class="text-muted mt-3">No hay jornadas creadas</h4>
                                <p class="text-muted">Crea jornadas para organizar los partidos de la competición</p>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearJornadaModal">
                                    <i class="fas fa-plus me-2"></i>Crear Primera Jornada
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal para crear jornada -->
<div class="modal fade" id="crearJornadaModal" tabindex="-1" aria-labelledby="crearJornadaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <form action="{{ route('admin.competiciones.crear-jornada-manual', $competicion) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="crearJornadaModalLabel">
                        <i class="fas fa-plus me-2"></i>Crear Nueva Jornada
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre de la Jornada *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required 
                               placeholder="Ej: Jornada 1, Semifinales, etc.">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_inicio" class="form-label">Fecha de Inicio *</label>
                                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_fin" class="form-label">Fecha de Fin *</label>
                                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Crear Jornada
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modales para crear partidos en cada jornada -->
@foreach($competicion->jornadas as $jornada)
<div class="modal fade" id="crearPartidoModal{{ $jornada->id }}" tabindex="-1" aria-labelledby="crearPartidoModalLabel{{ $jornada->id }}" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form action="{{ route('admin.competiciones.crear-partido-manual', [$competicion, $jornada]) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="crearPartidoModalLabel{{ $jornada->id }}">
                        <i class="fas fa-plus me-2"></i>Crear Partido - {{ $jornada->nombre }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="equipo_local_id" class="form-label">Equipo Local *</label>
                                <select class="form-select" id="equipo_local_id" name="equipo_local_id" required>
                                    <option value="">Seleccionar equipo local...</option>
                                    @foreach($competicion->equipos as $equipo)
                                        <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="equipo_visitante_id" class="form-label">Equipo Visitante *</label>
                                <select class="form-select" id="equipo_visitante_id" name="equipo_visitante_id" required>
                                    <option value="">Seleccionar equipo visitante...</option>
                                    @foreach($competicion->equipos as $equipo)
                                        <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_hora" class="form-label">Fecha y Hora *</label>
                                <input type="datetime-local" class="form-control" id="fecha_hora" name="fecha_hora" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Ubicación del Partido</label>
                                <x-maps-location-picker 
                                    height="500px"
                                    :showSearch="true"
                                    :showCurrentLocation="true" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Crear Partido
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script type="module">
document.addEventListener('DOMContentLoaded', function() {
    // Validar que los equipos sean diferentes
    const equipoLocalSelects = document.querySelectorAll('select[name="equipo_local_id"]');
    const equipoVisitanteSelects = document.querySelectorAll('select[name="equipo_visitante_id"]');
    
    equipoLocalSelects.forEach((select, index) => {
        const visitanteSelect = equipoVisitanteSelects[index];
        
        select.addEventListener('change', function() {
            if (this.value === visitanteSelect.value && this.value !== '') {
                alert('El equipo local y visitante no pueden ser el mismo.');
                this.value = '';
            }
        });
        
        visitanteSelect.addEventListener('change', function() {
            if (this.value === select.value && this.value !== '') {
                alert('El equipo local y visitante no pueden ser el mismo.');
                this.value = '';
            }
        });
    });
    
    // Establecer fecha mínima para partidos
    const fechaHoraInputs = document.querySelectorAll('input[name="fecha_hora"]');
    const today = new Date().toISOString().slice(0, 16);
    
    fechaHoraInputs.forEach(input => {
        input.min = today;
    });
});
</script>

@push('scripts')
@vite(['resources/js/openstreetmap-picker.js'])
@endpush
@endsection
