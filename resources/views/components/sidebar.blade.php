@props(['equipo' => null])

<div style="background: linear-gradient(180deg, #2E7D32 0%, #1B5E20 100%); color: white; width: 280px; padding: 0; min-height: 400px;">
    @if($equipo)
        <!-- Botón de cierre para móviles -->
        <div class="d-lg-none text-end p-3" style="color: white;">
            <button class="btn btn-outline-light btn-sm" onclick="closeSidebar()" style="color: white; border-color: white;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <!-- Información del Equipo -->
        <div class="team-info" style="padding: 2rem; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1);">
            <div class="team-logo" style="width: 80px; height: 80px; border-radius: 50%; border: 3px solid rgba(255,255,255,0.3); margin: 0 auto 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                <img src="{{ $equipo->escudo_url ?: asset('images/escudo-default.png') }}" alt="Escudo de {{ $equipo->nombre }}" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            
            <div class="team-name" style="font-size: 1.2rem; font-weight: 700; margin-bottom: 0.5rem; color: white;">{{ $equipo->nombre }}</div>
            <div class="team-city" style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">{{ $equipo->ciudad }}</div>
        </div>

        <!-- Estadísticas -->
        <div class="stats" style="padding: 0.2rem; display: flex; justify-content: space-around; text-align: center;">
            <div class="stat-item" style="flex: 1;">
                <div class="stat-number me-2" style="font-size: 1.5rem; font-weight: 700; color: #FF9800;">{{ $equipo->jugadores()->count() }}</div>
                <div class="stat-label" style="font-size: 0.8rem; color: rgba(255,255,255,0.9); text-transform: uppercase; letter-spacing: 0.5px;">Jugadores</div>
            </div>
            <div class="stat-item" style="flex: 1;">
                <div class="stat-number me-2" style="font-size: 1.5rem; font-weight: 700; color: #FF9800;">{{ $equipo->plantillas()->count() }}</div>
                <div class="stat-label" style="font-size: 0.8rem; color: rgba(255,255,255,0.9); text-transform: uppercase; letter-spacing: 0.5px;">Plantillas</div>
            </div>
        </div>
    @endif

    <!-- Navegación -->
    <nav class="nav flex-column" style="padding: 1rem 0;">
        <a href="{{ route('equipos.index') }}" class="nav-link {{ request()->routeIs('equipos.index') ? 'active' : '' }}" style="color: white; padding: 0.75rem 1.5rem; transition: all 0.3s ease; border-left: 3px solid transparent; font-weight: 500; text-decoration: none;">
            <i class="fas fa-shield-alt me-2"></i>Mis Equipos
        </a>

        <!-- Enlaces de Competiciones para Entrenadores -->
        <a href="{{ route('entrenador.competiciones.index') }}" class="nav-link {{ request()->routeIs('entrenador.competiciones.*') ? 'active' : '' }}" style="color: white; padding: 0.75rem 1.5rem; transition: all 0.3s ease; border-left: 3px solid transparent; font-weight: 500; text-decoration: none;">
            <i class="fas fa-trophy me-2"></i>Mis Competiciones
        </a>
        
        <a href="{{ route('entrenador.competiciones.calendario') }}" class="nav-link {{ request()->routeIs('entrenador.competiciones.calendario') ? 'active' : '' }}" style="color: white; padding: 0.75rem 1.5rem; transition: all 0.3s ease; border-left: 3px solid transparent; font-weight: 500; text-decoration: none;">
            <i class="fas fa-calendar-alt me-2"></i>Calendario
        </a>

        @if($equipo)
            <a href="{{ route('equipos.show', $equipo) }}" class="nav-link {{ request()->routeIs('equipos.show') ? 'active' : '' }}" style="color: white; padding: 0.75rem 1.5rem; transition: all 0.3s ease; border-left: 3px solid transparent; font-weight: 500; text-decoration: none;">
                <i class="fas fa-info-circle me-2"></i>Información
            </a>
            
            <a href="{{ route('equipos.jugadores.index', $equipo) }}" class="nav-link {{ request()->routeIs('equipos.jugadores.*') ? 'active' : '' }}" style="color: white; padding: 0.75rem 1.5rem; transition: all 0.3s ease; border-left: 3px solid transparent; font-weight: 500; text-decoration: none;">
                <i class="fas fa-users me-2"></i>Jugadores
            </a>
            
            <a href="{{ route('equipos.plantillas.index', $equipo) }}" class="nav-link {{ request()->routeIs('equipos.plantillas.*') ? 'active' : '' }}" style="color: white; padding: 0.75rem 1.5rem; transition: all 0.3s ease; border-left: 3px solid transparent; font-weight: 500; text-decoration: none;">
                <i class="fas fa-clipboard-list me-2"></i>Plantillas
            </a>
            
            <a href="{{ route('equipos.plantillas.historial.index', $equipo) }}" class="nav-link {{ request()->routeIs('equipos.plantillas.historial.*') ? 'active' : '' }}" style="color: white; padding: 0.75rem 1.5rem; transition: all 0.3s ease; border-left: 3px solid transparent; font-weight: 500; text-decoration: none;">
                <i class="fas fa-history me-2"></i>Historial
            </a>
            
            
            <a href="{{ route('equipos.usuarios.index', $equipo) }}" class="nav-link {{ request()->routeIs('equipos.usuarios.*') ? 'active' : '' }}" style="color: white; padding: 0.75rem 1.5rem; transition: all 0.3s ease; border-left: 3px solid transparent; font-weight: 500; text-decoration: none;">
                <i class="fas fa-users me-2"></i>Usuarios
            </a>
        @endif

        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" style="color: white; padding: 0.75rem 1.5rem; transition: all 0.3s ease; border-left: 3px solid transparent; font-weight: 500; text-decoration: none;">
            <i class="fas fa-home me-2"></i>Inicio
        </a>
        
        <a href="{{ route('equipos.create') }}" class="nav-link" style="color: white; padding: 0.75rem 1.5rem; transition: all 0.3s ease; border-left: 3px solid transparent; font-weight: 500; text-decoration: none;">
            <i class="fas fa-plus-circle me-2"></i>Nuevo Equipo
        </a>
    </nav>

    @if($equipo)
        <!-- Acciones Rápidas -->
        <div class="px-3 pb-3" style="padding: 0 1rem 1rem;">
            <h6 class="mb-3 text-center" style="color: white; margin-bottom: 1rem;">Acciones Rápidas</h6>
            <div class="d-grid gap-2">
                <a href="{{ route('equipos.jugadores.create', $equipo) }}" class="btn btn-success btn-sm" style="color: white; border-color: rgba(255,255,255,0.3);">
                    <i class="fas fa-user-plus me-1"></i>Agregar Jugador
                </a>
                <a href="{{ route('equipos.plantillas.create', $equipo) }}" class="btn btn-warning btn-sm" style="color: white; border-color: rgba(255,255,255,0.3);">
                    <i class="fas fa-plus me-1"></i>Nueva Plantilla
                </a>
            </div>
        </div>
    @endif
</div>

