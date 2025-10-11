@extends('layouts.app')

@section('title', 'Gestor Maestro de Base de Datos')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.users.index') }}">Administración</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Gestor de Base de Datos</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-5 text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-database fa-3x text-warning"></i>
                                </div>
                                <div>
                                    <h1 class="display-6 mb-2 fw-bold">Gestor Maestro de Base de Datos</h1>
                                    <p class="lead mb-0 opacity-90">Administra todas las tablas y registros de la base de datos</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-4 d-inline-block">
                                <i class="fas fa-cogs fa-3x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas -->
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

    <!-- Estadísticas Generales -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $tables->count() }}</h4>
                            <p class="card-text">Tablas</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-table fa-2x"></i>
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
                            <h4 class="card-title">{{ $tables->sum('count') }}</h4>
                            <p class="card-text">Total Registros</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-list fa-2x"></i>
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
                            <h4 class="card-title">{{ number_format($tables->sum('size'), 2) }} MB</h4>
                            <p class="card-text">Tamaño Total</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-hdd fa-2x"></i>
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
                            <h4 class="card-title">{{ $tables->where('count', '>', 0)->count() }}</h4>
                            <p class="card-text">Tablas con Datos</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-database fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Tablas -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>Tablas de la Base de Datos
                    </h5>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary btn-sm" onclick="refreshTables()">
                            <i class="fas fa-sync-alt"></i> Actualizar
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($tables->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Tabla</th>
                                        <th>Registros</th>
                                        <th>Tamaño</th>
                                        <th>Creada</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tables as $table)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-table text-primary me-2"></i>
                                                    <strong>{{ $table['name'] }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $table['count'] > 0 ? 'success' : 'secondary' }}">
                                                    {{ number_format($table['count']) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $table['size'] }} MB</span>
                                            </td>
                                            <td>
                                                <span class="text-muted">
                                                    {{ $table['created_at'] ? \Carbon\Carbon::parse($table['created_at'])->format('d/m/Y') : 'N/A' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('admin.database.show', $table['name']) }}" 
                                                       class="btn btn-outline-primary" title="Ver registros">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.database.table-info', $table['name']) }}" 
                                                       class="btn btn-outline-info" title="Información de la tabla">
                                                        <i class="fas fa-info-circle"></i>
                                                    </a>
                                                    @if($table['count'] > 0)
                                                        <a href="{{ route('admin.database.create', $table['name']) }}" 
                                                           class="btn btn-outline-success" title="Crear registro">
                                                            <i class="fas fa-plus"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-database fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No se encontraron tablas</h5>
                            <p class="text-muted">No hay tablas disponibles en la base de datos.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module">
function refreshTables() {
    window.location.reload();
}

// Auto-refresh cada 30 segundos
setInterval(function() {
    // Solo actualizar si no hay modales abiertos
    if (!document.querySelector('.modal.show')) {
        location.reload();
    }
}, 30000);
</script>
@endsection
