@extends('layouts.app')

@section('title', 'Agregar Usuario - ' . $equipo->nombre)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.show', $equipo) }}">
            <i class="fas fa-shield-alt me-1"></i>{{ $equipo->nombre }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.usuarios.index', $equipo) }}">
            <i class="fas fa-users me-1"></i>Usuarios
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-user-plus me-1"></i>Agregar Usuario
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
                                    <h1 class="display-6 mb-2 fw-bold">Agregar Usuario</h1>
                                    <p class="lead mb-0 opacity-90">{{ $equipo->nombre }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-4 d-inline-block">
                                <i class="fas fa-user-plus fa-3x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-plus me-2"></i>Información del Usuario
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('equipos.usuarios.store', $equipo) }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email del Usuario *</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required
                                           placeholder="usuario@ejemplo.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">El usuario debe estar registrado en la plataforma</div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label">Rol *</label>
                                    <select class="form-select @error('role') is-invalid @enderror" 
                                            id="role" name="role" required>
                                        <option value="">Seleccionar rol</option>
                                        <option value="entrenador" {{ old('role') == 'entrenador' ? 'selected' : '' }}>Entrenador</option>
                                        <option value="asistente" {{ old('role') == 'asistente' ? 'selected' : '' }}>Asistente</option>
                                        <option value="jugador" {{ old('role') == 'jugador' ? 'selected' : '' }}>Jugador</option>
                                        <option value="invitado" {{ old('role') == 'invitado' ? 'selected' : '' }}>Invitado</option>
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Permisos -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="mb-3">Permisos</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="can_edit" name="can_edit" value="1" 
                                                   {{ old('can_edit') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="can_edit">
                                                <strong>Editar Equipo</strong>
                                                <br><small class="text-muted">Modificar información del equipo</small>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="can_add_players" name="can_add_players" value="1" 
                                                   {{ old('can_add_players') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="can_add_players">
                                                <strong>Gestionar Jugadores</strong>
                                                <br><small class="text-muted">Agregar, editar y eliminar jugadores</small>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="can_add_lineups" name="can_add_lineups" value="1" 
                                                   {{ old('can_add_lineups') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="can_add_lineups">
                                                <strong>Gestionar Plantillas</strong>
                                                <br><small class="text-muted">Crear y modificar plantillas</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mt-3">
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="can_add_matches" name="can_add_matches" value="1" 
                                                   {{ old('can_add_matches') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="can_add_matches">
                                                <strong>Gestionar Partidos</strong>
                                                <br><small class="text-muted">Programar y gestionar partidos</small>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="can_delete" name="can_delete" value="1" 
                                                   {{ old('can_delete') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="can_delete">
                                                <strong>Eliminar Contenido</strong>
                                                <br><small class="text-muted">Eliminar jugadores, plantillas, etc.</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información de Roles -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle me-2"></i>Información sobre Roles:</h6>
                                    <ul class="mb-0">
                                        <li><strong>Entrenador:</strong> Acceso completo para gestionar el equipo</li>
                                        <li><strong>Asistente:</strong> Puede ayudar en la gestión con permisos específicos</li>
                                        <li><strong>Jugador:</strong> Acceso limitado, principalmente para ver información</li>
                                        <li><strong>Invitado:</strong> Solo puede ver información básica del equipo</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('equipos.usuarios.index', $equipo) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-user-plus me-1"></i>Agregar Usuario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module">
document.addEventListener('DOMContentLoaded', function() {
    // Auto-seleccionar permisos según el rol
    const roleSelect = document.getElementById('role');
    const checkboxes = {
        can_edit: document.getElementById('can_edit'),
        can_add_players: document.getElementById('can_add_players'),
        can_add_lineups: document.getElementById('can_add_lineups'),
        can_add_matches: document.getElementById('can_add_matches'),
        can_delete: document.getElementById('can_delete')
    };

    roleSelect.addEventListener('change', function() {
        const role = this.value;
        
        // Resetear todos los checkboxes
        Object.values(checkboxes).forEach(checkbox => {
            checkbox.checked = false;
        });

        // Configurar permisos según el rol
        switch(role) {
            case 'entrenador':
                checkboxes.can_edit.checked = true;
                checkboxes.can_add_players.checked = true;
                checkboxes.can_add_lineups.checked = true;
                checkboxes.can_add_matches.checked = true;
                checkboxes.can_delete.checked = true;
                break;
            case 'asistente':
                checkboxes.can_add_players.checked = true;
                checkboxes.can_add_lineups.checked = true;
                checkboxes.can_add_matches.checked = true;
                break;
            case 'jugador':
                // Sin permisos por defecto
                break;
            case 'invitado':
                // Sin permisos por defecto
                break;
        }
    });
});
</script>
@endsection
