@extends('layouts.app')

@section('title', 'Jornadas - ' . $competicion->nombre)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-calendar-alt me-2"></i>Jornadas
                    </h1>
                    <p class="text-muted mb-0">{{ $competicion->nombre }}</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.competiciones.show', $competicion) }}" class="btn btn-info">
                        <i class="fas fa-eye me-2"></i>Ver Competición
                    </a>
                    <a href="{{ route('admin.competiciones.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>
                </div>
            </div>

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

            <!-- Información de la Competición -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="mb-1">{{ $competicion->nombre }}</h5>
                                    <p class="mb-0">{{ $competicion->descripcion }}</p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <h4 class="mb-0">{{ $jornadas->count() }}</h4>
                                            <small>Jornadas</small>
                                        </div>
                                        <div class="col-4">
                                            <h4 class="mb-0">{{ $jornadas->where('estado', 'finalizada')->count() }}</h4>
                                            <small>Finalizadas</small>
                                        </div>
                                        <div class="col-4">
                                            <h4 class="mb-0">{{ $jornadas->where('estado', 'en_curso')->count() }}</h4>
                                            <small>En Curso</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($jornadas->count() > 0)
                <div class="row">
                    @foreach($jornadas as $jornada)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card shadow h-100 border-{{ $jornada->estado === 'finalizada' ? 'success' : ($jornada->estado === 'en_curso' ? 'warning' : 'secondary') }}">
                                <div class="card-header bg-{{ $jornada->estado === 'finalizada' ? 'success' : ($jornada->estado === 'en_curso' ? 'warning' : 'secondary') }} text-white">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">{{ $jornada->nombre_completo }}</h6>
                                        <span class="badge bg-light text-dark">{{ $jornada->estado_formateado }}</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Período:</strong>
                                        <p class="text-muted mb-0">
                                            {{ $jornada->fecha_inicio->format('d/m/Y') }} - {{ $jornada->fecha_fin->format('d/m/Y') }}
                                        </p>
                                    </div>
                                    
                                    @if($jornada->descripcion)
                                        <div class="mb-3">
                                            <strong>Descripción:</strong>
                                            <p class="text-muted mb-0">{{ $jornada->descripcion }}</p>
                                        </div>
                                    @endif
                                    
                                    <div class="mb-3">
                                        <strong>Partidos:</strong>
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <div class="bg-light rounded p-2">
                                                    <h6 class="mb-0">{{ $jornada->partidos->count() }}</h6>
                                                    <small class="text-muted">Total</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="bg-success text-white rounded p-2">
                                                    <h6 class="mb-0">{{ $jornada->partidos->where('estado', 'jugado')->count() }}</h6>
                                                    <small>Jugados</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="bg-warning text-white rounded p-2">
                                                    <h6 class="mb-0">{{ $jornada->partidos->where('estado', 'pendiente')->count() }}</h6>
                                                    <small>Pendientes</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if($jornada->partidos->count() > 0)
                                        <div class="mb-3">
                                            <div class="progress" style="height: 20px;">
                                                @php
                                                    $totalPartidos = $jornada->partidos->count();
                                                    $partidosJugados = $jornada->partidos->where('estado', 'jugado')->count();
                                                    $porcentaje = $totalPartidos > 0 ? ($partidosJugados / $totalPartidos) * 100 : 0;
                                                @endphp
                                                <div class="progress-bar bg-success" 
                                                     role="progressbar" 
                                                     style="width: {{ $porcentaje }}%"
                                                     aria-valuenow="{{ $partidosJugados }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="{{ $totalPartidos }}">
                                                    {{ round($porcentaje, 1) }}%
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <!-- Indicadores de tiempo -->
                                    <div class="mb-3">
                                        @if($jornada->es_hoy)
                                            <span class="badge bg-info">Hoy</span>
                                        @elseif($jornada->es_proxima)
                                            <span class="badge bg-warning">Próxima</span>
                                        @elseif($jornada->fecha_inicio->isPast())
                                            <span class="badge bg-secondary">Pasada</span>
                                        @endif
                                        
                                        @if($jornada->dias_hasta_inicio > 0)
                                            <span class="badge bg-light text-dark">
                                                {{ $jornada->dias_hasta_inicio }} días
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('admin.competiciones.jornadas.show', [$competicion, $jornada]) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye me-1"></i>Ver
                                        </a>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.competiciones.jornadas.edit', [$competicion, $jornada]) }}" 
                                               class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($jornada->estado === 'pendiente' && $jornada->puedeComenzar())
                                                <form action="{{ route('admin.jornadas.marcar-en-curso', [$competicion, $jornada]) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success" 
                                                            title="Marcar como en curso">
                                                        <i class="fas fa-play"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            @if($jornada->estado === 'en_curso' && $jornada->estaCompleta())
                                                <form action="{{ route('admin.jornadas.marcar-finalizada', [$competicion, $jornada]) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success" 
                                                            title="Marcar como finalizada">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-calendar-alt text-muted" style="font-size: 4rem;"></i>
                    </div>
                    <h5 class="text-muted">No hay jornadas</h5>
                    <p class="text-muted">Las jornadas se generan automáticamente cuando hay suficientes equipos inscritos</p>
                    
                    @if($competicion->puedeGenerarJornadas())
                        <form action="{{ route('admin.competiciones.generar-jornadas', $competicion) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-primary" 
                                    onclick="return confirm('¿Generar jornadas automáticamente?')">
                                <i class="fas fa-calendar-plus me-2"></i>Generar Jornadas
                            </button>
                        </form>
                    @else
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Se necesitan al menos {{ $competicion->min_equipos }} equipos inscritos para generar jornadas.
                            Actualmente hay {{ $competicion->equipos->count() }} equipos inscritos.
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
