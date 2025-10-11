@extends('layouts.app')

@section('title', 'Mis Competiciones')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-trophy me-2"></i>Mis Competiciones
                    </h1>
                    <p class="text-muted mb-0">Competiciones en las que participan tus equipos</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('entrenador.competiciones.calendario') }}" class="btn btn-info">
                        <i class="fas fa-calendar-alt me-2"></i>Ver Calendario
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($competiciones->count() > 0)
                <div class="row">
                    @foreach($competiciones as $competicion)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card shadow h-100">
                                <div class="card-header bg-primary text-white">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">{{ $competicion->nombre }}</h5>
                                        <span class="badge bg-light text-dark">{{ $competicion->tipo_formateado }}</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    @if($competicion->descripcion)
                                        <p class="card-text text-muted">{{ Str::limit($competicion->descripcion, 100) }}</p>
                                    @endif
                                    
                                    <div class="mb-3">
                                        <strong>Formato:</strong>
                                        <span class="badge bg-secondary ms-2">{{ $competicion->formato_formateado }}</span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>Mis Equipos:</strong>
                                        <div class="mt-2">
                                            @foreach($competicion->equipos as $equipo)
                                                @if($equipos->contains('id', $equipo->id))
                                                    <span class="badge bg-success me-1 mb-1">{{ $equipo->nombre }}</span>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                    
                                    <div class="row text-center mb-3">
                                        <div class="col-6">
                                            <div class="bg-light rounded p-2">
                                                <h6 class="mb-0">{{ $competicion->equipos->count() }}</h6>
                                                <small class="text-muted">Equipos</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="bg-light rounded p-2">
                                                <h6 class="mb-0">{{ $competicion->jornadas->count() }}</h6>
                                                <small class="text-muted">Jornadas</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if($competicion->fecha_inicio)
                                        <div class="mb-2">
                                            <strong>Inicio:</strong>
                                            <span class="ms-2">{{ $competicion->fecha_inicio->format('d/m/Y') }}</span>
                                        </div>
                                    @endif
                                    
                                    @if($competicion->fecha_fin)
                                        <div class="mb-2">
                                            <strong>Fin:</strong>
                                            <span class="ms-2">{{ $competicion->fecha_fin->format('d/m/Y') }}</span>
                                        </div>
                                    @endif
                                    
                                    <div class="mb-3">
                                        <strong>Estado:</strong>
                                        <span class="badge bg-{{ $competicion->color_estado }} ms-2">{{ ucfirst($competicion->estado) }}</span>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('entrenador.competiciones.show', $competicion) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>Ver Detalles
                                        </a>
                                        <a href="{{ route('entrenador.competiciones.calendario', ['competicion' => $competicion->id]) }}" class="btn btn-outline-info btn-sm">
                                            <i class="fas fa-calendar-alt me-1"></i>Calendario
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-trophy text-muted" style="font-size: 4rem;"></i>
                    </div>
                    <h5 class="text-muted">No participas en ninguna competición</h5>
                    <p class="text-muted">Tus equipos no están inscritos en ninguna competición activa</p>
                    <a href="{{ route('equipos.index') }}" class="btn btn-primary">
                        <i class="fas fa-users me-2"></i>Ver Mis Equipos
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
