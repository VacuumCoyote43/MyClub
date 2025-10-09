# MyClub - Gestión de Plantillas de Fútbol

Una aplicación web desarrollada en Laravel para la gestión completa de equipos de fútbol, jugadores y plantillas de alineación.

## Características Principales

### 🏆 Gestión de Equipos
- Crear y gestionar múltiples equipos
- Subir escudos de equipos
- Información detallada del equipo (colores, estadio, fecha de fundación, etc.)
- Estadísticas del equipo

### ⚽ Gestión de Jugadores
- Registrar jugadores con información completa
- Posiciones: Portero, Defensa, Mediocampista, Delantero
- Datos físicos (altura, peso, pie dominante)
- Fotos de jugadores
- Sistema de activación/desactivación
- Filtros por posición y estado

### 📋 Sistema de Plantillas
- Crear plantillas para diferentes formatos de juego:
  - **Fútbol 11**: 11 jugadores
  - **Fútbol 7**: 7 jugadores  
  - **Fútbol 8**: 8 jugadores
- Formación visual del campo
- Jugadores suplentes
- Información del partido (fecha, rival, competencia)
- Activación de plantillas

### 🔐 Sistema de Autenticación
- Registro e inicio de sesión de usuarios
- Políticas de autorización
- Cada usuario gestiona sus propios equipos

## Instalación

### Requisitos
- PHP 8.2 o superior
- Composer
- Node.js y npm
- Base de datos MySQL/PostgreSQL/SQLite

### Pasos de Instalación

1. **Clonar el repositorio**
   ```bash
   git clone <url-del-repositorio>
   cd MyClub
   ```

2. **Instalar dependencias de PHP**
   ```bash
   composer install
   ```

3. **Configurar variables de entorno**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurar la base de datos**
   Editar el archivo `.env` con los datos de tu base de datos:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=myclub
   DB_USERNAME=tu_usuario
   DB_PASSWORD=tu_password
   ```

5. **Ejecutar migraciones**
   ```bash
   php artisan migrate
   ```

6. **Crear enlace simbólico para almacenamiento**
   ```bash
   php artisan storage:link
   ```

7. **Instalar dependencias de Node.js**
   ```bash
   npm install
   ```

8. **Compilar assets**
   ```bash
   npm run build
   ```

9. **Iniciar el servidor**
   ```bash
   php artisan serve
   ```

La aplicación estará disponible en `http://localhost:8000`

## Uso de la Aplicación

### 1. Registro e Inicio de Sesión
- Accede a `/register` para crear una cuenta
- O usa `/login` para iniciar sesión

### 2. Crear tu Primer Equipo
- Haz clic en "Nuevo Equipo"
- Completa la información del equipo
- Sube el escudo del equipo

### 3. Agregar Jugadores
- Ve al detalle de tu equipo
- Haz clic en "Agregar Jugador"
- Completa la información del jugador
- Sube una foto (opcional)

### 4. Crear Plantillas
- Ve a "Plantillas" en el menú del equipo
- Haz clic en "Nueva Plantilla"
- Selecciona el formato de juego (11, 7 u 8)
- Arrastra los jugadores a sus posiciones
- Agrega jugadores suplentes
- Guarda la plantilla

### 5. Gestionar Plantillas
- Visualiza la formación en el campo
- Activa la plantilla que quieres usar
- Edita o elimina plantillas según necesites

## Estructura de la Base de Datos

### Tabla `equipos`
- Información básica del equipo
- Relación con usuarios
- Escudo y colores

### Tabla `jugadors`
- Datos personales y deportivos
- Relación con equipos
- Estado activo/inactivo

### Tabla `plantillas`
- Configuración de alineaciones
- Formato de juego
- Información del partido
- Estado activo/inactivo

## Tecnologías Utilizadas

- **Backend**: Laravel 12
- **Frontend**: Blade Templates + Bootstrap 5
- **Base de Datos**: MySQL/PostgreSQL/SQLite
- **Autenticación**: Laravel UI
- **Assets**: Vite + Sass

## Características Técnicas

- **Políticas de Autorización**: Cada usuario solo puede gestionar sus propios equipos
- **Validación de Datos**: Formularios con validación completa
- **Subida de Archivos**: Escudos y fotos de jugadores
- **Responsive Design**: Funciona en dispositivos móviles
- **AJAX**: Formaciones dinámicas sin recargar la página

## Contribuir

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## Soporte

Si tienes problemas o preguntas, por favor:
1. Revisa la documentación
2. Busca en los issues existentes
3. Crea un nuevo issue con detalles del problema

---

¡Disfruta gestionando tu equipo de fútbol con MyClub! ⚽🏆