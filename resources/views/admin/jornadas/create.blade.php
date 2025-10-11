@extends('layouts.app')

@section('title', 'Crear Jornada - ' . $competicion->nombre)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-plus me-2"></i>Crear Jornada
                    </h1>
                    <p class="text-muted mb-0">{{ $competicion->nombre }}</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.competiciones.jornadas.index', $competicion) }}" class="btn btn-info">
                        <i class="fas fa-calendar-alt me-2"></i>Ver Jornadas
                    </a>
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

            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('admin.competiciones.jornadas.store', $competicion) }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="numero" class="form-label">Número de Jornada *</label>
                                    <input type="number" 
                                           class="form-control @error('numero') is-invalid @enderror" 
                                           id="numero" 
                                           name="numero" 
                                           value="{{ old('numero') }}" 
                                           min="1"
                                           required>
                                    @error('numero')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Número secuencial de la jornada en la competición</small>
                                </div>

                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre de la Jornada</label>
                                    <input type="text" 
                                           class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" 
                                           name="nombre" 
                                           value="{{ old('nombre') }}" 
                                           placeholder="Ej: Jornada 1, Semifinales, etc.">
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Nombre descriptivo de la jornada (opcional)</small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fecha_inicio" class="form-label">Fecha de Inicio *</label>
                                            <input type="date" 
                                                   class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                                   id="fecha_inicio" 
                                                   name="fecha_inicio" 
                                                   value="{{ old('fecha_inicio') }}" 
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
                                                   value="{{ old('fecha_fin') }}" 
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
                                              placeholder="Información adicional sobre la jornada...">{{ old('descripcion') }}</textarea>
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
                                            <strong>Equipos Participantes:</strong>
                                            <p class="text-muted small mb-0">{{ $competicion->equipos->count() }} equipos</p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Jornadas Existentes:</strong>
                                            <p class="text-muted small mb-0">{{ $competicion->jornadas->count() }} jornadas</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="card bg-light mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-users me-2"></i>Equipos Participantes
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <strong>Total:</strong> {{ $competicion->equipos->count() }} equipos
                                        </div>
                                        
                                        @if($competicion->equipos->count() > 0)
                                            <div class="mb-2">
                                                <strong>Equipos:</strong>
                                            </div>
                                            
                                            <div class="small text-muted">
                                                @foreach($competicion->equipos as $equipo)
                                                    <div class="mb-1">
                                                        <i class="fas fa-shield-alt me-1"></i>{{ $equipo->nombre }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-muted small mb-0">No hay equipos inscritos</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.competiciones.jornadas.index', $competicion) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Crear Jornada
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
    
    // Establecer fecha mínima como hoy
    const today = new Date().toISOString().split('T')[0];
    fechaInicio.min = today;
    fechaFin.min = today;
    
    // Auto-completar fecha_fin cuando se selecciona fecha_inicio
    fechaInicio.addEventListener('change', function() {
        if (this.value && !fechaFin.value) {
            fechaFin.value = this.value;
        }
    });
});
</script>
@endsection
