@extends('layouts.app')

@section('title', 'Información de la Tabla ' . $table)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.database.index') }}">Gestor de Base de Datos</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.database.show', $table) }}">{{ $table }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Información</li>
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
                                    <i class="fas fa-info-circle fa-2x text-warning"></i>
                                </div>
                                <div>
                                    <h1 class="display-6 mb-2 fw-bold">Información de la Tabla</h1>
                                    <p class="lead mb-0 opacity-90">{{ $table }}</p>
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

    <!-- Información General -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-table me-2"></i>Información General
                    </h5>
                </div>
                <div class="card-body">
                    @if($tableInfo)
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nombre:</label>
                                    <p class="form-control-plaintext">{{ $tableInfo->Name ?? $table }}</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Motor:</label>
                                    <p class="form-control-plaintext">{{ $tableInfo->Engine ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Charset:</label>
                                    <p class="form-control-plaintext">{{ $tableInfo->Collation ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Filas:</label>
                                    <p class="form-control-plaintext">{{ number_format($tableInfo->Rows ?? 0) }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Tamaño de Datos:</label>
                                    <p class="form-control-plaintext">{{ number_format(($tableInfo->Data_length ?? 0) / 1024 / 1024, 2) }} MB</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Tamaño de Índices:</label>
                                    <p class="form-control-plaintext">{{ number_format(($tableInfo->Index_length ?? 0) / 1024 / 1024, 2) }} MB</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Tamaño Total:</label>
                                    <p class="form-control-plaintext">{{ number_format(($tableInfo->Data_length + $tableInfo->Index_length) / 1024 / 1024, 2) }} MB</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Creada:</label>
                                    <p class="form-control-plaintext">{{ $tableInfo->Create_time ? \Carbon\Carbon::parse($tableInfo->Create_time)->format('d/m/Y H:i:s') : 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No se pudo obtener información detallada de la tabla.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Columnas -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>Columnas ({{ count($columns) }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Columna</th>
                                    <th>Tipo</th>
                                    <th>Nulo</th>
                                    <th>Clave</th>
                                    <th>Por Defecto</th>
                                    <th>Extra</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($columns as $column)
                                    @php
                                        $columnInfo = DB::select("SHOW COLUMNS FROM {$table} LIKE '{$column}'")[0] ?? null;
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $column }}</strong></td>
                                        <td>{{ $columnInfo->Type ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $columnInfo->Null == 'YES' ? 'warning' : 'success' }}">
                                                {{ $columnInfo->Null ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($columnInfo->Key)
                                                <span class="badge bg-{{ $columnInfo->Key == 'PRI' ? 'danger' : ($columnInfo->Key == 'UNI' ? 'info' : 'secondary') }}">
                                                    {{ $columnInfo->Key }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $columnInfo->Default ?? 'NULL' }}</td>
                                        <td>{{ $columnInfo->Extra ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Relaciones -->
    @if(count($relations) > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-link me-2"></i>Relaciones ({{ count($relations) }})
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Columna</th>
                                        <th>Tabla Referenciada</th>
                                        <th>Columna Referenciada</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($relations as $relation)
                                        <tr>
                                            <td><strong>{{ $relation['column'] }}</strong></td>
                                            <td>{{ $relation['referenced_table'] }}</td>
                                            <td>{{ $relation['referenced_column'] }}</td>
                                            <td>
                                                <a href="{{ route('admin.database.show', $relation['referenced_table']) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye"></i> Ver Tabla
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Índices -->
    @if(count($indexes) > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-key me-2"></i>Índices ({{ count($indexes) }})
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Índice</th>
                                        <th>Columna</th>
                                        <th>Tipo</th>
                                        <th>Único</th>
                                        <th>Cardinalidad</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($indexes as $index)
                                        <tr>
                                            <td><strong>{{ $index->Key_name }}</strong></td>
                                            <td>{{ $index->Column_name }}</td>
                                            <td>
                                                <span class="badge bg-{{ $index->Index_type == 'BTREE' ? 'primary' : 'secondary' }}">
                                                    {{ $index->Index_type }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $index->Non_unique == 0 ? 'success' : 'warning' }}">
                                                    {{ $index->Non_unique == 0 ? 'Sí' : 'No' }}
                                                </span>
                                            </td>
                                            <td>{{ number_format($index->Cardinality ?? 0) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Acciones -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.database.show', $table) }}" class="btn btn-primary">
                            <i class="fas fa-list"></i> Ver Registros
                        </a>
                        <a href="{{ route('admin.database.create', $table) }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Crear Registro
                        </a>
                        <a href="{{ route('admin.database.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Volver a Tablas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
