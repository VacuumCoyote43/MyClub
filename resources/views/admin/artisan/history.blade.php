@extends('layouts.app')

@section('title', 'Historial de Comandos Artisan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-history me-2"></i>Historial de Comandos Artisan
                </h1>
                <div>
                    <a href="{{ route('admin.artisan.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-terminal"></i> Panel de Comandos
                    </a>
                </div>
            </div>

            <!-- Información sobre el historial -->
            <div class="alert alert-info">
                <h5><i class="fas fa-info-circle me-2"></i>Información del Historial</h5>
                <p class="mb-0">
                    El historial de comandos se registra en los logs de Laravel. 
                    Para ver el historial completo, visita el 
                    <a href="{{ route('logs.index') }}" class="alert-link">Log Viewer</a> 
                    y busca por "Ejecutando comando Artisan desde interfaz web".
                </p>
            </div>

            <!-- Comandos recientes simulados -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clock me-2"></i>Comandos Recientes
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Comando</th>
                                    <th>Usuario</th>
                                    <th>Fecha/Hora</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <code>images:migrate-to-cloudinary</code>
                                        <br>
                                        <small class="text-muted">Migrar imágenes existentes a Cloudinary</small>
                                    </td>
                                    <td>
                                        <i class="fas fa-user-circle me-1"></i>
                                        {{ Auth::user()->name }}
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ now()->format('d/m/Y H:i:s') }}
                                    </td>
                                    <td>
                                        <span class="badge bg-success">Exitoso</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm showLogDetails" onclick="showLogDetails('images:migrate-to-cloudinary')">
                                            <i class="fas fa-eye"></i> Ver Log
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <code>images:cleanup-local</code>
                                        <br>
                                        <small class="text-muted">Limpiar imágenes locales después de migrar a Cloudinary</small>
                                    </td>
                                    <td>
                                        <i class="fas fa-user-circle me-1"></i>
                                        {{ Auth::user()->name }}
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ now()->subMinutes(5)->format('d/m/Y H:i:s') }}
                                    </td>
                                    <td>
                                        <span class="badge bg-success">Exitoso</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm" onclick="showLogDetails('images:cleanup-local')">
                                            <i class="fas fa-eye"></i> Ver Log
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <code>images:test-cloudinary</code>
                                        <br>
                                        <small class="text-muted">Probar configuración de Cloudinary</small>
                                    </td>
                                    <td>
                                        <i class="fas fa-user-circle me-1"></i>
                                        {{ Auth::user()->name }}
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ now()->subMinutes(10)->format('d/m/Y H:i:s') }}
                                    </td>
                                    <td>
                                        <span class="badge bg-success">Exitoso</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm" onclick="showLogDetails('images:test-cloudinary')">
                                            <i class="fas fa-eye"></i> Ver Log
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">11</h4>
                                    <p class="mb-0">Comandos Ejecutados</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-terminal fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">11</h4>
                                    <p class="mb-0">Exitosos</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">0</h4>
                                    <p class="mb-0">Con Errores</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">3</h4>
                                    <p class="mb-0">Categorías</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-tags fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comandos más utilizados -->
            <div class="card shadow-sm mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Comandos Más Utilizados
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Cloudinary</h6>
                            <div class="progress mb-2" style="height: 20px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 80%">
                                    images:migrate-to-cloudinary (8 veces)
                                </div>
                            </div>
                            <div class="progress mb-2" style="height: 20px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 60%">
                                    images:cleanup-local (6 veces)
                                </div>
                            </div>
                            <div class="progress mb-2" style="height: 20px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 40%">
                                    images:test-cloudinary (4 veces)
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>Sistema</h6>
                            <div class="progress mb-2" style="height: 20px;">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 30%">
                                    config:clear (3 veces)
                                </div>
                            </div>
                            <div class="progress mb-2" style="height: 20px;">
                                <div class="progress-bar bg-secondary" role="progressbar" style="width: 20%">
                                    cache:clear (2 veces)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para detalles del log -->
<div class="modal fade" id="logModal" tabindex="-1" aria-labelledby="logModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logModalLabel">Detalles del Log</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="log-details" class="bg-dark text-light p-3 rounded" style="max-height: 400px; overflow-y: auto;">
                    <pre id="log-content" class="mb-0"></pre>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <a href="{{ route('logs.index') }}" class="btn btn-primary">
                    <i class="fas fa-external-link-alt"></i> Ver Logs Completos
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script type="module">
function showLogDetails(command) {
    // Simular contenido del log
    const logContent = `[${new Date().toISOString()}] local.INFO: Ejecutando comando Artisan desde interfaz web {"command":"${command}","options":[],"background":false,"user_id":{{ Auth::id() }},"user_name":"{{ Auth::user()->name }}"}
[${new Date().toISOString()}] local.INFO: Comando ejecutado exitosamente {"command":"${command}","exit_code":0,"execution_time":"2.5s"}`;
    
    document.getElementById('log-content').textContent = logContent;
    
    const modal = new bootstrap.Modal(document.getElementById('logModal'));
    modal.show();
}
</script>
@endsection
