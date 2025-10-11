@extends('layouts.app')

@section('title', 'Historial de Plantillas - ' . $equipo->nombre)

@section('breadcrumbs')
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
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-history me-1"></i>Historial
    </li>
@endsection

@section('sidebar')
    <x-sidebar :equipo="$equipo" />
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
                                <img src="{{ $equipo->escudo_url ?: asset('images/escudo-default.png') }}" alt="{{ $equipo->nombre }}" 
                                     class="rounded-circle me-3" style="width: 80px; height: 80px; object-fit: cover;">
                                <div>
                                    <h1 class="display-6 mb-2 fw-bold">Historial de Plantillas</h1>
                                    <p class="lead mb-0 opacity-90">{{ $equipo->nombre }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-4 d-inline-block">
                                <i class="fas fa-history fa-3x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Rápidas -->
    <div class="row mb-4">
        @php
            $totalAcciones = $historial->total();
            $accionesPorTipo = $historial->groupBy('accion');
        @endphp
        
        <x-stats-card 
            title="Total Acciones" 
            :value="$totalAcciones" 
            icon="fas fa-list" 
            color="primary" 
        />
        <x-stats-card 
            title="Plantillas Creadas" 
            :value="$accionesPorTipo->get('creada', collect())->count()" 
            icon="fas fa-plus" 
            color="success" 
        />
        <x-stats-card 
            title="Plantillas Utilizadas" 
            :value="$accionesPorTipo->get('utilizada', collect())->count()" 
            icon="fas fa-play" 
            color="info" 
        />
        <x-stats-card 
            title="Plantillas Editadas" 
            :value="$accionesPorTipo->get('editada', collect())->count()" 
            icon="fas fa-edit" 
            color="warning" 
        />
    </div>

    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-filter me-2"></i>Filtros
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="accion" class="form-label">Acción</label>
                            <select class="form-select" id="accion" name="accion">
                                <option value="">Todas las acciones</option>
                                <option value="creada" {{ request('accion') == 'creada' ? 'selected' : '' }}>Creada</option>
                                <option value="activada" {{ request('accion') == 'activada' ? 'selected' : '' }}>Activada</option>
                                <option value="editada" {{ request('accion') == 'editada' ? 'selected' : '' }}>Editada</option>
                                <option value="utilizada" {{ request('accion') == 'utilizada' ? 'selected' : '' }}>Utilizada</option>
                                <option value="desactivada" {{ request('accion') == 'desactivada' ? 'selected' : '' }}>Desactivada</option>
                                <option value="eliminada" {{ request('accion') == 'eliminada' ? 'selected' : '' }}>Eliminada</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="usuario" class="form-label">Usuario</label>
                            <select class="form-select" id="usuario" name="usuario">
                                <option value="">Todos los usuarios</option>
                                @foreach($historial->pluck('user')->unique('id') as $usuario)
                                    <option value="{{ $usuario->id }}" {{ request('usuario') == $usuario->id ? 'selected' : '' }}>
                                        {{ $usuario->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="fecha_desde" class="form-label">Desde</label>
                            <input type="date" class="form-control" id="fecha_desde" name="fecha_desde" value="{{ request('fecha_desde') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="fecha_hasta" class="form-label">Hasta</label>
                            <input type="date" class="form-control" id="fecha_hasta" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i>Filtrar
                            </button>
                            <a href="{{ route('equipos.plantillas.historial.index', $equipo) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Limpiar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Historial -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>Historial de Actividades
                    </h5>
                    <div>
                        <a href="{{ route('equipos.plantillas.index', $equipo) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-clipboard-list me-1"></i>Ver Plantillas
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($historial->count() > 0)
                        <div class="timeline">
                            @foreach($historial as $item)
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-{{ $item->color_accion }}">
                                        <i class="{{ $item->icono_accion }}"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="timeline-header">
                                            <h6 class="timeline-title">{{ $item->descripcion_accion }}</h6>
                                            <span class="timeline-time">{{ $item->fecha_accion->diffForHumans() }}</span>
                                        </div>
                                        <div class="timeline-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p class="mb-1">
                                                        <strong>Plantilla:</strong> 
                                                        <a href="{{ route('equipos.plantillas.show', [$equipo, $item->plantilla]) }}" class="text-decoration-none">
                                                            {{ $item->plantilla->nombre }}
                                                        </a>
                                                    </p>
                                                    <p class="mb-1">
                                                        <strong>Usuario:</strong> {{ $item->user->name }}
                                                    </p>
                                                    @if($item->partido)
                                                        <p class="mb-1">
                                                            <strong>Partido:</strong> {{ $item->partido->titulo }}
                                                        </p>
                                                    @endif
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="mb-1">
                                                        <strong>Fecha:</strong> {{ $item->fecha_accion->format('d/m/Y H:i') }}
                                                    </p>
                                                    <p class="mb-1">
                                                        <strong>Formato:</strong> Fútbol {{ $item->plantilla->formato }}
                                                    </p>
                                                    <p class="mb-0">
                                                        <strong>Estado:</strong> 
                                                        <span class="badge bg-{{ $item->plantilla->activa ? 'success' : 'secondary' }}">
                                                            {{ $item->plantilla->activa ? 'Activa' : 'Inactiva' }}
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                            
                                            @if($item->datos_anteriores || $item->datos_nuevos)
                                                <div class="mt-3">
                                                    <button class="btn btn-outline-info btn-sm" type="button" data-bs-toggle="collapse" 
                                                            data-bs-target="#detalles-{{ $item->id }}" aria-expanded="false">
                                                        <i class="fas fa-info-circle me-1"></i>Ver Detalles
                                                    </button>
                                                    <div class="collapse mt-2" id="detalles-{{ $item->id }}">
                                                        <div class="card card-body">
                                                            @if($item->datos_anteriores)
                                                                <h6>Datos Anteriores:</h6>
                                                                <pre class="small">{{ json_encode($item->datos_anteriores, JSON_PRETTY_PRINT) }}</pre>
                                                            @endif
                                                            @if($item->datos_nuevos)
                                                                <h6>Datos Nuevos:</h6>
                                                                <pre class="small">{{ json_encode($item->datos_nuevos, JSON_PRETTY_PRINT) }}</pre>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Paginación -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $historial->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-history fa-3x mb-3"></i>
                            <p>No hay historial de actividades para este equipo</p>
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

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 12px;
    border: 3px solid white;
    box-shadow: 0 0 0 3px #dee2e6;
}

.timeline-content {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.timeline-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 15px;
}

.timeline-title {
    margin: 0;
    color: #495057;
}

.timeline-time {
    color: #6c757d;
    font-size: 0.875rem;
}

.timeline-body {
    color: #6c757d;
}
</style>
@endsection
