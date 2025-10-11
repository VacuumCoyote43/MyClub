<?php

namespace App\Console\Commands;

use App\Models\Equipo;
use App\Models\Jugador;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupLocalImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:cleanup-local {--dry-run : Solo mostrar qué se eliminaría sin hacer cambios}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Limpiar imágenes locales que ya han sido migradas a Cloudinary';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');

        $this->info('Iniciando limpieza de imágenes locales...');
        
        if ($dryRun) {
            $this->warn('MODO DRY-RUN: No se eliminarán archivos reales');
        }

        // Limpiar escudos de equipos
        $this->line("\n=== Limpiando escudos de equipos ===");
        $equipos = Equipo::whereNotNull('escudo')->whereNotNull('escudo_cloudinary')->get();
        
        $this->line("Equipos con escudos migrados encontrados: " . $equipos->count());
        
        $cleanedEquipos = 0;
        $failedEquipos = 0;
        
        foreach ($equipos as $equipo) {
            $this->line("Procesando equipo: {$equipo->nombre}");
            
            if ($dryRun) {
                $this->line("  - DRY-RUN: Se eliminaría archivo local: {$equipo->escudo}");
                $cleanedEquipos++;
                continue;
            }
            
            try {
                if (Storage::disk('public')->exists($equipo->escudo)) {
                    Storage::disk('public')->delete($equipo->escudo);
                    $equipo->update(['escudo' => null]);
                    $this->info("  ✓ Archivo local eliminado: {$equipo->escudo}");
                    $cleanedEquipos++;
                } else {
                    $this->warn("  - Archivo no encontrado: {$equipo->escudo}");
                    $equipo->update(['escudo' => null]); // Limpiar referencia
                    $cleanedEquipos++;
                }
                
            } catch (\Exception $e) {
                $this->error("  ✗ Error: " . $e->getMessage());
                $failedEquipos++;
            }
        }

        // Limpiar fotos de jugadores
        $this->line("\n=== Limpiando fotos de jugadores ===");
        $jugadores = Jugador::whereNotNull('foto')->whereNotNull('foto_cloudinary')->get();
        
        $this->line("Jugadores con fotos migradas encontrados: " . $jugadores->count());
        
        $cleanedJugadores = 0;
        $failedJugadores = 0;
        
        foreach ($jugadores as $jugador) {
            $this->line("Procesando jugador: {$jugador->nombre} {$jugador->apellido}");
            
            if ($dryRun) {
                $this->line("  - DRY-RUN: Se eliminaría archivo local: {$jugador->foto}");
                $cleanedJugadores++;
                continue;
            }
            
            try {
                if (Storage::disk('public')->exists($jugador->foto)) {
                    Storage::disk('public')->delete($jugador->foto);
                    $jugador->update(['foto' => null]);
                    $this->info("  ✓ Archivo local eliminado: {$jugador->foto}");
                    $cleanedJugadores++;
                } else {
                    $this->warn("  - Archivo no encontrado: {$jugador->foto}");
                    $jugador->update(['foto' => null]); // Limpiar referencia
                    $cleanedJugadores++;
                }
                
            } catch (\Exception $e) {
                $this->error("  ✗ Error: " . $e->getMessage());
                $failedJugadores++;
            }
        }

        // Resumen final
        $this->line("\n=== Resumen de limpieza ===");
        $this->line("Equipos limpiados: {$cleanedEquipos}");
        $this->line("Equipos fallidos: {$failedEquipos}");
        $this->line("Jugadores limpiados: {$cleanedJugadores}");
        $this->line("Jugadores fallidos: {$failedJugadores}");
        
        $totalCleaned = $cleanedEquipos + $cleanedJugadores;
        $totalFailed = $failedEquipos + $failedJugadores;
        
        if ($totalFailed === 0) {
            $this->info("✅ Limpieza completada exitosamente");
        } else {
            $this->warn("⚠ Limpieza completada con {$totalFailed} errores");
        }
        
        if (!$dryRun && $totalCleaned > 0) {
            $this->line("\n💡 Recomendación: Verifica que las imágenes se muestren correctamente desde Cloudinary antes de continuar.");
        }
    }
}