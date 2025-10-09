@extends('layouts.app')

@section('title', $jugador->nombre_completo . ' - MyClub')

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
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-user me-1"></i>{{ $jugador->nombre_completo }}
    </li>
@endsection

@section('sidebar')
    <x-sidebar :equipo="$equipo" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>{{ $jugador->nombre_completo }}</h4>
                    <div>
                        <a href="{{ route('equipos.jugadores.index', $equipo) }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        <a href="{{ route('equipos.jugadores.edit', [$equipo, $jugador]) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            @if($jugador->foto)
                                <img src="{{ base64_encode(Storage::disk('public')->get('storage/' . $jugador->foto)) }}" alt="Foto de {{ $jugador->nombre_completo }}" 
                                     class="img-fluid rounded mb-3" style="max-height: 300px;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 300px;">
                                    <i class="fas fa-user fa-4x text-muted"></i>
                                </div>
                            @endif
                            
                            <div class="mb-3">
                                <span class="badge bg-primary fs-6">{{ $jugador->posicion }}</span>
                                @if($jugador->numero_camiseta)
                                    <span class="badge bg-secondary fs-6">#{{ $jugador->numero_camiseta }}</span>
                                @endif
                                @if(!$jugador->activo)
                                    <span class="badge bg-warning fs-6">Inactivo</span>
                                @endif
                            </div>
                            
                            <div class="btn-group w-100">
                                <a href="{{ route('equipos.jugadores.edit', [$equipo, $jugador]) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <form action="{{ route('equipos.jugadores.toggle-status', [$equipo, $jugador]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-{{ $jugador->activo ? 'warning' : 'success' }}">
                                        <i class="fas fa-{{ $jugador->activo ? 'pause' : 'play' }}"></i> 
                                        {{ $jugador->activo ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>
                                <form action="{{ route('equipos.jugadores.destroy', [$equipo, $jugador]) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirmDelete('¿Estás seguro de que quieres eliminar este jugador?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <h5>Información Personal</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Nombre Completo</label>
                                        <div class="fw-bold">{{ $jugador->nombre_completo }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Posición</label>
                                        <div class="fw-bold">{{ $jugador->posicion }}</div>
                                    </div>
                                </div>
                                @if($jugador->fecha_nacimiento)
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Fecha de Nacimiento</label>
                                            <div class="fw-bold">{{ $jugador->fecha_nacimiento->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                @endif
                                @if($jugador->edad)
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Edad</label>
                                            <div class="fw-bold">{{ $jugador->edad }} años</div>
                                        </div>
                                    </div>
                                @endif
                                @if($jugador->nacionalidad)
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Nacionalidad</label>
                                            <div class="fw-bold">{{ $jugador->nacionalidad }}</div>
                                        </div>
                                    </div>
                                @endif
                                @if($jugador->pie_dominante)
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Pie Dominante</label>
                                            <div class="fw-bold">{{ $jugador->pie_dominante }}</div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <h5>Características Físicas</h5>
                            <div class="row mb-4">
                                @if($jugador->altura)
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Altura</label>
                                            <div class="fw-bold">{{ $jugador->altura }} metros</div>
                                        </div>
                                    </div>
                                @endif
                                @if($jugador->peso)
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Peso</label>
                                            <div class="fw-bold">{{ $jugador->peso }} kg</div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @if($jugador->biografia)
                                <h5>Biografía</h5>
                                <div class="mb-4">
                                    <p class="text-muted">{{ $jugador->biografia }}</p>
                                </div>
                            @endif

                            <h5>Información del Equipo</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Equipo</label>
                                        <div class="fw-bold">
                                            <a href="{{ route('equipos.show', $equipo) }}" class="text-decoration-none">
                                                {{ $equipo->nombre }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Estado</label>
                                        <div class="fw-bold">
                                            @if($jugador->activo)
                                                <span class="text-success">Activo</span>
                                            @else
                                                <span class="text-warning">Inactivo</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
