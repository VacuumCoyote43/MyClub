@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'href' => null,
    'target' => null,
    'disabled' => false,
    'loading' => false
])

@php
    $sizes = [
        'sm' => 'btn-sm',
        'md' => '',
        'lg' => 'btn-lg'
    ];
    
    $sizeClass = $sizes[$size] ?? '';
    $tag = $href ? 'a' : 'button';
    $attributes = $href ? ['href' => $href] : ['type' => $type];
    
    if ($target) {
        $attributes['target'] = $target;
    }
    
    if ($disabled || $loading) {
        $attributes['disabled'] = true;
    }
@endphp

<{{ $tag }} 
    {{ $attributes->merge(['class' => "btn btn-{$variant} {$sizeClass}"]) }}
    @if($loading) data-loading="true" @endif
>
    @if($icon)
        <i class="{{ $icon }} {{ $loading ? 'fa-spin' : '' }} me-1"></i>
    @endif
    
    {{ $slot }}
    
    @if($loading)
        <span class="spinner-border spinner-border-sm ms-1" role="status" aria-hidden="true"></span>
    @endif
</{{ $tag }}>

@if($loading)
<script type="module">
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('[data-loading="true"]');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            this.querySelector('i').classList.add('fa-spin');
            this.querySelector('.spinner-border').style.display = 'inline-block';
        });
    });
});
</script>
@endif
