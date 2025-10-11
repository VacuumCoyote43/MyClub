<?php

namespace App\Console\Commands;

use App\Models\Equipo;
use App\Models\Jugador;
use App\Services\CloudinaryService;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MigrateImagesToCloudinary extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:migrate-to-cloudinary {--dry-run : Solo mostrar qué se migraría sin hacer cambios}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrar imágenes existentes de equipos y jugadores a Cloudinary';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $cloudinaryService = app(CloudinaryService::class);

        $this->info('Iniciando migración de imágenes a Cloudinary...');
        
        if ($dryRun) {
            $this->warn('MODO DRY-RUN: No se realizarán cambios reales');
        }

        // Migrar escudos de equipos
        $this->line("\n=== Migrando escudos de equipos ===");
        $equipos = Equipo::whereNotNull('escudo')->whereNull('escudo_cloudinary')->get();
        
        $this->line("Equipos con escudos locales encontrados: " . $equipos->count());
        
        $migratedEquipos = 0;
        $failedEquipos = 0;
        
        foreach ($equipos as $equipo) {
            $this->line("Procesando equipo: {$equipo->nombre}");
            
            if ($dryRun) {
                $this->line("  - DRY-RUN: Se migraría escudo de {$equipo->escudo}");
                $migratedEquipos++;
                continue;
            }
            

            try {
                $localPath = storage_path('app/public/' . $equipo->escudo);
                
                if (!file_exists($localPath)) {
                    $this->warn("  - Archivo no encontrado: {$localPath}");
                    $failedEquipos++;
                    continue;
                }
                
                // Crear un objeto UploadedFile temporal para subir el archivo local
                $uploadedFile = new \Illuminate\Http\UploadedFile(
                    $localPath,
                    basename($equipo->escudo),
                    mime_content_type($localPath),
                    null,
                    true
                );
                
                $result = $cloudinaryService->uploadEscudo($uploadedFile, $equipo->nombre);
                
                if ($result['success']) {
                    $equipo->update(['escudo_cloudinary' => $result['public_id']]);
                    $this->info("  ✓ Migrado exitosamente: {$result['public_id']}");
                    $migratedEquipos++;
                } else {
                    $this->error("  ✗ Error: " . $result['error']);
                    $failedEquipos++;
                }
                
            } catch (\Exception $e) {
                $this->error("  ✗ Excepción: " . $e->getMessage());
                $failedEquipos++;
            }
        }

        // Migrar fotos de jugadores
        $this->line("\n=== Migrando fotos de jugadores ===");
        $jugadores = Jugador::whereNotNull('foto')->whereNull('foto_cloudinary')->get();
        
        $this->line("Jugadores con fotos locales encontrados: " . $jugadores->count());
        
        $migratedJugadores = 0;
        $failedJugadores = 0;
        
        foreach ($jugadores as $jugador) {
            $this->line("Procesando jugador: {$jugador->nombre} {$jugador->apellido}");
            
            if ($dryRun) {
                $this->line("  - DRY-RUN: Se migraría foto de {$jugador->foto}");
                $migratedJugadores++;
                continue;
            }
            
            try {
                $localPath = storage_path('app/public/' . $jugador->foto);
                
                if (!file_exists($localPath)) {
                    $this->warn("  - Archivo no encontrado: {$localPath}");
                    $failedJugadores++;
                    continue;
                }
                
                // Crear un objeto UploadedFile temporal para subir el archivo local
                $uploadedFile = new \Illuminate\Http\UploadedFile(
                    $localPath,
                    basename($jugador->foto),
                    mime_content_type($localPath),
                    null,
                    true
                );
                
                $jugadorNombre = $jugador->nombre . ' ' . $jugador->apellido;
                $result = $cloudinaryService->uploadJugador($uploadedFile, $jugadorNombre);
                
                if ($result['success']) {
                    $jugador->update(['foto_cloudinary' => $result['public_id']]);
                    $this->info("  ✓ Migrado exitosamente: {$result['public_id']}");
                    $migratedJugadores++;
                } else {
                    $this->error("  ✗ Error: " . $result['error']);
                    $failedJugadores++;
                }
                
            } catch (\Exception $e) {
                $this->error("  ✗ Excepción: " . $e->getMessage());
                $failedJugadores++;
            }
        }

        // Resumen final
        $this->line("\n=== Resumen de migración ===");
        $this->line("Equipos migrados: {$migratedEquipos}");
        $this->line("Equipos fallidos: {$failedEquipos}");
        $this->line("Jugadores migrados: {$migratedJugadores}");
        $this->line("Jugadores fallidos: {$failedJugadores}");
        
        $totalMigrated = $migratedEquipos + $migratedJugadores;
        $totalFailed = $failedEquipos + $failedJugadores;
        
        if ($totalFailed === 0) {
            $this->info("✅ Migración completada exitosamente");
        } else {
            $this->warn("⚠ Migración completada con {$totalFailed} errores");
        }
        
        if (!$dryRun && $totalMigrated > 0) {
            $this->line("\n💡 Recomendación: Ejecuta 'php artisan images:cleanup-local' para limpiar archivos locales después de verificar que todo funciona correctamente.");
        }
    }
}