@extends('layouts.app')

@section('title', 'Editar ' . $jugador->nombre_completo . ' - MyClub')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.index') }}">
            <i class="fas fa-shield-alt me-1"></i>Mis Equipos
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.show', $equipo) }}">
            <i class="fas fa-shield-alt me-1"></i>{{ $equipo->nombre }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.jugadores.index', $equipo) }}">
            <i class="fas fa-users me-1"></i>Jugadores
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.jugadores.show', [$equipo, $jugador]) }}">
            <i class="fas fa-user me-1"></i>{{ $jugador->nombre_completo }}
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-edit me-1"></i>Editar
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Editar Jugador: {{ $jugador->nombre_completo }}</h4>
                    <a href="{{ route('equipos.jugadores.show', [$equipo, $jugador]) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    @if($jugador->foto)
                        <div class="text-center mb-4">
                            <img src="{{ base64_encode(Storage::disk('public')->get('storage/' . $jugador->foto)) }}" alt="Foto actual" 
                                 class="img-fluid rounded" style="max-height: 150px;">
                            <p class="text-muted small mt-2">Foto actual</p>
                        </div>
                    @endif

                    <form action="{{ route('equipos.jugadores.update', [$equipo, $jugador]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre *</label>
                                    <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" name="nombre" value="{{ old('nombre', $jugador->nombre) }}" required>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="apellido" class="form-label">Apellido *</label>
                                    <input type="text" class="form-control @error('apellido') is-invalid @enderror" 
                                           id="apellido" name="apellido" value="{{ old('apellido', $jugador->apellido) }}" required>
                                    @error('apellido')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="posicion" class="form-label">Posición *</label>
                                    <select class="form-select @error('posicion') is-invalid @enderror" 
                                            id="posicion" name="posicion" required>
                                        <option value="">Seleccionar posición</option>
                                        <option value="Portero" {{ old('posicion', $jugador->posicion) == 'Portero' ? 'selected' : '' }}>Portero</option>
                                        <option value="Defensa" {{ old('posicion', $jugador->posicion) == 'Defensa' ? 'selected' : '' }}>Defensa</option>
                                        <option value="Mediocampista" {{ old('posicion', $jugador->posicion) == 'Mediocampista' ? 'selected' : '' }}>Mediocampista</option>
                                        <option value="Delantero" {{ old('posicion', $jugador->posicion) == 'Delantero' ? 'selected' : '' }}>Delantero</option>
                                    </select>
                                    @error('posicion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="numero_camiseta" class="form-label">Número de Camiseta</label>
                                    <input type="number" class="form-control @error('numero_camiseta') is-invalid @enderror" 
                                           id="numero_camiseta" name="numero_camiseta" 
                                           value="{{ old('numero_camiseta', $jugador->numero_camiseta) }}" min="1" max="99">
                                    @error('numero_camiseta')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                                    <input type="date" class="form-control @error('fecha_nacimiento') is-invalid @enderror" 
                                           id="fecha_nacimiento" name="fecha_nacimiento" 
                                           value="{{ old('fecha_nacimiento', $jugador->fecha_nacimiento ? $jugador->fecha_nacimiento->format('Y-m-d') : '') }}">
                                    @error('fecha_nacimiento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nacionalidad" class="form-label">Nacionalidad</label>
                                    <input type="text" class="form-control @error('nacionalidad') is-invalid @enderror" 
                                           id="nacionalidad" name="nacionalidad" value="{{ old('nacionalidad', $jugador->nacionalidad) }}">
                                    @error('nacionalidad')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="altura" class="form-label">Altura (metros)</label>
                                    <input type="number" class="form-control @error('altura') is-invalid @enderror" 
                                           id="altura" name="altura" value="{{ old('altura', $jugador->altura) }}" 
                                           step="0.01" min="1.20" max="2.50">
                                    @error('altura')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="peso" class="form-label">Peso (kg)</label>
                                    <input type="number" class="form-control @error('peso') is-invalid @enderror" 
                                           id="peso" name="peso" value="{{ old('peso', $jugador->peso) }}" 
                                           step="0.1" min="30" max="200">
                                    @error('peso')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="pie_dominante" class="form-label">Pie Dominante</label>
                                    <select class="form-select @error('pie_dominante') is-invalid @enderror" 
                                            id="pie_dominante" name="pie_dominante">
                                        <option value="">Seleccionar</option>
                                        <option value="Izquierdo" {{ old('pie_dominante', $jugador->pie_dominante) == 'Izquierdo' ? 'selected' : '' }}>Izquierdo</option>
                                        <option value="Derecho" {{ old('pie_dominante', $jugador->pie_dominante) == 'Derecho' ? 'selected' : '' }}>Derecho</option>
                                        <option value="Ambidiestro" {{ old('pie_dominante', $jugador->pie_dominante) == 'Ambidiestro' ? 'selected' : '' }}>Ambidiestro</option>
                                    </select>
                                    @error('pie_dominante')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="biografia" class="form-label">Biografía</label>
                            <textarea class="form-control @error('biografia') is-invalid @enderror" 
                                      id="biografia" name="biografia" rows="3">{{ old('biografia', $jugador->biografia) }}</textarea>
                            @error('biografia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto del Jugador</label>
                            <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                                   id="foto" name="foto" accept="image/*">
                            <div class="form-text">
                                @if($jugador->foto)
                                    Deja vacío para mantener la foto actual. 
                                @endif
                                Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB
                            </div>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('equipos.jugadores.show', [$equipo, $jugador]) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Jugador
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
