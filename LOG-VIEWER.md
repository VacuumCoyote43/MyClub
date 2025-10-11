# Log Viewer - MyClub

## Descripción

El Log Viewer es una herramienta integrada en MyClub que permite a los administradores visualizar y gestionar los logs del sistema de manera fácil y eficiente.

## Características

### 🔍 Visualización de Logs
- **Interfaz web integrada**: Acceso directo desde el menú de administración
- **Niveles de log**: Info, Warning, Error, Debug con colores distintivos
- **Stack traces**: Visualización completa de errores con stack traces
- **Búsqueda y filtrado**: DataTables integrado para búsqueda avanzada
- **Paginación**: Navegación eficiente a través de logs extensos

### 🎨 Interfaz de Usuario
- **Diseño responsive**: Funciona en dispositivos móviles y desktop
- **Modo oscuro**: Toggle para cambiar entre tema claro y oscuro
- **Integración con Bootstrap 5**: Consistente con el diseño de MyClub
- **Iconos FontAwesome**: Interfaz visual intuitiva

### 🛠️ Gestión de Archivos
- **Descarga de logs**: Descargar archivos de log específicos
- **Limpieza de logs**: Limpiar contenido de archivos de log
- **Eliminación**: Eliminar archivos de log individuales o todos
- **Navegación por archivos**: Lista de archivos de log disponibles

### 🔒 Seguridad
- **Acceso restringido**: Solo usuarios con rol 'admin' pueden acceder
- **Middleware personalizado**: Protección adicional de rutas
- **Validación de permisos**: Verificación de roles en cada solicitud

## Instalación

El Log Viewer ya está instalado y configurado en MyClub. Utiliza el paquete `rap2hpoutre/laravel-log-viewer`.

### Dependencias
```bash
composer require rap2hpoutre/laravel-log-viewer
```

### Configuración
- Archivo de configuración: `config/logviewer.php`
- Rutas protegidas: `routes/web.php`
- Middleware: `app/Http/Middleware/LogViewerMiddleware.php`

## Uso

### Acceso al Log Viewer

1. **Iniciar sesión como administrador**
   - Usuario: `admin@myclub.com`
   - Contraseña: `admin123`

2. **Acceder desde el menú**
   - Clic en el avatar del usuario
   - Seleccionar "Log Viewer" en la sección Administración

3. **URL directa**
   ```
   http://tu-dominio.com/logs
   ```

### Funcionalidades Principales

#### Visualización de Logs
- **Seleccionar archivo**: Clic en cualquier archivo de la lista lateral
- **Ver detalles**: Clic en una fila para expandir stack traces
- **Buscar**: Usar la barra de búsqueda de DataTables
- **Ordenar**: Clic en encabezados de columna

#### Gestión de Archivos
- **Descargar**: Botón "Descargar" para archivos específicos
- **Limpiar**: Botón "Limpiar" para vaciar contenido
- **Eliminar**: Botón "Eliminar" para archivos específicos
- **Eliminar todos**: Botón "Eliminar Todos" para limpiar completamente

#### Modo Oscuro
- **Toggle**: Interruptor en la parte superior derecha
- **Persistencia**: La preferencia se guarda en localStorage
- **Aplicación**: Se aplica inmediatamente a toda la interfaz

## Comandos Artisan

### Generar Logs de Prueba
```bash
php artisan logs:test
```
Genera logs de diferentes niveles para probar el Log Viewer.

### Limpiar Logs Antiguos
```bash
php artisan logs:clean --days=30
```
Elimina logs más antiguos que el número de días especificado (por defecto 30 días).

## Configuración Avanzada

### Variables de Entorno
```env
# Tamaño máximo de archivo (en bytes)
LOGVIEWER_MAX_FILE_SIZE=52428800

# Patrón de archivos de log
LOGVIEWER_PATTERN=*.log

# Ruta de almacenamiento de logs
LOGVIEWER_STORAGE_PATH=/path/to/logs
```

### Personalización de la Vista
La vista personalizada se encuentra en:
```
resources/views/vendor/laravel-log-viewer/log.blade.php
```

### Middleware Personalizado
El middleware `LogViewerMiddleware` verifica:
- Autenticación del usuario
- Rol de administrador
- Permisos de acceso

## Estructura de Archivos

```
app/
├── Console/Commands/
│   ├── GenerateTestLogs.php
│   └── CleanOldLogs.php
├── Http/Middleware/
│   └── LogViewerMiddleware.php
config/
└── logviewer.php
resources/views/vendor/laravel-log-viewer/
└── log.blade.php
routes/
└── web.php
```

## Seguridad

### Medidas de Seguridad Implementadas
1. **Autenticación requerida**: Solo usuarios autenticados
2. **Autorización por roles**: Solo usuarios con rol 'admin'
3. **Middleware personalizado**: Verificación adicional de permisos
4. **Protección de rutas**: Rutas protegidas con middleware
5. **Validación de archivos**: Verificación de existencia y permisos

### Recomendaciones de Seguridad
- **Cambiar credenciales por defecto**: Modificar usuario y contraseña de admin
- **Restringir acceso por IP**: Configurar firewall si es necesario
- **Monitoreo de acceso**: Revisar logs de acceso regularmente
- **Backup de logs**: Realizar copias de seguridad periódicas

## Solución de Problemas

### Problemas Comunes

#### Error 403 - Acceso Denegado
- **Causa**: Usuario sin rol de administrador
- **Solución**: Verificar que el usuario tenga `role = 'admin'`

#### No se muestran logs
- **Causa**: Archivos de log no existen o no son legibles
- **Solución**: Verificar permisos del directorio `storage/logs`

#### Error de DataTables
- **Causa**: Conflictos de JavaScript o CSS
- **Solución**: Verificar que no hay conflictos con otros scripts

### Logs de Debug
Para generar logs de debug:
```bash
php artisan logs:test
```

### Verificar Configuración
```bash
php artisan config:show logviewer
```

## Contribución

### Agregar Nuevas Funcionalidades
1. Modificar `LogViewerMiddleware` para nuevos permisos
2. Actualizar vista en `resources/views/vendor/laravel-log-viewer/`
3. Agregar rutas en `routes/web.php`
4. Documentar cambios en este archivo

### Personalización de Estilos
Los estilos CSS se encuentran al final del archivo `log.blade.php`:
- Estilos para modo claro
- Estilos para modo oscuro
- Estilos para DataTables
- Estilos para stack traces

## Licencia

Este Log Viewer utiliza el paquete `rap2hpoutre/laravel-log-viewer` que está bajo licencia MIT.

## Soporte

Para soporte técnico:
1. Revisar este documento
2. Verificar logs del sistema
3. Consultar la documentación del paquete original
4. Crear un issue en el repositorio del proyecto

---

**Nota**: El Log Viewer es una herramienta de administración crítica. Úsalo con responsabilidad y asegúrate de mantener la seguridad del sistema.
