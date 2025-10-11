<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MyClub - Competiciones Públicas')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link href="{{ asset('css/football-theme.css') }}" rel="stylesheet">
    @vite(['resources/css/public.css'])
    
    <!-- Meta tags para SEO -->
    <meta name="description" content="@yield('description', 'Consulta las competiciones de fútbol más emocionantes en MyClub. Tablas de posiciones, calendarios de partidos y estadísticas en tiempo real.')">
    <meta name="keywords" content="fútbol, competiciones, liga, copa, partidos, estadísticas, MyClub">
    <meta name="author" content="MyClub">
    
    <!-- Open Graph para redes sociales -->
    <meta property="og:title" content="@yield('title', 'MyClub - Competiciones Públicas')">
    <meta property="og:description" content="@yield('description', 'Consulta las competiciones de fútbol más emocionantes en MyClub.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'MyClub - Competiciones Públicas')">
    <meta name="twitter:description" content="@yield('description', 'Consulta las competiciones de fútbol más emocionantes en MyClub.')">
    <meta name="twitter:image" content="{{ asset('images/logo.png') }}">
</head>
<body class="public-layout d-flex flex-column min-vh-100">
    <!-- Header Público -->
    <header class="public-header">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('public.competiciones.index') }}">
                    <i class="fas fa-futbol me-2"></i>
                    <strong>MyClub</strong>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('public.competiciones.index') }}">
                                <i class="fas fa-trophy me-1"></i>Competiciones
                            </a>
                        </li>
                    </ul>
                    
                    <ul class="navbar-nav">
                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user me-1"></i>{{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <li><a class="dropdown-item" href="{{ route('equipos.index') }}">
                                        <i class="fas fa-shield-alt me-2"></i>Mis Equipos
                                    </a></li>
                                    <li><a class="dropdown-item" href="{{ route('stats.dashboard') }}">
                                        <i class="fas fa-chart-bar me-2"></i>Estadísticas
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus me-1"></i>Registrarse
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Breadcrumbs -->
    @hasSection('breadcrumbs')
        <nav aria-label="breadcrumb" class="bg-light py-2">
            <div class="container">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('public.competiciones.index') }}" class="text-decoration-none">
                            <i class="fas fa-home me-1"></i>Inicio
                        </a>
                    </li>
                    @yield('breadcrumbs')
                </ol>
            </div>
        </nav>
    @endif

    <!-- Contenido Principal -->
    <main class="public-main flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer Público -->
    <footer class="public-footer bg-dark text-light py-4 mt-auto">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">
                        <i class="fas fa-futbol me-2"></i>MyClub
                    </h5>
                    <p class="mb-3">
                        La plataforma más completa para gestionar equipos de fútbol, 
                        competiciones y estadísticas en tiempo real.
                    </p>
                </div>
                
                <div class="col-md-3">
                    <h6 class="mb-3">Enlaces Rápidos</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="{{ route('public.competiciones.index') }}" class="text-light text-decoration-none">
                                <i class="fas fa-trophy me-1"></i>Competiciones
                            </a>
                        </li>
                        @auth
                            <li class="mb-2">
                                <a href="{{ route('equipos.index') }}" class="text-light text-decoration-none">
                                    <i class="fas fa-shield-alt me-1"></i>Mis Equipos
                                </a>
                            </li>
                        @else
                            <li class="mb-2">
                                <a href="{{ route('login') }}" class="text-light text-decoration-none">
                                    <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('register') }}" class="text-light text-decoration-none">
                                    <i class="fas fa-user-plus me-1"></i>Registrarse
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
                
                <div class="col-md-3">
                    <h6 class="mb-3">Contacto</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>Las Palmas de Gran Canaria, España
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">
                        &copy; {{ date('Y') }} MyClub. Todos los derechos reservados.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-light text-decoration-none me-3">Política de Privacidad</a>
                    <a href="#" class="text-light text-decoration-none">Términos de Uso</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js para gráficos -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Configuración global
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}',
            publicUrl: '{{ url("/") }}'
        };
        
        // Inicializar componentes Bootstrap
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Inicializar dropdowns de Bootstrap
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });
        });
        
        // Auto-refresh para datos en tiempo real (opcional)
        @hasSection('auto-refresh')
            setInterval(function() {
                location.reload();
            }, 30000); // Refresh cada 30 segundos
        @endif
    </script>
    
    @stack('scripts')
</body>
</html>
