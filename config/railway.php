<?php

// Configuración específica para Railway
// Este archivo se ejecuta automáticamente cuando la aplicación detecta que está en Railway

// Detectar si estamos en Railway
if (isset($_ENV['RAILWAY_ENVIRONMENT']) || isset($_ENV['RAILWAY_PROJECT_ID'])) {
    // Configurar HTTPS automáticamente
    if (!isset($_ENV['APP_URL']) || !str_starts_with($_ENV['APP_URL'], 'https://')) {
        $_ENV['APP_URL'] = 'https://' . ($_ENV['RAILWAY_PUBLIC_DOMAIN'] ?? 'localhost');
    }
    
    // Configurar cookies seguras
    $_ENV['SESSION_SECURE_COOKIE'] = 'true';
    $_ENV['SESSION_HTTP_ONLY'] = 'true';
    $_ENV['SESSION_SAME_SITE'] = 'lax';
    
    // Configurar base de datos si no está configurada
    if (!isset($_ENV['DB_CONNECTION'])) {
        $_ENV['DB_CONNECTION'] = 'mysql';
    }
    
    // Configurar filesystem para Railway
    $_ENV['FILESYSTEM_DISK'] = 'railway';
    
    // Configurar cache y sesiones para Railway
    $_ENV['CACHE_DRIVER'] = 'file';
    $_ENV['SESSION_DRIVER'] = 'file';
    $_ENV['QUEUE_CONNECTION'] = 'sync';
    
    // Configurar logging
    $_ENV['LOG_CHANNEL'] = 'stack';
    $_ENV['LOG_LEVEL'] = 'error';
    
    // Forzar HTTPS en producción
    if (!isset($_ENV['FORCE_HTTPS'])) {
        $_ENV['FORCE_HTTPS'] = 'true';
    }
}
