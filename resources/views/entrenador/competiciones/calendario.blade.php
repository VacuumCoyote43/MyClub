@extends('layouts.app')

@section('title', 'Calendario de Partidos')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-calendar-alt me-2"></i>Calendario de Partidos
                    </h1>
                    <p class="text-muted mb-0">Todos los partidos de tus equipos</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('entrenador.competiciones.index') }}" class="btn btn-info">
                        <i class="fas fa-trophy me-2"></i>Mis Competiciones
                    </a>
                </div>
            </div>

            <!-- Filtros -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <label for="filtro-competicion" class="form-label">Competición:</label>
                                    <select class="form-select" id="filtro-competicion">
                                        <option value="">Todas las competiciones</option>
                                        @foreach($partidosPorCompeticion as $competicionId => $partidosCompeticion)
                                            @if($competicionId === 'sin_competicion')
                                                <option value="{{ $competicionId }}">Sin Competición</option>
                                            @else
                                                @php
                                                    $partido = $partidosCompeticion->first();
                                                    $competicion = $partido->jornada && $partido->jornada->competicion ? $partido->jornada->competicion : null;
                                                @endphp
                                                @if($competicion)
                                                    <option value="{{ $competicionId }}">{{ $competicion->nombre }}</option>
                                                @endif
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filtro-estado" class="form-label">Estado:</label>
                                    <select class="form-select" id="filtro-estado">
                                        <option value="">Todos los estados</option>
                                        <option value="pendiente">Pendiente</option>
                                        <option value="jugado">Jugado</option>
                                        <option value="cancelado">Cancelado</option>
                                        <option value="aplazado">Aplazado</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filtro-equipo" class="form-label">Equipo:</label>
                                    <select class="form-select" id="filtro-equipo">
                                        <option value="">Todos los equipos</option>
                                        @foreach($equipos as $equipo)
                                            <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-grid">
                                        <button type="button" class="btn btn-primary" onclick="aplicarFiltros()">
                                            <i class="fas fa-filter me-2"></i>Aplicar Filtros
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calendario -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-alt me-2"></i>Calendario de Partidos
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="calendar"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Partidos -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-list me-2"></i>Lista de Partidos
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($partidos->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Fecha</th>
                                                <th>Partido</th>
                                                <th>Competición</th>
                                                <th>Jornada</th>
                                                <th>Ubicación</th>
                                                <th>Resultado</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($partidos as $partido)
                                                <tr data-competicion="{{ $partido->jornada && $partido->jornada->competicion ? $partido->jornada->competicion->id : 'sin_competicion' }}" 
                                                    data-estado="{{ $partido->estado }}"
                                                    data-equipo-local="{{ $partido->equipo_local_id }}"
                                                    data-equipo-visitante="{{ $partido->equipo_visitante_id }}">
                                                    <td>
                                                        <div>
                                                            <strong>{{ $partido->fecha_hora->format('d/m/Y') }}</strong>
                                                            <br>
                                                            <small class="text-muted">{{ $partido->fecha_hora->format('H:i') }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="me-3">
                                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                                                    <i class="fas fa-futbol text-white" style="font-size: 0.8rem;"></i>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $partido->equipoLocal->nombre }} vs {{ $partido->equipoVisitante ? $partido->equipoVisitante->nombre : 'Rival' }}</h6>
                                                                @if($partido->descripcion)
                                                                    <small class="text-muted">{{ Str::limit($partido->descripcion, 50) }}</small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($partido->jornada && $partido->jornada->competicion)
                                                            <span class="badge bg-primary">{{ $partido->jornada->competicion->nombre }}</span>
                                                        @else
                                                            <span class="badge bg-secondary">Sin Competición</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($partido->jornada)
                                                            {{ $partido->jornada->nombre }}
                                                        @else
                                                            <span class="text-muted">Sin jornada</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($partido->ubicacion)
                                                            {{ $partido->ubicacion }}
                                                        @else
                                                            <span class="text-muted">Por definir</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($partido->estaJugado())
                                                            <div class="text-center">
                                                                <h5 class="mb-0 text-success">{{ $partido->marcador }}</h5>
                                                                @if($partido->ganador)
                                                                    <small class="text-muted">Ganador: {{ $partido->ganador->nombre }}</small>
                                                                @elseif($partido->es_empate)
                                                                    <small class="text-muted">Empate</small>
                                                                @endif
                                                            </div>
                                                        @else
                                                            <span class="text-muted">vs</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $partido->color_estado }}">
                                                            {{ $partido->estado_formateado }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <div class="mb-4">
                                        <i class="fas fa-calendar-times text-muted" style="font-size: 4rem;"></i>
                                    </div>
                                    <h5 class="text-muted">No hay partidos programados</h5>
                                    <p class="text-muted">Tus equipos no tienen partidos en ninguna competición</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script type="module">
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: function(info, successCallback, failureCallback) {
            fetch('{{ route("entrenador.competiciones.api-eventos") }}')
                .then(response => response.json())
                .then(data => {
                    successCallback(data);
                })
                .catch(error => {
                    failureCallback(error);
                });
        },
        eventClick: function(info) {
            // Mostrar información del partido en un modal o tooltip
            var event = info.event;
            var extendedProps = event.extendedProps;
            
            var modal = `
                <div class="modal fade" id="partidoModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">${event.title}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-6">
                                        <strong>Competición:</strong>
                                        <p>${extendedProps.competicion}</p>
                                    </div>
                                    <div class="col-6">
                                        <strong>Jornada:</strong>
                                        <p>${extendedProps.jornada}</p>
                                    </div>
                                    <div class="col-6">
                                        <strong>Fecha:</strong>
                                        <p>${event.start.toLocaleDateString('es-ES')}</p>
                                    </div>
                                    <div class="col-6">
                                        <strong>Hora:</strong>
                                        <p>${event.start.toLocaleTimeString('es-ES', {hour: '2-digit', minute: '2-digit'})}</p>
                                    </div>
                                    <div class="col-6">
                                        <strong>Ubicación:</strong>
                                        <p>${extendedProps.ubicacion || 'Por definir'}</p>
                                    </div>
                                    <div class="col-6">
                                        <strong>Estado:</strong>
                                        <p><span class="badge bg-${extendedProps.estado === 'jugado' ? 'success' : extendedProps.estado === 'pendiente' ? 'warning' : 'danger'}">${extendedProps.estado}</span></p>
                                    </div>
                                    ${extendedProps.resultado ? `
                                    <div class="col-12">
                                        <strong>Resultado:</strong>
                                        <p>${extendedProps.resultado}</p>
                                    </div>
                                    ` : ''}
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remover modal anterior si existe
            var existingModal = document.getElementById('partidoModal');
            if (existingModal) {
                existingModal.remove();
            }
            
            // Añadir nuevo modal
            document.body.insertAdjacentHTML('beforeend', modal);
            
            // Mostrar modal
            var modalInstance = new bootstrap.Modal(document.getElementById('partidoModal'));
            modalInstance.show();
        }
    });
    
    calendar.render();
});

function aplicarFiltros() {
    var competicion = document.getElementById('filtro-competicion').value;
    var estado = document.getElementById('filtro-estado').value;
    var equipo = document.getElementById('filtro-equipo').value;
    
    var filas = document.querySelectorAll('tbody tr');
    
    filas.forEach(function(fila) {
        var mostrar = true;
        
        if (competicion && fila.dataset.competicion !== competicion) {
            mostrar = false;
        }
        
        if (estado && fila.dataset.estado !== estado) {
            mostrar = false;
        }
        
        if (equipo && fila.dataset.equipoLocal !== equipo && fila.dataset.equipoVisitante !== equipo) {
            mostrar = false;
        }
        
        fila.style.display = mostrar ? '' : 'none';
    });
}
</script>
@endpush
