@extends('layouts.app')

@section('title', 'Importar: ' . $template->nombre . ' - ' . $equipo->nombre)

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
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.plantillas.index', $equipo) }}">
            <i class="fas fa-clipboard-list me-1"></i>Plantillas
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.plantillas.import.index', $equipo) }}">
            <i class="fas fa-download me-1"></i>Importar Plantilla
        </a>
    </li>
    <li class="breadcrumb-item active">{{ $template->nombre }}</li>
@endsection

@section('sidebar')
    <x-sidebar :equipo="$equipo" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4><i class="fas fa-download me-2"></i>Importar: {{ $template->nombre }}</h4>
                        <small class="text-muted">{{ $template->descripcion }}</small>
                    </div>
                    <div>
                        <a href="{{ route('equipos.plantillas.import.index', $equipo) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Información de la plantilla -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Formato:</strong>
                                        <span class="badge bg-primary ms-2">Fútbol {{ $template->formato }}</span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>Categoría:</strong>
                                        <span class="badge bg-secondary ms-2">{{ ucfirst($template->categoria) }}</span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>Jugadores:</strong>
                                        <span class="fw-bold text-primary">{{ $template->numero_jugadores }}</span>
                                    </div>
                                    
                                    @if($template->alineacion && isset($template->alineacion['formacion']))
                                        <div class="mb-3">
                                            <strong>Formación:</strong>
                                            <span class="fw-bold text-success">{{ $template->alineacion['formacion'] }}</span>
                                        </div>
                                    @endif
                                    
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="bg-light rounded p-2">
                                                <small class="text-muted d-block">Porteros</small>
                                                <div class="fw-bold text-warning">{{ $template->getJugadoresPorPosicion('Portero')->count() }}</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="bg-light rounded p-2">
                                                <small class="text-muted d-block">Defensas</small>
                                                <div class="fw-bold text-info">{{ $template->getJugadoresPorPosicion('Defensa')->count() }}</div>
                                            </div>
                                        </div>
                                        <div class="col-6 mt-2">
                                            <div class="bg-light rounded p-2">
                                                <small class="text-muted d-block">Mediocampistas</small>
                                                <div class="fw-bold text-success">{{ $template->getJugadoresPorPosicion('Mediocampista')->count() }}</div>
                                            </div>
                                        </div>
                                        <div class="col-6 mt-2">
                                            <div class="bg-light rounded p-2">
                                                <small class="text-muted d-block">Delanteros</small>
                                                <div class="fw-bold text-danger">{{ $template->getJugadoresPorPosicion('Delantero')->count() }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Formulario de importación -->
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-cog me-2"></i>Configuración de Importación</h6>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('equipos.plantillas.import.import', [$equipo, $template]) }}" method="POST">
                                        @csrf
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="nombre_plantilla" class="form-label">Nombre de la Plantilla *</label>
                                                <input type="text" class="form-control" id="nombre_plantilla" name="nombre_plantilla" 
                                                       value="{{ old('nombre_plantilla', $template->nombre . ' - ' . $equipo->nombre) }}" required>
                                                @error('nombre_plantilla')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="fecha_partido" class="form-label">Fecha del Partido</label>
                                                <input type="date" class="form-control" id="fecha_partido" name="fecha_partido" 
                                                       value="{{ old('fecha_partido') }}">
                                                @error('fecha_partido')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="descripcion" class="form-label">Descripción</label>
                                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $template->descripcion) }}</textarea>
                                            @error('descripcion')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="rival" class="form-label">Rival</label>
                                                <input type="text" class="form-control" id="rival" name="rival" 
                                                       value="{{ old('rival') }}" placeholder="Nombre del equipo rival">
                                                @error('rival')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="competencia" class="form-label">Competencia</label>
                                                <input type="text" class="form-control" id="competencia" name="competencia" 
                                                       value="{{ old('competencia') }}" placeholder="Liga, Copa, etc.">
                                                @error('competencia')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="mb-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="crear_jugadores" name="crear_jugadores" 
                                                       value="1" {{ old('crear_jugadores', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="crear_jugadores">
                                                    <strong>Crear jugadores automáticamente</strong>
                                                    <small class="text-muted d-block">Se crearán {{ $template->numero_jugadores }} jugadores con los datos de la plantilla</small>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <a href="{{ route('equipos.plantillas.import.index', $equipo) }}" class="btn btn-outline-secondary me-md-2">
                                                <i class="fas fa-times"></i> Cancelar
                                            </a>
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-download"></i> Importar Plantilla
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vista previa de jugadores -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-users me-2"></i>Vista Previa de Jugadores</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($template->jugadores as $jugador)
                                            <div class="col-md-6 col-lg-4 mb-3">
                                                <div class="card border-left-{{ $jugador['posicion'] == 'Portero' ? 'warning' : ($jugador['posicion'] == 'Defensa' ? 'info' : ($jugador['posicion'] == 'Mediocampista' ? 'success' : 'danger')) }}">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                                            <h6 class="card-title mb-0">{{ $jugador['nombre'] }} {{ $jugador['apellido'] }}</h6>
                                                            <span class="badge bg-primary">#{{ $jugador['numero_camiseta'] }}</span>
                                                        </div>
                                                        
                                                        <div class="mb-2">
                                                            <span class="badge bg-{{ $jugador['posicion'] == 'Portero' ? 'warning' : ($jugador['posicion'] == 'Defensa' ? 'info' : ($jugador['posicion'] == 'Mediocampista' ? 'success' : 'danger')) }}">
                                                                {{ $jugador['posicion'] }}
                                                            </span>
                                                        </div>
                                                        
                                                        <div class="small text-muted">
                                                            @if($jugador['nacionalidad'])
                                                                <div><i class="fas fa-flag"></i> {{ $jugador['nacionalidad'] }}</div>
                                                            @endif
                                                            @if($jugador['altura'])
                                                                <div><i class="fas fa-ruler-vertical"></i> {{ $jugador['altura'] }}m</div>
                                                            @endif
                                                            @if($jugador['peso'])
                                                                <div><i class="fas fa-weight"></i> {{ $jugador['peso'] }}kg</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
