@extends('layouts.app')

@section('title', 'Nueva Competición - Administración')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-plus me-2"></i>Nueva Competición
                    </h1>
                    <p class="text-muted mb-0">Crear una nueva competición</p>
                </div>
                <a href="{{ route('admin.competiciones.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Volver
                </a>
            </div>

            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('admin.competiciones.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre de la Competición *</label>
                                    <input type="text" 
                                           class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" 
                                           name="nombre" 
                                           value="{{ old('nombre') }}" 
                                           required>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="descripcion" class="form-label">Descripción</label>
                                    <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                              id="descripcion" 
                                              name="descripcion" 
                                              rows="3">{{ old('descripcion') }}</textarea>
                                    @error('descripcion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tipo" class="form-label">Tipo de Competición *</label>
                                            <select class="form-select @error('tipo') is-invalid @enderror" 
                                                    id="tipo" 
                                                    name="tipo" 
                                                    required>
                                                <option value="">Seleccionar tipo</option>
                                                <option value="liga" {{ old('tipo') == 'liga' ? 'selected' : '' }}>Liga</option>
                                                <option value="copa" {{ old('tipo') == 'copa' ? 'selected' : '' }}>Copa</option>
                                                <option value="torneo" {{ old('tipo') == 'torneo' ? 'selected' : '' }}>Torneo</option>
                                                <option value="amistoso" {{ old('tipo') == 'amistoso' ? 'selected' : '' }}>Amistoso</option>
                                            </select>
                                            @error('tipo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="formato" class="form-label">Formato *</label>
                                            <select class="form-select @error('formato') is-invalid @enderror" 
                                                    id="formato" 
                                                    name="formato" 
                                                    required>
                                                <option value="">Seleccionar formato</option>
                                                <option value="todos_contra_todos" {{ old('formato') == 'todos_contra_todos' ? 'selected' : '' }}>Todos contra todos</option>
                                                <option value="eliminacion_directa" {{ old('formato') == 'eliminacion_directa' ? 'selected' : '' }}>Eliminación directa</option>
                                                <option value="grupos" {{ old('formato') == 'grupos' ? 'selected' : '' }}>Grupos</option>
                                                <option value="mixto" {{ old('formato') == 'mixto' ? 'selected' : '' }}>Mixto</option>
                                            </select>
                                            @error('formato')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="min_equipos" class="form-label">Mínimo de Equipos *</label>
                                            <input type="number" 
                                                   class="form-control @error('min_equipos') is-invalid @enderror" 
                                                   id="min_equipos" 
                                                   name="min_equipos" 
                                                   value="{{ old('min_equipos', 2) }}" 
                                                   min="2" 
                                                   max="100" 
                                                   required>
                                            @error('min_equipos')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="max_equipos" class="form-label">Máximo de Equipos *</label>
                                            <input type="number" 
                                                   class="form-control @error('max_equipos') is-invalid @enderror" 
                                                   id="max_equipos" 
                                                   name="max_equipos" 
                                                   value="{{ old('max_equipos', 20) }}" 
                                                   min="2" 
                                                   max="100" 
                                                   required>
                                            @error('max_equipos')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fecha_inicio" class="form-label">Fecha de Inicio</label>
                                            <input type="date" 
                                                   class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                                   id="fecha_inicio" 
                                                   name="fecha_inicio" 
                                                   value="{{ old('fecha_inicio') }}">
                                            @error('fecha_inicio')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fecha_fin" class="form-label">Fecha de Fin</label>
                                            <input type="date" 
                                                   class="form-control @error('fecha_fin') is-invalid @enderror" 
                                                   id="fecha_fin" 
                                                   name="fecha_fin" 
                                                   value="{{ old('fecha_fin') }}">
                                            @error('fecha_fin')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="ubicacion" class="form-label">Ubicación</label>
                                    <input type="text" 
                                           class="form-control @error('ubicacion') is-invalid @enderror" 
                                           id="ubicacion" 
                                           name="ubicacion" 
                                           value="{{ old('ubicacion') }}">
                                    @error('ubicacion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="reglas" class="form-label">Reglas Especiales</label>
                                    <textarea class="form-control @error('reglas') is-invalid @enderror" 
                                              id="reglas" 
                                              name="reglas" 
                                              rows="4" 
                                              placeholder="Reglas específicas de la competición...">{{ old('reglas') }}</textarea>
                                    @error('reglas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-info-circle me-2"></i>Información
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <strong>Tipo de Competición:</strong>
                                            <p class="text-muted small mb-0">
                                                Define el carácter de la competición (liga, copa, torneo, amistoso).
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Formato:</strong>
                                            <p class="text-muted small mb-0">
                                                Determina cómo se enfrentarán los equipos.
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Equipos:</strong>
                                            <p class="text-muted small mb-0">
                                                Define el rango de equipos que pueden participar.
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Fechas:</strong>
                                            <p class="text-muted small mb-0">
                                                Establece el período de duración de la competición.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.competiciones.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Crear Competición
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
    const fechaInicio = document.getElementById('fecha_inicio');
    const fechaFin = document.getElementById('fecha_fin');
    
    if (fechaInicio && fechaFin) {
        fechaInicio.addEventListener('change', function() {
            if (this.value) {
                fechaFin.min = this.value;
            }
        });
    }
});
</script>
@endsection
