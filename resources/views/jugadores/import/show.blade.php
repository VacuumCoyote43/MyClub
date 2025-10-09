@extends('layouts.app')

@section('title', 'Detalles Importación - ' . $equipo->nombre)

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
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.jugadores.import.index', $equipo) }}">
            <i class="fas fa-file-excel me-1"></i>Importar Excel
        </a>
    </li>
    <li class="breadcrumb-item active">
        <i class="fas fa-eye me-1"></i>Detalles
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
                    <i class="fas fa-file-excel me-2"></i>Detalles de Importación
                </h5>
            </div>
            <div class="card-body">
                <!-- Información general -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Información del Archivo</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Archivo:</strong></td>
                                <td>
                                    <i class="fas fa-file-excel text-success me-2"></i>
                                    {{ $importacion->archivo_nombre }}
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Fecha:</strong></td>
                                <td>{{ $importacion->created_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Usuario:</strong></td>
                                <td>{{ $importacion->user->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Estado:</strong></td>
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
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Estadísticas</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Total Filas:</strong></td>
                                <td>{{ $importacion->total_filas }}</td>
                            </tr>
                            <tr>
                                <td><strong>Procesadas:</strong></td>
                                <td>{{ $importacion->filas_procesadas }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jugadores Creados:</strong></td>
                                <td class="text-success">{{ $importacion->jugadores_creados }}</td>
                            </tr>
                            <tr>
                                <td><strong>Errores:</strong></td>
                                <td class="text-danger">{{ $importacion->errores }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Barra de progreso -->
                @if($importacion->total_filas > 0)
                <div class="mb-4">
                    <h6>Progreso</h6>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar 
                            @if($importacion->estado === 'completado') bg-success
                            @elseif($importacion->estado === 'error') bg-danger
                            @else bg-warning @endif" 
                             style="width: {{ ($importacion->filas_procesadas / $importacion->total_filas) * 100 }}%">
                            {{ round(($importacion->filas_procesadas / $importacion->total_filas) * 100, 1) }}%
                        </div>
                    </div>
                </div>
                @endif

                <!-- Errores detallados -->
                @if($importacion->errores_detalle && count($importacion->errores_detalle) > 0)
                <div class="mb-4">
                    <h6 class="text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Errores Encontrados
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Fila</th>
                                    <th>Errores</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($importacion->errores_detalle as $index => $error)
                                <tr>
                                    <td class="text-center">
                                        @if(isset($error['fila']))
                                            <span class="badge bg-danger">{{ $error['fila'] }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset($error['errores']))
                                            @if(is_array($error['errores']))
                                                <ul class="mb-0">
                                                    @foreach($error['errores'] as $mensaje)
                                                        <li class="text-danger">{{ $mensaje }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <span class="text-danger">{{ $error['errores'] }}</span>
                                            @endif
                                        @elseif(isset($error['error']))
                                            <span class="text-danger">{{ $error['error'] }}</span>
                                        @else
                                            <span class="text-danger">Error desconocido</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                <!-- Resumen final -->
                @if($importacion->estado === 'completado')
                <div class="alert alert-success">
                    <h6><i class="fas fa-check-circle me-2"></i>Importación Completada</h6>
                    <p class="mb-0">
                        Se procesaron {{ $importacion->filas_procesadas }} filas y se crearon 
                        <strong>{{ $importacion->jugadores_creados }}</strong> jugadores.
                        @if($importacion->errores > 0)
                            Se encontraron <strong>{{ $importacion->errores }}</strong> errores que impidieron 
                            la creación de algunos jugadores.
                        @endif
                    </p>
                </div>
                @elseif($importacion->estado === 'error')
                <div class="alert alert-danger">
                    <h6><i class="fas fa-times-circle me-2"></i>Error en la Importación</h6>
                    <p class="mb-0">
                        La importación falló con {{ $importacion->errores }} errores. 
                        Revisa los detalles de los errores arriba y corrige el archivo Excel.
                    </p>
                </div>
                @else
                <div class="alert alert-warning">
                    <h6><i class="fas fa-spinner fa-spin me-2"></i>Procesando</h6>
                    <p class="mb-0">
                        La importación está en proceso. Se han procesado {{ $importacion->filas_procesadas }} 
                        de {{ $importacion->total_filas }} filas.
                    </p>
                </div>
                @endif

                <!-- Acciones -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('equipos.jugadores.import.index', $equipo) }}" 
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>
                    
                    @if($importacion->estado === 'completado' && $importacion->jugadores_creados > 0)
                    <a href="{{ route('equipos.jugadores.index', $equipo) }}" 
                       class="btn btn-success">
                        <i class="fas fa-users me-2"></i>Ver Jugadores
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
