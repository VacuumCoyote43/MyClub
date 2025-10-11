@extends('layouts.public')

@section('title', 'Estadísticas - ' . $competicion->nombre . ' - MyClub')

@section('description', 'Estadísticas completas de la competición ' . $competicion->nombre . '. Análisis de rendimiento, goleadores y más.')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('public.competiciones.index') }}" class="text-decoration-none">Competiciones</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('public.competiciones.show', $competicion) }}" class="text-decoration-none">{{ $competicion->nombre }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Estadísticas</li>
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
                                <i class="fas fa-chart-bar me-3 text-warning"></i>Estadísticas
                            </h1>
                            <h2 class="h4 mb-0">{{ $competicion->nombre }}</h2>
                            <p class="lead mb-0 opacity-90">{{ ucfirst($competicion->tipo) }} - {{ ucfirst(str_replace('_', ' ', $competicion->formato)) }}</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="row">
                                <div class="col-4">
                                    <div class="bg-white bg-opacity-90 rounded p-3 text-dark shadow-sm">
                                        <h3 class="mb-0 text-dark">{{ $estadisticasPublicas['total_goles'] ?? 0 }}</h3>
                                        <small class="text-dark">Goles</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="bg-white bg-opacity-90 rounded p-3 text-dark shadow-sm">
                                        <h3 class="mb-0 text-dark">{{ $estadisticasPublicas['partidos_jugados'] ?? 0 }}</h3>
                                        <small class="text-dark">Partidos</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="bg-white bg-opacity-90 rounded p-3 text-dark shadow-sm">
                                        <h3 class="mb-0 text-dark">{{ $estadisticasPublicas['promedio_goles_por_partido'] ?? 0 }}</h3>
                                        <small class="text-dark">Promedio</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Estadísticas Generales
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-futbol fa-2x mb-2"></i>
                                    <h4>{{ $estadisticasPublicas['total_goles'] ?? 0 }}</h4>
                                    <small>Goles Totales</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                                    <h4>{{ $estadisticasPublicas['partidos_jugados'] ?? 0 }}</h4>
                                    <small>Partidos Jugados</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h4>{{ $estadisticasPublicas['partidos_pendientes'] ?? 0 }}</h4>
                                    <small>Partidos Pendientes</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-line fa-2x mb-2"></i>
                                    <h4>{{ $estadisticasPublicas['promedio_goles_por_partido'] ?? 0 }}</h4>
                                    <small>Promedio Goles/Partido</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Equipo Más Goleador -->
    @if($estadisticasPublicas['equipo_mas_goleador'])
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-trophy me-2"></i>Equipo Más Goleador
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center">
                                    @if($estadisticasPublicas['equipo_mas_goleador']['equipo']->escudo_url)
                                        <img src="{{ $estadisticasPublicas['equipo_mas_goleador']['equipo']->escudo_url }}" 
                                             alt="{{ $estadisticasPublicas['equipo_mas_goleador']['equipo']->nombre }}" 
                                             class="me-3" style="width: 60px; height: 60px;">
                                    @else
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-shield-alt fa-2x text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="mb-1">{{ $estadisticasPublicas['equipo_mas_goleador']['equipo']->nombre }}</h4>
                                        <p class="text-muted mb-0">El equipo con más goles a favor en la competición</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="bg-success text-white rounded p-4">
                                    <h2 class="mb-0">{{ $estadisticasPublicas['equipo_mas_goleador']['goles'] }}</h2>
                                    <small>Goles a Favor</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Partido Más Goleado -->
    @if($estadisticasPublicas['partido_mas_goleado'])
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-fire me-2"></i>Partido Más Goleado
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="row align-items-center">
                                    <div class="col-md-5">
                                        <div class="d-flex align-items-center">
                                            @if($estadisticasPublicas['partido_mas_goleado']['partido']->equipoLocal->escudo_url)
                                                <img src="{{ $estadisticasPublicas['partido_mas_goleado']['partido']->equipoLocal->escudo_url }}" 
                                                     alt="{{ $estadisticasPublicas['partido_mas_goleado']['partido']->equipoLocal->nombre }}" 
                                                     class="me-2" style="width: 32px; height: 32px;">
                                            @endif
                                            <strong>{{ $estadisticasPublicas['partido_mas_goleado']['partido']->equipoLocal->nombre }}</strong>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <div class="bg-warning text-white rounded p-2">
                                            <h5 class="mb-0">{{ $estadisticasPublicas['partido_mas_goleado']['partido']->goles_local }} - {{ $estadisticasPublicas['partido_mas_goleado']['partido']->goles_visitante }}</h5>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="d-flex align-items-center justify-content-end">
                                            <strong>{{ $estadisticasPublicas['partido_mas_goleado']['partido']->equipoVisitante->nombre }}</strong>
                                            @if($estadisticasPublicas['partido_mas_goleado']['partido']->equipoVisitante->escudo_url)
                                                <img src="{{ $estadisticasPublicas['partido_mas_goleado']['partido']->equipoVisitante->escudo_url }}" 
                                                     alt="{{ $estadisticasPublicas['partido_mas_goleado']['partido']->equipoVisitante->nombre }}" 
                                                     class="ms-2" style="width: 32px; height: 32px;">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if($estadisticasPublicas['partido_mas_goleado']['partido']->fecha_hora)
                                    <p class="text-muted mt-2 mb-0">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $estadisticasPublicas['partido_mas_goleado']['partido']->fecha_hora->format('d/m/Y H:i') }}
                                    </p>
                                @endif
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="bg-warning text-white rounded p-4">
                                    <h2 class="mb-0">{{ $estadisticasPublicas['partido_mas_goleado']['total_goles'] }}</h2>
                                    <small>Goles Totales</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Estadísticas por Equipo -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>Estadísticas por Equipo
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Equipo</th>
                                    <th class="text-center">PJ</th>
                                    <th class="text-center">G</th>
                                    <th class="text-center">E</th>
                                    <th class="text-center">P</th>
                                    <th class="text-center">GF</th>
                                    <th class="text-center">GC</th>
                                    <th class="text-center">DG</th>
                                    <th class="text-center">Pts</th>
                                    <th class="text-center">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($competicion->equipos as $equipo)
                                    @php
                                        $partidosJugados = $competicion->partidos()
                                            ->where('estado', 'jugado')
                                            ->where(function($query) use ($equipo) {
                                                $query->where('equipo_local_id', $equipo->id)
                                                      ->orWhere('equipo_visitante_id', $equipo->id);
                                            })->count();
                                        
                                        $partidosGanados = $competicion->partidos()
                                            ->where('estado', 'jugado')
                                            ->where(function($query) use ($equipo) {
                                                $query->where(function($q) use ($equipo) {
                                                    $q->where('equipo_local_id', $equipo->id)
                                                      ->whereRaw('goles_local > goles_visitante');
                                                })->orWhere(function($q) use ($equipo) {
                                                    $q->where('equipo_visitante_id', $equipo->id)
                                                      ->whereRaw('goles_visitante > goles_local');
                                                });
                                            })->count();
                                        
                                        $partidosEmpatados = $competicion->partidos()
                                            ->where('estado', 'jugado')
                                            ->where(function($query) use ($equipo) {
                                                $query->where('equipo_local_id', $equipo->id)
                                                      ->orWhere('equipo_visitante_id', $equipo->id);
                                            })
                                            ->whereRaw('goles_local = goles_visitante')
                                            ->count();
                                        
                                        $partidosPerdidos = $partidosJugados - $partidosGanados - $partidosEmpatados;
                                        
                                        $golesFavor = $competicion->partidos()
                                            ->where('estado', 'jugado')
                                            ->where(function($query) use ($equipo) {
                                                $query->where('equipo_local_id', $equipo->id)
                                                      ->orWhere('equipo_visitante_id', $equipo->id);
                                            })
                                            ->sum(DB::raw('CASE 
                                                WHEN equipo_local_id = ' . $equipo->id . ' THEN goles_local 
                                                WHEN equipo_visitante_id = ' . $equipo->id . ' THEN goles_visitante 
                                                ELSE 0 END'));
                                        
                                        $golesContra = $competicion->partidos()
                                            ->where('estado', 'jugado')
                                            ->where(function($query) use ($equipo) {
                                                $query->where('equipo_local_id', $equipo->id)
                                                      ->orWhere('equipo_visitante_id', $equipo->id);
                                            })
                                            ->sum(DB::raw('CASE 
                                                WHEN equipo_local_id = ' . $equipo->id . ' THEN goles_visitante 
                                                WHEN equipo_visitante_id = ' . $equipo->id . ' THEN goles_local 
                                                ELSE 0 END'));
                                        
                                        $puntos = ($partidosGanados * 3) + ($partidosEmpatados * 1);
                                        $porcentaje = $partidosJugados > 0 ? round(($puntos / ($partidosJugados * 3)) * 100, 1) : 0;
                                    @endphp
                                    
                                    <tr>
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
                                        <td class="text-center">{{ $partidosJugados }}</td>
                                        <td class="text-center">{{ $partidosGanados }}</td>
                                        <td class="text-center">{{ $partidosEmpatados }}</td>
                                        <td class="text-center">{{ $partidosPerdidos }}</td>
                                        <td class="text-center">{{ $golesFavor }}</td>
                                        <td class="text-center">{{ $golesContra }}</td>
                                        <td class="text-center">
                                            <span class="{{ ($golesFavor - $golesContra) >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ ($golesFavor - $golesContra) >= 0 ? '+' : '' }}{{ $golesFavor - $golesContra }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <strong class="text-primary">{{ $puntos }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">{{ $porcentaje }}%</span>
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
        </div>
    </div>

    <!-- Gráfico de Goles por Jornada -->
    @if($competicion->partidos()->where('estado', 'jugado')->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-line me-2"></i>Evolución de Goles por Jornada
                        </h5>
                    </div>
                    <div class="card-body">
                        <canvas id="golesChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @endif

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
                        <a href="{{ route('public.competiciones.tabla-posiciones', $competicion) }}" class="btn btn-success">
                            <i class="fas fa-table me-2"></i>Ver Tabla de Posiciones
                        </a>
                        <a href="{{ route('public.competiciones.calendario', $competicion) }}" class="btn btn-info">
                            <i class="fas fa-calendar me-2"></i>Ver Calendario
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

@push('scripts')
@if($competicion->partidos()->where('estado', 'jugado')->count() > 0)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('golesChart').getContext('2d');
    
    // Datos de ejemplo - en una implementación real, estos datos vendrían del servidor
    const jornadas = @json($competicion->jornadas->pluck('nombre'));
    const golesPorJornada = @json($competicion->jornadas->map(function($jornada) {
        return $jornada->partidos()->where('estado', 'jugado')->sum(DB::raw('goles_local + goles_visitante'));
    }));
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: jornadas,
            datasets: [{
                label: 'Goles por Jornada',
                data: golesPorJornada,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Evolución de Goles por Jornada'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endif
@endpush
@endsection
