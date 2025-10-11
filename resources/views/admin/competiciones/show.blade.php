@extends('layouts.app')

@section('title', $competicion->nombre . ' - Detalles')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-trophy me-2"></i>{{ $competicion->nombre }}
                    </h1>
                    <p class="text-muted mb-0">{{ $competicion->descripcion }}</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.competiciones.edit', $competicion) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Editar
                    </a>
                    <a href="{{ route('admin.competiciones.equipos', $competicion) }}" class="btn btn-info">
                        <i class="fas fa-users me-2"></i>Gestionar Equipos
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

            <!-- Información General -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Información General
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <strong>Tipo:</strong>
                                        <span class="badge bg-info ms-2">{{ $competicion->tipo_formateado }}</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Formato:</strong>
                                        <span class="badge bg-secondary ms-2">{{ $competicion->formato_formateado }}</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Estado:</strong>
                                        <span class="badge bg-{{ $competicion->color_estado }} ms-2">{{ ucfirst($competicion->estado) }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <strong>Equipos:</strong>
                                        <span class="ms-2">{{ $competicion->equipos->count() }} / {{ $competicion->max_equipos }}</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Fecha Inicio:</strong>
                                        <span class="ms-2">
                                            @if($competicion->fecha_inicio)
                                                {{ $competicion->fecha_inicio->format('d/m/Y') }}
                                            @else
                                                <span class="text-muted">No definida</span>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Fecha Fin:</strong>
                                        <span class="ms-2">
                                            @if($competicion->fecha_fin)
                                                {{ $competicion->fecha_fin->format('d/m/Y') }}
                                            @else
                                                <span class="text-muted">No definida</span>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            @if($competicion->ubicacion)
                                <div class="mb-3">
                                    <strong>Ubicación:</strong>
                                    <span class="ms-2">{{ $competicion->ubicacion }}</span>
                                </div>
                            @endif
                            
                            @if($competicion->reglas)
                                <div class="mb-3">
                                    <strong>Reglas Especiales:</strong>
                                    <div class="mt-2 p-3 bg-light rounded">
                                        {{ $competicion->reglas }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>Estadísticas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="bg-primary text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['total_equipos'] }}</h4>
                                        <small>Equipos</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="bg-info text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['total_jornadas'] }}</h4>
                                        <small>Jornadas</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="bg-success text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['partidos_jugados'] }}</h4>
                                        <small>Jugados</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="bg-warning text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['partidos_pendientes'] }}</h4>
                                        <small>Pendientes</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones Rápidas -->
                    <div class="card shadow mt-3">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-bolt me-2"></i>Acciones Rápidas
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
                            
                            @if($competicion->jornadas_generadas || $competicion->jornadas()->count() > 0)
                                <form action="{{ route('admin.competiciones.regenerar-jornadas', $competicion) }}" method="POST" class="mb-3">
                                    @csrf
                                    <button type="submit" class="btn btn-warning w-100" 
                                            onclick="return confirm('¿Regenerar jornadas? Esto eliminará las jornadas y grupos existentes.')">
                                        <i class="fas fa-sync-alt me-2"></i>Regenerar Jornadas
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.competiciones.limpiar-jornadas', $competicion) }}" method="POST" class="mb-3">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100" 
                                            onclick="return confirm('¿Eliminar todas las jornadas y grupos? Esta acción no se puede deshacer.')">
                                        <i class="fas fa-trash me-2"></i>Limpiar Jornadas
                                    </button>
                                </form>
                            @endif
                            
                            <a href="{{ route('admin.competiciones.jornadas.index', $competicion) }}" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-calendar-alt me-2"></i>Ver Jornadas
                            </a>
                            
                            <a href="{{ route('admin.competiciones.jornadas-manual', $competicion) }}" class="btn btn-info w-100 mb-2">
                                <i class="fas fa-edit me-2"></i>Gestionar Jornadas Manualmente
                            </a>
                            
                            <a href="{{ route('admin.competiciones.equipos', $competicion) }}" class="btn btn-info w-100 mb-2">
                                <i class="fas fa-users me-2"></i>Gestionar Equipos
                            </a>
                            
                            @if($competicion->formato === 'grupos' || $competicion->formato === 'mixto')
                                <a href="{{ route('admin.competiciones.grupos', $competicion) }}" class="btn btn-warning w-100">
                                    <i class="fas fa-layer-group me-2"></i>Gestionar Grupos
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de Posiciones -->
            @if($competicion->jornadas_generadas && $tablaPosiciones->count() > 0)
                <div class="row mb-4">
                    <div class="col-12">
                        @if($competicion->grupos->count() > 0)
                            <!-- Tablas de Posiciones por Grupos -->
                            <div class="card shadow">
                                <div class="card-header bg-dark text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-trophy me-2"></i>Tablas de Posiciones por Grupos
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($competicion->grupos as $grupo)
                                            <div class="col-md-6 col-lg-4 mb-4">
                                                <div class="card border-primary h-100">
                                                    <div class="card-header bg-primary text-white">
                                                        <h6 class="mb-0">
                                                            <i class="fas fa-layer-group me-2"></i>Grupo {{ $grupo->nombre }}
                                                        </h6>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive">
                                                            <table class="table table-sm table-hover mb-0">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th>Pos</th>
                                                                        <th>Equipo</th>
                                                                        <th>Pts</th>
                                                                        <th>PJ</th>
                                                                        <th>DG</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @php
                                                                        $equiposGrupo = $grupo->tablaPosiciones();
                                                                    @endphp
                                                                    @foreach($equiposGrupo as $index => $equipo)
                                                                        <tr class="{{ $index < 2 ? 'table-success' : '' }}">
                                                                            <td>
                                                                                <strong>{{ $index + 1 }}</strong>
                                                                                @if($index < 2)
                                                                                    <i class="fas fa-medal text-warning ms-1" style="font-size: 0.7rem;"></i>
                                                                                @endif
                                                                            </td>
                                                                            <td>
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="me-2">
                                                                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 20px; height: 20px;">
                                                                                            <i class="fas fa-shield-alt text-white" style="font-size: 0.6rem;"></i>
                                                                                        </div>
                                                                                    </div>
                                                                                    <span style="font-size: 0.85rem;">{{ $equipo->nombre }}</span>
                                                                                </div>
                                                                            </td>
                                                                            <td><strong>{{ $equipo->pivot->puntos }}</strong></td>
                                                                            <td>{{ $equipo->pivot->partidos_jugados }}</td>
                                                                            <td>{{ $equipo->pivot->diferencia_goles }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- Tabla de Posiciones General -->
                            <div class="card shadow">
                                <div class="card-header bg-dark text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-trophy me-2"></i>Tabla de Posiciones
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Pos</th>
                                                    <th>Equipo</th>
                                                    <th>PJ</th>
                                                    <th>PG</th>
                                                    <th>PE</th>
                                                    <th>PP</th>
                                                    <th>GF</th>
                                                    <th>GC</th>
                                                    <th>DG</th>
                                                    <th>Pts</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($tablaPosiciones as $index => $equipo)
                                                    <tr class="{{ $index < 3 ? 'table-success' : '' }}">
                                                        <td>
                                                            <strong>{{ $index + 1 }}</strong>
                                                            @if($index < 3)
                                                                <i class="fas fa-medal text-warning ms-1"></i>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="me-3">
                                                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                                                        <i class="fas fa-shield-alt text-white" style="font-size: 0.8rem;"></i>
                                                                    </div>
                                                                </div>
                                                                <span>{{ $equipo->nombre }}</span>
                                                            </div>
                                                        </td>
                                                        <td>{{ $equipo->pivot->partidos_jugados }}</td>
                                                        <td>{{ $equipo->pivot->partidos_ganados }}</td>
                                                        <td>{{ $equipo->pivot->partidos_empatados }}</td>
                                                        <td>{{ $equipo->pivot->partidos_perdidos }}</td>
                                                        <td>{{ $equipo->pivot->goles_favor }}</td>
                                                        <td>{{ $equipo->pivot->goles_contra }}</td>
                                                        <td>{{ $equipo->pivot->diferencia_goles }}</td>
                                                        <td><strong>{{ $equipo->pivot->puntos }}</strong></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Equipos Participantes -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-users me-2"></i>Equipos Participantes
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($competicion->equipos->count() > 0)
                                <div class="row">
                                    @foreach($competicion->equipos as $equipo)
                                        <div class="col-md-4 mb-3">
                                            <div class="card border-primary">
                                                <div class="card-body text-center">
                                                    <div class="mb-3">
                                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 50px; height: 50px;">
                                                            <i class="fas fa-shield-alt text-white"></i>
                                                        </div>
                                                    </div>
                                                    <h6 class="card-title">{{ $equipo->nombre }}</h6>
                                                    <p class="card-text text-muted small">{{ $equipo->descripcion }}</p>
                                                    <small class="text-muted">
                                                        Inscrito: {{ $equipo->pivot->fecha_inscripcion->format('d/m/Y') }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-users text-muted" style="font-size: 3rem;"></i>
                                    <h5 class="text-muted mt-3">No hay equipos inscritos</h5>
                                    <p class="text-muted">Inscribe equipos para comenzar la competición</p>
                                    <a href="{{ route('admin.competiciones.equipos', $competicion) }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Inscribir Equipos
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jornadas -->
            @if($competicion->jornadas->count() > 0)
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-alt me-2"></i>Jornadas
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach($competicion->jornadas as $jornada)
                                        <div class="col-md-6 mb-3">
                                            <div class="card border-warning">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <h6 class="card-title">{{ $jornada->nombre_completo }}</h6>
                                                            <p class="card-text text-muted small mb-2">
                                                                {{ $jornada->fecha_inicio->format('d/m/Y') }} - {{ $jornada->fecha_fin->format('d/m/Y') }}
                                                            </p>
                                                            <span class="badge bg-{{ $jornada->color_estado }}">
                                                                {{ $jornada->estado_formateado }}
                                                            </span>
                                                        </div>
                                                        <div class="text-end">
                                                            <small class="text-muted">
                                                                {{ $jornada->partidos->count() }} partidos
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                
                                <div class="text-center mt-3">
                                    <a href="{{ route('admin.competiciones.jornadas.index', $competicion) }}" class="btn btn-warning">
                                        <i class="fas fa-calendar-alt me-2"></i>Ver Todas las Jornadas
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
