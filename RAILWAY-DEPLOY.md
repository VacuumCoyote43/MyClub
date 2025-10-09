# 🚀 Despliegue en Railway - MyClub

Este proyecto está configurado para desplegarse automáticamente en Railway con soporte completo para HTTPS.

## 📋 Configuración Automática

El proyecto incluye las siguientes configuraciones automáticas para Railway:

### 🔒 Middleware de Seguridad
- **TrustProxies**: Confía en todos los proxies de Railway
- **ForceHttps**: Fuerza HTTPS en producción

### ⚙️ Configuración de Vite
- Genera URLs HTTPS automáticamente en producción
- Optimiza los assets para Railway

### 🍪 Cookies Seguras
- `SESSION_SECURE_COOKIE=true` en producción
- `SESSION_HTTP_ONLY=true` para mayor seguridad
- `SESSION_SAME_SITE=lax` para compatibilidad

## 🚀 Variables de Entorno Requeridas

Configura estas variables en el panel de Railway:

```bash
# Aplicación
APP_NAME=MyClub
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tu-app.railway.app

# Base de datos (Railway las proporciona automáticamente)
DB_CONNECTION=mysql
DB_HOST=tu-host.railway.app
DB_PORT=3306
DB_DATABASE=railway
DB_USERNAME=root
DB_PASSWORD=tu-password

# Seguridad
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

# Cache y Sesiones
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

# Archivos
FILESYSTEM_DISK=railway

# Logging
LOG_CHANNEL=stack
LOG_LEVEL=error
```

## 🔧 Comandos de Despliegue

Railway ejecutará automáticamente:

1. `composer install --optimize-autoloader --no-dev`
2. `php artisan migrate --force`
3. `npm ci --only=production && npm run build`
4. `php artisan config:cache`
5. `php artisan route:cache`
6. `php artisan view:cache`

## 🌐 Configuración de Dominio

1. Railway proporcionará automáticamente un dominio HTTPS
2. El middleware `ForceHttps` redirigirá automáticamente HTTP a HTTPS
3. Los assets se servirán con URLs HTTPS

## 🛠️ Solución de Problemas

### Assets HTTP en lugar de HTTPS
- Verifica que `APP_URL` esté configurado con HTTPS
- Asegúrate de que `SESSION_SECURE_COOKIE=true`
- Revisa que el middleware `TrustProxies` esté registrado

### Errores de Cookies
- Confirma que `SESSION_SECURE_COOKIE=true`
- Verifica que `SESSION_HTTP_ONLY=true`
- Asegúrate de que `SESSION_SAME_SITE=lax`

### Errores 403 Forbidden en archivos de storage
- **Problema**: Los archivos en `/storage/` devuelven 403 Forbidden
- **Solución**: El proyecto incluye múltiples soluciones:
  - Middleware `ServeStorageFiles` para servir archivos directamente
  - Ruta específica `/storage/{path}` para manejar archivos
  - Configuración de disco `railway` optimizada para Railway
  - Script de despliegue que crea directorios y configura permisos

### Problemas de Base de Datos
- Railway proporciona automáticamente las variables de DB
- Verifica que `DB_CONNECTION=mysql`
- Confirma que las migraciones se ejecuten correctamente

## 📁 Archivos de Configuración

- `railway.json`: Configuración del servicio
- `railway-deploy.sh`: Script de despliegue
- `config/railway.php`: Configuración automática
- `.railway.env.example`: Variables de entorno de ejemplo

## ✅ Verificación Post-Despliegue

1. Visita tu aplicación en Railway
2. Verifica que la URL sea HTTPS
3. Confirma que los assets se cargan correctamente
4. Prueba el login y las funcionalidades principales
5. Revisa los logs en Railway para errores

¡Tu aplicación MyClub debería funcionar perfectamente con HTTPS en Railway! 🎉
