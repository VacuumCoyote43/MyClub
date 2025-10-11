@extends('layouts.app')

@section('title', 'Panel de Comandos Artisan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-terminal me-2"></i>Panel de Comandos Artisan
                </h1>
                <div>
                    <button type="button" class="btn btn-outline-primary" onclick="refreshCommands()">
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
                                        @if($info['safe'])
                                            <span class="badge bg-success">Seguro</span>
                                        @else
                                            <span class="badge bg-warning">Cuidado</span>
                                        @endif
                                        @if($info['background'] ?? false)
                                            <span class="badge bg-info">Fondo</span>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-muted small mb-2">{{ $info['description'] }}</p>
                                
                                <div class="command-actions">
                                    @if($info['has_dry_run'] ?? false)
                                        <button type="button" class="btn btn-outline-info btn-sm me-2" 
                                                onclick="executeCommand('{{ $command }}', {dry_run: true})">
                                            <i class="fas fa-eye"></i> Dry Run
                                        </button>
                                    @endif
                                    
                                    <button type="button" class="btn btn-primary btn-sm me-2" 
                                            onclick="executeCommand('{{ $command }}')">
                                        <i class="fas fa-play"></i> Ejecutar
                                    </button>
                                    
                                    @if($info['background'] ?? false)
                                        <button type="button" class="btn btn-secondary btn-sm" 
                                                onclick="executeCommand('{{ $command }}', {}, true)">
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
                <button type="button" class="btn btn-primary" onclick="copyOutput()">
                    <i class="fas fa-copy"></i> Copiar
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

<script>
let currentOutput = '';

function showAlert(message, type = 'info') {
    const alertContainer = document.getElementById('alert-container');
    const alertId = 'alert-' + Date.now();
    
    const alertHtml = `
        <div id="${alertId}" class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    
    alertContainer.innerHTML = alertHtml;
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        const alert = document.getElementById(alertId);
        if (alert) {
            alert.remove();
        }
    }, 5000);
}

function executeCommand(command, options = {}, background = false) {
    showAlert(`Ejecutando comando: <strong>${command}</strong>`, 'info');
    
    const data = {
        command: command,
        options: options,
        background: background,
        _token: '{{ csrf_token() }}'
    };
    
    fetch('{{ route("admin.artisan.execute") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(`Comando <strong>${command}</strong> ejecutado exitosamente`, 'success');
            
            if (data.background) {
                showAlert('Comando ejecutándose en segundo plano', 'info');
            } else {
                showCommandResult(command, data);
            }
        } else {
            showAlert(`Error ejecutando comando <strong>${command}</strong>: ${data.error}`, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert(`Error de conexión: ${error.message}`, 'danger');
    });
}

function showCommandResult(command, result) {
    document.getElementById('executed-command').textContent = command;
    document.getElementById('exit-code').textContent = result.exit_code;
    
    const statusBadge = document.getElementById('command-status');
    if (result.success) {
        statusBadge.textContent = 'Exitoso';
        statusBadge.className = 'badge bg-success';
    } else {
        statusBadge.textContent = 'Error';
        statusBadge.className = 'badge bg-danger';
    }
    
    currentOutput = result.output || result.error || 'Sin salida';
    document.getElementById('output-content').textContent = currentOutput;
    
    const modal = new bootstrap.Modal(document.getElementById('resultModal'));
    modal.show();
}

function copyOutput() {
    navigator.clipboard.writeText(currentOutput).then(() => {
        showAlert('Salida copiada al portapapeles', 'success');
    }).catch(err => {
        console.error('Error copying to clipboard:', err);
        showAlert('Error copiando al portapapeles', 'danger');
    });
}

function refreshCommands() {
    location.reload();
}

// Confirmación para comandos peligrosos
document.addEventListener('DOMContentLoaded', function() {
    const dangerButtons = document.querySelectorAll('button[onclick*="executeCommand"]');
    dangerButtons.forEach(button => {
        const onclick = button.getAttribute('onclick');
        if (onclick.includes('images:migrate-to-cloudinary') || onclick.includes('images:cleanup-local')) {
            button.addEventListener('click', function(e) {
                if (!confirm('¿Estás seguro de que quieres ejecutar este comando? Esta acción puede afectar datos importantes.')) {
                    e.preventDefault();
                    return false;
                }
            });
        }
    });
});
</script>
