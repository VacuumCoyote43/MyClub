@extends('layouts.app')

@section('title', 'Editar Jornada - ' . $jornada->nombre)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-edit me-2"></i>Editar Jornada
                    </h1>
                    <p class="text-muted mb-0">{{ $competicion->nombre }} - {{ $jornada->nombre }}</p>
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
                    <form action="{{ route('admin.competiciones.jornadas.update', [$competicion, $jornada]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="numero" class="form-label">Número de Jornada *</label>
                                    <input type="number" 
                                           class="form-control @error('numero') is-invalid @enderror" 
                                           id="numero" 
                                           name="numero" 
                                           value="{{ old('numero', $jornada->numero) }}" 
                                           min="1"
                                           required>
                                    @error('numero')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre de la Jornada</label>
                                    <input type="text" 
                                           class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" 
                                           name="nombre" 
                                           value="{{ old('nombre', $jornada->nombre) }}" 
                                           placeholder="Ej: Jornada 1, Semifinales, etc.">
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fecha_inicio" class="form-label">Fecha de Inicio *</label>
                                            <input type="date" 
                                                   class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                                   id="fecha_inicio" 
                                                   name="fecha_inicio" 
                                                   value="{{ old('fecha_inicio', $jornada->fecha_inicio->format('Y-m-d')) }}" 
                                                   required>
                                            @error('fecha_inicio')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fecha_fin" class="form-label">Fecha de Fin *</label>
                                            <input type="date" 
                                                   class="form-control @error('fecha_fin') is-invalid @enderror" 
                                                   id="fecha_fin" 
                                                   name="fecha_fin" 
                                                   value="{{ old('fecha_fin', $jornada->fecha_fin->format('Y-m-d')) }}" 
                                                   required>
                                            @error('fecha_fin')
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
                                              placeholder="Información adicional sobre la jornada...">{{ old('descripcion', $jornada->descripcion) }}</textarea>
                                    @error('descripcion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-info-circle me-2"></i>Información de la Competición
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <strong>Competición:</strong>
                                            <p class="text-muted small mb-0">{{ $competicion->nombre }}</p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Formato:</strong>
                                            <p class="text-muted small mb-0">{{ ucfirst(str_replace('_', ' ', $competicion->formato)) }}</p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Estado:</strong>
                                            <p class="text-muted small mb-0">
                                                <span class="badge bg-{{ $competicion->activa ? 'success' : 'secondary' }}">
                                                    {{ $competicion->activa ? 'Activa' : 'Inactiva' }}
                                                </span>
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Total Jornadas:</strong>
                                            <p class="text-muted small mb-0">{{ $competicion->jornadas->count() }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="card bg-light mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-futbol me-2"></i>Partidos de esta Jornada
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <strong>Total:</strong> {{ $jornada->partidos->count() }} partidos
                                        </div>
                                        
                                        @if($jornada->partidos->count() > 0)
                                            <div class="mb-2">
                                                <strong>Partidos:</strong>
                                            </div>
                                            
                                            <div class="small text-muted">
                                                @foreach($jornada->partidos as $partido)
                                                    <div class="mb-1">
                                                        <i class="fas fa-futbol me-1"></i>
                                                        {{ $partido->equipoLocal->nombre }} vs {{ $partido->equipoVisitante->nombre }}
                                                        @if($partido->fecha_hora)
                                                            <br><small class="text-muted">{{ $partido->fecha_hora->format('d/m/Y H:i') }}</small>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-muted small mb-0">No hay partidos programados</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.competiciones.jornadas.show', [$competicion, $jornada]) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Actualizar Jornada
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module">
document.addEventListener('DOMContentLoaded', function() {
    // Validar que fecha_fin sea posterior a fecha_inicio
    const fechaInicio = document.getElementById('fecha_inicio');
    const fechaFin = document.getElementById('fecha_fin');
    
    function validateDates() {
        if (fechaInicio.value && fechaFin.value) {
            if (new Date(fechaFin.value) < new Date(fechaInicio.value)) {
                fechaFin.setCustomValidity('La fecha de fin debe ser posterior a la fecha de inicio');
            } else {
                fechaFin.setCustomValidity('');
            }
        }
    }
    
    fechaInicio.addEventListener('change', validateDates);
    fechaFin.addEventListener('change', validateDates);
    
    // Validar que el número de jornada no exista (excepto el actual)
    const numeroInput = document.getElementById('numero');
    const numeroOriginal = {{ $jornada->numero }};
    
    numeroInput.addEventListener('blur', function() {
        if (this.value && this.value != numeroOriginal) {
            // Aquí podrías hacer una validación AJAX para verificar si el número ya existe
            // Por ahora, la validación se hace en el servidor
        }
    });
});
</script>
@endsection
