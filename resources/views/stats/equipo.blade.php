@extends('layouts.app')

@section('title', 'Estadísticas de ' . $equipo->nombre . ' - MyClub')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('stats.dashboard') }}">
            <i class="fas fa-chart-bar me-1"></i>Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-shield-alt me-1"></i>{{ $equipo->nombre }}
    </li>
@endsection

@section('sidebar')
    <x-sidebar :equipo="$equipo" />
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header del Equipo -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-5 text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <img src="{{ $equipo->escudo_url ?: asset('images/escudo-default.png') }}" alt="{{ $equipo->nombre }}" 
                                     class="rounded-circle me-3" style="width: 80px; height: 80px; object-fit: cover;">
                                <div>
                                    <h1 class="display-6 mb-2 fw-bold">{{ $equipo->nombre }}</h1>
                                    <p class="lead mb-0 opacity-90">Estadísticas detalladas del equipo</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-4 d-inline-block">
                                <i class="fas fa-chart-line fa-3x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas del Equipo -->
    <div class="row mb-4">
        <x-stats-card 
            title="Total Jugadores" 
            :value="$stats['total_jugadores']" 
            icon="fas fa-users" 
            color="primary" 
        />
        <x-stats-card 
            title="Jugadores Activos" 
            :value="$stats['jugadores_activos']" 
            icon="fas fa-user-check" 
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

    <!-- Gráficos del Equipo -->
    <div class="row mb-4">
        <!-- Distribución por Posición -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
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
            <div class="card h-100">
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
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-birthday-cake me-2"></i>Distribución por Edad
                    </h5>
                </div>
                <div class="card-body">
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

        <!-- Evolución de Plantillas -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>Evolución de Plantillas
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="evolucionChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Jugadores -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy me-2"></i>Top Jugadores
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($equipo->jugadores->take(6) as $jugador)
                            <div class="col-md-4 mb-3">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <img src="{{ $jugador->foto_url }}" alt="{{ $jugador->nombre_completo }}" 
                                                 class="rounded-circle" style="width: 60px; height: 60px; object-fit: cover;">
                                        </div>
                                        <h6 class="card-title">{{ $jugador->nombre_completo }}</h6>
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <small class="text-muted">Posición</small>
                                                <div class="fw-bold">{{ $jugador->posicion }}</div>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Edad</small>
                                                <div class="fw-bold">{{ $jugador->edad ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span class="badge bg-{{ $jugador->activo ? 'success' : 'secondary' }}">
                                                {{ $jugador->activo ? 'Activo' : 'Inactivo' }}
                                            </span>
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

    <!-- Plantillas Recientes -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clipboard-list me-2"></i>Plantillas Recientes
                    </h5>
                    <a href="{{ route('equipos.plantillas.index', $equipo) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-1"></i>Ver Todas
                    </a>
                </div>
                <div class="card-body">
                    @if($equipo->plantillas->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Formato</th>
                                        <th>Fecha Partido</th>
                                        <th>Rival</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($equipo->plantillas->take(5) as $plantilla)
                                        <tr>
                                            <td>
                                                <strong>{{ $plantilla->nombre }}</strong>
                                                @if($plantilla->descripcion)
                                                    <br><small class="text-muted">{{ Str::limit($plantilla->descripcion, 50) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-info">Fútbol {{ $plantilla->formato }}</span>
                                            </td>
                                            <td>
                                                @if($plantilla->fecha_partido)
                                                    {{ $plantilla->fecha_partido->format('d/m/Y') }}
                                                @else
                                                    <span class="text-muted">Sin fecha</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($plantilla->rival)
                                                    {{ $plantilla->rival }}
                                                @else
                                                    <span class="text-muted">Sin rival</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($plantilla->activa)
                                                    <span class="badge bg-success">Activa</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactiva</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('equipos.plantillas.show', [$equipo, $plantilla]) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                            <p>No hay plantillas creadas aún</p>
                            <a href="{{ route('equipos.plantillas.create', $equipo) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Crear Primera Plantilla
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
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
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Gráfico de Formatos
    const formatosCtx = document.getElementById('formatosChart').getContext('2d');
    new Chart(formatosCtx, {
        type: 'bar',
        data: {
            labels: @json(array_column($formatosStats, 'formato')),
            datasets: [{
                label: 'Cantidad',
                data: @json(array_column($formatosStats, 'cantidad')),
                backgroundColor: [
                    colors.primary,
                    colors.success,
                    colors.warning
                ],
                borderColor: [
                    colors.primary,
                    colors.success,
                    colors.warning
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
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
                    colors.danger
                ],
                borderColor: [
                    colors.primary,
                    colors.success,
                    colors.warning,
                    colors.info,
                    colors.danger
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Gráfico de Evolución
    const evolucionCtx = document.getElementById('evolucionChart').getContext('2d');
    new Chart(evolucionCtx, {
        type: 'line',
        data: {
            labels: @json(array_column($evolucionPlantillas, 'mes')),
            datasets: [{
                label: 'Plantillas Creadas',
                data: @json(array_column($evolucionPlantillas, 'cantidad')),
                borderColor: colors.primary,
                backgroundColor: colors.primary + '20',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
@endsection
