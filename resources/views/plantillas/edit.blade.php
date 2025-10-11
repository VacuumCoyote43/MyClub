@extends('layouts.app')

@section('title', 'Editar ' . $plantilla->nombre . ' - MyClub')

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
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.plantillas.show', [$equipo, $plantilla]) }}">
            <i class="fas fa-clipboard-list me-1"></i>{{ $plantilla->nombre }}
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-edit me-1"></i>Editar
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Editar Plantilla: {{ $plantilla->nombre }}</h4>
                    <a href="{{ route('equipos.plantillas.show', [$equipo, $plantilla]) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('equipos.plantillas.update', [$equipo, $plantilla]) }}" method="POST" id="plantilla-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre de la Plantilla *</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                               id="nombre" name="nombre" value="{{ old('nombre', $plantilla->nombre) }}" required>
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
                                        <option value="11" {{ old('formato', $plantilla->formato) == '11' ? 'selected' : '' }}>Fútbol 11</option>
                                        <option value="7" {{ old('formato', $plantilla->formato) == '7' ? 'selected' : '' }}>Fútbol 7</option>
                                        <option value="8" {{ old('formato', $plantilla->formato) == '8' ? 'selected' : '' }}>Fútbol 8</option>
                                    </select>
                                    @error('formato')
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
                                            <select class="form-select" id="defensas" name="defensas">
                                                <option value="">Seleccionar</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="mediocampistas" class="form-label">Número de Mediocampistas</label>
                                            <select class="form-select" id="mediocampistas" name="mediocampistas">
                                                <option value="">Seleccionar</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="delanteros" class="form-label">Número de Delanteros</label>
                                            <select class="form-select" id="delanteros" name="delanteros">
                                                <option value="">Seleccionar</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                      id="descripcion" name="descripcion" rows="2">{{ old('descripcion', $plantilla->descripcion) }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="fecha_partido" class="form-label">Fecha del Partido</label>
                                    <input type="date" class="form-control @error('fecha_partido') is-invalid @enderror" 
                                           id="fecha_partido" name="fecha_partido" 
                                           value="{{ old('fecha_partido', $plantilla->fecha_partido ? $plantilla->fecha_partido->format('Y-m-d') : '') }}">
                                    @error('fecha_partido')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="rival" class="form-label">Rival</label>
                                    <input type="text" class="form-control @error('rival') is-invalid @enderror" 
                                           id="rival" name="rival" value="{{ old('rival', $plantilla->rival) }}">
                                    @error('rival')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="competencia" class="form-label">Competencia</label>
                                    <input type="text" class="form-control @error('competencia') is-invalid @enderror" 
                                           id="competencia" name="competencia" value="{{ old('competencia', $plantilla->competencia) }}">
                                    @error('competencia')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Formación -->
                        <div class="mb-4">
                            <h5>Formación y Alineación</h5>
                            <p class="text-muted">Selecciona los jugadores para cada posición según el formato elegido.</p>
                            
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
                                @php
                                    $suplentesIds = $plantilla->suplentes ? collect($plantilla->suplentes)->pluck('jugador_id')->toArray() : [];
                                @endphp
                                @foreach($jugadores as $jugador)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input substitute-checkbox" type="checkbox" 
                                               value="{{ $jugador->id }}" id="substitute_{{ $jugador->id }}" 
                                               name="suplentes[]" {{ in_array($jugador->id, $suplentesIds) ? 'checked' : '' }}>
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
                            <a href="{{ route('equipos.plantillas.show', [$equipo, $plantilla]) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Plantilla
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

// Configuración de opciones máximas por formato
const maxOptions = {
    11: { defensas: 5, mediocampistas: 5, delanteros: 4 },
    7: { defensas: 3, mediocampistas: 3, delanteros: 2 },
    8: { defensas: 4, mediocampistas: 4, delanteros: 3 }
};

function setupFormationOptions(formato, preserveValues = false) {
    console.log('setupFormationOptions called with:', { formato, preserveValues });
    
    const defensasSelect = document.getElementById('defensas');
    const mediocampistasSelect = document.getElementById('mediocampistas');
    const delanterosSelect = document.getElementById('delanteros');
    
    const limits = maxOptions[formato];
    
    // Limpiar opciones
    defensasSelect.innerHTML = '<option value="">Seleccionar</option>';
    mediocampistasSelect.innerHTML = '<option value="">Seleccionar</option>';
    delanterosSelect.innerHTML = '<option value="">Seleccionar</option>';
    
    // Agregar opciones
    for (let i = 1; i <= limits.defensas; i++) {
        defensasSelect.innerHTML += `<option value="${i}">${i}</option>`;
    }
    for (let i = 1; i <= limits.mediocampistas; i++) {
        mediocampistasSelect.innerHTML += `<option value="${i}">${i}</option>`;
    }
    for (let i = 1; i <= limits.delanteros; i++) {
        delanterosSelect.innerHTML += `<option value="${i}">${i}</option>`;
    }
    
    // Obtener valores actuales para preservar si es necesario
    const currentValues = {
        defensas: defensasSelect.value,
        mediocampistas: mediocampistasSelect.value,
        delanteros: delanterosSelect.value
    };
    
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
    
    console.log('Formation options setup completed for formato:', formato);
    
    // Agregar event listeners después de configurar las opciones
    addFormationSelectorListeners();
}

function updateFormation() {
    console.log('updateFormation called');
    const formato = document.getElementById('formato').value;
    const configDiv = document.getElementById('formation-config');
    
    if (!formato) {
        configDiv.style.display = 'none';
        return;
    }
    
    // Mostrar configuración de formación
    configDiv.style.display = 'block';
    
    // Configurar opciones de formación
    setupFormationOptions(formato);
    
    // Actualizar la formación con los valores por defecto
    updateFormationFromSelectors();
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
            
            // Obtener alineación actual
            const currentFormation = @json($plantilla->alineacion);
            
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
                            const isSelected = currentFormation[pos] == {{ $jugador->id }};
                            html += `<option value="{{ $jugador->id }}" data-jugador="{{ $jugador->id }}" ${isSelected ? 'selected' : ''}>`;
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
                        
                        // Habilitar en suplentes solo si no están seleccionados en formación
                        document.querySelectorAll('.substitute-checkbox').forEach(checkbox => {
                            const isSelectedInFormation = Array.from(document.querySelectorAll('.formation-select')).some(select => select.value === checkbox.value);
                            if (!isSelectedInFormation) {
                                checkbox.disabled = false;
                            }
                        });
                    }
                });
            });
            
            // Inicializar estado de los selects
            document.querySelectorAll('.formation-select').forEach(select => {
                if (select.value) {
                    select.dispatchEvent(new Event('change'));
                }
            });
            
            // Inicializar estado de suplentes
            initializeSubstitutesState();
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Error', 'Error al cargar la formación.');
        });
}

function generateAutoName() {
    const equipoId = {{ $equipo->id }};
    const button = document.getElementById('generate-name-btn');
    const input = document.getElementById('nombre');
    
    // Show loading on the button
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
        // Visual effect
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
        // Restore button
        button.innerHTML = originalIcon;
        button.disabled = false;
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
        // Calcular jugadores requeridos dinámicamente
        const defensas = parseInt(document.getElementById('defensas').value) || 0;
        const mediocampistas = parseInt(document.getElementById('mediocampistas').value) || 0;
        const delanteros = parseInt(document.getElementById('delanteros').value) || 0;
        const requiredPlayers = defensas + mediocampistas + delanteros + 1; // +1 portero
        
        const selectedPlayers = Array.from(formationSelects).filter(select => select.value !== '').length;
        
        if (selectedPlayers !== requiredPlayers) {
            e.preventDefault();
            showError('Formación incompleta', `Debes seleccionar exactamente ${requiredPlayers} jugadores para la formación configurada.`);
            return false;
        }
    }
});

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Formato change
    document.getElementById('formato').addEventListener('change', function() {
        updateFormation();
    });
    
    // Generate name button
    document.getElementById('generate-name-btn').addEventListener('click', generateAutoName);
    
    // Initialize if formato is already selected
    const formato = document.getElementById('formato').value;
    if (formato) {
        updateFormation();
    }
});

// Función para agregar event listeners a los selectores de formación
function addFormationSelectorListeners() {
    const defensasSelect = document.getElementById('defensas');
    const mediocampistasSelect = document.getElementById('mediocampistas');
    const delanterosSelect = document.getElementById('delanteros');
    
    if (defensasSelect) {
        defensasSelect.removeEventListener('change', updateFormationFromSelectors);
        defensasSelect.addEventListener('change', updateFormationFromSelectors);
    }
    
    if (mediocampistasSelect) {
        mediocampistasSelect.removeEventListener('change', updateFormationFromSelectors);
        mediocampistasSelect.addEventListener('change', updateFormationFromSelectors);
    }
    
    if (delanterosSelect) {
        delanterosSelect.removeEventListener('change', updateFormationFromSelectors);
        delanterosSelect.addEventListener('change', updateFormationFromSelectors);
    }
}

// Función para inicializar el estado de los suplentes
function initializeSubstitutesState() {
    document.querySelectorAll('.substitute-checkbox').forEach(checkbox => {
        const isSelectedInFormation = Array.from(document.querySelectorAll('.formation-select')).some(select => select.value === checkbox.value);
        
        if (isSelectedInFormation) {
            checkbox.disabled = true;
            checkbox.checked = false;
        } else {
            checkbox.disabled = false;
        }
    });
}
</script>
@endsection
