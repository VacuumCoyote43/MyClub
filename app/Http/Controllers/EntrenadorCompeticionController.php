<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\Equipo;
use App\Models\Partido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EntrenadorCompeticionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar las competiciones del entrenador
     */
    public function index()
    {
        $user = Auth::user();
        
        // Obtener equipos del usuario (propietario o compartido)
        $equipos = $user->getAllEquipos();
        
        // Obtener competiciones de esos equipos
        $competiciones = Competicion::whereHas('equipos', function($query) use ($equipos) {
            $query->whereIn('equipos.id', $equipos->pluck('id'));
        })
        ->with(['equipos' => function($query) use ($equipos) {
            $query->whereIn('equipos.id', $equipos->pluck('id'));
        }])
        ->where('activa', true)
        ->orderBy('fecha_inicio', 'desc')
        ->get();

        return view('entrenador.competiciones.index', compact('competiciones', 'equipos'));
    }

    /**
     * Mostrar detalles de una competición específica
     */
    public function show(Competicion $competicion)
    {
        $user = Auth::user();
        $equipos = $user->getAllEquipos();
        
        // Verificar que el usuario tenga equipos en esta competición
        $equiposEnCompeticion = $competicion->equipos()->whereIn('equipos.id', $equipos->pluck('id'))->get();
        
        if ($equiposEnCompeticion->isEmpty()) {
            abort(403, 'No tienes acceso a esta competición.');
        }

        // Cargar datos necesarios
        $competicion->load([
            'jornadas.partidos' => function($query) use ($equipos) {
                $query->where(function($q) use ($equipos) {
                    $q->whereIn('equipo_local_id', $equipos->pluck('id'))
                      ->orWhereIn('equipo_visitante_id', $equipos->pluck('id'));
                });
            },
            'jornadas.partidos.equipoLocal',
            'jornadas.partidos.equipoVisitante'
        ]);

        // Calcular estadísticas
        $estadisticas = $this->calcularEstadisticas($competicion, $equiposEnCompeticion);

        return view('entrenador.competiciones.show', compact('competicion', 'equiposEnCompeticion', 'estadisticas'));
    }

    /**
     * Mostrar calendario de partidos del entrenador
     */
    public function calendario()
    {
        $user = Auth::user();
        $equipos = $user->getAllEquipos();
        
        // Obtener todos los partidos de los equipos del usuario
        $partidos = Partido::where(function($query) use ($equipos) {
            $query->whereIn('equipo_local_id', $equipos->pluck('id'))
                  ->orWhereIn('equipo_visitante_id', $equipos->pluck('id'));
        })
        ->with(['jornada.competicion', 'equipoLocal', 'equipoVisitante'])
        ->orderBy('fecha_hora', 'asc')
        ->get();

        // Agrupar por competición (manejar partidos sin jornada)
        $partidosPorCompeticion = $partidos->groupBy(function($partido) {
            return $partido->jornada && $partido->jornada->competicion 
                ? $partido->jornada->competicion->id 
                : 'sin_competicion';
        });

        return view('entrenador.competiciones.calendario', compact('partidos', 'partidosPorCompeticion', 'equipos'));
    }

    /**
     * API para obtener eventos del calendario
     */
    public function apiEventos()
    {
        $user = Auth::user();
        $equipos = $user->getAllEquipos();
        
        $partidos = Partido::where(function($query) use ($equipos) {
            $query->whereIn('equipo_local_id', $equipos->pluck('id'))
                  ->orWhereIn('equipo_visitante_id', $equipos->pluck('id'));
        })
        ->with(['jornada.competicion', 'equipoLocal', 'equipoVisitante'])
        ->orderBy('fecha_hora', 'asc')
        ->get();

        $eventos = $partidos->map(function($partido) {
            $esLocal = $partido->equipo_local_id == Auth::user()->getAllEquipos()->first()->id;
            $rival = $esLocal ? $partido->equipoVisitante : $partido->equipoLocal;
            $miEquipo = $esLocal ? $partido->equipoLocal : $partido->equipoVisitante;
            
            return [
                'id' => $partido->id,
                'title' => $miEquipo->nombre . ' vs ' . ($rival ? $rival->nombre : 'Rival'),
                'start' => $partido->fecha_hora->format('Y-m-d H:i:s'),
                'end' => $partido->fecha_hora->addHour()->format('Y-m-d H:i:s'),
                'backgroundColor' => $this->getColorByEstado($partido->estado),
                'borderColor' => $this->getColorByEstado($partido->estado),
                'extendedProps' => [
                    'competicion' => $partido->jornada && $partido->jornada->competicion ? $partido->jornada->competicion->nombre : 'Sin Competición',
                    'jornada' => $partido->jornada ? $partido->jornada->nombre : 'Sin Jornada',
                    'ubicacion' => $partido->ubicacion,
                    'resultado' => $partido->resultado,
                    'estado' => $partido->estado,
                    'es_local' => $esLocal,
                ]
            ];
        });

        return response()->json($eventos);
    }

    /**
     * Calcular estadísticas de la competición para los equipos del usuario
     */
    private function calcularEstadisticas(Competicion $competicion, $equiposEnCompeticion)
    {
        $estadisticas = [
            'total_partidos' => 0,
            'partidos_jugados' => 0,
            'partidos_pendientes' => 0,
            'partidos_ganados' => 0,
            'partidos_empatados' => 0,
            'partidos_perdidos' => 0,
            'goles_favor' => 0,
            'goles_contra' => 0,
        ];

        foreach ($equiposEnCompeticion as $equipo) {
            $partidosEquipo = $competicion->partidos()->where(function($query) use ($equipo) {
                $query->where('equipo_local_id', $equipo->id)
                      ->orWhere('equipo_visitante_id', $equipo->id);
            })->get();

            $estadisticas['total_partidos'] += $partidosEquipo->count();
            $estadisticas['partidos_jugados'] += $partidosEquipo->where('estado', 'jugado')->count();
            $estadisticas['partidos_pendientes'] += $partidosEquipo->where('estado', 'pendiente')->count();

            foreach ($partidosEquipo->where('estado', 'jugado') as $partido) {
                if ($partido->equipo_local_id == $equipo->id) {
                    $estadisticas['goles_favor'] += $partido->goles_local ?? 0;
                    $estadisticas['goles_contra'] += $partido->goles_visitante ?? 0;
                    
                    if ($partido->goles_local > $partido->goles_visitante) {
                        $estadisticas['partidos_ganados']++;
                    } elseif ($partido->goles_local == $partido->goles_visitante) {
                        $estadisticas['partidos_empatados']++;
                    } else {
                        $estadisticas['partidos_perdidos']++;
                    }
                } else {
                    $estadisticas['goles_favor'] += $partido->goles_visitante ?? 0;
                    $estadisticas['goles_contra'] += $partido->goles_local ?? 0;
                    
                    if ($partido->goles_visitante > $partido->goles_local) {
                        $estadisticas['partidos_ganados']++;
                    } elseif ($partido->goles_visitante == $partido->goles_local) {
                        $estadisticas['partidos_empatados']++;
                    } else {
                        $estadisticas['partidos_perdidos']++;
                    }
                }
            }
        }

        return $estadisticas;
    }

    /**
     * Obtener color según el estado del partido
     */
    private function getColorByEstado($estado)
    {
        return match ($estado) {
            'jugado' => '#28a745',
            'pendiente' => '#ffc107',
            'cancelado' => '#dc3545',
            'aplazado' => '#6c757d',
            default => '#6c757d',
        };
    }
}