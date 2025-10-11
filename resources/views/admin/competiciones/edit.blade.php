@extends('layouts.app')

@section('title', 'Editar ' . $competicion->nombre . ' - Administración')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-edit me-2"></i>Editar Competición
                    </h1>
                    <p class="text-muted mb-0">{{ $competicion->nombre }}</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.competiciones.show', $competicion) }}" class="btn btn-info">
                        <i class="fas fa-eye me-2"></i>Ver Detalles
                    </a>
                    <a href="{{ route('admin.competiciones.index') }}" class="btn btn-secondary">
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
                    <form action="{{ route('admin.competiciones.update', $competicion) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre de la Competición *</label>
                                    <input type="text" 
                                           class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" 
                                           name="nombre" 
                                           value="{{ old('nombre', $competicion->nombre) }}" 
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
                                              rows="3">{{ old('descripcion', $competicion->descripcion) }}</textarea>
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
                                                <option value="liga" {{ old('tipo', $competicion->tipo) == 'liga' ? 'selected' : '' }}>Liga</option>
                                                <option value="copa" {{ old('tipo', $competicion->tipo) == 'copa' ? 'selected' : '' }}>Copa</option>
                                                <option value="torneo" {{ old('tipo', $competicion->tipo) == 'torneo' ? 'selected' : '' }}>Torneo</option>
                                                <option value="amistoso" {{ old('tipo', $competicion->tipo) == 'amistoso' ? 'selected' : '' }}>Amistoso</option>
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
                                                <option value="todos_contra_todos" {{ old('formato', $competicion->formato) == 'todos_contra_todos' ? 'selected' : '' }}>Todos contra todos</option>
                                                <option value="eliminacion_directa" {{ old('formato', $competicion->formato) == 'eliminacion_directa' ? 'selected' : '' }}>Eliminación directa</option>
                                                <option value="grupos" {{ old('formato', $competicion->formato) == 'grupos' ? 'selected' : '' }}>Grupos</option>
                                                <option value="mixto" {{ old('formato', $competicion->formato) == 'mixto' ? 'selected' : '' }}>Mixto</option>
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
                                                   value="{{ old('min_equipos', $competicion->min_equipos) }}" 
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
                                                   value="{{ old('max_equipos', $competicion->max_equipos) }}" 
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
                                                   value="{{ old('fecha_inicio', $competicion->fecha_inicio?->format('Y-m-d')) }}">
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
                                                   value="{{ old('fecha_fin', $competicion->fecha_fin?->format('Y-m-d')) }}">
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
                                           value="{{ old('ubicacion', $competicion->ubicacion) }}">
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
                                              placeholder="Reglas específicas de la competición...">{{ old('reglas', $competicion->reglas) }}</textarea>
                                    @error('reglas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="activa" 
                                               name="activa" 
                                               value="1" 
                                               {{ old('activa', $competicion->activa) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="activa">
                                            Competición activa
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-info-circle me-2"></i>Información Actual
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <strong>Estado:</strong>
                                            <span class="badge bg-{{ $competicion->color_estado }} ms-2">{{ ucfirst($competicion->estado) }}</span>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Equipos Inscritos:</strong>
                                            <p class="text-muted small mb-0">{{ $competicion->equipos->count() }} equipos</p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Jornadas Generadas:</strong>
                                            <p class="text-muted small mb-0">
                                                @if($competicion->jornadas_generadas)
                                                    <span class="text-success">✓ Sí</span>
                                                @else
                                                    <span class="text-warning">✗ No</span>
                                                @endif
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Creada:</strong>
                                            <p class="text-muted small mb-0">{{ $competicion->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Última Actualización:</strong>
                                            <p class="text-muted small mb-0">{{ $competicion->updated_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                </div>

                                @if($competicion->jornadas_generadas)
                                    <div class="alert alert-warning mt-3">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <strong>Advertencia:</strong> Esta competición ya tiene jornadas generadas. 
                                        Cambiar el formato o número de equipos puede afectar las jornadas existentes.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.competiciones.show', $competicion) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Actualizar Competición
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
