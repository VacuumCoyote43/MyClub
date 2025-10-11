@extends('layouts.app')

@section('title', 'Crear Registro en ' . $table)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.database.index') }}">Gestor de Base de Datos</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.database.show', $table) }}">{{ $table }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Crear Registro</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-4 text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-plus-circle fa-2x text-warning"></i>
                                </div>
                                <div>
                                    <h1 class="display-6 mb-2 fw-bold">Crear Nuevo Registro</h1>
                                    <p class="lead mb-0 opacity-90">Tabla: {{ $table }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-3 d-inline-block">
                                <i class="fas fa-database fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Formulario -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>Datos del Registro
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.database.store', $table) }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            @foreach($fillableColumns as $column)
                                <div class="col-md-6 mb-3">
                                    <label for="{{ $column }}" class="form-label">
                                        {{ ucfirst(str_replace('_', ' ', $column)) }}
                                        @if(in_array($column, ['email', 'password', 'name', 'nombre']))
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>
                                    
                                    @if(str_contains($column, 'password'))
                                        <input type="password" class="form-control @error($column) is-invalid @enderror" 
                                               id="{{ $column }}" name="{{ $column }}" 
                                               value="{{ old($column) }}">
                                    @elseif(str_contains($column, 'email'))
                                        <input type="email" class="form-control @error($column) is-invalid @enderror" 
                                               id="{{ $column }}" name="{{ $column }}" 
                                               value="{{ old($column) }}">
                                    @elseif(str_contains($column, 'fecha') || str_contains($column, 'date'))
                                        <input type="date" class="form-control @error($column) is-invalid @enderror" 
                                               id="{{ $column }}" name="{{ $column }}" 
                                               value="{{ old($column) }}">
                                    @elseif(str_contains($column, 'hora') || str_contains($column, 'time'))
                                        <input type="time" class="form-control @error($column) is-invalid @enderror" 
                                               id="{{ $column }}" name="{{ $column }}" 
                                               value="{{ old($column) }}">
                                    @elseif(str_contains($column, 'datetime') || str_contains($column, 'timestamp'))
                                        <input type="datetime-local" class="form-control @error($column) is-invalid @enderror" 
                                               id="{{ $column }}" name="{{ $column }}" 
                                               value="{{ old($column) }}">
                                    @elseif(str_contains($column, 'descripcion') || str_contains($column, 'description') || str_contains($column, 'observaciones'))
                                        <textarea class="form-control @error($column) is-invalid @enderror" 
                                                  id="{{ $column }}" name="{{ $column }}" rows="3">{{ old($column) }}</textarea>
                                    @elseif(str_contains($column, 'activa') || str_contains($column, 'active') || str_contains($column, 'is_'))
                                        <select class="form-select @error($column) is-invalid @enderror" 
                                                id="{{ $column }}" name="{{ $column }}">
                                            <option value="">Seleccionar...</option>
                                            <option value="1" {{ old($column) == '1' ? 'selected' : '' }}>Sí</option>
                                            <option value="0" {{ old($column) == '0' ? 'selected' : '' }}>No</option>
                                        </select>
                                    @elseif(str_contains($column, 'role') || str_contains($column, 'tipo') || str_contains($column, 'estado'))
                                        <select class="form-select @error($column) is-invalid @enderror" 
                                                id="{{ $column }}" name="{{ $column }}">
                                            <option value="">Seleccionar...</option>
                                            @if($column === 'role')
                                                <option value="admin" {{ old($column) == 'admin' ? 'selected' : '' }}>Admin</option>
                                                <option value="entrenador" {{ old($column) == 'entrenador' ? 'selected' : '' }}>Entrenador</option>
                                                <option value="jugador" {{ old($column) == 'jugador' ? 'selected' : '' }}>Jugador</option>
                                            @elseif($column === 'estado')
                                                <option value="pendiente" {{ old($column) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                                <option value="jugado" {{ old($column) == 'jugado' ? 'selected' : '' }}>Jugado</option>
                                                <option value="cancelado" {{ old($column) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                            @endif
                                        </select>
                                    @else
                                        <input type="text" class="form-control @error($column) is-invalid @enderror" 
                                               id="{{ $column }}" name="{{ $column }}" 
                                               value="{{ old($column) }}">
                                    @endif
                                    
                                    @error($column)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.database.show', $table) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Guardar Registro
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <!-- Información de la Tabla -->
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Información de la Tabla
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre:</label>
                        <p class="form-control-plaintext">{{ $table }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Columnas:</label>
                        <p class="form-control-plaintext">{{ count($columns) }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Columnas Editables:</label>
                        <p class="form-control-plaintext">{{ count($fillableColumns) }}</p>
                    </div>
                    
                    @if($tableInfo)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Motor:</label>
                            <p class="form-control-plaintext">{{ $tableInfo->Engine ?? 'N/A' }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Charset:</label>
                            <p class="form-control-plaintext">{{ $tableInfo->Collation ?? 'N/A' }}</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Columnas de la Tabla -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>Columnas Disponibles
                    </h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($columns as $column)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="fw-bold">{{ $column }}</span>
                                @if(in_array($column, $fillableColumns))
                                    <span class="badge bg-success">Editable</span>
                                @else
                                    <span class="badge bg-secondary">Solo lectura</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
