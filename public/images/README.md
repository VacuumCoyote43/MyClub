# Iconos y Logos de MyClub

Este directorio contiene todos los iconos y logos de la aplicación MyClub.

## Favicons

- `favicon.svg` - Favicon principal en formato SVG (32x32)
- `favicon-16x16.png` - Favicon para navegadores que requieren PNG (16x16)
- `favicon-32x32.png` - Favicon para navegadores que requieren PNG (32x32)
- `favicon.ico` - Favicon tradicional en formato ICO

## Logos

### Logo Horizontal (`logo-horizontal.svg`)
- **Tamaño**: 150x40px
- **Uso**: Navbar, headers, espacios horizontales
- **Características**: Balón de fútbol + texto "MyClub" + subtítulo "Fútbol"

### Logo Cuadrado (`logo-square.svg`)
- **Tamaño**: 60x60px
- **Uso**: Tarjetas, espacios cuadrados, iconos de aplicación
- **Características**: Balón de fútbol en círculo con gradiente verde

### Logo Grande (`logo-large.svg`)
- **Tamaño**: 300x100px
- **Uso**: Páginas de inicio, banners principales
- **Características**: Balón grande + texto "MyClub" + descripción completa

### Logo Footer (`logo-footer.svg`)
- **Tamaño**: 120x30px
- **Uso**: Footer, espacios pequeños
- **Características**: Versión minimalista en gris

## Componente Blade

Se ha creado un componente Blade reutilizable `<x-logo>` que permite usar cualquier logo fácilmente:

```blade
<!-- Logo horizontal para navbar -->
<x-logo size="horizontal" height="32" class="me-2" />

<!-- Logo cuadrado para tarjetas -->
<x-logo size="square" height="60" />

<!-- Logo grande para páginas principales -->
<x-logo size="large" height="100" />

<!-- Logo footer -->
<x-logo size="footer" height="25" />

<!-- Logo icono -->
<x-logo size="icon" height="24" />
```

## Características de Diseño

### Colores
- **Verde principal**: #28a745
- **Verde secundario**: #20c997
- **Verde terciario**: #17a2b8
- **Gris**: #6c757d

### Tipografía
- **Fuente**: Inter, sans-serif
- **Pesos**: 300, 400, 600, 700, 800

### Elementos Visuales
- Balón de fútbol con patrón tradicional
- Gradientes verdes
- Diseño responsive
- Soporte para modo oscuro

## Uso en la Aplicación

Los logos están integrados en:
- Navbar principal
- Página de bienvenida
- Footer
- Página de inicio
- Favicon del navegador

## Mantenimiento

Para actualizar los logos:
1. Modificar los archivos SVG correspondientes
2. Regenerar los favicons PNG si es necesario
3. El componente `<x-logo>` se actualizará automáticamente
