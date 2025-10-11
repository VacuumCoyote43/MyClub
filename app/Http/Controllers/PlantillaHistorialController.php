<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Plantilla;
use App\Models\PlantillaHistorial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlantillaHistorialController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar historial de todas las plantillas del equipo
     */
    public function index(Equipo $equipo)
    {
        $this->authorize('view', $equipo);
        
        $historial = PlantillaHistorial::with(['plantilla', 'user', 'partido'])
            ->whereHas('plantilla', function($query) use ($equipo) {
                $query->where('equipo_id', $equipo->id);
            })
            ->orderBy('fecha_accion', 'desc')
            ->paginate(20);

        return view('plantillas.historial.index', compact('equipo', 'historial'));
    }

    /**
     * Mostrar historial de una plantilla específica
     */
    public function show(Equipo $equipo, Plantilla $plantilla)
    {
        $this->authorize('view', $equipo);
        
        if ($plantilla->equipo_id !== $equipo->id) {
            abort(404);
        }

        $historial = $plantilla->historial()
            ->with(['user', 'partido'])
            ->orderBy('fecha_accion', 'desc')
            ->get();

        return view('plantillas.historial.show', compact('equipo', 'plantilla', 'historial'));
    }

    /**
     * API para obtener historial de plantillas
     */
    public function apiHistorial(Equipo $equipo)
    {
        $this->authorize('view', $equipo);
        
        $historial = PlantillaHistorial::with(['plantilla', 'user', 'partido'])
            ->whereHas('plantilla', function($query) use ($equipo) {
                $query->where('equipo_id', $equipo->id);
            })
            ->orderBy('fecha_accion', 'desc')
            ->limit(50)
            ->get();

        $eventos = $historial->map(function($item) {
            return [
                'id' => $item->id,
                'title' => $item->descripcion_accion,
                'start' => $item->fecha_accion->format('Y-m-d'),
                'backgroundColor' => $this->getColorByAccion($item->accion),
                'borderColor' => $this->getColorByAccion($item->accion),
                'extendedProps' => [
                    'plantilla' => $item->plantilla->nombre,
                    'usuario' => $item->user->name,
                    'accion' => $item->accion,
                    'partido' => $item->partido ? $item->partido->titulo : null,
                ]
            ];
        });

        return response()->json($eventos);
    }

    /**
     * Obtener estadísticas del historial
     */
    public function estadisticas(Equipo $equipo)
    {
        $this->authorize('view', $equipo);
        
        $plantillas = $equipo->plantillas();
        
        $estadisticas = [
            'total_plantillas' => $plantillas->count(),
            'plantillas_activas' => $plantillas->where('activa', true)->count(),
            'total_acciones' => PlantillaHistorial::whereHas('plantilla', function($query) use ($equipo) {
                $query->where('equipo_id', $equipo->id);
            })->count(),
            'acciones_por_tipo' => PlantillaHistorial::whereHas('plantilla', function($query) use ($equipo) {
                $query->where('equipo_id', $equipo->id);
            })->selectRaw('accion, COUNT(*) as total')
              ->groupBy('accion')
              ->pluck('total', 'accion'),
            'plantillas_mas_utilizadas' => PlantillaHistorial::whereHas('plantilla', function($query) use ($equipo) {
                $query->where('equipo_id', $equipo->id);
            })->where('accion', 'utilizada')
              ->selectRaw('plantilla_id, COUNT(*) as total')
              ->with('plantilla')
              ->groupBy('plantilla_id')
              ->orderBy('total', 'desc')
              ->limit(5)
              ->get(),
            'actividad_reciente' => PlantillaHistorial::whereHas('plantilla', function($query) use ($equipo) {
                $query->where('equipo_id', $equipo->id);
            })->where('fecha_accion', '>=', now()->subDays(30))
              ->selectRaw('DATE(fecha_accion) as fecha, COUNT(*) as total')
              ->groupBy('fecha')
              ->orderBy('fecha', 'desc')
              ->get(),
        ];

        return response()->json($estadisticas);
    }

    /**
     * Obtener color según la acción
     */
    private function getColorByAccion($accion)
    {
        return match($accion) {
            'creada' => '#28a745',
            'activada' => '#007bff',
            'editada' => '#ffc107',
            'utilizada' => '#17a2b8',
            'desactivada' => '#6c757d',
            'eliminada' => '#dc3545',
            default => '#6c757d'
        };
    }
}
