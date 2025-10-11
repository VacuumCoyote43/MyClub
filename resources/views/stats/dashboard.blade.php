@extends('layouts.app')

@section('title', 'Dashboard de Estadísticas - MyClub')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-chart-bar me-1"></i>Dashboard de Estadísticas
    </li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-5 text-center text-white">
                    <h1 class="display-5 mb-3 fw-bold">
                        <i class="fas fa-chart-bar me-3 text-warning"></i>Dashboard de Estadísticas
                    </h1>
                    <p class="lead mb-0 opacity-90">Análisis completo de tus equipos y plantillas</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="row mb-4">
        <x-stats-card 
            title="Total Equipos" 
            :value="$stats['total_equipos']" 
            icon="fas fa-shield-alt" 
            color="primary" 
        />
        <x-stats-card 
            title="Total Jugadores" 
            :value="$stats['total_jugadores']" 
            icon="fas fa-users" 
            color="success" 
        />
        <x-stats-card 
            title="Total Plantillas" 
            :value="$stats['total_plantillas']" 
            icon="fas fa-clipboard-list" 
            color="warning" 
        />
        <x-stats-card 
            title="Plantillas Activas" 
            :value="$stats['plantillas_activas']" 
            icon="fas fa-star" 
            color="info" 
        />
    </div>

    <!-- Gráficos -->
    <div class="row mb-4">
        <!-- Distribución por Posición -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 stats-chart-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>Distribución por Posición
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="posicionesChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Distribución por Formato -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 stats-chart-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clipboard-list me-2"></i>Distribución por Formato
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="formatosChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Distribución por Edad -->
        <div class="col-md-6 mb-4">
            <div class="card stats-chart-card" style="height: 450px !important;">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-birthday-cake me-2"></i>Distribución por Edad
                    </h5>
                </div>
                <div class="card-body"  style="height: 400px;">
                    <canvas id="edadChart" height="300"></canvas>
                    <div class="mt-3">
                        <div class="row text-center">
                            <div class="col-4">
                                <small class="text-muted">Promedio</small>
                                <div class="fw-bold text-primary">{{ $edadStats['promedio'] }} años</div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Mínima</small>
                                <div class="fw-bold text-success">{{ $edadStats['minima'] }} años</div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Máxima</small>
                                <div class="fw-bold text-warning">{{ $edadStats['maxima'] }} años</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Plantillas Más Populares -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 stats-chart-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy me-2"></i>Plantillas Más Populares
                    </h5>
                </div>
                <div class="card-body">
                    @if(count($plantillasPopulares) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($plantillasPopulares as $plantilla)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $plantilla['nombre'] }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $plantilla['formato'] }}</small>
                                    </div>
                                    <span class="badge bg-primary rounded-pill">{{ $plantilla['cantidad'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                            <p>No hay plantillas creadas aún</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Mis Equipos -->
    @if(Auth::user()->equipos()->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-shield-alt me-2"></i>Mis Equipos
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach(Auth::user()->equipos as $equipo)
                                <div class="col-md-4 mb-3">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body text-center">
                                            <div class="mb-3">
                                                
                                                <img src="{{ $equipo->escudo_url ?: asset('images/escudo-default.png') }}" alt="{{ $equipo->nombre }}" 
                                                     class="rounded-circle" style="width: 60px; height: 60px; object-fit: cover;">
                                            </div>
                                            <h6 class="card-title">{{ $equipo->nombre }}</h6>
                                            <div class="row text-center">
                                                <div class="col-6">
                                                    <small class="text-muted">Jugadores</small>
                                                    <div class="fw-bold">{{ $equipo->jugadores->count() }}</div>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">Plantillas</small>
                                                    <div class="fw-bold">{{ $equipo->plantillas->count() }}</div>
                                                </div>
                                            </div>
                                            <div class="mt-3">
                                                <a href="{{ route('stats.equipo', $equipo) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-chart-line me-1"></i>Ver Estadísticas
                                                </a>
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
    @endif
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script type="module">
document.addEventListener('DOMContentLoaded', function() {
    // Colores para los gráficos
    const colors = {
        primary: '#007bff',
        success: '#28a745',
        warning: '#ffc107',
        info: '#17a2b8',
        danger: '#dc3545',
        secondary: '#6c757d'
    };

    // Gráfico de Posiciones
    const posicionesCtx = document.getElementById('posicionesChart').getContext('2d');
    new Chart(posicionesCtx, {
        type: 'doughnut',
        data: {
            labels: @json(array_column($posicionesStats, 'posicion')),
            datasets: [{
                data: @json(array_column($posicionesStats, 'cantidad')),
                backgroundColor: [
                    colors.primary,
                    colors.success,
                    colors.warning,
                    colors.info
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            aspectRatio: 1,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            layout: {
                padding: {
                    top: 10,
                    bottom: 10,
                    left: 10,
                    right: 10
                }
            }
        }
    });

    // Gráfico de Formatos
    const formatosCtx = document.getElementById('formatosChart').getContext('2d');
    new Chart(formatosCtx, {
        type: 'doughnut',
        data: {
            labels: @json(array_column($formatosStats, 'formato')),
            datasets: [{
                data: @json(array_column($formatosStats, 'cantidad')),
                backgroundColor: [
                    colors.success,
                    colors.warning,
                    colors.info,
                    colors.danger,
                    colors.secondary
                ],
                borderWidth: 3,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            aspectRatio: 1,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            layout: {
                padding: {
                    top: 10,
                    bottom: 10,
                    left: 10,
                    right: 10
                }
            }
        }
    });

    // Gráfico de Edad
    const edadCtx = document.getElementById('edadChart').getContext('2d');
    new Chart(edadCtx, {
        type: 'bar',
        data: {
            labels: @json(array_keys($edadStats['distribucion'])),
            datasets: [{
                label: 'Jugadores',
                data: @json(array_values($edadStats['distribucion'])),
                backgroundColor: [
                    colors.primary,
                    colors.success,
                    colors.warning,
                    colors.info,
                    colors.danger,
                    colors.secondary
                ],
                borderColor: [
                    colors.primary,
                    colors.success,
                    colors.warning,
                    colors.info,
                    colors.danger,
                    colors.secondary
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            aspectRatio: 2,
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                },
                y: {
                    ticks: {
                        font: {
                            size: 12
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            layout: {
                padding: {
                    top: 10,
                    bottom: 10,
                    left: 10,
                    right: 10
                }
            }
        }
    });
});
</script>
@endsection
