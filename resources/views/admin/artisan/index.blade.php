@extends('layouts.app')

@section('title', 'Panel de Comandos Artisan')

@push('scripts')
    @vite('resources/js/artisan/index.js')
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-terminal me-2"></i>Panel de Comandos Artisan
                </h1>
                <div>
                    <button type="button" class="btn btn-outline-primary refreshCommands">
                        <i class="fas fa-sync-alt"></i> Actualizar
                    </button>
                    <a href="{{ route('admin.artisan.history') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-history"></i> Historial
                    </a>
                </div>
            </div>

            <!-- Alertas -->
            <div id="alert-container"></div>

            <!-- Panel de comandos -->
            <div class="row">
                @foreach($commandsByCategory as $category => $commands)
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-{{ $category === 'Cloudinary' ? 'cloud' : ($category === 'Usuarios' ? 'users' : ($category === 'Logs' ? 'file-alt' : ($category === 'Partidos' ? 'calendar-alt' : 'cogs'))) }} me-2"></i>
                                {{ $category }}
                            </h5>
                        </div>
                        <div class="card-body">
                            @foreach($commands as $command => $info)
                            <div class="command-item mb-3 p-3 border rounded">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0 text-dark">{{ $command }}</h6>
                                    <div class="badge-container">
                                        @if(isset($info['safe']) && $info['safe'])
                                            <span class="badge bg-success">Seguro</span>
                                        @else
                                            <span class="badge bg-warning">Cuidado</span>
                                        @endif
                                        @if(isset($info['background']) && $info['background'])
                                            <span class="badge bg-info">Fondo</span>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-muted small mb-2">{{ $info['description'] ?? '' }}</p>
                                
                                <div class="command-actions">
                                    @if(isset($info['has_dry_run']) && $info['has_dry_run'])
                                        <button type="button" class="btn btn-outline-info btn-sm me-2 executeCommand" 
                                                data-command="{{ $command }}" data-options='{ "dry_run": true }'>
                                            <i class="fas fa-eye"></i> Dry Run
                                        </button>
                                    @endif
                                    
                                    <button type="button" class="btn btn-primary btn-sm me-2 executeCommand" 
                                            data-command="{{ $command }}" data-options="{}">
                                        <i class="fas fa-play"></i> Ejecutar
                                    </button>
                                    
                                    @if(isset($info['background']) && $info['background'])
                                        <button type="button" class="btn btn-secondary btn-sm executeCommand" 
                                                data-command="{{ $command }}" data-options="{}" data-background="true">
                                            <i class="fas fa-clock"></i> Fondo
                                        </button>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Modal para mostrar resultados -->
<div class="modal fade" id="resultModal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resultModalLabel">Resultado del Comando</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="command-info" class="mb-3">
                    <strong>Comando:</strong> <span id="executed-command"></span><br>
                    <strong>Estado:</strong> <span id="command-status" class="badge"></span><br>
                    <strong>Código de salida:</strong> <span id="exit-code"></span>
                </div>
                <div id="command-output" class="bg-dark text-light p-3 rounded" style="max-height: 400px; overflow-y: auto;">
                    <pre id="output-content" class="mb-0"></pre>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary copyOutput">
                    <i class="fas fa-copy"></i> Copiar
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

