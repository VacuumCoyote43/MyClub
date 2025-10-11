<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GenerateTestLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'logs:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar logs de prueba para el Log Viewer';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generando logs de prueba...');

        // Logs de diferentes niveles
        Log::info('Log de información de prueba desde MyClub', [
            'usuario' => 'admin',
            'accion' => 'test_logs',
            'timestamp' => now()
        ]);

        Log::warning('Advertencia de prueba desde MyClub', [
            'modulo' => 'test',
            'descripcion' => 'Este es un log de advertencia de prueba'
        ]);

        Log::error('Error de prueba desde MyClub', [
            'error_code' => 'TEST_ERROR_001',
            'mensaje' => 'Este es un error de prueba para verificar el Log Viewer'
        ]);

        Log::debug('Log de debug de prueba desde MyClub', [
            'debug_info' => 'Información de debug para desarrollo'
        ]);

        // Log con stack trace simulado
        try {
            throw new \Exception('Excepción de prueba para mostrar stack trace');
        } catch (\Exception $e) {
            Log::error('Excepción de prueba capturada', [
                'exception' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        $this->info('Logs de prueba generados exitosamente.');
        $this->line('Puedes verlos en: ' . route('logs.index'));
    }
}