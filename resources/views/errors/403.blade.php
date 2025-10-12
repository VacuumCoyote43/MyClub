@extends('errors.layout')

@section('title', 'Acceso Denegado - MyClub')

@section('content')
<div class="error-page access-denied">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-6 col-md-8 text-center">
                <!-- Animación de error -->
                <div class="error-animation mb-4">
                    <div class="error-icon lock-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="error-number">403</div>
                </div>
                
                <!-- Contenido del error -->
                <div class="error-content">
                    <h1 class="error-title">Acceso Denegado</h1>
                    <p class="error-description">
                        No tienes permisos para acceder a esta página. Esta área está restringida 
                        y requiere autorización especial.
                    </p>
                    
                    <!-- Información de permisos -->
                    <div class="permission-info mt-4">
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-shield-alt me-2"></i>
                            <strong>¿Por qué veo esto?</strong>
                            <ul class="mb-0 mt-2 text-start">
                                <li>Tu cuenta no tiene los permisos necesarios</li>
                                <li>La página requiere autenticación de administrador</li>
                                <li>El contenido está temporalmente restringido</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Acciones sugeridas -->
                    <div class="error-actions mt-4">
                        @auth
                            <a href="{{ route('home') }}" class="btn btn-primary btn-lg me-3">
                                <i class="fas fa-home me-2"></i>Ir al Inicio
                            </a>
                            <a href="{{ route('equipos.index') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-shield-alt me-2"></i>Mis Equipos
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Registrarse
                            </a>
                        @endauth
                    </div>
                    
                    <!-- Niveles de acceso -->
                    <div class="access-levels mt-4">
                        <h5 class="mb-3">Niveles de Acceso</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="level-card">
                                    <div class="level-icon user-level">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <h6>Usuario</h6>
                                    <small class="text-muted">Acceso básico</small>
                                    <div class="level-features">
                                        <span class="badge bg-success">Equipos</span>
                                        <span class="badge bg-success">Plantillas</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="level-card">
                                    <div class="level-icon coach-level">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                    </div>
                                    <h6>Entrenador</h6>
                                    <small class="text-muted">Acceso intermedio</small>
                                    <div class="level-features">
                                        <span class="badge bg-success">Competiciones</span>
                                        <span class="badge bg-success">Calendario</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="level-card">
                                    <div class="level-icon admin-level">
                                        <i class="fas fa-crown"></i>
                                    </div>
                                    <h6>Administrador</h6>
                                    <small class="text-muted">Acceso completo</small>
                                    <div class="level-features">
                                        <span class="badge bg-warning">Panel Admin</span>
                                        <span class="badge bg-warning">Gestión</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Solicitar acceso -->
                <div class="access-request mt-5">
                    <div class="request-card">
                        <h5><i class="fas fa-envelope me-2"></i>¿Necesitas Acceso?</h5>
                        <p class="mb-3">Si crees que deberías tener acceso a esta página, puedes solicitar permisos adicionales.</p>
                        <div class="request-options">
                            <a href="mailto:admin@myclub.com?subject=Solicitud de Acceso&body=Hola, necesito acceso a la página: {{ url()->current() }}" class="btn btn-outline-primary btn-sm me-2">
                                <i class="fas fa-envelope me-1"></i>Solicitar Acceso
                            </a>
                            <a href="{{ route('public.competiciones.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Volver
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.access-denied {
    background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);
}

.access-denied::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="lock" width="30" height="30" patternUnits="userSpaceOnUse"><rect width="30" height="30" fill="rgba(255,255,255,0.05)"/><circle cx="15" cy="15" r="8" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23lock)"/></svg>');
    opacity: 0.3;
    pointer-events: none;
}

.lock-icon {
    width: 120px;
    height: 120px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.3);
    animation: lock-bounce 2s ease-in-out infinite;
}

.lock-icon i {
    font-size: 3rem;
    color: #ffd700;
    animation: lock-shake 1s ease-in-out infinite;
}

.error-number {
    font-size: 8rem;
    font-weight: 900;
    color: #ffd700;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
    line-height: 1;
    margin-bottom: 1rem;
    animation: pulse 2s ease-in-out infinite;
}

.error-content {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 3rem 2rem;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.error-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.error-description {
    font-size: 1.2rem;
    color: #6c757d;
    line-height: 1.6;
    margin-bottom: 2rem;
}

.permission-info .alert {
    background: rgba(108, 92, 231, 0.1);
    border: 1px solid rgba(108, 92, 231, 0.3);
    border-radius: 15px;
    backdrop-filter: blur(10px);
}

.permission-info .alert ul {
    padding-left: 1.5rem;
}

.permission-info .alert li {
    margin-bottom: 0.5rem;
}

.error-actions .btn {
    border-radius: 50px;
    padding: 12px 30px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.error-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.level-card {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 15px;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
    height: 100%;
}

.level-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.level-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 1.5rem;
    color: white;
}

.user-level {
    background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
}

.coach-level {
    background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
}

.admin-level {
    background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%);
}

.level-features {
    margin-top: 1rem;
}

.level-features .badge {
    margin: 0.2rem;
    font-size: 0.7rem;
}

.request-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.request-card h5 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 1rem;
}

.request-options .btn {
    border-radius: 25px;
    padding: 8px 20px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.request-options .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

@keyframes lock-bounce {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes lock-shake {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(-5deg); }
    75% { transform: rotate(5deg); }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Responsive */
@media (max-width: 768px) {
    .error-number {
        font-size: 5rem;
    }
    
    .error-title {
        font-size: 2rem;
    }
    
    .error-content {
        padding: 2rem 1.5rem;
    }
    
    .error-actions .btn {
        display: block;
        width: 100%;
        margin-bottom: 1rem;
    }
    
    .error-actions .btn:last-child {
        margin-bottom: 0;
    }
    
    .request-options .btn {
        display: block;
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .level-card {
        margin-bottom: 1rem;
    }
}
</style>
@endpush
@endsection