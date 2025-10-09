<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ServeStorageFiles
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Solo procesar rutas que empiecen con /storage/
        if (str_starts_with($request->getPathInfo(), '/storage/')) {
            $filePath = str_replace('/storage/', '', $request->getPathInfo());
            
            // Verificar que el archivo existe en el disco público
            if (Storage::disk('public')->exists($filePath)) {
                $file = Storage::disk('public')->get($filePath);
                $mimeType = Storage::disk('public')->mimeType($filePath);
                
                return response($file, 200, [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=31536000', // Cache por 1 año
                    'Content-Disposition' => 'inline',
                ]);
            }
            
            // Si el archivo no existe, devolver 404
            return response('Archivo no encontrado', 404);
        }

        return $next($request);
    }
}
