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

# Ejecutar migraciones
echo "🗄️ Ejecutando migraciones..."
php artisan migrate --force

# Limpiar cache
echo "🧹 Limpiando cache..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Optimizar para producción
echo "⚡ Optimizando para producción..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Instalar dependencias de Node y construir assets
echo "🎨 Construyendo assets..."
npm ci --only=production
npm run build

# Limpiar archivos temporales
echo "🧽 Limpiando archivos temporales..."
rm -rf node_modules
rm -rf .git

echo "✅ Despliegue completado!"
