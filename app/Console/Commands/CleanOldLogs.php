<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CleanOldLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'logs:clean {--days=30 : Número de días para mantener los logs}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Limpiar logs antiguos del sistema';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $logPath = storage_path('logs');
        
        if (!File::exists($logPath)) {
            $this->error('El directorio de logs no existe.');
            return;
        }

        $this->info("Limpiando logs más antiguos de {$days} días...");

        $files = File::files($logPath);
        $deletedCount = 0;
        $totalSize = 0;

        foreach ($files as $file) {
            $fileAge = now()->diffInDays(File::lastModified($file));
            $fileSize = File::size($file);
            
            if ($fileAge > $days) {
                $this->line("Eliminando: {$file->getFilename()} (edad: {$fileAge} días, tamaño: " . $this->formatBytes($fileSize) . ")");
                File::delete($file);
                $deletedCount++;
                $totalSize += $fileSize;
            }
        }

        if ($deletedCount > 0) {
            $this->info("Se eliminaron {$deletedCount} archivos de log.");
            $this->info("Espacio liberado: " . $this->formatBytes($totalSize));
        } else {
            $this->info("No se encontraron logs antiguos para eliminar.");
        }
    }

    /**
     * Formatear bytes a formato legible
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}