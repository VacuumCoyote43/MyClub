/**
 * OpenStreetMap Location Picker Component
 * Permite seleccionar una ubicación en el mapa usando Leaflet + OSM
 */

class OpenStreetMapPicker {
    constructor(containerId, options = {}) {
        this.containerId = containerId;
        this.options = {
            center: [28.1248, -15.4300], // Las Palmas por defecto [lat, lng]
            zoom: 13,
            ...options
        };
        this.map = null;
        this.marker = null;
        this.init();
    }

    init() {
        this.loadLeaflet().then(() => {
            this.initMap();
            this.setupEventListeners();
        });
    }

    loadLeaflet() {
        return new Promise((resolve, reject) => {
            if (window.L) {
                resolve();
                return;
            }

            // Cargar CSS de Leaflet
            const cssLink = document.createElement('link');
            cssLink.rel = 'stylesheet';
            cssLink.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            cssLink.integrity = 'sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=';
            cssLink.crossOrigin = '';
            document.head.appendChild(cssLink);

            // Cargar JavaScript de Leaflet
            const script = document.createElement('script');
            script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            script.integrity = 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=';
            script.crossOrigin = '';
            script.onload = resolve;
            script.onerror = reject;
            document.head.appendChild(script);
        });
    }

    initMap() {
        const container = document.getElementById(this.containerId);
        if (!container) {
            console.error(`Container with id '${this.containerId}' not found`);
            return;
        }

        // Verificar que el contenedor tenga dimensiones
        if (container.offsetWidth === 0 || container.offsetHeight === 0) {
            console.warn('Map container has no dimensions, retrying...');
            setTimeout(() => this.initMap(), 100);
            return;
        }

        // Inicializar mapa con Leaflet
        this.map = L.map(container).setView(this.options.center, this.options.zoom);

        // Agregar capa de tiles de OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(this.map);

        // Crear marcador inicial
        this.marker = L.marker(this.options.center, {
            draggable: true
        }).addTo(this.map);

        // Evento cuando se mueve el marcador
        this.marker.on('dragend', () => {
            this.updateLocationFromMarker();
        });

        // Evento cuando se hace clic en el mapa
        this.map.on('click', (event) => {
            this.marker.setLatLng(event.latlng);
            this.updateLocationFromMarker();
        });

        // Invalidar el tamaño del mapa después de un breve delay para asegurar que se renderice correctamente
        setTimeout(() => {
            if (this.map) {
                this.map.invalidateSize();
            }
        }, 200);
    }

    setupEventListeners() {
        // Buscar ubicación por dirección usando Nominatim
        const searchInput = document.getElementById('location-search');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                const query = e.target.value.trim();
                
                if (query.length > 3) {
                    searchTimeout = setTimeout(() => {
                        this.searchLocation(query);
                    }, 500);
                }
            });
        }

        // Botón para usar ubicación actual
        const currentLocationBtn = document.getElementById('current-location-btn');
        if (currentLocationBtn) {
            currentLocationBtn.addEventListener('click', () => {
                this.getCurrentLocation();
            });
        }
    }

    updateLocationFromMarker() {
        const position = this.marker.getLatLng();
        const lat = position.lat;
        const lng = position.lng;

        // Actualizar campos ocultos
        const latInput = document.getElementById('latitud');
        const lngInput = document.getElementById('longitud');
        
        if (latInput) latInput.value = lat;
        if (lngInput) lngInput.value = lng;

        // Obtener dirección completa usando geocodificación inversa
        this.reverseGeocode(lat, lng);
    }

    searchLocation(query) {
        const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1&countrycodes=es`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data && data.length > 0) {
                    const result = data[0];
                    const lat = parseFloat(result.lat);
                    const lng = parseFloat(result.lon);
                    
                    this.map.setView([lat, lng], 15);
                    this.marker.setLatLng([lat, lng]);
                    this.updateLocationFromMarker();
                }
            })
            .catch(error => {
                console.error('Error searching location:', error);
            });
    }

    reverseGeocode(lat, lng) {
        const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data && data.display_name) {
                    const addressInput = document.getElementById('direccion_completa');
                    const lugarInput = document.getElementById('ubicacion');
                    
                    if (addressInput) addressInput.value = data.display_name;
                    if (lugarInput) lugarInput.value = data.display_name;
                }
            })
            .catch(error => {
                console.error('Error reverse geocoding:', error);
            });
    }

    getCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    this.map.setView([lat, lng], 15);
                    this.marker.setLatLng([lat, lng]);
                    this.updateLocationFromMarker();
                },
                (error) => {
                    console.error('Error getting current location:', error);
                    alert('No se pudo obtener tu ubicación actual');
                }
            );
        } else {
            alert('Tu navegador no soporta geolocalización');
        }
    }

    setLocation(lat, lng, address = null) {
        const position = [parseFloat(lat), parseFloat(lng)];
        
        this.map.setView(position, 15);
        this.marker.setLatLng(position);
        
        if (address) {
            const addressInput = document.getElementById('direccion_completa');
            const lugarInput = document.getElementById('ubicacion');
            
            if (addressInput) addressInput.value = address;
            if (lugarInput) lugarInput.value = address;
        }
    }

    getLocation() {
        const position = this.marker.getLatLng();
        return {
            lat: position.lat,
            lng: position.lng
        };
    }
}

// Hacer disponible globalmente
window.OpenStreetMapPicker = OpenStreetMapPicker;
