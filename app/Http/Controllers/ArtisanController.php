<?php

namespace App\Http\Controllers;

use App\Services\ArtisanService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ArtisanController extends Controller
{
    private $artisanService;

    public function __construct(ArtisanService $artisanService)
    {
        $this->middleware('admin');
        $this->artisanService = $artisanService;
    }

    /**
     * Mostrar el panel de comandos Artisan
     */
    public function index()
    {
        $commandsByCategory = $this->artisanService->getCommandsByCategory();
        
        return view('admin.artisan.index', compact('commandsByCategory'));
    }

    /**
     * Ejecutar un comando Artisan
     */
    public function execute(Request $request): JsonResponse
    {
        $request->validate([
            'command' => 'required|string',
            'options' => 'sometimes|array',
            'background' => 'sometimes|boolean',
        ]);

        $command = $request->input('command');
        $options = $request->input('options', []);
        $background = $request->input('background', false);

        // Validar opciones del comando
        $validation = $this->artisanService->validateCommandOptions($command, $options);
        if (!$validation['valid']) {
            return response()->json([
                'success' => false,
                'error' => $validation['error'],
            ], 400);
        }

        $validatedOptions = $validation['options'];

        // Ejecutar el comando
        $result = $this->artisanService->executeCommand($command, $validatedOptions, $background);

        return response()->json($result);
    }

    /**
     * Obtener información de un comando específico
     */
    public function commandInfo(string $command): JsonResponse
    {
        $commandInfo = $this->artisanService->getCommandInfo($command);
        
        if (!$commandInfo) {
            return response()->json([
                'success' => false,
                'error' => 'Comando no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'command' => $command,
            'info' => $commandInfo,
        ]);
    }

    /**
     * Obtener lista de comandos disponibles
     */
    public function commands(): JsonResponse
    {
        $commandsByCategory = $this->artisanService->getCommandsByCategory();
        
        return response()->json([
            'success' => true,
            'commands' => $commandsByCategory,
        ]);
    }

    /**
     * Mostrar historial de comandos ejecutados
     */
    public function history()
    {
        // Por ahora, mostrar una vista básica
        // En el futuro se podría implementar un sistema de historial más robusto
        return view('admin.artisan.history');
    }
}