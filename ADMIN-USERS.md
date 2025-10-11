# Panel de Administración de Usuarios - MyClub

## Descripción

El Panel de Administración de Usuarios es una herramienta completa que permite a los administradores gestionar todos los usuarios del sistema de manera eficiente y segura.

## Características

### 🔐 Gestión Completa de Usuarios
- **Crear usuarios**: Formulario completo con validaciones
- **Editar usuarios**: Modificar datos, roles y permisos
- **Eliminar usuarios**: Con validaciones de seguridad
- **Activar/Desactivar**: Control de acceso al sistema
- **Ver detalles**: Información completa del usuario

### 📊 Dashboard de Estadísticas
- **Total de usuarios**: Contador general
- **Usuarios por rol**: Admin, Entrenador, Jugador
- **Estado de usuarios**: Activos vs Inactivos
- **Equipos asignados**: Propios y compartidos
- **Plantillas y jugadores**: Estadísticas de actividad

### 🔍 Sistema de Filtros y Búsqueda
- **Búsqueda por nombre**: Búsqueda rápida
- **Filtro por email**: Búsqueda específica
- **Filtro por rol**: Admin, Entrenador, Jugador
- **Filtro por estado**: Activo, Inactivo
- **Paginación**: Navegación eficiente

### 🛡️ Seguridad y Validaciones
- **Acceso restringido**: Solo administradores
- **Validaciones de datos**: Formularios seguros
- **Protección de datos**: No se puede eliminar el último admin
- **Contraseñas seguras**: Generación automática
- **Verificación de permisos**: En cada acción

## Instalación

El Panel de Administración ya está instalado y configurado en MyClub.

### Archivos Creados
- `app/Http/Controllers/AdminUserController.php` - Controlador principal
- `resources/views/admin/users/` - Vistas del panel
- `routes/web.php` - Rutas protegidas
- `app/Console/Commands/GenerateTestUsers.php` - Comando de prueba

## Uso

### Acceso al Panel

1. **Iniciar sesión como administrador**
   - Usuario: `admin@myclub.com`
   - Contraseña: `admin123`

2. **Acceder desde el menú**
   - Clic en el avatar del usuario
   - Seleccionar "Gestión de Usuarios" en la sección Administración

3. **URL directa**
   ```
   http://tu-dominio.com/admin/users
   ```

### Funcionalidades Principales

#### Lista de Usuarios
- **Vista general**: Todos los usuarios del sistema
- **Información clave**: Nombre, email, rol, estado
- **Estadísticas**: Equipos propios y compartidos
- **Acciones rápidas**: Ver, editar, activar/desactivar, eliminar

#### Crear Usuario
- **Datos básicos**: Nombre, email, contraseña
- **Rol del usuario**: Admin, Entrenador, Jugador
- **Estado**: Activo/Inactivo
- **Equipos asignados**: Selección múltiple
- **Validaciones**: Email único, contraseña segura

#### Editar Usuario
- **Modificar datos**: Nombre, email, rol
- **Cambiar contraseña**: Opcional
- **Gestionar equipos**: Agregar/quitar equipos
- **Cambiar estado**: Activar/desactivar
- **Historial**: Información de cambios

#### Ver Detalles
- **Información completa**: Datos del usuario
- **Estadísticas**: Equipos, plantillas, jugadores
- **Historial de acceso**: Último login, registro
- **Equipos asignados**: Propios y compartidos
- **Acciones disponibles**: Editar, eliminar, etc.

### Gestión de Roles

#### Administrador
- **Acceso completo**: Todas las funcionalidades
- **Gestión de usuarios**: Crear, editar, eliminar
- **Acceso a logs**: Ver logs del sistema
- **Configuración**: Ajustes del sistema

#### Entrenador
- **Gestión de equipos**: Crear y administrar equipos
- **Plantillas**: Crear y gestionar plantillas
- **Jugadores**: Agregar y gestionar jugadores
- **Partidos**: Programar y gestionar partidos

#### Jugador
- **Acceso limitado**: Solo información básica
- **Ver equipos**: Equipos asignados
- **Ver plantillas**: Plantillas del equipo
- **Sin edición**: Solo lectura

### Gestión de Equipos

#### Asignación de Equipos
- **Selección múltiple**: Varios equipos a la vez
- **Rol en equipo**: Entrenador por defecto
- **Permisos**: Editar, agregar jugadores, etc.
- **Fecha de unión**: Registro automático

#### Equipos Propios vs Compartidos
- **Equipos propios**: Creados por el usuario
- **Equipos compartidos**: Asignados por admin
- **Permisos diferentes**: Según el tipo de equipo
- **Gestión separada**: Interfaces distintas

## Comandos Artisan

### Generar Usuarios de Prueba
```bash
php artisan users:test --count=5
```
Genera usuarios de prueba con diferentes roles.

### Ver Rutas de Administración
```bash
php artisan route:list --name=admin
```
Muestra todas las rutas del panel de administración.

## Seguridad

### Medidas de Seguridad Implementadas
1. **Middleware de autenticación**: Verificación de login
2. **Verificación de rol**: Solo administradores
3. **Validaciones de datos**: Formularios seguros
4. **Protección de eliminación**: No eliminar último admin
5. **Contraseñas seguras**: Hash automático
6. **Verificación de permisos**: En cada acción

### Validaciones de Seguridad
- **Email único**: No duplicados
- **Contraseña segura**: Mínimo 8 caracteres
- **Rol válido**: Solo roles permitidos
- **Estado válido**: Activo/Inactivo
- **Equipos existentes**: Verificación de IDs

### Protecciones Especiales
- **Último admin**: No se puede eliminar
- **Usuarios con equipos**: Protección adicional
- **Estado del sistema**: Mantener funcionalidad
- **Integridad de datos**: Relaciones consistentes

## API Endpoints

### Búsqueda de Usuarios
```
GET /api/admin/users/search?q=nombre
```
Busca usuarios por nombre o email.

### Estadísticas de Usuarios
```
GET /api/admin/users/stats
```
Obtiene estadísticas generales del sistema.

### Toggle de Estado
```
POST /admin/users/{user}/toggle-status
```
Activa o desactiva un usuario.

## Personalización

### Modificar Roles
Los roles se definen en el modelo `User`:
```php
public function isAdmin(): bool
{
    return $this->role === 'admin';
}
```

### Agregar Nuevos Campos
1. Modificar migración de usuarios
2. Actualizar modelo `User`
3. Modificar controlador `AdminUserController`
4. Actualizar vistas del panel

### Personalizar Validaciones
Las validaciones se definen en el controlador:
```php
$request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
    // ...
]);
```

## Solución de Problemas

### Problemas Comunes

#### Error 403 - Acceso Denegado
- **Causa**: Usuario sin rol de administrador
- **Solución**: Verificar que el usuario tenga `role = 'admin'`

#### Error de Validación
- **Causa**: Datos inválidos en formulario
- **Solución**: Revisar mensajes de error y corregir datos

#### Usuario No Encontrado
- **Causa**: ID de usuario inválido
- **Solución**: Verificar que el usuario existe en la base de datos

### Logs de Debug
Para generar logs de debug:
```bash
php artisan logs:test
```

### Verificar Configuración
```bash
php artisan route:list --name=admin
```

## Contribución

### Agregar Nuevas Funcionalidades
1. Modificar `AdminUserController`
2. Actualizar vistas en `resources/views/admin/users/`
3. Agregar rutas en `routes/web.php`
4. Documentar cambios

### Personalizar Estilos
Los estilos se encuentran en las vistas Blade:
- Bootstrap 5 para componentes
- CSS personalizado para elementos específicos
- Iconos FontAwesome para interfaz

## Licencia

Este Panel de Administración de Usuarios es parte de MyClub y está bajo la misma licencia del proyecto.

## Soporte

Para soporte técnico:
1. Revisar este documento
2. Verificar logs del sistema
3. Consultar la documentación de Laravel
4. Crear un issue en el repositorio del proyecto

---

**Nota**: El Panel de Administración de Usuarios es una herramienta crítica del sistema. Úsalo con responsabilidad y asegúrate de mantener la seguridad del sistema.
