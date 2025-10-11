@extends('layouts.app')

@section('title', 'Gestionar Equipos - ' . $competicion->nombre)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-users me-2"></i>Gestionar Equipos
                    </h1>
                    <p class="text-muted mb-0">{{ $competicion->nombre }}</p>
                </div>
                <div class="btn-group" role="group">
                    @if($competicion->formato === 'grupos' || $competicion->formato === 'mixto')
                        <a href="{{ route('admin.competiciones.grupos', $competicion) }}" class="btn btn-warning">
                            <i class="fas fa-layer-group me-2"></i>Gestionar Grupos
                        </a>
                    @endif
                    <a href="{{ route('admin.competiciones.show', $competicion) }}" class="btn btn-info">
                        <i class="fas fa-eye me-2"></i>Ver Competición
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

            <!-- Información de la Competición -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="mb-1">{{ $competicion->nombre }}</h5>
                                    <p class="mb-0">{{ $competicion->descripcion }}</p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <h4 class="mb-0">{{ $competicion->equipos->count() }}</h4>
                                            <small>Inscritos</small>
                                        </div>
                                        <div class="col-4">
                                            <h4 class="mb-0">{{ $competicion->max_equipos }}</h4>
                                            <small>Máximo</small>
                                        </div>
                                        <div class="col-4">
                                            <h4 class="mb-0">{{ $competicion->max_equipos - $competicion->equipos->count() }}</h4>
                                            <small>Disponibles</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Equipos Inscritos -->
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-check-circle me-2"></i>Equipos Inscritos ({{ $competicion->equipos->count() }})
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($competicion->equipos->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Equipo</th>
                                                <th>Propietario</th>
                                                <th>Fecha Inscripción</th>
                                                <th>Estado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($competicion->equipos as $equipo)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="me-3">
                                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                    <i class="fas fa-shield-alt text-white"></i>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $equipo->nombre }}</h6>
                                                                @if($equipo->descripcion)
                                                                    <small class="text-muted">{{ Str::limit($equipo->descripcion, 50) }}</small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-info rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                                                <i class="fas fa-user text-white" style="font-size: 0.8rem;"></i>
                                                            </div>
                                                            <span>{{ $equipo->user->name }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        {{ $equipo->pivot->fecha_inscripcion->format('d/m/Y H:i') }}
                                                    </td>
                                                    <td>
                                                        @if($equipo->pivot->activo)
                                                            <span class="badge bg-success">Activo</span>
                                                        @else
                                                            <span class="badge bg-secondary">Inactivo</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('admin.competiciones.desinscribir-equipo', [$competicion, $equipo]) }}" 
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-outline-danger" 
                                                                    title="Desinscribir equipo"
                                                                    onclick="return confirm('¿Desinscribir este equipo? Esta acción eliminará todos sus partidos.')">
                                                                <i class="fas fa-user-minus"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <div class="mb-4">
                                        <i class="fas fa-users text-muted" style="font-size: 4rem;"></i>
                                    </div>
                                    <h5 class="text-muted">No hay equipos inscritos</h5>
                                    <p class="text-muted">Inscribe equipos para comenzar la competición</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Equipos Disponibles -->
                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-plus-circle me-2"></i>Inscribir Equipos
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($competicion->equipos->count() >= $competicion->max_equipos)
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Se ha alcanzado el límite máximo de equipos ({{ $competicion->max_equipos }}).
                                </div>
                            @elseif($equiposDisponibles->count() > 0)
                                <form action="{{ route('admin.competiciones.inscribir-equipo', $competicion) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="equipo_id" class="form-label">Seleccionar Equipo</label>
                                        <select class="form-select @error('equipo_id') is-invalid @enderror" 
                                                id="equipo_id" 
                                                name="equipo_id" 
                                                required>
                                            <option value="">Seleccionar equipo...</option>
                                            @foreach($equiposDisponibles as $equipo)
                                                <option value="{{ $equipo->id }}" {{ old('equipo_id') == $equipo->id ? 'selected' : '' }}>
                                                    {{ $equipo->nombre }} ({{ $equipo->user->name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('equipo_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-user-plus me-2"></i>Inscribir Equipo
                                    </button>
                                </form>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                                    <h5 class="text-muted mt-3">Todos los equipos inscritos</h5>
                                    <p class="text-muted">No hay más equipos disponibles para inscribir</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Estadísticas Rápidas -->
                    <div class="card shadow mt-3">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-pie me-2"></i>Estadísticas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="bg-success text-white rounded p-3">
                                        <h4 class="mb-0">{{ $competicion->equipos->count() }}</h4>
                                        <small>Inscritos</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="bg-info text-white rounded p-3">
                                        <h4 class="mb-0">{{ $equiposDisponibles->count() }}</h4>
                                        <small>Disponibles</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="progress mb-3" style="height: 20px;">
                                <div class="progress-bar bg-success" 
                                     role="progressbar" 
                                     style="width: {{ ($competicion->equipos->count() / $competicion->max_equipos) * 100 }}%"
                                     aria-valuenow="{{ $competicion->equipos->count() }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="{{ $competicion->max_equipos }}">
                                    {{ $competicion->equipos->count() }}/{{ $competicion->max_equipos }}
                                </div>
                            </div>
                            
                            <small class="text-muted">
                                {{ round(($competicion->equipos->count() / $competicion->max_equipos) * 100, 1) }}% de capacidad
                            </small>
                        </div>
                    </div>

                    <!-- Acciones Rápidas -->
                    @if($competicion->equipos->count() >= $competicion->min_equipos)
                        <div class="card shadow mt-3">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-bolt me-2"></i>Acciones
                                </h5>
                            </div>
                            <div class="card-body">
                                @if($competicion->puedeGenerarJornadas())
                                    <form action="{{ route('admin.competiciones.generar-jornadas', $competicion) }}" method="POST" class="mb-3">
                                        @csrf
                                        <button type="submit" class="btn btn-success w-100" 
                                                onclick="return confirm('¿Generar jornadas automáticamente?')">
                                            <i class="fas fa-calendar-plus me-2"></i>Generar Jornadas
                                        </button>
                                    </form>
                                @endif
                                
                                <a href="{{ route('admin.competiciones.jornadas.index', $competicion) }}" class="btn btn-warning w-100">
                                    <i class="fas fa-calendar-alt me-2"></i>Ver Jornadas
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
