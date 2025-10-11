@extends('layouts.app')

@section('title', 'Importar Plantilla - ' . $equipo->nombre)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.index') }}">
            <i class="fas fa-shield-alt me-1"></i>Mis Equipos
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.show', $equipo) }}">
            <i class="fas fa-shield-alt me-1"></i>{{ $equipo->nombre }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.plantillas.index', $equipo) }}">
            <i class="fas fa-clipboard-list me-1"></i>Plantillas
        </a>
    </li>
    <li class="breadcrumb-item active">
        <i class="fas fa-download me-1"></i>Importar Plantilla
    </li>
@endsection

@section('sidebar')
    <x-sidebar :equipo="$equipo" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4><i class="fas fa-download me-2"></i>Importar Plantilla</h4>
                        <small class="text-muted">Selecciona una plantilla predefinida para crear jugadores de golpe</small>
                    </div>
                    <div>
                        <a href="{{ route('equipos.plantillas.index', $equipo) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Volver a Plantillas
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <script type="module">
                            document.addEventListener('DOMContentLoaded', function() {
                                showSuccess('¡Éxito!', '{{ session('success') }}');
                            });
                        </script>
                    @endif

                    @if(session('error'))
                        <script type="module">
                            document.addEventListener('DOMContentLoaded', function() {
                                showError('Error', '{{ session('error') }}');
                            });
                        </script>
                    @endif

                    <!-- Filtros -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="filtro-formato" class="form-label">Formato</label>
                            <select class="form-select" id="filtro-formato">
                                <option value="">Todos los formatos</option>
                                <option value="11">Fútbol 11</option>
                                <option value="7">Fútbol 7</option>
                                <option value="8">Fútbol 8</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="filtro-categoria" class="form-label">Categoría</label>
                            <select class="form-select" id="filtro-categoria">
                                <option value="">Todas las categorías</option>
                                <option value="general">General</option>
                                <option value="juvenil">Juvenil</option>
                                <option value="senior">Senior</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-primary" onclick="filtrarPlantillas()">
                                <i class="fas fa-filter"></i> Filtrar
                            </button>
                        </div>
                    </div>

                    <!-- Plantillas disponibles -->
                    <div class="row" id="plantillas-container">
                        @foreach($templates as $categoria => $formatos)
                            <div class="col-12 mb-4">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-tag me-2"></i>{{ ucfirst($categoria) }}
                                </h5>
                                
                                @foreach($formatos as $formato => $plantillas)
                                    <div class="row mb-3">
                                        <div class="col-12">
                                            <h6 class="text-secondary mb-2">
                                                <i class="fas fa-futbol me-2"></i>Fútbol {{ $formato }}
                                            </h6>
                                        </div>
                                        
                                        @foreach($plantillas as $template)
                                            <div class="col-md-6 col-lg-4 mb-3">
                                                <div class="card h-100 template-card">
                                                    <div class="card-body d-flex flex-column">
                                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                                            <h6 class="card-title mb-0">{{ $template->nombre }}</h6>
                                                            <span class="badge bg-primary">#{{ $template->formato }}</span>
                                                        </div>
                                                        
                                                        @if($template->descripcion)
                                                            <p class="card-text text-muted small mb-3">{{ Str::limit($template->descripcion, 80) }}</p>
                                                        @endif
                                                        
                                                        <div class="mb-3">
                                                            <div class="row text-center">
                                                                <div class="col-6">
                                                                    <div class="bg-light rounded p-2">
                                                                        <small class="text-muted d-block">Jugadores</small>
                                                                        <div class="fw-bold text-primary">{{ $template->numero_jugadores }}</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="bg-light rounded p-2">
                                                                        <small class="text-muted d-block">Formación</small>
                                                                        <div class="fw-bold text-success">{{ $template->alineacion['formacion'] ?? 'N/A' }}</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="mt-auto">
                                                            <div class="btn-group w-100" role="group">
                                                                <a href="{{ route('equipos.plantillas.import.show', [$equipo, $template]) }}" 
                                                                   class="btn btn-outline-primary btn-sm">
                                                                    <i class="fas fa-eye"></i> Ver
                                                                </a>
                                                                <a href="{{ route('equipos.plantillas.import.show', [$equipo, $template]) }}" 
                                                                   class="btn btn-success btn-sm">
                                                                    <i class="fas fa-download"></i> Importar
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    @if($templates->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No hay plantillas disponibles</h5>
                            <p class="text-muted">No se encontraron plantillas predefinidas para importar.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script type="module">
function filtrarPlantillas() {
    const formato = document.getElementById('filtro-formato').value;
    const categoria = document.getElementById('filtro-categoria').value;
    
    // Aquí puedes implementar la lógica de filtrado AJAX
    // Por ahora, recargamos la página con los parámetros
    const url = new URL(window.location);
    if (formato) url.searchParams.set('formato', formato);
    if (categoria) url.searchParams.set('categoria', categoria);
    
    window.location.href = url.toString();
}
</script>
@endpush
@endsection
