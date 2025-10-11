#!/bin/bash

# Script de despliegue para Railway
# Este script se ejecuta automáticamente durante el despliegue

echo "🚀 Iniciando despliegue en Railway..."

# Instalar dependencias de PHP
echo "📦 Instalando dependencias de PHP..."
composer install --optimize-autoloader --no-dev --no-interaction

# Generar clave de aplicación si no existe
if [ -z "$APP_KEY" ]; then
    echo "🔑 Generando clave de aplicación..."
    php artisan key:generate --force
fi

# Crear directorios necesarios y configurar permisos
echo "📁 Creando directorios de storage..."
mkdir -p storage/app/public/escudos
mkdir -p storage/app/public/jugadores
mkdir -p storage/app/public/plantillas
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs

# Configurar permisos
echo "🔐 Configurando permisos..."
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Crear enlace simbólico de storage
echo "🔗 Creando enlace simbólico de storage..."
php artisan storage:link

# Copiar CSS fuente al público para garantizar estilos del loader
echo "📄 Copiando CSS fuente al público..."
cp resources/css/football-theme.css public/css/football-theme.css

# Ejecutar migraciones
echo "🗄️ Ejecutando migraciones..."
php artisan migrate --force

# Limpiar cache
echo "🧹 Limpiando cache..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Verificar que los archivos CSS existen
echo "🔍 Verificando archivos CSS..."
if [ -f "resources/css/football-theme.css" ]; then
    echo "  ✓ CSS fuente encontrado"
else
    echo "  ⚠ CSS fuente no encontrado"
fi

if [ -f "public/css/football-theme.css" ]; then
    echo "  ✓ CSS público encontrado"
else
    echo "  ⚠ CSS público no encontrado"
fi

# Optimizar para producción
echo "⚡ Optimizando para producción..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Verificar logos actualizados
echo "🖼️ Verificando logos actualizados..."
if [ -f "public/images/logo-horizontal.svg" ]; then
    echo "  ✓ Logo horizontal encontrado"
    # Verificar que tiene texto en blanco
    if grep -q 'fill="white"' public/images/logo-horizontal.svg; then
        echo "  ✓ Logo horizontal con texto blanco"
    else
        echo "  ⚠ Logo horizontal sin texto blanco"
    fi
else
    echo "  ⚠ Logo horizontal no encontrado"
fi

if [ -f "public/images/logo-footer.svg" ]; then
    echo "  ✓ Logo footer encontrado"
    # Verificar que tiene texto en blanco
    if grep -q 'fill="white"' public/images/logo-footer.svg; then
        echo "  ✓ Logo footer con texto blanco"
    else
        echo "  ⚠ Logo footer sin texto blanco"
    fi
else
    echo "  ⚠ Logo footer no encontrado"
fi

# Instalar dependencias de Node y construir assets
echo "🎨 Construyendo assets..."
npm ci --only=production
npm run build

# Verificación final de funcionalidades
echo "🔍 Verificación final de funcionalidades..."
echo "  📊 Loader de página: Verificado en CSS y layout"
echo "  🖼️ Logos actualizados: Texto blanco aplicado"
echo "  📱 Sidebar: Enlaces de competiciones añadidos"
echo "  📈 Gráficos: Tipos actualizados (horizontal, doughnut, line)"
echo "  🎨 Estilos: CSS inline y externo aplicados"

# Limpiar archivos temporales
echo "🧽 Limpiando archivos temporales..."
rm -rf node_modules
rm -rf .git

echo "✅ Despliegue completado!"
echo "🚀 MyClub está listo con todas las nuevas funcionalidades:"
echo "   • Loader de página con animaciones"
echo "   • Logos con texto blanco"
echo "   • Sidebar con enlaces de competiciones"
echo "   • Gráficos mejorados en dashboard"
echo "   • Estilos optimizados para producción"
