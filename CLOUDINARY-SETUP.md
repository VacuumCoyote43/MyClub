# Configuración de Cloudinary para MyClub

## Descripción

Este documento explica cómo configurar Cloudinary para gestionar las imágenes de escudos de equipos y fotos de jugadores en MyClub.

## Ventajas de Cloudinary

- **Optimización automática**: Redimensiona y optimiza imágenes automáticamente
- **CDN global**: Entrega rápida de imágenes desde servidores distribuidos
- **Transformaciones**: Cambio de tamaño, formato y calidad en tiempo real
- **Almacenamiento escalable**: Sin límites de espacio en el servidor local
- **Fallback automático**: Si Cloudinary falla, usa el sistema local

## Configuración

### 1. Crear cuenta en Cloudinary

1. Ve a [https://cloudinary.com](https://cloudinary.com)
2. Crea una cuenta gratuita
3. Ve al Dashboard y copia tus credenciales:
   - Cloud Name
   - API Key
   - API Secret

### 2. Configurar variables de entorno

Agrega estas variables a tu archivo `.env`:

```env
# Cloudinary Configuration
CLOUDINARY_CLOUD_NAME=tu_cloud_name
CLOUDINARY_API_KEY=tu_api_key
CLOUDINARY_API_SECRET=tu_api_secret
CLOUDINARY_SECURE=true
CLOUDINARY_FOLDER=myclub
```

### 3. Verificar configuración

Ejecuta el comando de prueba:

```bash
php artisan images:test-cloudinary
```

## Funcionalidades

### Transformaciones automáticas

- **Escudos de equipos**: 200x200px (normal), 80x80px (thumbnail)
- **Fotos de jugadores**: 300x300px (normal), 100x100px (thumbnail)
- **Optimización**: Calidad y formato automáticos

### Fallback automático

Si Cloudinary no está disponible o falla:
1. Las imágenes se suben al sistema local
2. Las vistas muestran imágenes locales
3. No se interrumpe la funcionalidad

## Comandos disponibles

### Migrar imágenes existentes

```bash
# Modo dry-run (solo mostrar qué se migraría)
php artisan images:migrate-to-cloudinary --dry-run

# Migración real
php artisan images:migrate-to-cloudinary
```

### Limpiar imágenes locales

```bash
# Modo dry-run (solo mostrar qué se eliminaría)
php artisan images:cleanup-local --dry-run

# Limpieza real (después de verificar que Cloudinary funciona)
php artisan images:cleanup-local
```

### Probar configuración

```bash
php artisan images:test-cloudinary
```

## Estructura de carpetas en Cloudinary

```
myclub/
├── escudos/
│   ├── escudo_equipo-1_1234567890
│   └── escudo_equipo-2_1234567891
└── jugadores/
    ├── jugador_juan-perez_1234567892
    └── jugador_maria-garcia_1234567893
```

## Uso en el código

### Modelos

Los modelos `Equipo` y `Jugador` tienen métodos que priorizan Cloudinary:

```php
// Obtener URL del escudo (prioriza Cloudinary)
$equipo->escudo_url

// Obtener URL del escudo en tamaño thumbnail
$equipo->escudo_thumb_url

// Obtener URL de la foto del jugador
$jugador->foto_url

// Obtener URL de la foto en tamaño thumbnail
$jugador->foto_thumb_url
```

### Controladores

Los controladores suben automáticamente a Cloudinary:

```php
// En EquipoController y JugadorController
if ($request->hasFile('escudo')) {
    $cloudinaryService = app(CloudinaryService::class);
    $result = $cloudinaryService->uploadEscudo($file, $nombre);
    
    if ($result['success']) {
        $data['escudo_cloudinary'] = $result['public_id'];
    } else {
        // Fallback al sistema local
        $data['escudo'] = $file->store('escudos', 'public');
    }
}
```

## Monitoreo

### Logs

CloudinaryService registra errores en los logs de Laravel:

```bash
tail -f storage/logs/laravel.log | grep Cloudinary
```

### Dashboard de Cloudinary

Monitorea el uso en el dashboard de Cloudinary:
- [https://cloudinary.com/console](https://cloudinary.com/console)

## Solución de problemas

### Error de credenciales

```
Error: Invalid cloud name
```

**Solución**: Verifica que `CLOUDINARY_CLOUD_NAME` esté correcto en `.env`

### Error de API Key

```
Error: Invalid API key
```

**Solución**: Verifica que `CLOUDINARY_API_KEY` y `CLOUDINARY_API_SECRET` estén correctos

### Imágenes no se muestran

1. Verifica que las credenciales estén correctas
2. Revisa los logs de Laravel
3. Verifica que las imágenes existan en Cloudinary
4. Comprueba que el fallback local funcione

### Migración fallida

1. Verifica que las imágenes locales existan
2. Comprueba la conectividad a Cloudinary
3. Revisa los logs para errores específicos

## Límites de la cuenta gratuita

- **Almacenamiento**: 25 GB
- **Transformaciones**: 25,000 por mes
- **Ancho de banda**: 25 GB por mes
- **Subidas**: 500 por mes

Para más información, consulta: [https://cloudinary.com/pricing](https://cloudinary.com/pricing)

## Seguridad

- Las credenciales se almacenan en variables de entorno
- No se incluyen en el código fuente
- Las imágenes se sirven a través de HTTPS
- Se pueden configurar políticas de acceso en Cloudinary

## Actualizaciones futuras

- Soporte para más tipos de archivos (PDFs, documentos)
- Transformaciones personalizadas por usuario
- Integración con otros servicios de almacenamiento
- Análisis de uso de imágenes
