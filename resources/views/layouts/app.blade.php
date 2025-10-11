<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MyClub - Gestión de Plantillas de Fútbol')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="dns-prefetch" href="//fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
        @stack('scripts')
        
        <!-- Football Theme CSS -->
        <link rel="stylesheet" href="{{ asset('css/football-theme.css') }}">
        
        @stack('styles')
        
        <!-- Loader Animations -->
        <style>
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            @keyframes pulse {
                0%, 100% {
                    transform: scale(1);
                }
                50% {
                    transform: scale(1.05);
                }
            }
            
            @keyframes spin {
                0% {
                    transform: rotate(0deg);
                }
                100% {
                    transform: rotate(360deg);
                }
            }
            
            .page-loader.hidden {
                opacity: 0;
                visibility: hidden;
            }
        </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Loader -->
    <div id="page-loader" class="page-loader" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%); display: flex; align-items: center; justify-content: center; z-index: 9999; transition: opacity 0.5s ease-out, visibility 0.5s ease-out;">
        <div class="loader-content" style="text-align: center; color: white; animation: fadeInUp 0.8s ease-out;">
            <div class="loader-logo" style="margin-bottom: 2rem; animation: pulse 2s infinite;">
                <x-logo size="horizontal" height="40" />
            </div>
            <div class="loader-spinner" style="margin-bottom: 1.5rem;">
                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem; border-width: 0.3rem; border-color: rgba(255, 255, 255, 0.3); border-right-color: white; animation: spin 1s linear infinite;">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </div>
            <div class="loader-text">
                <p class="mb-0" style="font-size: 1.2rem; font-weight: 600; margin-bottom: 0.5rem; color: white;">Cargando MyClub...</p>
                <small style="color: rgba(255, 255, 255, 0.8); font-size: 0.9rem;">Gestión de Plantillas de Fútbol</small>
            </div>
        </div>
    </div>

    <div id="app" class="d-flex flex-column flex-grow-1">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
            <div class="container">
                <!-- Mobile menu toggle -->
                <button class="mobile-menu-toggle d-lg-none" type="button" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                
                <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                    <x-logo size="horizontal" height="32" class="me-2" />
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('equipos.*') ? 'active' : '' }}" href="{{ route('equipos.index') }}">
                                    <i class="fas fa-shield-alt me-1"></i>Mis Equipos
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="equiposDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-users me-1"></i>Gestión
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="equiposDropdown">
                                    <li><a class="dropdown-item" href="{{ route('equipos.create') }}">
                                        <i class="fas fa-plus me-2"></i>Nuevo Equipo
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><h6 class="dropdown-header">Equipos Rápidos</h6></li>
                                    @foreach(Auth::user()->equipos()->limit(3)->get() as $equipo)
                                        <li><a class="dropdown-item" href="{{ route('equipos.show', $equipo) }}">
                                            <i class="fas fa-shield-alt me-2"></i>{{ $equipo->nombre }}
                                        </a></li>
                                    @endforeach
                                </ul>
                            </li>
                        @endauth
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">
                                        <i class="fas fa-sign-in-alt me-1"></i>{{ __('Iniciar Sesión') }}
                                    </a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">
                                        <i class="fas fa-user-plus me-1"></i>{{ __('Registrarse') }}
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle user-menu-trigger" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <div class="user-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <span class="user-name">{{ Auth::user()->name }}</span>
                                    <i class="fas fa-chevron-down dropdown-arrow"></i>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end modern-user-menu" style="max-height: 80vh; overflow-y: auto;" aria-labelledby="navbarDropdown">
                                    <div class="user-menu-header">
                                        <div class="user-info">
                                            <div class="user-avatar-large">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div class="user-details">
                                                <h6 class="user-name-large">{{ Auth::user()->name }}</h6>
                                                <small class="user-email">{{ Auth::user()->email }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="dropdown-divider"></div>
                                    
                                    <div class="menu-section">
                                        <h6 class="menu-section-title">
                                            <i class="fas fa-home me-2"></i>Navegación
                                        </h6>
                                        <a class="dropdown-item modern-item" href="{{ route('home') }}">
                                            <div class="item-icon">
                                                <i class="fas fa-home"></i>
                                            </div>
                                            <div class="item-content">
                                                <span class="item-title">Inicio</span>
                                                <small class="item-description">Panel principal</small>
                                            </div>
                                        </a>
                                        <a class="dropdown-item modern-item" href="{{ route('equipos.index') }}">
                                            <div class="item-icon">
                                                <i class="fas fa-shield-alt"></i>
                                            </div>
                                            <div class="item-content">
                                                <span class="item-title">Mis Equipos</span>
                                                <small class="item-description">Gestionar equipos</small>
                                            </div>
                                        </a>
                                    </div>
                                    
                                    @if(Auth::user()->equipos()->count() > 0)
                                        <div class="dropdown-divider"></div>
                                        
                                        <div class="menu-section">
                                            <h6 class="menu-section-title">
                                                <i class="fas fa-star me-2"></i>Equipos Rápidos
                                            </h6>
                                            @foreach(Auth::user()->equipos()->limit(3)->get() as $equipo)
                                                <a class="dropdown-item modern-item" href="{{ route('equipos.show', $equipo) }}">
                                                    <div class="item-icon">
                                                        <i class="fas fa-shield-alt"></i>
                                                    </div>
                                                    <div class="item-content">
                                                        <span class="item-title">{{ $equipo->nombre }}</span>
                                                        <small class="item-description">{{ $equipo->jugadores->count() }} jugadores</small>
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                    
                                    <div class="dropdown-divider"></div>
                                    
        <div class="menu-section">
            <h6 class="menu-section-title">
                <i class="fas fa-trophy me-2"></i>Competiciones
            </h6>
            <a class="dropdown-item modern-item" href="{{ route('entrenador.competiciones.index') }}">
                <div class="item-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="item-content">
                    <span class="item-title">Mis Competiciones</span>
                    <small class="item-description">Ver competiciones</small>
                </div>
            </a>
            <a class="dropdown-item modern-item" href="{{ route('entrenador.competiciones.calendario') }}">
                <div class="item-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="item-content">
                    <span class="item-title">Calendario</span>
                    <small class="item-description">Ver partidos</small>
                </div>
            </a>
        </div>

        <div class="menu-section">
            <h6 class="menu-section-title">
                <i class="fas fa-chart-bar me-2"></i>Estadísticas
            </h6>
            <a class="dropdown-item modern-item" href="{{ route('stats.dashboard') }}">
                <div class="item-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="item-content">
                    <span class="item-title">Dashboard</span>
                    <small class="item-description">Ver estadísticas</small>
                </div>
            </a>
        </div>
                                    
                                    @if(Auth::user()->isAdmin())
                                        <div class="dropdown-divider"></div>
                                        
                                        <div class="menu-section">
                                            <h6 class="menu-section-title">
                                                <i class="fas fa-cogs me-2"></i>Administración
                                            </h6>
                                            <a class="dropdown-item modern-item" href="{{ route('admin.users.index') }}">
                                                <div class="item-icon">
                                                    <i class="fas fa-users-cog"></i>
                                                </div>
                                                <div class="item-content">
                                                    <span class="item-title">Gestión de Usuarios</span>
                                                    <small class="item-description">Administrar usuarios</small>
                                                </div>
                                            </a>
                <a class="dropdown-item modern-item" href="{{ route('admin.database.index') }}">
                    <div class="item-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="item-content">
                        <span class="item-title">Gestor de Base de Datos</span>
                        <small class="item-description">Administrar tablas y registros</small>
                    </div>
                </a>
                <a class="dropdown-item modern-item" href="{{ route('admin.artisan.index') }}">
                    <div class="item-icon">
                        <i class="fas fa-terminal"></i>
                    </div>
                    <div class="item-content">
                        <span class="item-title">Panel de Comandos</span>
                        <small class="item-description">Ejecutar comandos Artisan</small>
                    </div>
                </a>
                <a class="dropdown-item modern-item" href="{{ route('admin.competiciones.index') }}">
                    <div class="item-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="item-content">
                        <span class="item-title">Competiciones</span>
                        <small class="item-description">Gestionar competiciones</small>
                    </div>
                </a>
                                            <a class="dropdown-item modern-item" href="{{ route('logs.index') }}">
                                                <div class="item-icon">
                                                    <i class="fas fa-file-alt"></i>
                                                </div>
                                                <div class="item-content">
                                                    <span class="item-title">Log Viewer</span>
                                                    <small class="item-description">Ver logs del sistema</small>
                                                </div>
                                            </a>
                                        </div>
                                    @endif
                                    
                                    <div class="dropdown-divider"></div>
                                    
                                    <div class="menu-section">
                                        <h6 class="menu-section-title">
                                            <i class="fas fa-cog me-2"></i>Configuración
                                        </h6>
                                        <a class="dropdown-item modern-item" href="{{ route('equipos.create') }}">
                                            <div class="item-icon">
                                                <i class="fas fa-plus-circle"></i>
                                            </div>
                                            <div class="item-content">
                                                <span class="item-title">Nuevo Equipo</span>
                                                <small class="item-description">Crear un equipo</small>
                                            </div>
                                        </a>
                                        <a class="dropdown-item modern-item" href="{{ route('password.request') }}">
                                            <div class="item-icon">
                                                <i class="fas fa-key"></i>
                                            </div>
                                            <div class="item-content">
                                                <span class="item-title">Cambiar Contraseña</span>
                                                <small class="item-description">Restablecer contraseña</small>
                                            </div>
                                        </a>
                                    </div>
                                    
                                    <div class="dropdown-divider"></div>
                                    <div class="menu-section" style="position: sticky; bottom: 0; background: white; z-index: 20;">
                                        <a class="dropdown-item modern-item logout-item" href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <div class="item-icon logout-icon">
                                                <i class="fas fa-sign-out-alt"></i>
                                            </div>
                                            <div class="item-content">
                                                <span class="item-title">{{ __('Cerrar Sesión') }}</span>
                                                <small class="item-description">Salir de la aplicación</small>
                                            </div>
                                        </a>
                                    </div>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="flex-grow-1 d-flex flex-column p-2">
            <!-- Breadcrumbs -->
            @hasSection('breadcrumbs')
                <div class="container-fluid">
                    <nav aria-label="breadcrumb" class="my-3">
                        <ol class="breadcrumb">
                            @yield('breadcrumbs')
                        </ol>
                    </nav>
                </div>
            @endif

            <!-- Mensajes flash convertidos a SweetAlert2 -->
            @if(session('success'))
                <script type="module">
                    document.addEventListener('DOMContentLoaded', function() {
                        showSuccess('¡Éxito!', '{{ session('success') }}');
                    });
                </script>
            @endif

            @if(session('error'))
                <script type="module">
                    document.addEventListener('DOMContentLoaded', function() {
                        showError('Error', '{{ session('error') }}');
                    });
                </script>
            @endif

            @if(session('warning'))
                <script type="module">
                    document.addEventListener('DOMContentLoaded', function() {
                        showInfo('Advertencia', '{{ session('warning') }}');
                    });
                </script>
            @endif

            @if(session('info'))
                <script type="module">
                    document.addEventListener('DOMContentLoaded', function() {
                        showInfo('Información', '{{ session('info') }}');
                    });
                </script>
            @endif

            <!-- Contenido Principal -->
            <div class="flex-grow-1 d-flex flex-column">
                @hasSection('sidebar')
                    <!-- Sidebar Overlay para móviles -->
                    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
                    
                    <div class="container-fluid flex-grow-1">
                        <div class="row h-100">
                            <div class="col-auto d-none d-lg-block">
                                <div class="sidebar">
                                    @yield('sidebar')
                                </div>
                            </div>
                            <div class="col main-content d-flex flex-column">
                                <div class="flex-grow-1">
                                    @yield('content')
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sidebar móvil -->
                    <div class="sidebar d-lg-none" id="mobileSidebar">
                        @yield('sidebar')
                    </div>
                @else
                    <div class="container-fluid flex-grow-1 d-flex flex-column">
                        <div class="flex-grow-1">
                            @yield('content')
                        </div>
                    </div>
                @endif
            </div>
        </main>

        <!-- Footer -->
        <footer class="footer mt-auto">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <x-logo size="footer" height="25" class="me-2" />
                                <span class="text-white  ">Gestión de Plantillas de Fútbol</span>
                            </div>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <p class="mb-0">
                               Desarrollado por VacuumCoyote43 <a href="http://github.com/VacuumCoyote43" class="text-white" target="_blank"><i class="fab fa-github"></i></a>
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
    </div>

    @stack('scripts')
    
    <!-- JavaScript para funcionalidad móvil -->
    <script type="module">
        function toggleSidebar() {
            const sidebar = document.getElementById('mobileSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (sidebar && overlay) {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            }
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('mobileSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (sidebar && overlay) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        }
        
        // Cerrar sidebar al hacer clic en un enlace
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('#mobileSidebar a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', closeSidebar);
            });
        });
        
        // Cerrar sidebar al redimensionar la ventana
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 992) {
                closeSidebar();
            }
        });
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Configuración global de SweetAlert2 -->
    <script type="module">
        // Configuración global de SweetAlert2
        window.Swal = Swal;
        
        // Función helper para mostrar alertas de éxito
        window.showSuccess = function(title, text = '') {
            return Swal.fire({
                icon: 'success',
                title: title,
                text: text,
                confirmButtonText: 'OK',
                confirmButtonColor: '#28a745',
                timer: 3000,
                timerProgressBar: true
            });
        };
        
        // Función helper para mostrar alertas de error
        window.showError = function(title, text = '') {
            return Swal.fire({
                icon: 'error',
                title: title,
                text: text,
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc3545'
            });
        };
        
        // Función helper para mostrar alertas de confirmación
        window.showConfirm = function(title, text = '', confirmText = 'Sí', cancelText = 'No') {
            return Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#dc3545',
                confirmButtonText: confirmText,
                cancelButtonText: cancelText
            });
        };
        
        // Función helper para mostrar alertas de información
        window.showInfo = function(title, text = '') {
            return Swal.fire({
                icon: 'info',
                title: title,
                text: text,
                confirmButtonText: 'OK',
                confirmButtonColor: '#17a2b8'
            });
        };
        
        // Función helper para mostrar alertas de carga
        window.showLoading = function(title = 'Procesando...') {
            return Swal.fire({
                title: title,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        };
        
        // Función helper para confirmaciones de eliminación
        window.confirmDelete = function(message) {
            return Swal.fire({
                title: '¿Estás seguro?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                return result.isConfirmed;
            });
        };
    </script>

    <style>
    /* Navbar z-index */
    .navbar {
        z-index: 1000 !important;
        position: relative;
    }
    
    .navbar .dropdown-menu {
        z-index: 9999 !important;
    }
    
    /* Menú de Usuario Moderno */
    .user-menu-trigger {
        display: flex !important;
        align-items: center;
        gap: 8px;
        padding: 8px 12px !important;
        border-radius: 25px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .user-menu-trigger:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-1px);
    }

    .user-avatar {
        width: 32px;
        height: 32px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        color: white;
    }

    .user-name {
        color: white;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .dropdown-arrow {
        color: white;
        font-size: 0.7rem;
        transition: transform 0.3s ease;
    }

    .user-menu-trigger[aria-expanded="true"] .dropdown-arrow {
        transform: rotate(180deg);
    }

    /* Dropdown Menu Moderno */
    .modern-user-menu {
        background: white;
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        padding: 0;
        min-width: 280px;
        margin-top: 10px;
        overflow: hidden;
        z-index: 9999 !important;
        position: relative;
    }

    .user-menu-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        padding: 20px;
        color: white;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-avatar-large {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .user-details {
        flex: 1;
    }

    .user-name-large {
        margin: 0;
        font-weight: 600;
        font-size: 1rem;
    }

    .user-email {
        opacity: 0.8;
        font-size: 0.8rem;
    }

    .menu-section {
        padding: 15px 0;
    }

    .menu-section-title {
        color: #6c757d;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0 20px 10px 20px;
        padding-bottom: 5px;
        border-bottom: 1px solid #e9ecef;
    }

    .modern-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 20px;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #495057;
    }

    .modern-item:hover {
        background: #f8f9fa;
        color: #495057;
        transform: translateX(5px);
    }

    .item-icon {
        width: 35px;
        height: 35px;
        background: #e9ecef;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        color: #6c757d;
        transition: all 0.3s ease;
    }

    .modern-item:hover .item-icon {
        background: #28a745;
        color: white;
        transform: scale(1.1);
    }

    .item-content {
        flex: 1;
    }

    .item-title {
        display: block;
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 2px;
    }

    .item-description {
        color: #6c757d;
        font-size: 0.75rem;
        margin: 0;
    }

    .logout-item {
        color: #dc3545 !important;
    }

    .logout-item:hover {
        background: #f8d7da !important;
        color: #721c24 !important;
    }

    .logout-icon {
        background: #f8d7da !important;
        color: #dc3545 !important;
    }

    .logout-item:hover .logout-icon {
        background: #dc3545 !important;
        color: white !important;
    }

    .dropdown-divider {
        margin: 0;
        border-color: #e9ecef;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .user-name {
            display: none;
        }
        
        .user-menu-trigger {
            padding: 6px 10px !important;
        }
        
        .modern-user-menu {
            min-width: 250px;
        }
        
        .user-menu-header {
            padding: 15px;
        }
        
        .user-info {
            gap: 12px;
        }
        
        .user-avatar-large {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
        
        .modern-item {
            padding: 10px 15px;
            gap: 12px;
        }
        
        .item-icon {
            width: 30px;
            height: 30px;
            font-size: 0.8rem;
        }
    }
    </style>

    <!-- Bootstrap JS -->
    
    <!-- Loader Script -->
    <script type="module">
        // Ocultar loader cuando la página esté completamente cargada
        window.addEventListener('load', function() {
            const loader = document.getElementById('page-loader');
            if (loader) {
                // Añadir clase hidden para la transición
                loader.classList.add('hidden');
                
                // Remover completamente después de la transición
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 500);
            }
        });

        // Ocultar loader después de un tiempo máximo (fallback)
        setTimeout(function() {
            const loader = document.getElementById('page-loader');
            if (loader && !loader.classList.contains('hidden')) {
                loader.classList.add('hidden');
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 500);
            }
        }, 3000);

        // Función para mostrar loader programáticamente
        function showLoader() {
            const loader = document.getElementById('page-loader');
            if (loader) {
                loader.style.display = 'flex';
                loader.classList.remove('hidden');
            }
        }

        // Función para ocultar loader programáticamente
        function hideLoader() {
            const loader = document.getElementById('page-loader');
            if (loader) {
                loader.classList.add('hidden');
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 500);
            }
        }

        // Interceptar navegación para mostrar loader
        document.addEventListener('DOMContentLoaded', function() {
            // Interceptar clicks en enlaces
            document.addEventListener('click', function(e) {
                const link = e.target.closest('a');
                if (link && link.href && !link.href.includes('#') && !link.target) {
                    // Solo mostrar loader para navegación interna
                    if (link.href.includes(window.location.hostname)) {
                        showLoader();
                    }
                }
            });

            // Interceptar formularios
            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (form.tagName === 'FORM' && form.method.toLowerCase() === 'post') {
                    showLoader();
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
