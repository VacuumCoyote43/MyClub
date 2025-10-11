@extends('layouts.app')

@section('title', 'Crear Plantilla para ' . $equipo->nombre . ' - MyClub')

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
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-plus me-1"></i>Nueva Plantilla
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Crear Nueva Plantilla para {{ $equipo->nombre }}</h4>
                    <a href="{{ route('equipos.plantillas.index', $equipo) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('equipos.plantillas.store', $equipo) }}" method="POST" id="plantilla-form">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre de la Plantilla *</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                               id="nombre" name="nombre" value="{{ old('nombre', $suggestedName ?? '') }}" required>
                                        <button class="btn btn-outline-secondary" type="button" id="generate-name-btn" title="Generar nombre automático">
                                            <i class="fas fa-magic"></i>
                                        </button>
                                    </div>
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        Formato automático: P + año corto + mes + numerador (ej: P2412001)
                                    </small>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="formato" class="form-label">Formato de Juego *</label>
                                    <select class="form-select @error('formato') is-invalid @enderror" 
                                            id="formato" name="formato" required>
                                        <option value="">Seleccionar formato</option>
                                        <option value="11" {{ old('formato') == '11' ? 'selected' : '' }}>Fútbol 11</option>
                                        <option value="7" {{ old('formato') == '7' ? 'selected' : '' }}>Fútbol 7</option>
                                        <option value="8" {{ old('formato') == '8' ? 'selected' : '' }}>Fútbol 8</option>
                                    </select>
                                    @error('formato')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                      id="descripcion" name="descripcion" rows="2">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="fecha_partido" class="form-label">Fecha del Partido</label>
                                    <input type="date" class="form-control @error('fecha_partido') is-invalid @enderror" 
                                           id="fecha_partido" name="fecha_partido" value="{{ old('fecha_partido') }}">
                                    @error('fecha_partido')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="rival" class="form-label">Rival</label>
                                    <input type="text" class="form-control @error('rival') is-invalid @enderror" 
                                           id="rival" name="rival" value="{{ old('rival') }}">
                                    @error('rival')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="competencia" class="form-label">Competencia</label>
                                    <input type="text" class="form-control @error('competencia') is-invalid @enderror" 
                                           id="competencia" name="competencia" value="{{ old('competencia') }}">
                                    @error('competencia')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Configuración de Formación -->
                        <div class="mb-4">
                            <h5>Configuración de Formación</h5>
                            <p class="text-muted">Personaliza el número de jugadores por posición según tus necesidades.</p>
                            
                            <div id="formation-config" style="display: none;">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="defensas" class="form-label">Número de Defensas</label>
                                            <select class="form-select" id="defensas">
                                                <option value="">Seleccionar</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="mediocampistas" class="form-label">Número de Mediocampistas</label>
                                            <select class="form-select" id="mediocampistas">
                                                <option value="">Seleccionar</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="delanteros" class="form-label">Número de Delanteros</label>
                                            <select class="form-select" id="delanteros">
                                                <option value="">Seleccionar</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div id="formation-container">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> Selecciona primero el formato de juego para configurar la formación.
                                </div>
                            </div>
                        </div>

                        <!-- Jugadores Suplentes -->
                        <div class="mb-4">
                            <h5>Jugadores Suplentes</h5>
                            <p class="text-muted">Selecciona los jugadores que estarán en el banquillo.</p>
                            
                            <div id="substitutes-container">
                                @foreach($jugadores as $jugador)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input substitute-checkbox" type="checkbox" 
                                               value="{{ $jugador->id }}" id="substitute_{{ $jugador->id }}" 
                                               name="suplentes[]">
                                        <label class="form-check-label" for="substitute_{{ $jugador->id }}">
                                            {{ $jugador->nombre_completo }} 
                                            <span class="badge bg-secondary">{{ $jugador->posicion }}</span>
                                            @if($jugador->numero_camiseta)
                                                <span class="badge bg-primary">#{{ $jugador->numero_camiseta }}</span>
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('equipos.plantillas.index', $equipo) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Crear Plantilla
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module">
let selectedPlayers = [];
let currentFormato = '';

function updateFormation() {
    console.log('updateFormation called');
    const formato = document.getElementById('formato').value;
    const container = document.getElementById('formation-container');
    const configContainer = document.getElementById('formation-config');
    
    console.log('Formato selected:', formato);
    
    if (!formato) {
        container.innerHTML = '<div class="alert alert-info"><i class="fas fa-info-circle"></i> Selecciona primero el formato de juego para configurar la formación.</div>';
        configContainer.style.display = 'none';
        return;
    }
    
    currentFormato = formato;
    
    // Mostrar configuración de formación
    configContainer.style.display = 'block';
    
    // Configurar opciones según formato
    setupFormationOptions(formato);
    
    // Obtener posiciones según el formato
    const defensas = document.getElementById('defensas').value;
    const mediocampistas = document.getElementById('mediocampistas').value;
    const delanteros = document.getElementById('delanteros').value;
    
    console.log('Formation counts:', { defensas, mediocampistas, delanteros });
    
    if (!defensas || !mediocampistas || !delanteros) {
        container.innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Completa la configuración de formación antes de seleccionar jugadores.</div>';
        return;
    }
    
    console.log('About to make fetch request...');
    
    // Construir URL con parámetros
    const params = new URLSearchParams({
        formato: formato,
        defensas: defensas,
        mediocampistas: mediocampistas,
        delanteros: delanteros
    });
    
    fetch(`/plantillas/formation-positions?${params}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        credentials: 'same-origin'
    })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Formation data received:', data);
            let html = '<div class="row">';
            
            Object.keys(data).forEach(posicion => {
                html += `<div class="col-md-6 mb-4">`;
                html += `<h6 class="text-muted">${posicion}</h6>`;
                
                data[posicion].forEach((pos, index) => {
                    html += `<div class="mb-3">`;
                    html += `<label class="form-label">${pos}</label>`;
                    html += `<select class="form-select formation-select" name="alineacion[${pos}]" required>`;
                    html += `<option value="">Seleccionar jugador</option>`;
                    
                    @foreach($jugadores as $jugador)
                        if ('{{ $jugador->posicion }}' === posicion) {
                            html += `<option value="{{ $jugador->id }}" data-jugador="{{ $jugador->id }}">`;
                            html += `{{ $jugador->nombre_completo }}`;
                            @if($jugador->numero_camiseta)
                                html += ` #{{ $jugador->numero_camiseta }}`;
                            @endif
                            html += `</option>`;
                        }
                    @endforeach
                    
                    html += `</select>`;
                    html += `</div>`;
                });
                
                html += `</div>`;
            });
            
            html += '</div>';
            container.innerHTML = html;
            
            // Agregar event listeners para evitar duplicados
            document.querySelectorAll('.formation-select').forEach(select => {
                select.addEventListener('change', function() {
                    const selectedValue = this.value;
                    const selectedPlayer = this.querySelector(`option[value="${selectedValue}"]`);
                    
                    if (selectedValue) {
                        // Remover de otros selects
                        document.querySelectorAll('.formation-select').forEach(otherSelect => {
                            if (otherSelect !== this) {
                                const option = otherSelect.querySelector(`option[value="${selectedValue}"]`);
                                if (option) {
                                    option.style.display = 'none';
                                }
                            }
                        });
                        
                        // Remover de suplentes
                        const substituteCheckbox = document.getElementById(`substitute_${selectedValue}`);
                        if (substituteCheckbox) {
                            substituteCheckbox.disabled = true;
                            substituteCheckbox.checked = false;
                        }
                    } else {
                        // Habilitar en otros selects
                        document.querySelectorAll('.formation-select').forEach(otherSelect => {
                            if (otherSelect !== this) {
                                const options = otherSelect.querySelectorAll('option');
                                options.forEach(option => {
                                    option.style.display = 'block';
                                });
                            }
                        });
                        
                        // Habilitar en suplentes
                        document.querySelectorAll('.substitute-checkbox').forEach(checkbox => {
                            checkbox.disabled = false;
                        });
                    }
                });
            });
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Error', 'Error al cargar la formación.');
        });
}

function setupFormationOptions(formato, preserveValues = false) {
    console.log('Setting up formation options for formato:', formato, 'preserveValues:', preserveValues);
    const defensasSelect = document.getElementById('defensas');
    const mediocampistasSelect = document.getElementById('mediocampistas');
    const delanterosSelect = document.getElementById('delanteros');
    
    if (!defensasSelect || !mediocampistasSelect || !delanterosSelect) {
        console.error('Formation select elements not found');
        return;
    }
    
    // Guardar valores actuales si se debe preservar
    let currentValues = {};
    if (preserveValues) {
        currentValues = {
            defensas: defensasSelect.value,
            mediocampistas: mediocampistasSelect.value,
            delanteros: delanterosSelect.value
        };
        console.log('Preserving current values:', currentValues);
    }
    
    // Limpiar opciones
    defensasSelect.innerHTML = '<option value="">Seleccionar</option>';
    mediocampistasSelect.innerHTML = '<option value="">Seleccionar</option>';
    delanterosSelect.innerHTML = '<option value="">Seleccionar</option>';
    
    // Configurar opciones según formato
    const maxOptions = {
        '11': { defensas: 6, mediocampistas: 5, delanteros: 4 },
        '7': { defensas: 4, mediocampistas: 4, delanteros: 3 },
        '8': { defensas: 5, mediocampistas: 4, delanteros: 3 }
    };
    
    const limits = maxOptions[formato] || { defensas: 3, mediocampistas: 3, delanteros: 3 };
    
    // Agregar opciones
    for (let i = 1; i <= limits.defensas; i++) {
        defensasSelect.innerHTML += `<option value="${i}">${i} defensa${i > 1 ? 's' : ''}</option>`;
    }
    
    for (let i = 1; i <= limits.mediocampistas; i++) {
        mediocampistasSelect.innerHTML += `<option value="${i}">${i} mediocampista${i > 1 ? 's' : ''}</option>`;
    }
    
    for (let i = 1; i <= limits.delanteros; i++) {
        delanterosSelect.innerHTML += `<option value="${i}">${i} delantero${i > 1 ? 's' : ''}</option>`;
    }
    
    // Establecer valores - preservar si es posible, sino usar defaults
    if (preserveValues && currentValues.defensas && currentValues.defensas <= limits.defensas) {
        defensasSelect.value = currentValues.defensas;
    } else {
        const defaults = {
            '11': { defensas: 4, mediocampistas: 3, delanteros: 3 },
            '7': { defensas: 2, mediocampistas: 2, delanteros: 2 },
            '8': { defensas: 3, mediocampistas: 2, delanteros: 2 }
        };
        const defaultValues = defaults[formato];
        if (defaultValues) {
            defensasSelect.value = defaultValues.defensas;
        }
    }
    
    if (preserveValues && currentValues.mediocampistas && currentValues.mediocampistas <= limits.mediocampistas) {
        mediocampistasSelect.value = currentValues.mediocampistas;
    } else {
        const defaults = {
            '11': { defensas: 4, mediocampistas: 3, delanteros: 3 },
            '7': { defensas: 2, mediocampistas: 2, delanteros: 2 },
            '8': { defensas: 3, mediocampistas: 2, delanteros: 2 }
        };
        const defaultValues = defaults[formato];
        if (defaultValues) {
            mediocampistasSelect.value = defaultValues.mediocampistas;
        }
    }
    
    if (preserveValues && currentValues.delanteros && currentValues.delanteros <= limits.delanteros) {
        delanterosSelect.value = currentValues.delanteros;
    } else {
        const defaults = {
            '11': { defensas: 4, mediocampistas: 3, delanteros: 3 },
            '7': { defensas: 2, mediocampistas: 2, delanteros: 2 },
            '8': { defensas: 3, mediocampistas: 2, delanteros: 2 }
        };
        const defaultValues = defaults[formato];
        if (defaultValues) {
            delanterosSelect.value = defaultValues.delanteros;
        }
    }
}

function updateFormationFromSelectors() {
    console.log('updateFormationFromSelectors called');
    const formato = document.getElementById('formato').value;
    const container = document.getElementById('formation-container');
    
    if (!formato) {
        container.innerHTML = '<div class="alert alert-info"><i class="fas fa-info-circle"></i> Selecciona primero el formato de juego para configurar la formación.</div>';
        return;
    }
    
    // Obtener posiciones según el formato
    const defensas = document.getElementById('defensas').value;
    const mediocampistas = document.getElementById('mediocampistas').value;
    const delanteros = document.getElementById('delanteros').value;
    
    console.log('Formation counts:', { defensas, mediocampistas, delanteros });
    
    if (!defensas || !mediocampistas || !delanteros) {
        container.innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Completa la configuración de formación antes de seleccionar jugadores.</div>';
        return;
    }
    
    console.log('About to make fetch request...');
    
    // Construir URL con parámetros
    const params = new URLSearchParams({
        formato: formato,
        defensas: defensas,
        mediocampistas: mediocampistas,
        delanteros: delanteros
    });
    
    fetch(`/plantillas/formation-positions?${params}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        credentials: 'same-origin'
    })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Formation data received:', data);
            let html = '<div class="row">';
            
            Object.keys(data).forEach(posicion => {
                html += `<div class="col-md-6 mb-4">`;
                html += `<h6 class="text-muted">${posicion}</h6>`;
                
                data[posicion].forEach((pos, index) => {
                    html += `<div class="mb-3">`;
                    html += `<label class="form-label">${pos}</label>`;
                    html += `<select class="form-select formation-select" name="alineacion[${pos}]" required>`;
                    html += `<option value="">Seleccionar jugador</option>`;
                    
                    @foreach($jugadores as $jugador)
                        if ('{{ $jugador->posicion }}' === posicion) {
                            html += `<option value="{{ $jugador->id }}" data-jugador="{{ $jugador->id }}">`;
                            html += `{{ $jugador->nombre_completo }}`;
                            @if($jugador->numero_camiseta)
                                html += ` #{{ $jugador->numero_camiseta }}`;
                            @endif
                            html += `</option>`;
                        }
                    @endforeach
                    
                    html += `</select>`;
                    html += `</div>`;
                });
                
                html += `</div>`;
            });
            
            html += '</div>';
            container.innerHTML = html;
            
            // Agregar event listeners para evitar duplicados
            document.querySelectorAll('.formation-select').forEach(select => {
                select.addEventListener('change', function() {
                    const selectedValue = this.value;
                    const selectedPlayer = this.querySelector(`option[value="${selectedValue}"]`);
                    
                    if (selectedValue) {
                        // Remover de otros selects
                        document.querySelectorAll('.formation-select').forEach(otherSelect => {
                            if (otherSelect !== this) {
                                const option = otherSelect.querySelector(`option[value="${selectedValue}"]`);
                                if (option) {
                                    option.style.display = 'none';
                                }
                            }
                        });
                        
                        // Remover de suplentes
                        const substituteCheckbox = document.getElementById(`substitute_${selectedValue}`);
                        if (substituteCheckbox) {
                            substituteCheckbox.disabled = true;
                            substituteCheckbox.checked = false;
                        }
                    } else {
                        // Habilitar en otros selects
                        document.querySelectorAll('.formation-select').forEach(otherSelect => {
                            if (otherSelect !== this) {
                                const options = otherSelect.querySelectorAll('option');
                                options.forEach(option => {
                                    option.style.display = 'block';
                                });
                            }
                        });
                        
                        // Habilitar en suplentes
                        document.querySelectorAll('.substitute-checkbox').forEach(checkbox => {
                            checkbox.disabled = false;
                        });
                    }
                });
            });
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Error', 'Error al cargar la formación.');
        });
}

// Manejar suplentes
document.querySelectorAll('.substitute-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        if (this.checked) {
            // Deshabilitar en formación
            document.querySelectorAll('.formation-select').forEach(select => {
                const option = select.querySelector(`option[value="${this.value}"]`);
                if (option) {
                    option.style.display = 'none';
                    if (select.value === this.value) {
                        select.value = '';
                    }
                }
            });
        } else {
            // Habilitar en formación
            document.querySelectorAll('.formation-select').forEach(select => {
                const option = select.querySelector(`option[value="${this.value}"]`);
                if (option) {
                    option.style.display = 'block';
                }
            });
        }
    });
});

// Validación del formulario
document.getElementById('plantilla-form').addEventListener('submit', function(e) {
    const formato = document.getElementById('formato').value;
    const formationSelects = document.querySelectorAll('.formation-select');
    
    if (formato && formationSelects.length > 0) {
        const defensas = parseInt(document.getElementById('defensas').value) || 0;
        const mediocampistas = parseInt(document.getElementById('mediocampistas').value) || 0;
        const delanteros = parseInt(document.getElementById('delanteros').value) || 0;
        const porteros = 1; // Siempre 1 portero
        
        const requiredPlayers = porteros + defensas + mediocampistas + delanteros;
        const selectedPlayers = Array.from(formationSelects).filter(select => select.value !== '').length;
        
        if (selectedPlayers !== requiredPlayers) {
            e.preventDefault();
            showError('Formación incompleta', `Debes seleccionar exactamente ${requiredPlayers} jugadores para esta formación (1 portero + ${defensas} defensas + ${mediocampistas} mediocampistas + ${delanteros} delanteros).`);
            return false;
        }
    }
});

// Inicializar si hay un formato seleccionado
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing formation selector');
    const formato = document.getElementById('formato').value;
    console.log('Initial formato value:', formato);
    if (formato) {
        updateFormation();
    }
    
    // Agregar event listener al select de formato
    document.getElementById('formato').addEventListener('change', function() {
        console.log('Formato changed to:', this.value);
        updateFormation();
    });
    
    // Agregar event listeners a los selectores de formación
    document.getElementById('defensas').addEventListener('change', function() {
        console.log('Defensas changed to:', this.value);
        updateFormationFromSelectors();
    });
    
    document.getElementById('mediocampistas').addEventListener('change', function() {
        console.log('Mediocampistas changed to:', this.value);
        updateFormationFromSelectors();
    });
    
    document.getElementById('delanteros').addEventListener('change', function() {
        console.log('Delanteros changed to:', this.value);
        updateFormationFromSelectors();
    });
    
    // Botón para generar nombre automático
    document.getElementById('generate-name-btn').addEventListener('click', function() {
        generateAutoName();
    });
});

function generateAutoName() {
    const equipoId = {{ $equipo->id }};
    const button = document.getElementById('generate-name-btn');
    const input = document.getElementById('nombre');
    
    // Mostrar loading en el botón
    const originalIcon = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    button.disabled = true;
    
    fetch(`/equipos/${equipoId}/plantillas/generate-name`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        input.value = data.name;
        
        // Efecto visual
        input.style.backgroundColor = '#d4edda';
        setTimeout(() => {
            input.style.backgroundColor = '';
        }, 1000);
        
        console.log('Generated name:', data.name);
    })
    .catch(error => {
        console.error('Error generating name:', error);
        showError('Error', 'Error al generar el nombre automático');
    })
    .finally(() => {
        // Restaurar botón
        button.innerHTML = originalIcon;
        button.disabled = false;
    });
}
</script>
@endsection
