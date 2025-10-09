@extends('layouts.app')

@section('title', 'Importar Jugadores - ' . $equipo->nombre)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.index') }}">
            <i class="fas fa-shield-alt me-1"></i>Mis Equipos
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.show', $equipo) }}">
            <i class="fas fa-shield-alt me-1"></i>{{ $equipo->nombre }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.jugadores.index', $equipo) }}">
            <i class="fas fa-users me-1"></i>Jugadores
        </a>
    </li>
    <li class="breadcrumb-item active">
        <i class="fas fa-file-excel me-1"></i>Importar Excel
    </li>
@endsection

@section('sidebar')
    <x-sidebar :equipo="$equipo" />
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-file-excel me-2"></i>Importar Jugadores desde Excel
                </h5>
            </div>
            <div class="card-body">
                <!-- Información y plantilla -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Instrucciones:</h6>
                            <ul class="mb-0">
                                <li>Descarga la plantilla de ejemplo para ver el formato correcto</li>
                                <li>Completa los datos de los jugadores en Excel</li>
                                <li>Sube el archivo Excel para importar los jugadores</li>
                                <li>Los números de camiseta deben ser únicos en el equipo</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-grid">
                            <a href="{{ route('equipos.jugadores.import.plantilla', $equipo) }}" 
                               class="btn btn-success">
                                <i class="fas fa-download me-2"></i>Descargar Plantilla
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Formulario de importación -->
                <form action="{{ route('equipos.jugadores.import.store', $equipo) }}" 
                      method="POST" 
                      enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="archivo" class="form-label">Archivo Excel</label>
                                <input type="file" 
                                       class="form-control @error('archivo') is-invalid @enderror" 
                                       id="archivo" 
                                       name="archivo" 
                                       accept=".xlsx,.xls"
                                       required>
                                @error('archivo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Formatos permitidos: .xlsx, .xls (máximo 10MB)
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload me-2"></i>Importar Jugadores
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Historial de importaciones -->
@if($importaciones->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>Historial de Importaciones
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Archivo</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Progreso</th>
                                <th>Resultado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($importaciones as $importacion)
                            <tr>
                                <td>
                                    <i class="fas fa-file-excel text-success me-2"></i>
                                    {{ $importacion->archivo_nombre }}
                                </td>
                                <td>{{ $importacion->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @switch($importacion->estado)
                                        @case('procesando')
                                            <span class="badge bg-warning">
                                                <i class="fas fa-spinner fa-spin me-1"></i>Procesando
                                            </span>
                                            @break
                                        @case('completado')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>Completado
                                            </span>
                                            @break
                                        @case('error')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times me-1"></i>Error
                                            </span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    @if($importacion->total_filas > 0)
                                        {{ $importacion->filas_procesadas }} / {{ $importacion->total_filas }}
                                        <div class="progress mt-1" style="height: 6px;">
                                            <div class="progress-bar" 
                                                 style="width: {{ ($importacion->filas_procesadas / $importacion->total_filas) * 100 }}%">
                                            </div>
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($importacion->estado === 'completado')
                                        <span class="text-success">
                                            <i class="fas fa-user-plus me-1"></i>
                                            {{ $importacion->jugadores_creados }} jugadores creados
                                        </span>
                                        @if($importacion->errores > 0)
                                            <br><span class="text-warning">
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                {{ $importacion->errores }} errores
                                            </span>
                                        @endif
                                    @elseif($importacion->estado === 'error')
                                        <span class="text-danger">
                                            <i class="fas fa-times me-1"></i>
                                            {{ $importacion->errores }} errores
                                        </span>
                                    @else
                                        <span class="text-muted">Procesando...</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('equipos.jugadores.import.show', [$equipo, $importacion]) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Paginación -->
                <div class="d-flex justify-content-center">
                    {{ $importaciones->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
