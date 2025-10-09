@extends('layouts.app')

@section('title', 'Inicio - MyClub')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-home me-1"></i>Inicio
    </li>
@endsection

@section('content')
<div class="container">
    <!-- Bienvenida -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg animate-fade-in" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-5 text-center text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="display-5 mb-3 fw-bold">
                                <i class="fas fa-trophy me-3 text-warning"></i>¡Bienvenido a MyClub!
                            </h1>
                            <p class="lead mb-0 opacity-90">Tu plataforma profesional para gestionar equipos, jugadores y plantillas de fútbol.</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-4 d-inline-block">
                                <x-logo size="square" height="60" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Rápidas -->
    <div class="row mb-4">
        <x-stats-card 
            title="Equipos" 
            :value="Auth::user()->equipos()->count()" 
            icon="fas fa-shield-alt" 
            color="primary" 
        />
        <x-stats-card 
            title="Jugadores" 
            :value="Auth::user()->equipos()->withCount('jugadores')->get()->sum('jugadores_count')" 
            icon="fas fa-users" 
            color="success" 
        />
        <x-stats-card 
            title="Plantillas" 
            :value="Auth::user()->equipos()->withCount('plantillas')->get()->sum('plantillas_count')" 
            icon="fas fa-clipboard-list" 
            color="warning" 
        />
        <x-stats-card 
            title="Plantillas Activas" 
            :value="Auth::user()->equipos()->withCount(['plantillas' => function($query) { $query->where('activa', true); }])->get()->sum('plantillas_count')" 
            icon="fas fa-star" 
            color="info" 
        />
    </div>

    <!-- Acciones Rápidas -->
    <div class="row mb-4">
        <div class="col-12">
            <h4>Acciones Rápidas</h4>
        </div>
        <x-quick-action 
            title="Crear Equipo" 
            description="Registra un nuevo equipo de fútbol" 
            icon="fas fa-plus-circle" 
            color="primary" 
            :url="route('equipos.create')" 
        />
        <x-quick-action 
            title="Agregar Jugador" 
            :description="Auth::user()->equipos()->count() > 0 ? (Auth::user()->equipos()->count() == 1 ? 'Agrega jugadores a tu equipo' : 'Selecciona un equipo para agregar jugadores') : 'Primero crea un equipo'" 
            icon="fas fa-user-plus" 
            color="success" 
            :url="Auth::user()->equipos()->count() > 0 ? (Auth::user()->equipos()->count() == 1 ? route('equipos.jugadores.index', Auth::user()->equipos()->first()) : route('equipos.index')) : route('equipos.create')" 
            :disabled="Auth::user()->equipos()->count() == 0" 
        />
        <x-quick-action 
            title="Nueva Plantilla" 
            :description="Auth::user()->equipos()->count() > 0 ? (Auth::user()->equipos()->count() == 1 ? 'Crea una alineación para tu equipo' : 'Selecciona un equipo para crear plantillas') : 'Primero crea un equipo'" 
            icon="fas fa-clipboard-list" 
            color="warning" 
            :url="Auth::user()->equipos()->count() > 0 ? (Auth::user()->equipos()->count() == 1 ? route('equipos.plantillas.index', Auth::user()->equipos()->first()) : route('equipos.index')) : route('equipos.create')" 
            :disabled="Auth::user()->equipos()->count() == 0" 
        />
    </div>

    <!-- Mis Equipos -->
    @if(Auth::user()->equipos()->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Mis Equipos</h4>
                        <a href="{{ route('equipos.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye"></i> Ver Todos
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach(Auth::user()->equipos()->limit(3)->get() as $equipo)
                                <x-equipo-card :equipo="$equipo" />
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-futbol fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted">¡Comienza creando tu primer equipo!</h4>
                        <p class="text-muted">Registra tu equipo de fútbol para comenzar a gestionar jugadores y plantillas.</p>
                        <a href="{{ route('equipos.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus"></i> Crear Primer Equipo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
