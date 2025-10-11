@extends('layouts.app')

@section('title', 'Usuarios del Equipo - ' . $equipo->nombre)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.show', $equipo) }}">
            <i class="fas fa-shield-alt me-1"></i>{{ $equipo->nombre }}
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-users me-1"></i>Usuarios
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
                                    <h1 class="display-6 mb-2 fw-bold">Usuarios del Equipo</h1>
                                    <p class="lead mb-0 opacity-90">{{ $equipo->nombre }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-4 d-inline-block">
                                <i class="fas fa-users fa-3x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">
                            <i class="fas fa-users me-2"></i>Gestión de Usuarios
                        </h5>
                        <small class="text-muted">Administra los usuarios que tienen acceso al equipo</small>
                    </div>
                    <div>
                        <a href="{{ route('equipos.usuarios.create', $equipo) }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-1"></i>Agregar Usuario
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Propietario del Equipo -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-crown me-2"></i>Propietario del Equipo
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $propietario->name }}</h6>
                                    <p class="text-muted mb-0">{{ $propietario->email }}</p>
                                    <small class="text-muted">Último acceso: {{ $propietario->last_login_at ? $propietario->last_login_at->diffForHumans() : 'Nunca' }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <span class="badge bg-primary fs-6">Propietario</span>
                            <div class="mt-2">
                                <small class="text-muted">Acceso completo</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Usuarios Compartidos -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>Usuarios Compartidos
                    </h5>
                </div>
                <div class="card-body">
                    @if($usuarios->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Rol</th>
                                        <th>Permisos</th>
                                        <th>Fecha de Ingreso</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($usuarios as $usuario)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                            <i class="fas fa-user text-white"></i>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1">{{ $usuario->name }}</h6>
                                                        <small class="text-muted">{{ $usuario->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ \App\Helpers\RoleHelper::getRoleColor($usuario->pivot->role) }}">
                                                    {{ ucfirst($usuario->pivot->role) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @if($usuario->pivot->can_edit)
                                                        <span class="badge bg-success">Editar</span>
                                                    @endif
                                                    @if($usuario->pivot->can_add_players)
                                                        <span class="badge bg-info">Jugadores</span>
                                                    @endif
                                                    @if($usuario->pivot->can_add_lineups)
                                                        <span class="badge bg-warning">Plantillas</span>
                                                    @endif
                                                    @if($usuario->pivot->can_add_matches)
                                                        <span class="badge bg-primary">Partidos</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <small>{{ $usuario->pivot->joined_at->format('d/m/Y') }}</small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('equipos.usuarios.edit', [$equipo, $usuario]) }}" 
                                                       class="btn btn-outline-warning btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-danger btn-sm" 
                                                            onclick="removeUser({{ $usuario->id }}, '{{ $usuario->name }}')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <p>No hay usuarios compartidos en este equipo</p>
                            <a href="{{ route('equipos.usuarios.create', $equipo) }}" class="btn btn-primary">
                                <i class="fas fa-user-plus me-1"></i>Agregar Primer Usuario
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Formulario oculto para eliminar usuario -->
<form id="remove-user-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script type="module">
function removeUser(userId, userName) {
    showConfirm(
        'Eliminar Usuario',
        `¿Estás seguro de que quieres remover a ${userName} del equipo?`,
        'Sí, remover',
        'Cancelar'
    ).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('remove-user-form');
            form.action = `{{ route('equipos.usuarios.destroy', [$equipo, 'PLACEHOLDER']) }}`.replace('PLACEHOLDER', userId);
            form.submit();
        }
    });
}

// Función helper para obtener color del rol
function getRoleColor(role) {
    const colors = {
        'entrenador': 'success',
        'asistente': 'info',
        'jugador': 'warning',
        'invitado': 'secondary'
    };
    return colors[role] || 'secondary';
}
</script>
@endsection
