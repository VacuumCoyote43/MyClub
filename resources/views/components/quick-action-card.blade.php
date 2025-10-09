@props(['title', 'description', 'icon', 'color' => 'primary', 'url' => '#', 'disabled' => false])

<div class="col-md-4 mb-3">
    <div class="card h-100 interactive {{ $disabled ? 'opacity-50' : '' }} animate-slide-up">
        <div class="card-body text-center d-flex flex-column">
            <div class="mb-3">
                <i class="{{ $icon }} fa-3x text-{{ $color }}"></i>
            </div>
            <h5 class="card-title">{{ $title }}</h5>
            <p class="text-muted flex-grow-1">{{ $description }}</p>
            @if($disabled)
                <p class="text-muted small">Primero crea un equipo</p>
            @else
                <a href="{{ $url }}" class="btn btn-{{ $color }} mt-auto">
                    <i class="fas fa-arrow-right me-1"></i> Continuar
                </a>
            @endif
        </div>
    </div>
</div>
