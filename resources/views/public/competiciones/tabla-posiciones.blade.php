@extends('layouts.public')

@section('title', 'Tabla de Posiciones - ' . $competicion->nombre . ' - MyClub')

@section('description', 'Tabla de posiciones actualizada de la competición ' . $competicion->nombre . '.')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('public.competiciones.index') }}" class="text-decoration-none">Competiciones</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('public.competiciones.show', $competicion) }}" class="text-decoration-none">{{ $competicion->nombre }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Tabla de Posiciones</li>
@endsection

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-5 text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="display-5 mb-3 fw-bold">
                                <i class="fas fa-table me-3 text-warning"></i>Tabla de Posiciones
                            </h1>
                            <h2 class="h4 mb-0">{{ $competicion->nombre }}</h2>
                            <p class="lead mb-0 opacity-90">{{ ucfirst($competicion->tipo) }} - {{ ucfirst(str_replace('_', ' ', $competicion->formato)) }}</p>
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

    <!-- Información de la Competición -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-3">
                                <i class="fas fa-info-circle me-2 text-primary"></i>Información de la Competición
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong>Tipo:</strong> {{ ucfirst($competicion->tipo) }}
                                    </p>
                                    <p class="mb-2">
                                        <strong>Formato:</strong> {{ ucfirst(str_replace('_', ' ', $competicion->formato)) }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    @if($competicion->fecha_inicio)
                                        <p class="mb-2">
                                            <strong>Inicio:</strong> {{ $competicion->fecha_inicio->format('d/m/Y') }}
                                        </p>
                                    @endif
                                    @if($competicion->fecha_fin)
                                        <p class="mb-2">
                                            <strong>Fin:</strong> {{ $competicion->fecha_fin->format('d/m/Y') }}
                                        </p>
                                    @endif
                                    @if($competicion->ubicacion)
                                        <p class="mb-2">
                                            <strong>Ubicación:</strong> {{ $competicion->ubicacion }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-md-end">
                                <a href="{{ route('public.competiciones.show', $competicion) }}" class="btn btn-primary me-2">
                                    <i class="fas fa-eye me-2"></i>Ver Detalles
                                </a>
                                <a href="{{ route('public.competiciones.calendario', $competicion) }}" class="btn btn-info me-2">
                                    <i class="fas fa-calendar me-2"></i>Calendario
                                </a>
                                <a href="{{ route('public.competiciones.estadisticas', $competicion) }}" class="btn btn-warning">
                                    <i class="fas fa-chart-bar me-2"></i>Estadísticas
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Posiciones -->
    <div class="row">
        <div class="col-12">
            @if($competicion->formato === 'grupos' || $competicion->formato === 'mixto')
                <!-- Tabla por Grupos -->
                @if($competicion->grupos->count() > 0)
                    <div class="row">
                        @foreach($competicion->grupos as $grupo)
                            <div class="col-lg-6 mb-4">
                                <div class="card h-100">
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
                                                        <th class="text-center">Pos</th>
                                                        <th>Equipo</th>
                                                        <th class="text-center">PJ</th>
                                                        <th class="text-center">G</th>
                                                        <th class="text-center">E</th>
                                                        <th class="text-center">P</th>
                                                        <th class="text-center">GF</th>
                                                        <th class="text-center">GC</th>
                                                        <th class="text-center">DG</th>
                                                        <th class="text-center"><strong>Pts</strong></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($grupo->tablaPosiciones() as $index => $equipo)
                                                        <tr class="{{ $index < 2 ? 'table-success' : '' }}">
                                                            <td class="text-center">
                                                                <span class="badge {{ $index < 2 ? 'bg-success' : 'bg-secondary' }} fs-6">
                                                                    {{ $index + 1 }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    @if($equipo->escudo_url)
                                                                        <img src="{{ $equipo->escudo_url }}" alt="{{ $equipo->nombre }}" class="me-2" style="width: 24px; height: 24px;">
                                                                    @else
                                                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px;">
                                                                            <i class="fas fa-shield-alt text-muted" style="font-size: 12px;"></i>
                                                                        </div>
                                                                    @endif
                                                                    <span class="fw-medium">{{ $equipo->nombre }}</span>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">{{ $equipo->pivot->partidos_jugados ?? 0 }}</td>
                                                            <td class="text-center">{{ $equipo->pivot->partidos_ganados ?? 0 }}</td>
                                                            <td class="text-center">{{ $equipo->pivot->partidos_empatados ?? 0 }}</td>
                                                            <td class="text-center">{{ $equipo->pivot->partidos_perdidos ?? 0 }}</td>
                                                            <td class="text-center">{{ $equipo->pivot->goles_favor ?? 0 }}</td>
                                                            <td class="text-center">{{ $equipo->pivot->goles_contra ?? 0 }}</td>
                                                            <td class="text-center">
                                                                <span class="{{ (($equipo->pivot->goles_favor ?? 0) - ($equipo->pivot->goles_contra ?? 0)) >= 0 ? 'text-success' : 'text-danger' }}">
                                                                    {{ (($equipo->pivot->goles_favor ?? 0) - ($equipo->pivot->goles_contra ?? 0)) >= 0 ? '+' : '' }}{{ ($equipo->pivot->goles_favor ?? 0) - ($equipo->pivot->goles_contra ?? 0) }}
                                                                </span>
                                                            </td>
                                                            <td class="text-center">
                                                                <strong class="text-primary">{{ $equipo->pivot->puntos ?? 0 }}</strong>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="10" class="text-center text-muted py-4">
                                                                <i class="fas fa-users fa-2x mb-2"></i>
                                                                <p class="mb-0">No hay equipos en este grupo</p>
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
                            <i class="fas fa-table me-2"></i>Tabla de Posiciones General
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">Pos</th>
                                        <th>Equipo</th>
                                        <th class="text-center">PJ</th>
                                        <th class="text-center">G</th>
                                        <th class="text-center">E</th>
                                        <th class="text-center">P</th>
                                        <th class="text-center">GF</th>
                                        <th class="text-center">GC</th>
                                        <th class="text-center">DG</th>
                                        <th class="text-center"><strong>Pts</strong></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tablaPosiciones as $index => $equipo)
                                        <tr class="{{ $index < 3 ? 'table-success' : '' }}">
                                            <td class="text-center">
                                                <span class="badge {{ $index < 3 ? 'bg-success' : 'bg-secondary' }} fs-6">
                                                    {{ $index + 1 }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($equipo->escudo_url)
                                                        <img src="{{ $equipo->escudo_url }}" alt="{{ $equipo->nombre }}" class="me-2" style="width: 24px; height: 24px;">
                                                    @else
                                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px;">
                                                            <i class="fas fa-shield-alt text-muted" style="font-size: 12px;"></i>
                                                        </div>
                                                    @endif
                                                    <span class="fw-medium">{{ $equipo->nombre }}</span>
                                                </div>
                                            </td>
                                            <td class="text-center">{{ $equipo->pivot->partidos_jugados ?? 0 }}</td>
                                            <td class="text-center">{{ $equipo->pivot->partidos_ganados ?? 0 }}</td>
                                            <td class="text-center">{{ $equipo->pivot->partidos_empatados ?? 0 }}</td>
                                            <td class="text-center">{{ $equipo->pivot->partidos_perdidos ?? 0 }}</td>
                                            <td class="text-center">{{ $equipo->pivot->goles_favor ?? 0 }}</td>
                                            <td class="text-center">{{ $equipo->pivot->goles_contra ?? 0 }}</td>
                                            <td class="text-center">
                                                <span class="{{ (($equipo->pivot->goles_favor ?? 0) - ($equipo->pivot->goles_contra ?? 0)) >= 0 ? 'text-success' : 'text-danger' }}">
                                                    {{ (($equipo->pivot->goles_favor ?? 0) - ($equipo->pivot->goles_contra ?? 0)) >= 0 ? '+' : '' }}{{ ($equipo->pivot->goles_favor ?? 0) - ($equipo->pivot->goles_contra ?? 0) }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <strong class="text-primary">{{ $equipo->pivot->puntos ?? 0 }}</strong>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center text-muted py-4">
                                                <i class="fas fa-users fa-2x mb-2"></i>
                                                <p class="mb-0">No hay equipos inscritos</p>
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

    <!-- Leyenda -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Leyenda
                    </h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-success me-2">PJ</span>
                                <small>Partidos Jugados</small>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-success me-2">G</span>
                                <small>Partidos Ganados</small>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-success me-2">E</span>
                                <small>Partidos Empatados</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-success me-2">P</span>
                                <small>Partidos Perdidos</small>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-success me-2">GF</span>
                                <small>Goles a Favor</small>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-success me-2">GC</span>
                                <small>Goles en Contra</small>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-success me-2">DG</span>
                                <small>Diferencia de Goles (GF - GC)</small>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-primary me-2">Pts</span>
                                <small>Puntos (3 por victoria, 1 por empate)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="mb-3">Más Información</h5>
                    <div class="btn-group" role="group">
                        <a href="{{ route('public.competiciones.show', $competicion) }}" class="btn btn-primary">
                            <i class="fas fa-eye me-2"></i>Ver Detalles Completos
                        </a>
                        <a href="{{ route('public.competiciones.calendario', $competicion) }}" class="btn btn-info">
                            <i class="fas fa-calendar me-2"></i>Ver Calendario
                        </a>
                        <a href="{{ route('public.competiciones.estadisticas', $competicion) }}" class="btn btn-warning">
                            <i class="fas fa-chart-bar me-2"></i>Ver Estadísticas
                        </a>
                        <a href="{{ route('public.competiciones.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Volver a Competiciones
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
