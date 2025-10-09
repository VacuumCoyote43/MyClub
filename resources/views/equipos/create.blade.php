@extends('layouts.app')

@section('title', 'Crear Equipo - MyClub')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('equipos.index') }}">
            <i class="fas fa-shield-alt me-1"></i>Mis Equipos
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-plus me-1"></i>Crear Equipo
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Crear Nuevo Equipo</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('equipos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre del Equipo *</label>
                                    <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ciudad" class="form-label">Ciudad</label>
                                    <input type="text" class="form-control @error('ciudad') is-invalid @enderror" 
                                           id="ciudad" name="ciudad" value="{{ old('ciudad') }}">
                                    @error('ciudad')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                      id="descripcion" name="descripcion" rows="3">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="escudo" class="form-label">Escudo del Equipo</label>
                            <input type="file" class="form-control @error('escudo') is-invalid @enderror" 
                                   id="escudo" name="escudo" accept="image/*">
                            <div class="form-text">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB</div>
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
                                           value="{{ old('colores_principales') }}" placeholder="Ej: Azul y Blanco">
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
                                           value="{{ old('colores_secundarios') }}" placeholder="Ej: Rojo">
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
                                           id="fecha_fundacion" name="fecha_fundacion" value="{{ old('fecha_fundacion') }}">
                                    @error('fecha_fundacion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="estadio" class="form-label">Estadio</label>
                                    <input type="text" class="form-control @error('estadio') is-invalid @enderror" 
                                           id="estadio" name="estadio" value="{{ old('estadio') }}">
                                    @error('estadio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('equipos.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Crear Equipo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
