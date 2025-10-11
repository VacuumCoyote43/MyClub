let currentOutput = '';

document.addEventListener('DOMContentLoaded', function() {
    // Usar try...catch por si el atributo data-options no existe o está vacío.
    document.querySelectorAll('.executeCommand').forEach(button => {
        button.addEventListener('click', function() {
            let options = {};
            try {
                const opts = button.getAttribute('data-options');
                if (opts && opts.trim() !== "") {
                    options = JSON.parse(opts);
                }
            } catch(e) {
                options = {};
            }
            const isBackground = button.getAttribute('data-background') === 'true';
            executeCommand(button.getAttribute('data-command'), options, isBackground);
        });
    });
    document.querySelectorAll('.copyOutput').forEach(button => {
        button.addEventListener('click', function() {
            copyOutput();
        });
    });
    document.querySelectorAll('.refreshCommands').forEach(button => {
        button.addEventListener('click', function() {
            refreshCommands();
        });
    });
});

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
        _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    };
    
    fetch('/admin/artisan/execute', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(`Comando <strong>${command}</strong> ejecutado exitosamente`, 'success');
            
            if (background || data.background) {
                showAlert('Comando ejecutándose en segundo plano', 'info');
            } else {
                showCommandResult(command, data);
            }
        } else {
            showAlert(`Error ejecutando comando <strong>${command}</strong>: ${data.error ?? 'Desconocido'}`, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert(`Error de conexión: ${error.message}`, 'danger');
    });
}

function showCommandResult(command, result) {
    document.getElementById('executed-command').textContent = command;
    document.getElementById('exit-code').textContent = typeof result.exit_code !== 'undefined' ? result.exit_code : '-';
    
    const statusBadge = document.getElementById('command-status');
    if (result.success) {
        statusBadge.textContent = 'Exitoso';
        statusBadge.className = 'badge bg-success';
    } else {
        statusBadge.textContent = 'Error';
        statusBadge.className = 'badge bg-danger';
    }
    
    currentOutput = (typeof result.output !== 'undefined' && result.output !== null)
        ? result.output
        : (typeof result.error !== 'undefined' && result.error !== null
            ? result.error
            : 'Sin salida');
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
    // Se revisa para cada botón si es peligroso (extra check) y sólo se añade el confirm.
    document.querySelectorAll('.command-item [data-command]').forEach(button => {
        const dataCommand = button.getAttribute('data-command') || '';
        if (dataCommand.includes('images:migrate-to-cloudinary') || dataCommand.includes('images:cleanup-local')) {
            button.addEventListener('click', function(e) {
                if (!confirm('¿Estás seguro de que quieres ejecutar este comando? Esta acción puede afectar datos importantes.')) {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }
            });
        }
    });
});