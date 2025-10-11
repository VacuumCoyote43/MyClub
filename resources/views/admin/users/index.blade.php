@extends('layouts.app')

@section('title', 'Gestión de Usuarios - Administración')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Administración</li>
    <li class="breadcrumb-item active" aria-current="page">Usuarios</li>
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
                                <i class="fas fa-users-cog me-3 text-warning"></i>Gestión de Usuarios
                            </h1>
                            <p class="lead mb-0 opacity-90">Administra todos los usuarios del sistema</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-4 d-inline-block">
                                <i class="fas fa-user-shield fa-3x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-users fa-2x text-primary mb-2"></i>
                    <h4 class="card-title">{{ $stats['total'] }}</h4>
                    <p class="card-text text-muted">Total</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-crown fa-2x text-danger mb-2"></i>
                    <h4 class="card-title">{{ $stats['admins'] }}</h4>
                    <p class="card-text text-muted">Admins</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-whistle fa-2x text-info mb-2"></i>
                    <h4 class="card-title">{{ $stats['entrenadores'] }}</h4>
                    <p class="card-text text-muted">Entrenadores</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-futbol fa-2x text-success mb-2"></i>
                    <h4 class="card-title">{{ $stats['jugadores'] }}</h4>
                    <p class="card-text text-muted">Jugadores</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                    <h4 class="card-title">{{ $stats['activos'] }}</h4>
                    <p class="card-text text-muted">Activos</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                    <h4 class="card-title">{{ $stats['inactivos'] }}</h4>
                    <p class="card-text text-muted">Inactivos</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y Acciones -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-filter me-2"></i>Filtros y Búsqueda
                            </h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Nuevo Usuario
                            </a>
                        </div>
                    </div>
                    
                    <form method="GET" class="mt-3">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="search" class="form-label">Buscar</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="{{ request('search') }}" placeholder="Nombre o email...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="role" class="form-label">Rol</label>
                                    <select class="form-select" id="role" name="role">
                                        <option value="">Todos los roles</option>
                                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrador</option>
                                        <option value="entrenador" {{ request('role') == 'entrenador' ? 'selected' : '' }}>Entrenador</option>
                                        <option value="jugador" {{ request('role') == 'jugador' ? 'selected' : '' }}>Jugador</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Estado</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="">Todos los estados</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Activo</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-outline-primary">
                                            <i class="fas fa-search me-1"></i>Filtrar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Usuarios -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-0">
                    @if($users->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Rol</th>
                                        <th>Estado</th>
                                        <th>Equipos</th>
                                        <th>Último Acceso</th>
                                        <th>Registro</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm me-3">
                                                        <div class="avatar-title bg-primary text-white rounded-circle">
                                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <strong>{{ $user->name }}</strong>
                                                        <br><small class="text-muted">{{ $user->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ \App\Helpers\RoleHelper::getRoleColor($user->role) }}">
                                                    {{ ucfirst($user->role) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($user->is_active)
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i>Activo
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times-circle me-1"></i>Inactivo
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="text-center">
                                                    <strong class="text-primary">{{ $user->equipos_count }}</strong>
                                                    <br><small class="text-muted">Propios</small>
                                                </div>
                                                <div class="text-center mt-1">
                                                    <strong class="text-info">{{ $user->equipos_compartidos_count }}</strong>
                                                    <br><small class="text-muted">Compartidos</small>
                                                </div>
                                            </td>
                                            <td>
                                                @if($user->last_login_at)
                                                    <div>
                                                        <i class="fas fa-clock me-1 text-muted"></i>
                                                        {{ $user->last_login_at->diffForHumans() }}
                                                    </div>
                                                    <small class="text-muted">
                                                        {{ $user->last_login_at->format('d/m/Y H:i') }}
                                                    </small>
                                                @else
                                                    <span class="text-muted">Nunca</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div>
                                                    <i class="fas fa-calendar me-1 text-muted"></i>
                                                    {{ $user->created_at->format('d/m/Y') }}
                                                </div>
                                                <small class="text-muted">
                                                    {{ $user->created_at->diffForHumans() }}
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.users.show', $user) }}" 
                                                       class="btn btn-outline-primary btn-sm" title="Ver detalles">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.users.edit', $user) }}" 
                                                       class="btn btn-outline-warning btn-sm" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <!-- Toggle Status -->
                                                    <form action="{{ route('admin.users.toggle-status', $user) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-{{ $user->is_active ? 'secondary' : 'success' }} btn-sm" 
                                                                title="{{ $user->is_active ? 'Desactivar' : 'Activar' }}"
                                                                onclick="return confirm('¿{{ $user->is_active ? 'Desactivar' : 'Activar' }} este usuario?')">
                                                            <i class="fas fa-{{ $user->is_active ? 'pause' : 'play' }}"></i>
                                                        </button>
                                                    </form>
                                                    
                                                    <!-- Delete -->
                                                    <form action="{{ route('admin.users.destroy', $user) }}" 
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Paginación -->
                        <div class="card-footer">
                            {{ $users->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center p-5">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No se encontraron usuarios</h5>
                            <p class="text-muted">Intenta ajustar los filtros de búsqueda</p>
                            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Crear Primer Usuario
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
}

.avatar-title {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 600;
}
</style>
@endsection
