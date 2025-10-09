@props(['jugador', 'equipo'])

<div class="col-md-6 col-lg-4 mb-4 animate-slide-up" 
     data-posicion="{{ $jugador->posicion }}" 
     data-status="{{ $jugador->activo ? 'active' : 'inactive' }}">
    
    <div class="card h-100 professional-card {{ !$jugador->activo ? 'inactive-player' : '' }}">
        <!-- Header con número de camiseta -->
        <div class="card-header-custom position-relative">
            @if($jugador->foto)
                <img src="{{ base64_encode(Storage::disk('public')->get('storage/' . $jugador->foto)) }}" 
                     class="player-photo" 
                     alt="Foto de {{ $jugador->nombre_completo }}"> 
            @else
                <div class="player-photo-placeholder">
                    <i class="fas fa-user"></i>
                </div>
            @endif
            
            <!-- Número de camiseta -->
            @if($jugador->numero_camiseta)
                <div class="jersey-number">
                    #{{ $jugador->numero_camiseta }}
                </div>
            @endif
            
            <!-- Estado del jugador -->
            <div class="player-status">
                @if($jugador->activo)
                    <span class="status-badge active">
                        <i class="fas fa-check-circle"></i>
                    </span>
                @else
                    <span class="status-badge inactive">
                        <i class="fas fa-pause-circle"></i>
                    </span>
                @endif
            </div>
        </div>
        
        <!-- Contenido de la tarjeta -->
        <div class="card-body d-flex flex-column">
            <!-- Nombre y posición -->
            <div class="player-info mb-3">
                <h5 class="player-name">{{ $jugador->nombre_completo }}</h5>
                <div class="position-badge position-{{ strtolower($jugador->posicion) }}">
                    {{ $jugador->posicion }}
                </div>
            </div>
            
            <!-- Estadísticas del jugador -->
            <div class="player-stats mb-3">
                @if($jugador->edad)
                    <div class="stat-item">
                        <i class="fas fa-birthday-cake stat-icon"></i>
                        <span class="stat-value">{{ $jugador->edad }} años</span>
                    </div>
                @endif
                
                @if($jugador->nacionalidad)
                    <div class="stat-item">
                        <i class="fas fa-flag stat-icon"></i>
                        <span class="stat-value">{{ $jugador->nacionalidad }}</span>
                    </div>
                @endif
                
                @if($jugador->altura)
                    <div class="stat-item">
                        <i class="fas fa-ruler-vertical stat-icon"></i>
                        <span class="stat-value">{{ $jugador->altura }}m</span>
                    </div>
                @endif
                
                @if($jugador->peso)
                    <div class="stat-item">
                        <i class="fas fa-weight stat-icon"></i>
                        <span class="stat-value">{{ $jugador->peso }}kg</span>
                    </div>
                @endif
            </div>
            
            <!-- Acciones -->
            <div class="mt-auto">
                <div class="action-buttons">
                    <!-- Botones principales -->
                    <div class="main-actions">
                        <a href="{{ route('equipos.jugadores.show', [$equipo, $jugador]) }}" 
                           class="btn btn-primary btn-main-action" 
                           title="Ver detalles">
                            <i class="fas fa-eye"></i>
                            <span>Ver</span>
                        </a>
                        
                        <a href="{{ route('equipos.jugadores.edit', [$equipo, $jugador]) }}" 
                           class="btn btn-outline-secondary btn-main-action" 
                           title="Editar jugador">
                            <i class="fas fa-edit"></i>
                            <span>Editar</span>
                        </a>
                    </div>
                    
                    <!-- Botones secundarios -->
                    <div class="secondary-actions">
                        <form action="{{ route('equipos.jugadores.toggle-status', [$equipo, $jugador]) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-outline-{{ $jugador->activo ? 'warning' : 'success' }} btn-secondary-action" 
                                    title="{{ $jugador->activo ? 'Desactivar' : 'Activar' }}">
                                <i class="fas fa-{{ $jugador->activo ? 'pause' : 'play' }}"></i>
                            </button>
                        </form>
                        
                        <form action="{{ route('equipos.jugadores.destroy', [$equipo, $jugador]) }}" 
                              method="POST" 
                              class="d-inline" 
                              onsubmit="return confirmDelete('¿Estás seguro de que quieres eliminar este jugador?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-outline-danger btn-secondary-action" 
                                    title="Eliminar jugador">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
