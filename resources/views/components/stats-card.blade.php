@props([
    'title' => '',
    'value' => 0,
    'icon' => 'fas fa-chart-bar',
    'color' => 'primary',
    'subtitle' => null
])

<div class="col-md-3 mb-3">
    <div class="stats-card animate-fade-in">
        <div class="icon">
            <i class="{{ $icon }}"></i>
        </div>
        <div class="number">{{ $value }}</div>
        <div class="label">{{ $title }}</div>
        @if($subtitle)
            <small class="text-muted">{{ $subtitle }}</small>
        @endif
    </div>
</div>
