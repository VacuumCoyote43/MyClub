@extends('layouts.app')

@section('title', 'Registros de ' . $table)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.database.index') }}">Gestor de Base de Datos</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">{{ $table }}</li>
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
                                    <i class="fas fa-table fa-2x text-warning"></i>
                                </div>
                                <div>
                                    <h1 class="display-6 mb-2 fw-bold">{{ $table }}</h1>
                                    <p class="lead mb-0 opacity-90">{{ $records->total() }} registros encontrados</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-3 d-inline-block">
                                <i class="fas fa-list fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas -->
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

    <!-- Controles -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <form method="GET" class="d-flex gap-2">
                                <input type="text" name="search" class="form-control" placeholder="Buscar..." value="{{ $search }}">
                                <input type="hidden" name="sort" value="{{ $sortColumn }}">
                                <input type="hidden" name="direction" value="{{ $sortDirection }}">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if($search)
                                    <a href="{{ route('admin.database.show', $table) }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </form>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.database.create', $table) }}" class="btn btn-success">
                                    <i class="fas fa-plus"></i> Nuevo Registro
                                </a>
                                <a href="{{ route('admin.database.table-info', $table) }}" class="btn btn-info">
                                    <i class="fas fa-info-circle"></i> Info Tabla
                                </a>
                                <a href="{{ route('admin.database.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left"></i> Volver
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Registros -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($records->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        @foreach($columns as $column)
                                            <th>
                                                <a href="{{ route('admin.database.show', array_merge([$table], request()->query(), [
                                                    'sort' => $column,
                                                    'direction' => ($sortColumn == $column && $sortDirection == 'asc') ? 'desc' : 'asc'
                                                ])) }}" 
                                                   class="text-white text-decoration-none">
                                                    {{ $column }}
                                                    @if($sortColumn == $column)
                                                        <i class="fas fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }}"></i>
                                                    @endif
                                                </a>
                                            </th>
                                        @endforeach
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($records as $record)
                                        <tr>
                                            @foreach($columns as $column)
                                                <td>
                                                    @if(is_string($record->$column) && strlen($record->$column) > 50)
                                                        <span title="{{ $record->$column }}">
                                                            {{ Str::limit($record->$column, 50) }}
                                                        </span>
                                                    @else
                                                        {{ $record->$column }}
                                                    @endif
                                                </td>
                                            @endforeach
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('admin.database.edit', [$table, $record->id]) }}" 
                                                       class="btn btn-outline-primary" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="deleteRecord('{{ $table }}', {{ $record->id }})" title="Eliminar">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginación -->
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <span class="text-muted">
                                    Mostrando {{ $records->firstItem() }} a {{ $records->lastItem() }} 
                                    de {{ $records->total() }} registros
                                </span>
                            </div>
                            <div>
                                {{ $records->appends(request()->query())->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-table fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No hay registros</h5>
                            <p class="text-muted">
                                @if($search)
                                    No se encontraron registros que coincidan con "{{ $search }}"
                                @else
                                    Esta tabla no tiene registros. Crea el primer registro.
                                @endif
                            </p>
                            @if(!$search)
                                <a href="{{ route('admin.database.create', $table) }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Crear Primer Registro
                                </a>
                            @endif
                        </div>
                    @endif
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
