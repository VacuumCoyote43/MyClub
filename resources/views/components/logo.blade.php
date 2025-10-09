@props([
    'size' => 'horizontal', // horizontal, square, icon
    'height' => null,
    'class' => ''
])

@php
    $logoFile = match($size) {
        'horizontal' => 'logo-horizontal.svg',
        'square' => 'logo-square.svg',
        'icon' => 'favicon.svg',
        'large' => 'logo-large.svg',
        'footer' => 'logo-footer.svg',
        default => 'logo-horizontal.svg'
    };
    
    $defaultHeight = match($size) {
        'horizontal' => '32',
        'square' => '60',
        'icon' => '24',
        'large' => '100',
        'footer' => '30',
        default => '32'
    };
    
    $height = $height ?? $defaultHeight;
@endphp

<img src="{{ asset('images/' . $logoFile) }}" 
     alt="MyClub" 
     height="{{ $height }}" 
     class="{{ $class }}"
     {{ $attributes }}>
