@extends('layouts.app')

@section('title', 'Competiciones - Administración')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-trophy me-2"></i>Competiciones
                    </h1>
                    <p class="text-muted mb-0">Gestionar competiciones del sistema</p>
                </div>
                <a href="{{ route('admin.competiciones.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Nueva Competición
                </a>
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

            <div class="card shadow">
                <div class="card-body">
                    @if($competiciones->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Tipo</th>
                                        <th>Formato</th>
                                        <th>Equipos</th>
                                        <th>Estado</th>
                                        <th>Creador</th>
                                        <th>Fecha Inicio</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($competiciones as $competicion)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                            <i class="fas fa-trophy text-white"></i>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $competicion->nombre }}</h6>
                                                        @if($competicion->descripcion)
                                                            <small class="text-muted">{{ Str::limit($competicion->descripcion, 50) }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $competicion->tipo_formateado }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $competicion->formato_formateado }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">{{ $competicion->equipos->count() }}</span>
                                                    <small class="text-muted">/ {{ $competicion->max_equipos }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $competicion->color_estado }}">
                                                    {{ ucfirst($competicion->estado) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                                        <i class="fas fa-user text-white" style="font-size: 0.8rem;"></i>
                                                    </div>
                                                    <span>{{ $competicion->creador->name }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                @if($competicion->fecha_inicio)
                                                    {{ $competicion->fecha_inicio->format('d/m/Y') }}
                                                @else
                                                    <span class="text-muted">No definida</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.competiciones.show', $competicion) }}" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       title="Ver detalles">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.competiciones.edit', $competicion) }}" 
                                                       class="btn btn-sm btn-outline-warning" 
                                                       title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('admin.competiciones.equipos', $competicion) }}" 
                                                       class="btn btn-sm btn-outline-info" 
                                                       title="Gestionar equipos">
                                                        <i class="fas fa-users"></i>
                                                    </a>
                                                    @if($competicion->puedeGenerarJornadas())
                                                        <form action="{{ route('admin.competiciones.generar-jornadas', $competicion) }}" 
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-outline-success" 
                                                                    title="Generar jornadas"
                                                                    onclick="return confirm('¿Generar jornadas automáticamente?')">
                                                                <i class="fas fa-calendar-plus"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <form action="{{ route('admin.competiciones.destroy', $competicion) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-outline-danger" 
                                                                title="Eliminar"
                                                                onclick="return confirm('¿Eliminar esta competición? Esta acción no se puede deshacer.')">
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

                        <div class="d-flex justify-content-center">
                            {{ $competiciones->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-trophy text-muted" style="font-size: 4rem;"></i>
                            </div>
                            <h5 class="text-muted">No hay competiciones</h5>
                            <p class="text-muted">Crea tu primera competición para comenzar</p>
                            <a href="{{ route('admin.competiciones.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Crear Competición
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
