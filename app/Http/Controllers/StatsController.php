<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\Plantilla;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Dashboard principal con estadísticas
     */
    public function dashboard()
    {
        $user = Auth::user();
        $equipos = $user->equipos()->with(['jugadores', 'plantillas'])->get();

        // Estadísticas generales
        $stats = [
            'total_equipos' => $equipos->count(),
            'total_jugadores' => $equipos->sum(function($equipo) {
                return $equipo->jugadores->count();
            }),
            'total_plantillas' => $equipos->sum(function($equipo) {
                return $equipo->plantillas->count();
            }),
            'plantillas_activas' => $equipos->sum(function($equipo) {
                return $equipo->plantillas->where('activa', true)->count();
            }),
        ];

        // Estadísticas por posición
        $posicionesStats = $this->getPosicionesStats($equipos);
        
        // Estadísticas por formato de plantilla
        $formatosStats = $this->getFormatosStats($equipos);
        
        // Estadísticas de edad
        $edadStats = $this->getEdadStats($equipos);
        
        // Plantillas más utilizadas
        $plantillasPopulares = $this->getPlantillasPopulares($equipos);

        return view('stats.dashboard', compact('stats', 'posicionesStats', 'formatosStats', 'edadStats', 'plantillasPopulares'));
    }

    /**
     * Estadísticas de un equipo específico
     */
    public function equipo(Equipo $equipo)
    {
        $this->authorize('view', $equipo);
        
        $equipo->load(['jugadores', 'plantillas']);
        
        // Estadísticas del equipo
        $stats = [
            'total_jugadores' => $equipo->jugadores->count(),
            'jugadores_activos' => $equipo->jugadores->where('activo', true)->count(),
            'total_plantillas' => $equipo->plantillas->count(),
            'plantillas_activas' => $equipo->plantillas->where('activa', true)->count(),
        ];

        // Estadísticas por posición
        $posicionesStats = $this->getPosicionesStats(collect([$equipo]));
        
        // Estadísticas por formato
        $formatosStats = $this->getFormatosStats(collect([$equipo]));
        
        // Estadísticas de edad
        $edadStats = $this->getEdadStats(collect([$equipo]));
        
        // Evolución de plantillas por mes
        $evolucionPlantillas = $this->getEvolucionPlantillas($equipo);

        return view('stats.equipo', compact('equipo', 'stats', 'posicionesStats', 'formatosStats', 'edadStats', 'evolucionPlantillas'));
    }

    /**
     * Obtener estadísticas por posición
     */
    private function getPosicionesStats($equipos)
    {
        $posiciones = ['Portero', 'Defensa', 'Mediocampista', 'Delantero'];
        $stats = [];

        foreach ($posiciones as $posicion) {
            $count = 0;
            foreach ($equipos as $equipo) {
                $count += $equipo->jugadores->where('posicion', $posicion)->count();
            }
            $stats[] = [
                'posicion' => $posicion,
                'cantidad' => $count
            ];
        }

        return $stats;
    }

    /**
     * Obtener estadísticas por formato de plantilla
     */
    private function getFormatosStats($equipos)
    {
        $formatos = ['11', '7', '8'];
        $stats = [];

        foreach ($formatos as $formato) {
            $count = 0;
            foreach ($equipos as $equipo) {
                $count += $equipo->plantillas->where('formato', $formato)->count();
            }
            $stats[] = [
                'formato' => "Fútbol {$formato}",
                'cantidad' => $count
            ];
        }

        return $stats;
    }

    /**
     * Obtener estadísticas de edad
     */
    private function getEdadStats($equipos)
    {
        $edades = [];
        
        foreach ($equipos as $equipo) {
            foreach ($equipo->jugadores as $jugador) {
                if ($jugador->fecha_nacimiento) {
                    $edad = $jugador->fecha_nacimiento->age;
                    $edades[] = $edad;
                }
            }
        }

        if (empty($edades)) {
            return [
                'promedio' => 0,
                'minima' => 0,
                'maxima' => 0,
                'distribucion' => []
            ];
        }

        // Distribución por rangos de edad
        $distribucion = [
            '16-20' => 0,
            '21-25' => 0,
            '26-30' => 0,
            '31-35' => 0,
            '36+' => 0
        ];

        foreach ($edades as $edad) {
            if ($edad >= 16 && $edad <= 20) {
                $distribucion['16-20']++;
            } elseif ($edad >= 21 && $edad <= 25) {
                $distribucion['21-25']++;
            } elseif ($edad >= 26 && $edad <= 30) {
                $distribucion['26-30']++;
            } elseif ($edad >= 31 && $edad <= 35) {
                $distribucion['31-35']++;
            } else {
                $distribucion['36+']++;
            }
        }

        return [
            'promedio' => round(array_sum($edades) / count($edades), 1),
            'minima' => min($edades),
            'maxima' => max($edades),
            'distribucion' => $distribucion
        ];
    }

    /**
     * Obtener plantillas más populares
     */
    private function getPlantillasPopulares($equipos)
    {
        $plantillas = [];
        
        foreach ($equipos as $equipo) {
            foreach ($equipo->plantillas as $plantilla) {
                $key = $plantilla->formato . '-' . $plantilla->nombre;
                if (!isset($plantillas[$key])) {
                    $plantillas[$key] = [
                        'nombre' => $plantilla->nombre,
                        'formato' => $plantilla->formato,
                        'cantidad' => 0
                    ];
                }
                $plantillas[$key]['cantidad']++;
            }
        }

        // Ordenar por cantidad y tomar las top 5
        usort($plantillas, function($a, $b) {
            return $b['cantidad'] - $a['cantidad'];
        });

        return array_slice($plantillas, 0, 5);
    }

    /**
     * Obtener evolución de plantillas por mes
     */
    private function getEvolucionPlantillas(Equipo $equipo)
    {
        $evolucion = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $mes = $fecha->format('Y-m');
            $nombreMes = $fecha->format('M Y');
            
            $cantidad = $equipo->plantillas()
                ->whereYear('created_at', $fecha->year)
                ->whereMonth('created_at', $fecha->month)
                ->count();
            
            $evolucion[] = [
                'mes' => $nombreMes,
                'cantidad' => $cantidad
            ];
        }

        return $evolucion;
    }

    /**
     * API para obtener datos de gráficos
     */
    public function apiPosiciones()
    {
        $user = Auth::user();
        $equipos = $user->equipos()->with('jugadores')->get();
        
        $posicionesStats = $this->getPosicionesStats($equipos);
        
        return response()->json([
            'labels' => array_column($posicionesStats, 'posicion'),
            'data' => array_column($posicionesStats, 'cantidad')
        ]);
    }

    /**
     * API para obtener datos de formatos
     */
    public function apiFormatos()
    {
        $user = Auth::user();
        $equipos = $user->equipos()->with('plantillas')->get();
        
        $formatosStats = $this->getFormatosStats($equipos);
        
        return response()->json([
            'labels' => array_column($formatosStats, 'formato'),
            'data' => array_column($formatosStats, 'cantidad')
        ]);
    }

    /**
     * API para obtener datos de edad
     */
    public function apiEdad()
    {
        $user = Auth::user();
        $equipos = $user->equipos()->with('jugadores')->get();
        
        $edadStats = $this->getEdadStats($equipos);
        
        return response()->json([
            'labels' => array_keys($edadStats['distribucion']),
            'data' => array_values($edadStats['distribucion'])
        ]);
    }
}
