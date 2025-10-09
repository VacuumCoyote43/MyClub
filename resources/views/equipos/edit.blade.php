@extends('layouts.app')

@section('title', 'Editar ' . $equipo->nombre . ' - MyClub')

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
                    <h4>Editar Equipo: {{ $equipo->nombre }}</h4>
                    <a href="{{ route('equipos.show', $equipo) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    @if($equipo->escudo)
                        <div class="text-center mb-4">
                            <img src="{{ base64_encode(Storage::disk('public')->get('storage/' . $equipo->escudo)) }}" alt="Escudo actual" 
                                 class="img-fluid rounded" style="max-height: 150px;">
                            <p class="text-muted small mt-2">Escudo actual</p>
                        </div>
                    @endif

                    <form action="{{ route('equipos.update', $equipo) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre del Equipo *</label>
                                    <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" name="nombre" value="{{ old('nombre', $equipo->nombre) }}" required>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ciudad" class="form-label">Ciudad</label>
                                    <input type="text" class="form-control @error('ciudad') is-invalid @enderror" 
                                           id="ciudad" name="ciudad" value="{{ old('ciudad', $equipo->ciudad) }}">
                                    @error('ciudad')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                      id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $equipo->descripcion) }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="escudo" class="form-label">Escudo del Equipo</label>
                            <input type="file" class="form-control @error('escudo') is-invalid @enderror" 
                                   id="escudo" name="escudo" accept="image/*">
                            <div class="form-text">
                                @if($equipo->escudo)
                                    Deja vacío para mantener el escudo actual. 
                                @endif
                                Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB
                            </div>
                            @error('escudo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="colores_principales" class="form-label">Colores Principales</label>
                                    <input type="text" class="form-control @error('colores_principales') is-invalid @enderror" 
                                           id="colores_principales" name="colores_principales" 
                                           value="{{ old('colores_principales', $equipo->colores_principales) }}" placeholder="Ej: Azul y Blanco">
                                    @error('colores_principales')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="colores_secundarios" class="form-label">Colores Secundarios</label>
                                    <input type="text" class="form-control @error('colores_secundarios') is-invalid @enderror" 
                                           id="colores_secundarios" name="colores_secundarios" 
                                           value="{{ old('colores_secundarios', $equipo->colores_secundarios) }}" placeholder="Ej: Rojo">
                                    @error('colores_secundarios')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fecha_fundacion" class="form-label">Fecha de Fundación</label>
                                    <input type="date" class="form-control @error('fecha_fundacion') is-invalid @enderror" 
                                           id="fecha_fundacion" name="fecha_fundacion" 
                                           value="{{ old('fecha_fundacion', $equipo->fecha_fundacion ? $equipo->fecha_fundacion->format('Y-m-d') : '') }}">
                                    @error('fecha_fundacion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="estadio" class="form-label">Estadio</label>
                                    <input type="text" class="form-control @error('estadio') is-invalid @enderror" 
                                           id="estadio" name="estadio" value="{{ old('estadio', $equipo->estadio) }}">
                                    @error('estadio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('equipos.show', $equipo) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Equipo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
