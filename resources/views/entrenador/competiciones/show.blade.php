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
                    <a href="{{ route('entrenador.competiciones.calendario', ['competicion' => $competicion->id]) }}" class="btn btn-info">
                        <i class="fas fa-calendar-alt me-2"></i>Ver Calendario
                    </a>
                    <a href="{{ route('entrenador.competiciones.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>
                </div>
            </div>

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
                                <i class="fas fa-chart-bar me-2"></i>Mis Estadísticas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="bg-primary text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['total_partidos'] }}</h4>
                                        <small>Partidos</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="bg-success text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['partidos_ganados'] }}</h4>
                                        <small>Ganados</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="bg-warning text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['partidos_empatados'] }}</h4>
                                        <small>Empatados</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="bg-danger text-white rounded p-3">
                                        <h4 class="mb-0">{{ $estadisticas['partidos_perdidos'] }}</h4>
                                        <small>Perdidos</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-center">
                                <div class="mb-2">
                                    <strong>Goles:</strong>
                                    <span class="text-success">{{ $estadisticas['goles_favor'] }}</span> - 
                                    <span class="text-danger">{{ $estadisticas['goles_contra'] }}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>Diferencia:</strong>
                                    <span class="{{ $estadisticas['goles_favor'] - $estadisticas['goles_contra'] >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $estadisticas['goles_favor'] - $estadisticas['goles_contra'] >= 0 ? '+' : '' }}{{ $estadisticas['goles_favor'] - $estadisticas['goles_contra'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mis Equipos en la Competición -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-users me-2"></i>Mis Equipos en esta Competición
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($equiposEnCompeticion as $equipo)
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
                        </div>
                    </div>
                </div>
            </div>

            <!-- Próximos Partidos -->
            @if($competicion->jornadas->count() > 0)
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-alt me-2"></i>Próximos Partidos
                                </h5>
                            </div>
                            <div class="card-body">
                                @php
                                    $proximosPartidos = collect();
                                    foreach($competicion->jornadas as $jornada) {
                                        foreach($jornada->partidos as $partido) {
                                            if($partido->estado === 'pendiente' && $partido->fecha_hora > now()) {
                                                $proximosPartidos->push($partido);
                                            }
                                        }
                                    }
                                    $proximosPartidos = $proximosPartidos->sortBy('fecha_hora')->take(5);
                                @endphp
                                
                                @if($proximosPartidos->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Fecha</th>
                                                    <th>Partido</th>
                                                    <th>Jornada</th>
                                                    <th>Ubicación</th>
                                                    <th>Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($proximosPartidos as $partido)
                                                    <tr>
                                                        <td>
                                                            <div>
                                                                <strong>{{ $partido->fecha_hora->format('d/m/Y') }}</strong>
                                                                <br>
                                                                <small class="text-muted">{{ $partido->fecha_hora->format('H:i') }}</small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="me-3">
                                                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                                                        <i class="fas fa-futbol text-white" style="font-size: 0.8rem;"></i>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <h6 class="mb-0">{{ $partido->equipoLocal->nombre }} vs {{ $partido->equipoVisitante->nombre }}</h6>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>{{ $partido->jornada->nombre }}</td>
                                                        <td>
                                                            @if($partido->ubicacion)
                                                                {{ $partido->ubicacion }}
                                                            @else
                                                                <span class="text-muted">Por definir</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-{{ $partido->color_estado }}">
                                                                {{ $partido->estado_formateado }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-calendar-times text-muted" style="font-size: 3rem;"></i>
                                        <h5 class="text-muted mt-3">No hay partidos próximos</h5>
                                        <p class="text-muted">Todos los partidos han sido jugados o no están programados</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
