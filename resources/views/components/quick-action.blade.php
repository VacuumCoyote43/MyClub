@props([
    'title' => '',
    'description' => '',
    'icon' => 'fas fa-plus',
    'color' => 'primary',
    'url' => '#',
    'disabled' => false
])

<div class="col-md-4 mb-3">
    <div class="card h-100 {{ $disabled ? 'opacity-50' : '' }}">
        <div class="card-body text-center">
            <div class="mb-3">
                <i class="{{ $icon }} fa-3x text-{{ $color }}"></i>
            </div>
            <h5 class="card-title">{{ $title }}</h5>
            <p class="card-text text-muted">{{ $description }}</p>
            @if($disabled)
                <button class="btn btn-{{ $color }}" disabled>
                    <i class="{{ $icon }}"></i> {{ $title }}
                </button>
            @else
                <a href="{{ $url }}" class="btn btn-{{ $color }}">
                    <i class="{{ $icon }}"></i> {{ $title }}
                </a>
            @endif
        </div>
    </div>
</div>
