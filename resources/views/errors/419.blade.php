@extends('errors.layout')

@section('title', 'Token Expirado - MyClub')

@section('content')
<div class="error-page token-expired">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-6 col-md-8 text-center">
                <!-- Animación de error -->
                <div class="error-animation mb-4">
                    <div class="error-icon token-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="error-number">419</div>
                </div>
                
                <!-- Contenido del error -->
                <div class="error-content">
                    <h1 class="error-title">Token de Seguridad Expirado</h1>
                    <p class="error-description">
                        Tu sesión ha expirado por seguridad. Esto sucede cuando permaneces inactivo 
                        durante mucho tiempo o cuando hay un problema con el token de seguridad.
                    </p>
                    
                    <!-- Información de seguridad -->
                    <div class="security-info mt-4">
                        <div class="alert alert-warning" role="alert">
                            <i class="fas fa-shield-alt me-2"></i>
                            <strong>¿Por qué ocurre esto?</strong>
                            <ul class="mb-0 mt-2 text-start">
                                <li>Tu sesión expiró por inactividad</li>
                                <li>El token de seguridad CSRF ha caducado</li>
                                <li>Medida de seguridad para proteger tu cuenta</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Acciones sugeridas -->
                    <div class="error-actions mt-4">
                        <button onclick="reloadWithFeedback()" class="btn btn-warning btn-lg me-3">
                            <i class="fas fa-redo me-2"></i>Recargar Página
                        </button>
                        <a href="{{ route('public.competiciones.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-home me-2"></i>Ir al Inicio
                        </a>
                    </div>
                    
                    <!-- Consejos de seguridad -->
                    <div class="security-tips mt-4">
                        <h5 class="mb-3">Consejos de Seguridad</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="tip-card">
                                    <div class="tip-icon">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <h6>Mantén tu sesión activa</h6>
                                    <small class="text-muted">Realiza acciones periódicamente</small>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="tip-card">
                                    <div class="tip-icon">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </div>
                                    <h6>Cierra sesión correctamente</h6>
                                    <small class="text-muted">Usa el botón de cerrar sesión</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Información adicional -->
                <div class="additional-info mt-5">
                    <div class="info-card">
                        <h5><i class="fas fa-info-circle me-2"></i>Información Adicional</h5>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <i class="fas fa-clock text-warning"></i>
                                    <div>
                                        <strong>Tiempo de sesión</strong>
                                        <small class="d-block text-muted">2 horas de inactividad</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <i class="fas fa-shield-alt text-success"></i>
                                    <div>
                                        <strong>Protección CSRF</strong>
                                        <small class="d-block text-muted">Activada</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.token-expired {
    background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);
}

.token-expired::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="time" width="25" height="25" patternUnits="userSpaceOnUse"><circle cx="12.5" cy="12.5" r="10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/><line x1="12.5" y1="12.5" x2="12.5" y2="7" stroke="rgba(255,255,255,0.1)" stroke-width="1"/><line x1="12.5" y1="12.5" x2="17" y2="12.5" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23time)"/></svg>');
    opacity: 0.2;
    pointer-events: none;
}

.token-icon {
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
    animation: time-tick 1s ease-in-out infinite;
}

.token-icon i {
    font-size: 3rem;
    color: #ffd700;
    animation: clock-rotate 2s linear infinite;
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
    background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);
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

.security-info .alert {
    background: rgba(253, 121, 168, 0.1);
    border: 1px solid rgba(253, 121, 168, 0.3);
    border-radius: 15px;
    backdrop-filter: blur(10px);
}

.security-info .alert ul {
    padding-left: 1.5rem;
}

.security-info .alert li {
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

.tip-card {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 15px;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
    height: 100%;
}

.tip-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.tip-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 1.2rem;
    color: white;
}

.info-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.info-card h5 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 1rem;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 10px;
    margin-bottom: 1rem;
}

.info-item i {
    font-size: 1.5rem;
    width: 40px;
    text-align: center;
}

.info-item div {
    flex: 1;
}

.info-item strong {
    display: block;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

@keyframes time-tick {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes clock-rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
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
    
    .tip-card {
        margin-bottom: 1rem;
    }
    
    .info-item {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
}
</style>
@endpush
@endsection