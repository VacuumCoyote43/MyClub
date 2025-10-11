@props([
    'latitud' => null,
    'longitud' => null,
    'direccion' => null,
    'height' => '400px',
    'showSearch' => true,
    'showCurrentLocation' => true
])

<div class="maps-location-picker">
    @if($showSearch)
        <div class="row mb-3">
            <div class="col-md-8">
                <label for="location-search" class="form-label">Buscar ubicación</label>
                <input type="text" 
                       id="location-search" 
                       class="form-control" 
                       placeholder="Escribe una dirección, lugar o coordenadas..."
                       value="{{ $direccion }}">
            </div>
            @if($showCurrentLocation)
                <div class="col-md-4 d-flex align-items-end">
                    <button type="button" 
                            id="current-location-btn" 
                            class="btn btn-outline-primary w-100">
                        <i class="fas fa-crosshairs me-2"></i>Mi ubicación
                    </button>
                </div>
            @endif
        </div>
    @endif

    <div class="mb-3">
        <label class="form-label">Selecciona la ubicación en el mapa</label>
        <div id="map-container" style="height: {{ $height }}; border-radius: 8px; border: 1px solid #dee2e6;"></div>
        <small class="text-muted">
            <i class="fas fa-info-circle me-1"></i>
            Haz clic en el mapa o arrastra el marcador para seleccionar la ubicación exacta
        </small>
    </div>

    <!-- Campos ocultos para almacenar los datos -->
    <input type="hidden" id="latitud" name="latitud" value="{{ $latitud }}">
    <input type="hidden" id="longitud" name="longitud" value="{{ $longitud }}">
    <input type="hidden" id="direccion_completa" name="direccion_completa" value="{{ $direccion }}">
    
    <!-- Campo visible para compatibilidad -->
    <div class="mb-3">
        <label for="ubicacion" class="form-label">Ubicación del partido</label>
        <input type="text" 
               id="ubicacion" 
               name="ubicacion" 
               class="form-control" 
               value="{{ $direccion }}"
               readonly>
        <small class="text-muted">Este campo se actualiza automáticamente al seleccionar una ubicación en el mapa</small>
    </div>

    <!-- Información de coordenadas -->
    <div class="row">
        <div class="col-md-6">
            <small class="text-muted">
                <strong>Latitud:</strong> <span id="lat-display">{{ $latitud ?? 'No seleccionada' }}</span>
            </small>
        </div>
        <div class="col-md-6">
            <small class="text-muted">
                <strong>Longitud:</strong> <span id="lng-display">{{ $longitud ?? 'No seleccionada' }}</span>
            </small>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let mapPicker = null;
    
    // Función para inicializar el mapa
    function initializeMap() {
        if (mapPicker) return; // Ya está inicializado
        
        // Inicializar el mapa con OpenStreetMap
        mapPicker = new OpenStreetMapPicker('map-container', {
            center: [{{ $latitud ?? 28.1248 }}, {{ $longitud ?? -15.4300 }}],
            zoom: {{ $latitud && $longitud ? 15 : 13 }}
        });

        // Actualizar coordenadas existentes si las hay
        @if($latitud && $longitud)
            mapPicker.setLocation({{ $latitud }}, {{ $longitud }}, '{{ $direccion }}');
        @endif
    }
    
    // Inicializar inmediatamente si no estamos en un modal
    const mapContainer = document.getElementById('map-container');
    if (mapContainer && mapContainer.offsetParent !== null) {
        initializeMap();
    } else {
        // Si estamos en un modal, esperar a que se muestre
        const modal = mapContainer.closest('.modal');
        if (modal) {
            modal.addEventListener('shown.bs.modal', function() {
                setTimeout(initializeMap, 100); // Pequeño delay para asegurar que el modal esté completamente visible
            });
        } else {
            // Fallback: inicializar después de un delay
            setTimeout(initializeMap, 500);
        }
    }

    // Actualizar display de coordenadas
    function updateCoordinateDisplay() {
        const latInput = document.getElementById('latitud');
        const lngInput = document.getElementById('longitud');
        const latDisplay = document.getElementById('lat-display');
        const lngDisplay = document.getElementById('lng-display');
        
        if (latInput && lngInput && latDisplay && lngDisplay) {
            latDisplay.textContent = latInput.value ? parseFloat(latInput.value).toFixed(6) : 'No seleccionada';
            lngDisplay.textContent = lngInput.value ? parseFloat(lngInput.value).toFixed(6) : 'No seleccionada';
        }
    }

    // Escuchar cambios en los campos ocultos
    const latInput = document.getElementById('latitud');
    const lngInput = document.getElementById('longitud');
    
    if (latInput) latInput.addEventListener('change', updateCoordinateDisplay);
    if (lngInput) lngInput.addEventListener('change', updateCoordinateDisplay);
    
    // Actualizar display inicial
    updateCoordinateDisplay();
});
</script>
@endpush
