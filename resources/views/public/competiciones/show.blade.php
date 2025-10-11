@extends('layouts.public')

@section('title', $competicion->nombre . ' - MyClub')

@section('description', 'Detalles de la competición ' . $competicion->nombre . '. Tabla de posiciones, calendario de partidos y estadísticas.')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('public.competiciones.index') }}" class="text-decoration-none">Competiciones</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">{{ $competicion->nombre }}</li>
@endsection

@section('content')
<div class="container-fluid py-4">
    <!-- Header de la Competición -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-5 text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="display-5 mb-3 fw-bold">
                                <i class="fas fa-trophy me-3 text-warning"></i>{{ $competicion->nombre }}
                            </h1>
                            <p class="lead mb-3">{{ $competicion->descripcion }}</p>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-tag me-2"></i>
                                        <span class="badge bg-light text-dark fs-6">{{ ucfirst($competicion->tipo) }}</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-layer-group me-2"></i>
                                        <span>{{ ucfirst(str_replace('_', ' ', $competicion->formato)) }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    @if($competicion->fecha_inicio)
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-calendar me-2"></i>
                                            <span>{{ $competicion->fecha_inicio->format('d/m/Y') }}
                                                @if($competicion->fecha_fin)
                                                    - {{ $competicion->fecha_fin->format('d/m/Y') }}
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                    @if($competicion->ubicacion)
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-map-marker-alt me-2"></i>
                                            <span>{{ $competicion->ubicacion }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="row">
                                <div class="col-4">
                                    <div class="bg-white bg-opacity-90 rounded p-3 text-dark shadow-sm">
                                        <h3 class="mb-0 text-dark">{{ $competicion->equipos->count() }}</h3>
                                        <small class="text-dark">Equipos</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="bg-white bg-opacity-90 rounded p-3 text-dark shadow-sm">
                                        <h3 class="mb-0 text-dark">{{ $competicion->jornadas->count() }}</h3>
                                        <small class="text-dark">Jornadas</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="bg-white bg-opacity-90 rounded p-3 text-dark shadow-sm">
                                        <h3 class="mb-0 text-dark">{{ $competicion->partidos->count() }}</h3>
                                        <small class="text-dark">Partidos</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navegación de Pestañas -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-tabs" id="competicionTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tabla-tab" data-bs-toggle="tab" data-bs-target="#tabla" type="button" role="tab">
                        <i class="fas fa-table me-2"></i>Tabla de Posiciones
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="calendario-tab" data-bs-toggle="tab" data-bs-target="#calendario" type="button" role="tab">
                        <i class="fas fa-calendar me-2"></i>Calendario
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="estadisticas-tab" data-bs-toggle="tab" data-bs-target="#estadisticas" type="button" role="tab">
                        <i class="fas fa-chart-bar me-2"></i>Estadísticas
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="equipos-tab" data-bs-toggle="tab" data-bs-target="#equipos" type="button" role="tab">
                        <i class="fas fa-users me-2"></i>Equipos
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <!-- Contenido de las Pestañas -->
    <div class="tab-content" id="competicionTabsContent">
        <!-- Tabla de Posiciones -->
        <div class="tab-pane fade show active" id="tabla" role="tabpanel">
            <div class="row">
                <div class="col-12">
                    @if($competicion->formato === 'grupos' || $competicion->formato === 'mixto')
                        <!-- Tabla por Grupos -->
                        @if($competicion->grupos->count() > 0)
                            <div class="row">
                                @foreach($competicion->grupos as $grupo)
                                    <div class="col-lg-6 mb-4">
                                        <div class="card">
                                            <div class="card-header bg-primary text-white">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-layer-group me-2"></i>Grupo {{ $grupo->nombre }}
                                                </h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Pos</th>
                                                                <th>Equipo</th>
                                                                <th>PJ</th>
                                                                <th>G</th>
                                                                <th>E</th>
                                                                <th>P</th>
                                                                <th>GF</th>
                                                                <th>GC</th>
                                                                <th>DG</th>
                                                                <th>Pts</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($grupo->tablaPosiciones() as $index => $equipo)
                                                                <tr class="{{ $index < 2 ? 'table-success' : '' }}">
                                                                    <td><strong>{{ $index + 1 }}</strong></td>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            @if($equipo->escudo_url)
                                                                                <img src="{{ $equipo->escudo_url }}" alt="{{ $equipo->nombre }}" class="me-2" style="width: 24px; height: 24px;">
                                                                            @endif
                                                                            <span>{{ $equipo->nombre }}</span>
                                                                        </div>
                                                                    </td>
                                                                    <td>{{ $equipo->pivot->partidos_jugados ?? 0 }}</td>
                                                                    <td>{{ $equipo->pivot->partidos_ganados ?? 0 }}</td>
                                                                    <td>{{ $equipo->pivot->partidos_empatados ?? 0 }}</td>
                                                                    <td>{{ $equipo->pivot->partidos_perdidos ?? 0 }}</td>
                                                                    <td>{{ $equipo->pivot->goles_favor ?? 0 }}</td>
                                                                    <td>{{ $equipo->pivot->goles_contra ?? 0 }}</td>
                                                                    <td>{{ ($equipo->pivot->goles_favor ?? 0) - ($equipo->pivot->goles_contra ?? 0) }}</td>
                                                                    <td><strong>{{ $equipo->pivot->puntos ?? 0 }}</strong></td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="10" class="text-center text-muted py-3">
                                                                        No hay equipos en este grupo
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="card">
                                <div class="card-body text-center py-5">
                                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                                    <h4>Grupos no configurados</h4>
                                    <p class="text-muted">Esta competición no tiene grupos configurados aún.</p>
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- Tabla General -->
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-table me-2"></i>Tabla de Posiciones
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Pos</th>
                                                <th>Equipo</th>
                                                <th>PJ</th>
                                                <th>G</th>
                                                <th>E</th>
                                                <th>P</th>
                                                <th>GF</th>
                                                <th>GC</th>
                                                <th>DG</th>
                                                <th>Pts</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($tablaPosiciones as $index => $equipo)
                                                <tr class="{{ $index < 3 ? 'table-success' : '' }}">
                                                    <td><strong>{{ $index + 1 }}</strong></td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if($equipo->escudo_url)
                                                                <img src="{{ $equipo->escudo_url }}" alt="{{ $equipo->nombre }}" class="me-2" style="width: 24px; height: 24px;">
                                                            @endif
                                                            <span>{{ $equipo->nombre }}</span>
                                                        </div>
                                                    </td>
                                                    <td>{{ $equipo->pivot->partidos_jugados ?? 0 }}</td>
                                                    <td>{{ $equipo->pivot->partidos_ganados ?? 0 }}</td>
                                                    <td>{{ $equipo->pivot->partidos_empatados ?? 0 }}</td>
                                                    <td>{{ $equipo->pivot->partidos_perdidos ?? 0 }}</td>
                                                    <td>{{ $equipo->pivot->goles_favor ?? 0 }}</td>
                                                    <td>{{ $equipo->pivot->goles_contra ?? 0 }}</td>
                                                    <td>{{ ($equipo->pivot->goles_favor ?? 0) - ($equipo->pivot->goles_contra ?? 0) }}</td>
                                                    <td><strong>{{ $equipo->pivot->puntos ?? 0 }}</strong></td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="10" class="text-center text-muted py-3">
                                                        No hay equipos inscritos
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Calendario -->
        <div class="tab-pane fade" id="calendario" role="tabpanel">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar me-2"></i>Calendario de Partidos
                            </h5>
                        </div>
                        <div class="card-body">
                            @forelse($competicion->jornadas as $jornada)
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-calendar-week me-2"></i>{{ $jornada->nombre }}
                                            @if($jornada->fecha_inicio)
                                                <small class="text-muted">
                                                    ({{ $jornada->fecha_inicio->format('d/m/Y') }})
                                                </small>
                                            @endif
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        @forelse($jornada->partidos as $partido)
                                            <div class="row align-items-center py-2 border-bottom">
                                                <div class="col-md-4">
                                                    <div class="d-flex align-items-center">
                                                        @if($partido->equipoLocal->escudo_url)
                                                            <img src="{{ $partido->equipoLocal->escudo_url }}" alt="{{ $partido->equipoLocal->nombre }}" class="me-2" style="width: 24px; height: 24px;">
                                                        @endif
                                                        <strong>{{ $partido->equipoLocal->nombre }}</strong>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 text-center">
                                                    @if($partido->estado === 'jugado')
                                                        <span class="badge bg-success fs-6">
                                                            {{ $partido->goles_local }} - {{ $partido->goles_visitante }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">vs</span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="d-flex align-items-center justify-content-end">
                                                        <strong>{{ $partido->equipoVisitante->nombre }}</strong>
                                                        @if($partido->equipoVisitante->escudo_url)
                                                            <img src="{{ $partido->equipoVisitante->escudo_url }}" alt="{{ $partido->equipoVisitante->nombre }}" class="ms-2" style="width: 24px; height: 24px;">
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-2 text-end">
                                                    <small class="text-muted">
                                                        @if($partido->fecha_hora)
                                                            {{ $partido->fecha_hora->format('d/m H:i') }}
                                                        @endif
                                                    </small>
                                                </div>
                                            </div>
                                        @empty
                                            <p class="text-muted text-center py-3">No hay partidos programados para esta jornada</p>
                                        @endforelse
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                    <h4 class="text-muted">No hay jornadas programadas</h4>
                                    <p class="text-muted">Esta competición aún no tiene jornadas configuradas.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="tab-pane fade" id="estadisticas" role="tabpanel">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>Estadísticas de la Competición
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body text-center">
                                            <i class="fas fa-futbol fa-2x mb-2"></i>
                                            <h4>{{ $estadisticas['total_goles'] ?? 0 }}</h4>
                                            <small>Goles Totales</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="card bg-success text-white">
                                        <div class="card-body text-center">
                                            <i class="fas fa-check-circle fa-2x mb-2"></i>
                                            <h4>{{ $estadisticas['partidos_jugados'] ?? 0 }}</h4>
                                            <small>Partidos Jugados</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="card bg-warning text-white">
                                        <div class="card-body text-center">
                                            <i class="fas fa-clock fa-2x mb-2"></i>
                                            <h4>{{ $estadisticas['partidos_pendientes'] ?? 0 }}</h4>
                                            <small>Partidos Pendientes</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="card bg-info text-white">
                                        <div class="card-body text-center">
                                            <i class="fas fa-chart-line fa-2x mb-2"></i>
                                            <h4>{{ $estadisticas['promedio_goles_por_partido'] ?? 0 }}</h4>
                                            <small>Promedio Goles/Partido</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Equipos -->
        <div class="tab-pane fade" id="equipos" role="tabpanel">
            <div class="row">
                @forelse($competicion->equipos as $equipo)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                @if($equipo->escudo_url)
                                    <img src="{{ $equipo->escudo_url }}" alt="{{ $equipo->nombre }}" class="mb-3" style="width: 80px; height: 80px;">
                                @else
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3 mx-auto" style="width: 80px; height: 80px;">
                                        <i class="fas fa-shield-alt fa-2x text-muted"></i>
                                    </div>
                                @endif
                                
                                <h5 class="card-title">{{ $equipo->nombre }}</h5>
                                
                                @if($equipo->descripcion)
                                    <p class="card-text text-muted">{{ Str::limit($equipo->descripcion, 100) }}</p>
                                @endif
                                
                                <div class="row text-center">
                                    <div class="col-6">
                                        <small class="text-muted">Jugadores</small>
                                        <h6>{{ $equipo->jugadores->count() }}</h6>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Plantillas</small>
                                        <h6>{{ $equipo->plantillas->count() }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card text-center py-5">
                            <div class="card-body">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <h4 class="text-muted">No hay equipos inscritos</h4>
                                <p class="text-muted">Esta competición aún no tiene equipos participantes.</p>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="mb-3">Acciones Rápidas</h5>
                    <div class="btn-group" role="group">
                        <a href="{{ route('public.competiciones.tabla-posiciones', $competicion) }}" class="btn btn-success">
                            <i class="fas fa-table me-2"></i>Ver Tabla Completa
                        </a>
                        <a href="{{ route('public.competiciones.calendario', $competicion) }}" class="btn btn-info">
                            <i class="fas fa-calendar me-2"></i>Ver Calendario Completo
                        </a>
                        <a href="{{ route('public.competiciones.estadisticas', $competicion) }}" class="btn btn-warning">
                            <i class="fas fa-chart-bar me-2"></i>Ver Estadísticas Completas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
