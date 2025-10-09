@props([
    'id' => 'customModal',
    'title' => 'Modal',
    'size' => 'md',
    'centered' => true,
    'scrollable' => false,
    'backdrop' => true,
    'keyboard' => true
])

@php
    $sizes = [
        'sm' => 'modal-sm',
        'md' => '',
        'lg' => 'modal-lg',
        'xl' => 'modal-xl'
    ];
    
    $sizeClass = $sizes[$size] ?? '';
    $centeredClass = $centered ? 'modal-dialog-centered' : '';
    $scrollableClass = $scrollable ? 'modal-dialog-scrollable' : '';
@endphp

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true" 
     data-bs-backdrop="{{ $backdrop ? 'true' : 'false' }}" data-bs-keyboard="{{ $keyboard ? 'true' : 'false' }}">
    <div class="modal-dialog {{ $sizeClass }} {{ $centeredClass }} {{ $scrollableClass }}">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $id }}Label">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                {{ $slot }}
            </div>
            @if(isset($footer))
                <div class="modal-footer">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>
