@extends('layouts.app')

@section('title', $user->name . ' - Administración')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.users.index') }}">Administración</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">{{ $user->name }}</li>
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
                            <h1 class="display-6 mb-2 fw-bold">
                                <i class="fas fa-user me-3 text-warning"></i>{{ $user->name }}
                            </h1>
                            <p class="lead mb-0 opacity-90">{{ $user->email }}</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-4 d-inline-block">
                                <div class="avatar-lg text-white">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas del Usuario -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-users fa-2x text-primary mb-2"></i>
                    <h4 class="card-title">{{ $stats['equipos_propios'] }}</h4>
                    <p class="card-text text-muted">Equipos Propios</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-share-alt fa-2x text-info mb-2"></i>
                    <h4 class="card-title">{{ $stats['equipos_compartidos'] }}</h4>
                    <p class="card-text text-muted">Equipos Compartidos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-clipboard-list fa-2x text-warning mb-2"></i>
                    <h4 class="card-title">{{ $stats['plantillas_totales'] }}</h4>
                    <p class="card-text text-muted">Plantillas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-futbol fa-2x text-success mb-2"></i>
                    <h4 class="card-title">{{ $stats['jugadores_totales'] }}</h4>
                    <p class="card-text text-muted">Jugadores</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Información del Usuario -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Información del Usuario
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nombre Completo:</label>
                                <p class="form-control-plaintext">{{ $user->name }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Correo Electrónico:</label>
                                <p class="form-control-plaintext">
                                    <i class="fas fa-envelope me-2 text-primary"></i>
                                    {{ $user->email }}
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Rol:</label>
                                <p class="form-control-plaintext">
                                    <span class="badge bg-{{ \App\Helpers\RoleHelper::getRoleColor($user->role) }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Estado:</label>
                                <p class="form-control-plaintext">
                                    @if($user->is_active)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Activo
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>Inactivo
                                        </span>
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Último Acceso:</label>
                                <p class="form-control-plaintext">
                                    @if($user->last_login_at)
                                        <i class="fas fa-clock me-2 text-primary"></i>
                                        {{ $user->last_login_at->format('d/m/Y H:i') }}
                                        <br><small class="text-muted">{{ $user->last_login_at->diffForHumans() }}</small>
                                    @else
                                        <span class="text-muted">Nunca ha iniciado sesión</span>
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Fecha de Registro:</label>
                                <p class="form-control-plaintext">
                                    <i class="fas fa-calendar me-2 text-primary"></i>
                                    {{ $user->created_at->format('d/m/Y H:i') }}
                                    <br><small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Equipos Propios -->
            @if($user->equipos->count() > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-users me-2"></i>Equipos Propios
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($user->equipos as $equipo)
                                <div class="col-md-6 mb-3">
                                    <div class="card border">
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $equipo->nombre }}</h6>
                                            <p class="card-text text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                Creado: {{ $equipo->created_at->format('d/m/Y') }}
                                            </p>
                                            <div class="d-flex justify-content-between">
                                                <small class="text-muted">
                                                    <i class="fas fa-clipboard-list me-1"></i>
                                                    {{ $equipo->plantillas->count() }} plantillas
                                                </small>
                                                <small class="text-muted">
                                                    <i class="fas fa-futbol me-1"></i>
                                                    {{ $equipo->jugadores->count() }} jugadores
                                                </small>
                                            </div>
                                            <div class="mt-2">
                                                <a href="{{ route('equipos.show', $equipo) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye me-1"></i>Ver Equipo
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- Equipos Compartidos -->
            @if($user->equiposCompartidos->count() > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-share-alt me-2"></i>Equipos Compartidos
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($user->equiposCompartidos as $equipo)
                                <div class="col-md-6 mb-3">
                                    <div class="card border">
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $equipo->nombre }}</h6>
                                            <p class="card-text text-muted">
                                                <span class="badge bg-{{ \App\Helpers\RoleHelper::getRoleColor($equipo->pivot->role) }}">
                                                    {{ ucfirst($equipo->pivot->role) }}
                                                </span>
                                            </p>
                                            <div class="d-flex justify-content-between">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    Unido: {{ $equipo->pivot->joined_at->format('d/m/Y') }}
                                                </small>
                                            </div>
                                            <div class="mt-2">
                                                <a href="{{ route('equipos.show', $equipo) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye me-1"></i>Ver Equipo
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
        
        <div class="col-md-4">
            <!-- Acciones -->
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-cogs me-2"></i>Acciones
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>Editar Usuario
                        </a>
                        
                        <!-- Toggle Status -->
                        <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-{{ $user->is_active ? 'secondary' : 'success' }} w-100"
                                    onclick="return confirm('¿{{ $user->is_active ? 'Desactivar' : 'Activar' }} este usuario?')">
                                <i class="fas fa-{{ $user->is_active ? 'pause' : 'play' }} me-1"></i>
                                {{ $user->is_active ? 'Desactivar' : 'Activar' }}
                            </button>
                        </form>
                        
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Volver a Lista
                        </a>
                        
                        <!-- Delete -->
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                              onsubmit="return confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash me-1"></i>Eliminar Usuario
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Información Adicional -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Información Adicional
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">ID del Usuario:</label>
                        <p class="form-control-plaintext text-muted">{{ $user->id }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email Verificado:</label>
                        <p class="form-control-plaintext">
                            @if($user->email_verified_at)
                                <span class="badge bg-success">
                                    <i class="fas fa-check me-1"></i>Verificado
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    <i class="fas fa-exclamation-triangle me-1"></i>No Verificado
                                </span>
                            @endif
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Última Actualización:</label>
                        <p class="form-control-plaintext text-muted">
                            {{ $user->updated_at->format('d/m/Y H:i') }}
                            <br><small>{{ $user->updated_at->diffForHumans() }}</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-lg {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: 600;
}
</style>
@endsection
