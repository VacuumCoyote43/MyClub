@extends('layouts.app')

@section('title', 'Mis Equipos - MyClub')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-shield-alt me-1"></i>Mis Equipos
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Mis Equipos</h4>
                    <a href="{{ route('equipos.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Equipo
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <script type="module">
                            document.addEventListener('DOMContentLoaded', function() {
                                showSuccess('¡Éxito!', '{{ session('success') }}');
                            });
                        </script>
                    @endif

                    @if($equipos->count() > 0)
                        <div class="row">
                            @foreach($equipos as $equipo)
                                <x-equipo-card :equipo="$equipo" />
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-futbol fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No tienes equipos registrados</h5>
                            <p class="text-muted">Crea tu primer equipo para comenzar a gestionar jugadores y plantillas.</p>
                            <a href="{{ route('equipos.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Crear Primer Equipo
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
