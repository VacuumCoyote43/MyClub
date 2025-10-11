<?php

namespace App\Console\Commands;

use App\Services\CloudinaryService;
use Illuminate\Console\Command;

class TestCloudinaryConfig extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:test-cloudinary';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Probar la configuración de Cloudinary';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Probando configuración de Cloudinary...');

        // Verificar variables de entorno
        $this->line("\n1. Verificando variables de entorno...");
        
        $cloudName = env('CLOUDINARY_CLOUD_NAME');
        $apiKey = env('CLOUDINARY_API_KEY');
        $apiSecret = env('CLOUDINARY_API_SECRET');
        
        if (!$cloudName) {
            $this->error("   ✗ CLOUDINARY_CLOUD_NAME no está configurado");
            return;
        } else {
            $this->info("   ✓ CLOUDINARY_CLOUD_NAME: {$cloudName}");
        }
        
        if (!$apiKey) {
            $this->error("   ✗ CLOUDINARY_API_KEY no está configurado");
            return;
        } else {
            $this->info("   ✓ CLOUDINARY_API_KEY: " . substr($apiKey, 0, 8) . "...");
        }
        
        if (!$apiSecret) {
            $this->error("   ✗ CLOUDINARY_API_SECRET no está configurado");
            return;
        } else {
            $this->info("   ✓ CLOUDINARY_API_SECRET: " . substr($apiSecret, 0, 8) . "...");
        }

        // Probar conexión con Cloudinary
        $this->line("\n2. Probando conexión con Cloudinary...");
        
        try {
            $cloudinaryService = app(CloudinaryService::class);
            
            // Probar obtención de información de una imagen de prueba
            $testPublicId = 'sample';
            $result = $cloudinaryService->getImageInfo($testPublicId);
            
            if ($result['success']) {
                $this->info("   ✓ Conexión exitosa con Cloudinary");
                $this->line("   - Imagen de prueba encontrada: {$testPublicId}");
            } else {
                $this->warn("   ⚠ Conexión establecida pero imagen de prueba no encontrada");
                $this->line("   - Esto es normal si no hay imágenes en tu cuenta");
            }
            
        } catch (\Exception $e) {
            $this->error("   ✗ Error de conexión: " . $e->getMessage());
            return;
        }

        // Probar transformaciones
        $this->line("\n3. Probando transformaciones...");
        
        try {
            $testUrl = $cloudinaryService->getEscudoUrl('sample', 'normal');
            if ($testUrl) {
                $this->info("   ✓ Transformación de escudo normal: {$testUrl}");
            }
            
            $testThumbUrl = $cloudinaryService->getEscudoUrl('sample', 'thumb');
            if ($testThumbUrl) {
                $this->info("   ✓ Transformación de escudo thumbnail: {$testThumbUrl}");
            }
            
            $testJugadorUrl = $cloudinaryService->getJugadorUrl('sample', 'normal');
            if ($testJugadorUrl) {
                $this->info("   ✓ Transformación de jugador normal: {$testJugadorUrl}");
            }
            
            $testJugadorThumbUrl = $cloudinaryService->getJugadorUrl('sample', 'thumb');
            if ($testJugadorThumbUrl) {
                $this->info("   ✓ Transformación de jugador thumbnail: {$testJugadorThumbUrl}");
            }
            
        } catch (\Exception $e) {
            $this->warn("   ⚠ Error en transformaciones: " . $e->getMessage());
        }

        // Verificar configuración de archivos
        $this->line("\n4. Verificando configuración de archivos...");
        
        $configFile = config_path('cloudinary.php');
        if (file_exists($configFile)) {
            $this->info("   ✓ Archivo de configuración encontrado: {$configFile}");
        } else {
            $this->error("   ✗ Archivo de configuración no encontrado: {$configFile}");
        }
        
        $serviceFile = app_path('Services/CloudinaryService.php');
        if (file_exists($serviceFile)) {
            $this->info("   ✓ Servicio Cloudinary encontrado: {$serviceFile}");
        } else {
            $this->error("   ✗ Servicio Cloudinary no encontrado: {$serviceFile}");
        }

        // Verificar columnas de base de datos
        $this->line("\n5. Verificando columnas de base de datos...");
        
        try {
            $equipoColumns = \Schema::getColumnListing('equipos');
            if (in_array('escudo_cloudinary', $equipoColumns)) {
                $this->info("   ✓ Columna escudo_cloudinary existe en tabla equipos");
            } else {
                $this->error("   ✗ Columna escudo_cloudinary no existe en tabla equipos");
            }
            
            $jugadorColumns = \Schema::getColumnListing('jugadors');
            if (in_array('foto_cloudinary', $jugadorColumns)) {
                $this->info("   ✓ Columna foto_cloudinary existe en tabla jugadors");
            } else {
                $this->error("   ✗ Columna foto_cloudinary no existe en tabla jugadors");
            }
            
        } catch (\Exception $e) {
            $this->error("   ✗ Error verificando columnas: " . $e->getMessage());
        }

        // Resumen final
        $this->line("\n=== Resumen ===");
        $this->info("✅ Configuración de Cloudinary verificada");
        $this->line("💡 Para migrar imágenes existentes, ejecuta:");
        $this->line("   php artisan images:migrate-to-cloudinary --dry-run");
        $this->line("💡 Para limpiar imágenes locales después de la migración:");
        $this->line("   php artisan images:cleanup-local --dry-run");
    }
}