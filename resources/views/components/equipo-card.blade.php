@props(['equipo'])

<div class="col-12 col-sm-6 col-lg-4 mb-4">
    <div class="equipo-card animate-slide-up position-relative overflow-hidden" 
         @if($equipo->escudo) 
         style="background-image: url('{{ base64_encode(Storage::disk('public')->get('storage/' . $equipo->escudo)) }}'); background-size: cover; background-position: center; background-repeat: no-repeat;"
         @else
         style="background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-light) 100%);"
         @endif>
        
        <!-- Overlay con opacidad para legibilidad -->
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(2px);"></div>
        
        <!-- Contenido de la tarjeta -->
        <div class="card-body d-flex flex-column position-relative" style="z-index: 2;">
            <!-- Header con escudo pequeño -->
            <div class="d-flex align-items-center mb-3">
                @if($equipo->escudo)
                    <div class="me-3">
                        <img src="{{ base64_encode(Storage::disk('public')->get('storage/' . $equipo->escudo)) }}" 
                             alt="Escudo de {{ $equipo->nombre }}" 
                             class="rounded-circle border border-2 border-white shadow-sm" 
                             style="width: 50px; height: 50px; object-fit: cover;">
                    </div>
                @else
                    <div class="me-3">
                        <div class="rounded-circle border border-2 border-white shadow-sm bg-primary d-flex align-items-center justify-content-center" 
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-shield-alt text-white"></i>
                        </div>
                    </div>
                @endif
                <div>
                    <h5 class="card-title mb-0 text-dark fw-bold">{{ $equipo->nombre }}</h5>
                    @if($equipo->ciudad)
                        <small class="text-muted">{{ $equipo->ciudad }}</small>
                    @endif
                </div>
            </div>
            
            @if($equipo->descripcion)
                <p class="card-text text-muted mb-3">{{ Str::limit($equipo->descripcion, 80) }}</p>
            @endif
            
            <div class="mt-auto">
                <!-- Estadísticas mejoradas -->
                <div class="row text-center mb-3">
                    <div class="col-6">
                        <div class="bg-white rounded-3 p-2 shadow-sm">
                            <small class="text-muted d-block">Jugadores</small>
                            <div class="fw-bold text-primary fs-5">{{ $equipo->jugadores_count ?? $equipo->jugadores()->count() }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white rounded-3 p-2 shadow-sm">
                            <small class="text-muted d-block">Plantillas</small>
                            <div class="fw-bold text-warning fs-5">{{ $equipo->plantillas_count ?? $equipo->plantillas()->count() }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Botón principal -->
                <div class="d-grid mb-2">
                    <a href="{{ route('equipos.show', $equipo) }}" class="btn btn-primary btn-sm shadow-sm">
                        <i class="fas fa-eye me-1"></i> Ver Detalles
                    </a>
                </div>
                
                <!-- Botones de acción -->
                <div class="btn-group w-100 d-mobile-none" role="group">
                    <a href="{{ route('equipos.jugadores.index', $equipo) }}" 
                       class="btn btn-outline-success btn-sm" 
                       title="Ver Jugadores">
                        <i class="fas fa-users"></i>
                    </a>
                    <a href="{{ route('equipos.plantillas.index', $equipo) }}" 
                       class="btn btn-outline-warning btn-sm" 
                       title="Ver Plantillas">
                        <i class="fas fa-clipboard-list"></i>
                    </a>
                    <a href="{{ route('equipos.edit', $equipo) }}" 
                       class="btn btn-outline-secondary btn-sm" 
                       title="Editar Equipo">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('equipos.destroy', $equipo) }}" 
                          method="POST" 
                          class="d-inline" 
                          onsubmit="return confirmDelete('¿Estás seguro de que quieres eliminar este equipo?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-outline-danger btn-sm" 
                                title="Eliminar Equipo">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
                
                <!-- Botones para móviles -->
                <div class="d-mobile-block d-lg-none">
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ route('equipos.jugadores.index', $equipo) }}" class="btn btn-outline-success btn-sm w-100">
                                <i class="fas fa-users me-1"></i>Jugadores
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('equipos.plantillas.index', $equipo) }}" class="btn btn-outline-warning btn-sm w-100">
                                <i class="fas fa-clipboard-list me-1"></i>Plantillas
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('equipos.edit', $equipo) }}" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="fas fa-edit me-1"></i>Editar
                            </a>
                        </div>
                        <div class="col-6">
                            <form action="{{ route('equipos.destroy', $equipo) }}" method="POST" onsubmit="return confirmDelete('¿Estás seguro de que quieres eliminar este equipo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                    <i class="fas fa-trash me-1"></i>Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
