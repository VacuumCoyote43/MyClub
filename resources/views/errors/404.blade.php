@extends('errors.layout')

@section('title', 'Página No Encontrada - MyClub')

@section('content')
<div class="error-page">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-6 col-md-8 text-center">
                <!-- Animación de error -->
                <div class="error-animation mb-4">
                    <div class="error-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <div class="error-number">404</div>
                </div>
                
                <!-- Contenido del error -->
                <div class="error-content">
                    <h1 class="error-title">¡Oops! Página no encontrada</h1>
                    <p class="error-description">
                        La página que estás buscando no existe o ha sido movida. 
                        No te preocupes, te ayudamos a encontrar lo que necesitas.
                    </p>
                    
                    <!-- Acciones sugeridas -->
                    <div class="error-actions mt-4">
                        <a href="{{ route('public.competiciones.index') }}" class="btn btn-primary btn-lg me-3">
                            <i class="fas fa-home me-2"></i>Ir al Inicio
                        </a>
                        <a href="{{ route('public.competiciones.index') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-trophy me-2"></i>Ver Competiciones
                        </a>
                    </div>
                    
                    <!-- Búsqueda rápida -->
                    <div class="error-search mt-4">
                        <p class="text-muted mb-3">¿Buscas algo específico?</p>
                        <form action="{{ route('public.competiciones.index') }}" method="GET" class="d-flex justify-content-center">
                            <div class="input-group" style="max-width: 400px;">
                                <input type="text" class="form-control" name="search" placeholder="Buscar competiciones..." aria-label="Buscar">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Información adicional -->
                <div class="error-info mt-5">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="info-card">
                                <i class="fas fa-trophy text-primary"></i>
                                <h6>Competiciones</h6>
                                <small class="text-muted">Ligas y copas activas</small>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="info-card">
                                <i class="fas fa-calendar text-success"></i>
                                <h6>Calendario</h6>
                                <small class="text-muted">Próximos partidos</small>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="info-card">
                                <i class="fas fa-chart-bar text-warning"></i>
                                <h6>Estadísticas</h6>
                                <small class="text-muted">Datos en tiempo real</small>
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
.error-page {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    position: relative;
    overflow: hidden;
}

.error-page::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
    pointer-events: none;
}

.error-icon {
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
    animation: float 3s ease-in-out infinite;
}

.error-icon i {
    font-size: 3rem;
    color: white;
    animation: search 2s ease-in-out infinite;
}

.error-number {
    font-size: 8rem;
    font-weight: 900;
    color: white;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

.error-search .form-control {
    border-radius: 50px 0 0 50px;
    border: 2px solid #e9ecef;
    padding: 12px 20px;
    font-size: 1rem;
}

.error-search .btn {
    border-radius: 0 50px 50px 0;
    border: 2px solid #e9ecef;
    border-left: none;
    padding: 12px 20px;
}

.error-search .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.info-card {
    background: rgba(255, 255, 255, 0.8);
    border-radius: 15px;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    background: rgba(255, 255, 255, 0.95);
}

.info-card i {
    font-size: 2rem;
    margin-bottom: 1rem;
    display: block;
}

.info-card h6 {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes search {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(-10deg); }
    75% { transform: rotate(10deg); }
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
}
</style>
@endpush
@endsection