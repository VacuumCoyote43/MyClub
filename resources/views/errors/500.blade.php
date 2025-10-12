@extends('errors.layout')

@section('title', 'Error del Servidor - MyClub')

@section('content')
<div class="error-page server-error">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-6 col-md-8 text-center">
                <!-- Animación de error -->
                <div class="error-animation mb-4">
                    <div class="error-icon server-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="error-number">500</div>
                </div>
                
                <!-- Contenido del error -->
                <div class="error-content">
                    <h1 class="error-title">Error del Servidor</h1>
                    <p class="error-description">
                        Algo salió mal en nuestro servidor. Nuestro equipo técnico ha sido notificado 
                        y está trabajando para solucionarlo lo antes posible.
                    </p>
                    
                    <!-- Información técnica -->
                    <div class="error-details mt-4">
                        <div class="alert alert-warning" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>¿Qué puedes hacer?</strong>
                            <ul class="mb-0 mt-2 text-start">
                                <li>Intenta recargar la página en unos minutos</li>
                                <li>Verifica tu conexión a internet</li>
                                <li>Si el problema persiste, contacta con soporte</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Acciones sugeridas -->
                    <div class="error-actions mt-4">
                        <button onclick="reloadWithFeedback()" class="btn btn-warning btn-lg me-3">
                            <i class="fas fa-redo me-2"></i>Reintentar
                        </button>
                        <a href="{{ route('public.competiciones.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-home me-2"></i>Ir al Inicio
                        </a>
                    </div>
                    
                    <!-- Estado del sistema -->
                    <div class="system-status mt-4">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="status-card">
                                    <div class="status-indicator status-ok"></div>
                                    <h6>Base de Datos</h6>
                                    <small class="text-muted">Operativa</small>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="status-card">
                                    <div class="status-indicator status-error"></div>
                                    <h6>Servidor Web</h6>
                                    <small class="text-muted">Error temporal</small>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="status-card">
                                    <div class="status-indicator status-ok"></div>
                                    <h6>CDN</h6>
                                    <small class="text-muted">Funcionando</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Información de contacto -->
                <div class="error-contact mt-5">
                    <div class="contact-card">
                        <h5><i class="fas fa-headset me-2"></i>¿Necesitas Ayuda?</h5>
                        <p class="mb-3">Si el problema persiste, nuestro equipo de soporte está aquí para ayudarte.</p>
                        <div class="contact-options">
                            <a href="mailto:soporte@myclub.com" class="btn btn-outline-primary btn-sm me-2">
                                <i class="fas fa-envelope me-1"></i>Email
                            </a>
                            <a href="#" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-comments me-1"></i>Chat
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
.server-error {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
}

.server-error::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="warning" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M10 0L20 10L10 20L0 10Z" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23warning)"/></svg>');
    opacity: 0.2;
    pointer-events: none;
}

.server-icon {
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
    animation: shake 0.5s ease-in-out infinite alternate;
}

.server-icon i {
    font-size: 3rem;
    color: #ffd700;
    animation: warning 1s ease-in-out infinite;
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
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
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

.error-details .alert {
    background: rgba(255, 193, 7, 0.1);
    border: 1px solid rgba(255, 193, 7, 0.3);
    border-radius: 15px;
    backdrop-filter: blur(10px);
}

.error-details .alert ul {
    padding-left: 1.5rem;
}

.error-details .alert li {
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

.status-card {
    background: rgba(255, 255, 255, 0.8);
    border-radius: 15px;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
}

.status-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    background: rgba(255, 255, 255, 0.95);
}

.status-indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin: 0 auto 1rem;
    position: relative;
}

.status-indicator::after {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    border-radius: 50%;
    animation: pulse-ring 2s ease-out infinite;
}

.status-ok {
    background: #28a745;
}

.status-ok::after {
    background: rgba(40, 167, 69, 0.3);
}

.status-error {
    background: #dc3545;
}

.status-error::after {
    background: rgba(220, 53, 69, 0.3);
}

.contact-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.contact-card h5 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 1rem;
}

.contact-options .btn {
    border-radius: 25px;
    padding: 8px 20px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.contact-options .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

@keyframes shake {
    0% { transform: translateX(0); }
    100% { transform: translateX(5px); }
}

@keyframes warning {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes pulse-ring {
    0% {
        transform: scale(0.8);
        opacity: 1;
    }
    100% {
        transform: scale(2);
        opacity: 0;
    }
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
    
    .contact-options .btn {
        display: block;
        width: 100%;
        margin-bottom: 0.5rem;
    }
}
</style>
@endpush
@endsection