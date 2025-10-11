@extends('layouts.app')

@section('title', 'Editar Registro en ' . $table)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.database.index') }}">Gestor de Base de Datos</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.database.show', $table) }}">{{ $table }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Editar Registro #{{ $record->id }}</li>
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
                                    <i class="fas fa-edit fa-2x text-warning"></i>
                                </div>
                                <div>
                                    <h1 class="display-6 mb-2 fw-bold">Editar Registro</h1>
                                    <p class="lead mb-0 opacity-90">Tabla: {{ $table }} | ID: {{ $record->id }}</p>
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
                    <form action="{{ route('admin.database.update', [$table, $record->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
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
                                               value="{{ old($column, $record->$column) }}">
                                    @elseif(str_contains($column, 'email'))
                                        <input type="email" class="form-control @error($column) is-invalid @enderror" 
                                               id="{{ $column }}" name="{{ $column }}" 
                                               value="{{ old($column, $record->$column) }}">
                                    @elseif(str_contains($column, 'fecha') || str_contains($column, 'date'))
                                        <input type="date" class="form-control @error($column) is-invalid @enderror" 
                                               id="{{ $column }}" name="{{ $column }}" 
                                               value="{{ old($column, $record->$column) }}">
                                    @elseif(str_contains($column, 'hora') || str_contains($column, 'time'))
                                        <input type="time" class="form-control @error($column) is-invalid @enderror" 
                                               id="{{ $column }}" name="{{ $column }}" 
                                               value="{{ old($column, $record->$column) }}">
                                    @elseif(str_contains($column, 'datetime') || str_contains($column, 'timestamp'))
                                        <input type="datetime-local" class="form-control @error($column) is-invalid @enderror" 
                                               id="{{ $column }}" name="{{ $column }}" 
                                               value="{{ old($column, $record->$column) }}">
                                    @elseif(str_contains($column, 'descripcion') || str_contains($column, 'description') || str_contains($column, 'observaciones'))
                                        <textarea class="form-control @error($column) is-invalid @enderror" 
                                                  id="{{ $column }}" name="{{ $column }}" rows="3">{{ old($column, $record->$column) }}</textarea>
                                    @elseif(str_contains($column, 'activa') || str_contains($column, 'active') || str_contains($column, 'is_'))
                                        <select class="form-select @error($column) is-invalid @enderror" 
                                                id="{{ $column }}" name="{{ $column }}">
                                            <option value="">Seleccionar...</option>
                                            <option value="1" {{ old($column, $record->$column) == '1' ? 'selected' : '' }}>Sí</option>
                                            <option value="0" {{ old($column, $record->$column) == '0' ? 'selected' : '' }}>No</option>
                                        </select>
                                    @elseif(str_contains($column, 'role') || str_contains($column, 'tipo') || str_contains($column, 'estado'))
                                        <select class="form-select @error($column) is-invalid @enderror" 
                                                id="{{ $column }}" name="{{ $column }}">
                                            <option value="">Seleccionar...</option>
                                            @if($column === 'role')
                                                <option value="admin" {{ old($column, $record->$column) == 'admin' ? 'selected' : '' }}>Admin</option>
                                                <option value="entrenador" {{ old($column, $record->$column) == 'entrenador' ? 'selected' : '' }}>Entrenador</option>
                                                <option value="jugador" {{ old($column, $record->$column) == 'jugador' ? 'selected' : '' }}>Jugador</option>
                                            @elseif($column === 'estado')
                                                <option value="pendiente" {{ old($column, $record->$column) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                                <option value="jugado" {{ old($column, $record->$column) == 'jugado' ? 'selected' : '' }}>Jugado</option>
                                                <option value="cancelado" {{ old($column, $record->$column) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                            @endif
                                        </select>
                                    @else
                                        <input type="text" class="form-control @error($column) is-invalid @enderror" 
                                               id="{{ $column }}" name="{{ $column }}" 
                                               value="{{ old($column, $record->$column) }}">
                                    @endif
                                    
                                    @error($column)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <div>
                                <a href="{{ route('admin.database.show', $table) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Cancelar
                                </a>
                            </div>
                            <div>
                                <button type="button" class="btn btn-danger me-2" 
                                        onclick="deleteRecord('{{ $table }}', {{ $record->id }})">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Guardar Cambios
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <!-- Información del Registro -->
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Información del Registro
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">ID:</label>
                        <p class="form-control-plaintext">{{ $record->id }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tabla:</label>
                        <p class="form-control-plaintext">{{ $table }}</p>
                    </div>
                    
                    @if(isset($record->created_at))
                        <div class="mb-3">
                            <label class="form-label fw-bold">Creado:</label>
                            <p class="form-control-plaintext">{{ \Carbon\Carbon::parse($record->created_at)->format('d/m/Y H:i:s') }}</p>
                        </div>
                    @endif
                    
                    @if(isset($record->updated_at))
                        <div class="mb-3">
                            <label class="form-label fw-bold">Actualizado:</label>
                            <p class="form-control-plaintext">{{ \Carbon\Carbon::parse($record->updated_at)->format('d/m/Y H:i:s') }}</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Valores Actuales -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>Valores Actuales
                    </h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($columns as $column)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <span class="fw-bold">{{ $column }}:</span><br>
                                    <small class="text-muted">
                                        @if(is_string($record->$column) && strlen($record->$column) > 30)
                                            {{ Str::limit($record->$column, 30) }}
                                        @else
                                            {{ $record->$column ?? 'NULL' }}
                                        @endif
                                    </small>
                                </div>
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

<!-- Formulario oculto para eliminar -->
<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script type="module">
function deleteRecord(table, id) {
    if (confirm('¿Estás seguro de que quieres eliminar este registro? Esta acción no se puede deshacer.')) {
        const form = document.getElementById('delete-form');
        form.action = `{{ route('admin.database.destroy', ['PLACEHOLDER_TABLE', 'PLACEHOLDER_ID']) }}`
            .replace('PLACEHOLDER_TABLE', table)
            .replace('PLACEHOLDER_ID', id);
        form.submit();
    }
}
</script>
@endsection
