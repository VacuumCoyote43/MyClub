@extends('layouts.app')

@section('title', 'Editar Usuario - ' . $equipo->nombre)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.show', $equipo) }}">{{ $equipo->nombre }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.usuarios.index', $equipo) }}">Usuarios</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Editar {{ $usuario->name }}</li>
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
                                    <h1 class="display-6 mb-2 fw-bold">Editar Usuario</h1>
                                    <p class="lead mb-0 opacity-90">{{ $usuario->name }} en {{ $equipo->nombre }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-4 d-inline-block">
                                <i class="fas fa-user-edit fa-3x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-edit me-2"></i>Permisos del Usuario
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('equipos.usuarios.update', [$equipo, $usuario]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label">Rol en el Equipo *</label>
                                    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                        <option value="">Seleccionar rol</option>
                                        <option value="entrenador" {{ old('role', $usuarioEquipo->pivot->role) == 'entrenador' ? 'selected' : '' }}>Entrenador</option>
                                        <option value="asistente" {{ old('role', $usuarioEquipo->pivot->role) == 'asistente' ? 'selected' : '' }}>Asistente</option>
                                        <option value="jugador" {{ old('role', $usuarioEquipo->pivot->role) == 'jugador' ? 'selected' : '' }}>Jugador</option>
                                        <option value="invitado" {{ old('role', $usuarioEquipo->pivot->role) == 'invitado' ? 'selected' : '' }}>Invitado</option>
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Información del Usuario</label>
                                    <div class="form-control-plaintext">
                                        <strong>{{ $usuario->name }}</strong><br>
                                        <small class="text-muted">{{ $usuario->email }}</small><br>
                                        <small class="text-muted">Se unió: {{ $usuarioEquipo->pivot->joined_at->format('d/m/Y') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Permisos de Edición</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="can_edit" name="can_edit" 
                                               value="1" {{ old('can_edit', $usuarioEquipo->pivot->can_edit) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_edit">
                                            Puede editar información del equipo
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="can_delete" name="can_delete" 
                                               value="1" {{ old('can_delete', $usuarioEquipo->pivot->can_delete) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_delete">
                                            Puede eliminar elementos del equipo
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Permisos de Gestión</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="can_add_players" name="can_add_players" 
                                               value="1" {{ old('can_add_players', $usuarioEquipo->pivot->can_add_players) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_add_players">
                                            Puede agregar jugadores
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="can_add_lineups" name="can_add_lineups" 
                                               value="1" {{ old('can_add_lineups', $usuarioEquipo->pivot->can_add_lineups) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_add_lineups">
                                            Puede crear plantillas
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="can_add_matches" name="can_add_matches" 
                                               value="1" {{ old('can_add_matches', $usuarioEquipo->pivot->can_add_matches) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_add_matches">
                                            Puede programar partidos
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('equipos.usuarios.index', $equipo) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <!-- Información del Usuario -->
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Información del Usuario
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre:</label>
                        <p class="form-control-plaintext">{{ $usuario->name }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email:</label>
                        <p class="form-control-plaintext">{{ $usuario->email }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Rol Actual:</label>
                        <p class="form-control-plaintext">
                            <span class="badge bg-{{ \App\Helpers\RoleHelper::getRoleColor($usuarioEquipo->pivot->role) }}">
                                {{ ucfirst($usuarioEquipo->pivot->role) }}
                            </span>
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Fecha de Ingreso:</label>
                        <p class="form-control-plaintext">
                            {{ $usuarioEquipo->pivot->joined_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Permisos Actuales -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-key me-2"></i>Permisos Actuales
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-1">
                        @if($usuarioEquipo->pivot->can_edit)
                            <span class="badge bg-success">Editar</span>
                        @endif
                        @if($usuarioEquipo->pivot->can_delete)
                            <span class="badge bg-danger">Eliminar</span>
                        @endif
                        @if($usuarioEquipo->pivot->can_add_players)
                            <span class="badge bg-info">Jugadores</span>
                        @endif
                        @if($usuarioEquipo->pivot->can_add_lineups)
                            <span class="badge bg-warning">Plantillas</span>
                        @endif
                        @if($usuarioEquipo->pivot->can_add_matches)
                            <span class="badge bg-primary">Partidos</span>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Acciones Rápidas -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-bolt me-2"></i>Acciones Rápidas
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('equipos.usuarios.index', $equipo) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-list me-1"></i>Lista de Usuarios
                        </a>
                        
                        <button type="button" class="btn btn-outline-danger btn-sm" 
                                onclick="removeUser({{ $usuario->id }}, '{{ $usuario->name }}')">
                            <i class="fas fa-trash me-1"></i>Remover del Equipo
                        </button>
                    </div>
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
        'Remover Usuario',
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
</script>
@endsection
