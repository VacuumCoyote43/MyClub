@extends('layouts.app')

@section('title', 'Crear Partido - ' . $jornada->nombre_completo)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-plus me-2"></i>Crear Partido
                    </h1>
                    <p class="text-muted mb-0">{{ $jornada->nombre_completo }} - {{ $competicion->nombre }}</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.competiciones.jornadas.show', [$competicion, $jornada]) }}" class="btn btn-info">
                        <i class="fas fa-eye me-2"></i>Ver Jornada
                    </a>
                    <a href="{{ route('admin.competiciones.jornadas.index', $competicion) }}" class="btn btn-secondary">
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

            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('admin.jornadas.store-partido', [$competicion, $jornada]) }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre del Partido</label>
                                    <input type="text" 
                                           class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" 
                                           name="nombre" 
                                           value="{{ old('nombre') }}" 
                                           placeholder="Ej: Final, Semifinal, etc. (opcional)">
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="equipo_local_id" class="form-label">Equipo Local *</label>
                                            <select class="form-select @error('equipo_local_id') is-invalid @enderror" 
                                                    id="equipo_local_id" 
                                                    name="equipo_local_id" 
                                                    required>
                                                <option value="">Seleccionar equipo local...</option>
                                                @foreach($equipos as $equipo)
                                                    <option value="{{ $equipo->id }}" {{ old('equipo_local_id') == $equipo->id ? 'selected' : '' }}>
                                                        {{ $equipo->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('equipo_local_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="equipo_visitante_id" class="form-label">Equipo Visitante *</label>
                                            <select class="form-select @error('equipo_visitante_id') is-invalid @enderror" 
                                                    id="equipo_visitante_id" 
                                                    name="equipo_visitante_id" 
                                                    required>
                                                <option value="">Seleccionar equipo visitante...</option>
                                                @foreach($equipos as $equipo)
                                                    <option value="{{ $equipo->id }}" {{ old('equipo_visitante_id') == $equipo->id ? 'selected' : '' }}>
                                                        {{ $equipo->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('equipo_visitante_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fecha_hora" class="form-label">Fecha y Hora *</label>
                                            <input type="datetime-local" 
                                                   class="form-control @error('fecha_hora') is-invalid @enderror" 
                                                   id="fecha_hora" 
                                                   name="fecha_hora" 
                                                   value="{{ old('fecha_hora', $jornada->fecha_inicio->format('Y-m-d') . 'T15:00') }}" 
                                                   required>
                                            @error('fecha_hora')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="ubicacion" class="form-label">Ubicación</label>
                                            <input type="text" 
                                                   class="form-control @error('ubicacion') is-invalid @enderror" 
                                                   id="ubicacion" 
                                                   name="ubicacion" 
                                                   value="{{ old('ubicacion', $competicion->ubicacion) }}" 
                                                   placeholder="Campo, estadio, etc.">
                                            @error('ubicacion')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="descripcion" class="form-label">Descripción</label>
                                    <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                              id="descripcion" 
                                              name="descripcion" 
                                              rows="3" 
                                              placeholder="Información adicional del partido...">{{ old('descripcion') }}</textarea>
                                    @error('descripcion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-info-circle me-2"></i>Información de la Jornada
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <strong>Jornada:</strong>
                                            <p class="text-muted small mb-0">{{ $jornada->nombre_completo }}</p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Período:</strong>
                                            <p class="text-muted small mb-0">
                                                {{ $jornada->fecha_inicio->format('d/m/Y') }} - {{ $jornada->fecha_fin->format('d/m/Y') }}
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Estado:</strong>
                                            <p class="text-muted small mb-0">
                                                <span class="badge bg-{{ $jornada->color_estado }}">{{ $jornada->estado_formateado }}</span>
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Partidos Actuales:</strong>
                                            <p class="text-muted small mb-0">{{ $jornada->partidos->count() }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="card bg-light mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-users me-2"></i>Equipos Disponibles
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <strong>Total:</strong> {{ $equipos->count() }} equipos
                                        </div>
                                        
                                        <div class="mb-2">
                                            <strong>Equipos:</strong>
                                        </div>
                                        
                                        <div class="small text-muted">
                                            @foreach($equipos as $equipo)
                                                <div class="mb-1">
                                                    <i class="fas fa-shield-alt me-1"></i>{{ $equipo->nombre }}
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.competiciones.jornadas.show', [$competicion, $jornada]) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Crear Partido
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const equipoLocal = document.getElementById('equipo_local_id');
    const equipoVisitante = document.getElementById('equipo_visitante_id');
    
    // Validar que no sean el mismo equipo
    function validateTeams() {
        if (equipoLocal.value && equipoVisitante.value && equipoLocal.value === equipoVisitante.value) {
            equipoVisitante.setCustomValidity('El equipo visitante debe ser diferente al equipo local');
        } else {
            equipoVisitante.setCustomValidity('');
        }
    }
    
    equipoLocal.addEventListener('change', validateTeams);
    equipoVisitante.addEventListener('change', validateTeams);
    
    // Establecer fecha mínima
    const fechaHora = document.getElementById('fecha_hora');
    const fechaMinima = new Date();
    fechaMinima.setMinutes(fechaMinima.getMinutes() - fechaMinima.getTimezoneOffset());
    fechaHora.min = fechaMinima.toISOString().slice(0, 16);
});
</script>
@endsection
