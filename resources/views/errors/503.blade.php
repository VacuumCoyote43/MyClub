@extends('errors.layout')

@section('title', 'Servicio No Disponible - MyClub')

@section('content')
<div class="error-page service-unavailable">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-6 col-md-8 text-center">
                <!-- Animación de error -->
                <div class="error-animation mb-4">
                    <div class="error-icon maintenance-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="error-number">503</div>
                </div>
                
                <!-- Contenido del error -->
                <div class="error-content">
                    <h1 class="error-title">Servicio Temporalmente No Disponible</h1>
                    <p class="error-description">
                        Estamos realizando mantenimiento programado para mejorar tu experiencia. 
                        El servicio estará disponible nuevamente en breve.
                    </p>
                    
                    <!-- Información de mantenimiento -->
                    <div class="maintenance-info mt-4">
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>¿Qué está pasando?</strong>
                            <ul class="mb-0 mt-2 text-start">
                                <li>Actualización de la base de datos</li>
                                <li>Mejoras en el rendimiento del servidor</li>
                                <li>Implementación de nuevas funcionalidades</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Tiempo estimado -->
                    <div class="maintenance-time mt-4">
                        <div class="time-card">
                            <div class="time-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="time-info">
                                <h5>Tiempo Estimado</h5>
                                <div class="countdown" id="countdown">
                                    <div class="time-unit">
                                        <span class="time-value" id="hours">02</span>
                                        <span class="time-label">Horas</span>
                                    </div>
                                    <div class="time-separator">:</div>
                                    <div class="time-unit">
                                        <span class="time-value" id="minutes">30</span>
                                        <span class="time-label">Minutos</span>
                                    </div>
                                    <div class="time-separator">:</div>
                                    <div class="time-unit">
                                        <span class="time-value" id="seconds">00</span>
                                        <span class="time-label">Segundos</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Acciones sugeridas -->
                    <div class="error-actions mt-4">
                        <button onclick="reloadWithFeedback()" class="btn btn-primary btn-lg me-3">
                            <i class="fas fa-redo me-2"></i>Verificar Estado
                        </button>
                        <a href="mailto:soporte@myclub.com" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-envelope me-2"></i>Contactar Soporte
                        </a>
                    </div>
                    
                    <!-- Estado de servicios -->
                    <div class="services-status mt-4">
                        <h5 class="mb-3">Estado de Servicios</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="service-card">
                                    <div class="service-icon maintenance">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <h6>Base de Datos</h6>
                                    <small class="text-muted">En mantenimiento</small>
                                    <div class="service-progress">
                                        <div class="progress">
                                            <div class="progress-bar bg-warning" style="width: 75%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="service-card">
                                    <div class="service-icon maintenance">
                                        <i class="fas fa-server"></i>
                                    </div>
                                    <h6>Servidor Web</h6>
                                    <small class="text-muted">Actualizando</small>
                                    <div class="service-progress">
                                        <div class="progress">
                                            <div class="progress-bar bg-info" style="width: 60%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="service-card">
                                    <div class="service-icon online">
                                        <i class="fas fa-cloud"></i>
                                    </div>
                                    <h6>CDN</h6>
                                    <small class="text-muted">Operativo</small>
                                    <div class="service-progress">
                                        <div class="progress">
                                            <div class="progress-bar bg-success" style="width: 100%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Notificaciones -->
                <div class="notifications mt-5">
                    <div class="notification-card">
                        <h5><i class="fas fa-bell me-2"></i>Mantente Informado</h5>
                        <p class="mb-3">Recibe notificaciones sobre el estado del servicio y actualizaciones.</p>
                        <div class="notification-options">
                            <a href="#" class="btn btn-outline-primary btn-sm me-2">
                                <i class="fab fa-twitter me-1"></i>Twitter
                            </a>
                            <a href="#" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-envelope me-1"></i>Email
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
.service-unavailable {
    background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
}

.service-unavailable::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="maintenance" width="40" height="40" patternUnits="userSpaceOnUse"><rect width="40" height="40" fill="rgba(255,255,255,0.05)"/><circle cx="20" cy="20" r="15" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/><path d="M20 10v10l5 5" stroke="rgba(255,255,255,0.1)" stroke-width="2" fill="none"/></pattern></defs><rect width="100" height="100" fill="url(%23maintenance)"/></svg>');
    opacity: 0.2;
    pointer-events: none;
}

.maintenance-icon {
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
    animation: maintenance-pulse 2s ease-in-out infinite;
}

.maintenance-icon i {
    font-size: 3rem;
    color: #ffd700;
    animation: tools-rotate 3s linear infinite;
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
    background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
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

.maintenance-info .alert {
    background: rgba(0, 184, 148, 0.1);
    border: 1px solid rgba(0, 184, 148, 0.3);
    border-radius: 15px;
    backdrop-filter: blur(10px);
}

.maintenance-info .alert ul {
    padding-left: 1.5rem;
}

.maintenance-info .alert li {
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

.time-card {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.time-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2rem;
    color: white;
    animation: clock-tick 1s ease-in-out infinite;
}

.countdown {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    margin-top: 1rem;
}

.time-unit {
    text-align: center;
    background: rgba(0, 184, 148, 0.1);
    border-radius: 10px;
    padding: 1rem;
    min-width: 80px;
}

.time-value {
    display: block;
    font-size: 2rem;
    font-weight: 700;
    color: #00b894;
    line-height: 1;
}

.time-label {
    font-size: 0.8rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.time-separator {
    font-size: 2rem;
    font-weight: 700;
    color: #00b894;
    animation: blink 1s ease-in-out infinite;
}

.service-card {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 15px;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
    height: 100%;
}

.service-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.service-icon {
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

.service-icon.maintenance {
    background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%);
    animation: maintenance-bounce 2s ease-in-out infinite;
}

.service-icon.online {
    background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
}

.service-progress {
    margin-top: 1rem;
}

.service-progress .progress {
    height: 6px;
    border-radius: 3px;
    background: rgba(0, 0, 0, 0.1);
}

.notification-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.notification-card h5 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 1rem;
}

.notification-options .btn {
    border-radius: 25px;
    padding: 8px 20px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.notification-options .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

@keyframes maintenance-pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

@keyframes tools-rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes clock-tick {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}

@keyframes maintenance-bounce {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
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
    
    .countdown {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .time-separator {
        display: none;
    }
    
    .service-card {
        margin-bottom: 1rem;
    }
    
    .notification-options .btn {
        display: block;
        width: 100%;
        margin-bottom: 0.5rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Countdown timer
document.addEventListener('DOMContentLoaded', function() {
    // Set target time (2 hours 30 minutes from now)
    const targetTime = new Date().getTime() + (2.5 * 60 * 60 * 1000);
    
    function updateCountdown() {
        const now = new Date().getTime();
        const distance = targetTime - now;
        
        if (distance < 0) {
            // Maintenance completed
            document.getElementById('countdown').innerHTML = '<div class="text-success"><i class="fas fa-check-circle me-2"></i>Mantenimiento Completado</div>';
            return;
        }
        
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
        document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
        document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
    }
    
    // Update countdown every second
    setInterval(updateCountdown, 1000);
    updateCountdown(); // Initial call
});
</script>
@endpush
@endsection