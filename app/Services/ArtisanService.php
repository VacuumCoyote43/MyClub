<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class ArtisanService
{
    /**
     * Lista de comandos permitidos para ejecutar desde la interfaz web
     */
    private $allowedCommands = [
        // Comandos de Cloudinary
        'images:test-cloudinary' => [
            'description' => 'Probar configuración de Cloudinary',
            'category' => 'Cloudinary',
            'safe' => true,
        ],
        'images:migrate-to-cloudinary' => [
            'description' => 'Migrar imágenes existentes a Cloudinary',
            'category' => 'Cloudinary',
            'safe' => false,
            'has_dry_run' => true,
        ],
        'images:cleanup-local' => [
            'description' => 'Limpiar imágenes locales después de migrar a Cloudinary',
            'category' => 'Cloudinary',
            'safe' => false,
            'has_dry_run' => true,
        ],
        
        // Comandos de usuarios
        'users:test' => [
            'description' => 'Generar usuarios de prueba',
            'category' => 'Usuarios',
            'safe' => false,
        ],
        
        // Comandos de logs
        'logs:test' => [
            'description' => 'Generar logs de prueba',
            'category' => 'Logs',
            'safe' => true,
        ],
        'logs:clean' => [
            'description' => 'Limpiar logs antiguos',
            'category' => 'Logs',
            'safe' => false,
        ],
        
        // Comandos de partidos
        'partidos:test' => [
            'description' => 'Generar partidos de prueba',
            'category' => 'Partidos',
            'safe' => true,
        ],
        
        // Comandos de competiciones
        'competiciones:test' => [
            'description' => 'Generar competiciones de prueba',
            'category' => 'Competiciones',
            'safe' => false,
        ],
        'jornadas:test' => [
            'description' => 'Generar jornadas de prueba',
            'category' => 'Competiciones',
            'safe' => false,
        ],
        
        // Comandos de sistema
        'config:clear' => [
            'description' => 'Limpiar caché de configuración',
            'category' => 'Sistema',
            'safe' => true,
        ],
        'route:clear' => [
            'description' => 'Limpiar caché de rutas',
            'category' => 'Sistema',
            'safe' => true,
        ],
        'view:clear' => [
            'description' => 'Limpiar caché de vistas',
            'category' => 'Sistema',
            'safe' => true,
        ],
        'cache:clear' => [
            'description' => 'Limpiar toda la caché',
            'category' => 'Sistema',
            'safe' => true,
        ],
        'queue:work' => [
            'description' => 'Procesar cola de trabajos',
            'category' => 'Sistema',
            'safe' => false,
            'background' => true,
        ],
    ];

    /**
     * Obtener lista de comandos permitidos
     */
    public function getAllowedCommands(): array
    {
        return $this->allowedCommands;
    }

    /**
     * Verificar si un comando está permitido
     */
    public function isCommandAllowed(string $command): bool
    {
        return array_key_exists($command, $this->allowedCommands);
    }

    /**
     * Ejecutar comando Artisan de forma segura
     */
    public function executeCommand(string $command, array $options = [], bool $background = false): array
    {
        // Verificar que el comando esté permitido
        if (!$this->isCommandAllowed($command)) {
            return [
                'success' => false,
                'error' => 'Comando no permitido: ' . $command,
                'output' => '',
                'exit_code' => 1,
            ];
        }

        $commandInfo = $this->allowedCommands[$command];

        // Verificar si es un comando de fondo
        if ($commandInfo['background'] ?? false) {
            $background = true;
        }

        try {
            // Log de la ejecución
            Log::info("Ejecutando comando Artisan desde interfaz web", [
                'command' => $command,
                'options' => $options,
                'background' => $background,
                'user_id' => auth()->id(),
            ]);

            if ($background) {
                // Ejecutar en segundo plano
                $this->executeInBackground($command, $options);
                
                return [
                    'success' => true,
                    'output' => 'Comando ejecutado en segundo plano',
                    'exit_code' => 0,
                    'background' => true,
                ];
            } else {
                // Ejecutar directamente
                $exitCode = Artisan::call($command, $options);
                $output = Artisan::output();

                return [
                    'success' => $exitCode === 0,
                    'output' => $output,
                    'exit_code' => $exitCode,
                    'background' => false,
                ];
            }

        } catch (\Exception $e) {
            Log::error("Error ejecutando comando Artisan", [
                'command' => $command,
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'output' => '',
                'exit_code' => 1,
            ];
        }
    }

    /**
     * Ejecutar comando en segundo plano
     */
    private function executeInBackground(string $command, array $options = []): void
    {
        $phpPath = PHP_BINARY;
        $artisanPath = base_path('artisan');
        
        $commandString = escapeshellarg($phpPath) . ' ' . escapeshellarg($artisanPath) . ' ' . escapeshellarg($command);
        
        foreach ($options as $key => $value) {
            if (is_bool($value)) {
                if ($value) {
                    $commandString .= ' --' . $key;
                }
            } else {
                $commandString .= ' --' . $key . '=' . escapeshellarg($value);
            }
        }

        // Ejecutar en segundo plano
        if (PHP_OS_FAMILY === 'Windows') {
            $commandString .= ' > NUL 2>&1 &';
        } else {
            $commandString .= ' > /dev/null 2>&1 &';
        }

        exec($commandString);
    }

    /**
     * Obtener información de un comando específico
     */
    public function getCommandInfo(string $command): ?array
    {
        if (!$this->isCommandAllowed($command)) {
            return null;
        }

        return $this->allowedCommands[$command];
    }

    /**
     * Obtener comandos por categoría
     */
    public function getCommandsByCategory(): array
    {
        $categories = [];
        
        foreach ($this->allowedCommands as $command => $info) {
            $category = $info['category'];
            if (!isset($categories[$category])) {
                $categories[$category] = [];
            }
            
            $categories[$category][$command] = $info;
        }

        return $categories;
    }

    /**
     * Validar opciones de comando
     */
    public function validateCommandOptions(string $command, array $options): array
    {
        $commandInfo = $this->getCommandInfo($command);
        if (!$commandInfo) {
            return ['valid' => false, 'error' => 'Comando no encontrado'];
        }

        $validatedOptions = [];

        // Validar opciones específicas
        foreach ($options as $key => $value) {
            switch ($key) {
                case 'dry-run':
                    $validatedOptions['dry-run'] = (bool) $value;
                    break;
                case 'force':
                    $validatedOptions['force'] = (bool) $value;
                    break;
                default:
                    // Opciones no reconocidas se ignoran
                    break;
            }
        }

        return ['valid' => true, 'options' => $validatedOptions];
    }
}
