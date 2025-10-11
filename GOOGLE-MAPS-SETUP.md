# Integración de Mapas para MyClub (OpenStreetMap + Leaflet)

## Sistema de Mapas Gratuito

Esta implementación utiliza **OpenStreetMap** con **Leaflet** - completamente gratuito y sin necesidad de API keys.

### Tecnologías utilizadas:
- **OpenStreetMap**: Mapas de código abierto
- **Leaflet**: Biblioteca JavaScript ligera para mapas interactivos
- **Nominatim**: Servicio de geocodificación gratuito de OSM

### Funcionalidades implementadas

#### Para Administradores:
- **Selector de ubicación**: Al crear/editar partidos, puedes seleccionar la ubicación exacta en el mapa
- **Búsqueda por dirección**: Escribe una dirección y el mapa se centrará automáticamente (usando Nominatim)
- **Ubicación actual**: Botón para usar tu ubicación GPS actual
- **Coordenadas precisas**: Se almacenan latitud, longitud y dirección completa
- **Sin costo**: No hay límites de uso ni costos asociados

#### Para Usuarios Públicos:
- **Ver ubicaciones**: Botón de mapa en cada partido del calendario
- **Modal con mapa**: Vista detallada de la ubicación del partido
- **Direcciones**: Enlace directo a OpenStreetMap para obtener direcciones

### Campos de base de datos agregados

La migración `add_coordinates_to_partidos_table` agrega:
- `latitud`: Coordenada de latitud (decimal 10,8)
- `longitud`: Coordenada de longitud (decimal 11,8)
- `direccion_completa`: Dirección completa obtenida de Nominatim

### Componente reutilizable

Se creó el componente Blade `<x-maps-location-picker>` que puedes usar en cualquier formulario:

```blade
<x-maps-location-picker 
    height="400px"
    :showSearch="true"
    :showCurrentLocation="true" />
```

### Archivos modificados

- `app/Models/Partido.php`: Campos de coordenadas agregados
- `resources/js/openstreetmap-picker.js`: Componente JavaScript con Leaflet
- `resources/views/components/maps-location-picker.blade.php`: Componente Blade
- `resources/views/admin/competiciones/jornadas-manual.blade.php`: Formulario actualizado
- `resources/views/admin/jornadas/crear-partido.blade.php`: Formulario actualizado
- `resources/views/public/competiciones/calendario.blade.php`: Vista pública con mapas

### Uso

1. **Crear partido**: Selecciona la ubicación en el mapa
2. **Ver calendario**: Haz clic en el ícono de mapa para ver la ubicación
3. **Obtener direcciones**: Usa el botón "Como llegar" para abrir OpenStreetMap

### Ventajas de OpenStreetMap

- **Completamente gratuito**: Sin límites de uso ni costos
- **Código abierto**: Datos de mapas colaborativos
- **Sin API keys**: No necesitas registrarte ni configurar nada
- **Buena cobertura**: Especialmente buena en España y Europa
- **Ligero**: Leaflet es más liviano que Google Maps
- **Personalizable**: Puedes cambiar estilos y proveedores de tiles

### Limitaciones

- **Geocodificación**: Nominatim tiene límites de velocidad (1 solicitud/segundo)
- **Cobertura**: Puede ser menos detallada en algunas áreas rurales
- **Satélite**: No incluye imágenes satelitales por defecto
