<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\Equipo;
use App\Models\Grupo;
use App\Models\Jornada;
use App\Models\Partido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicCompeticionController extends Controller
{
    /**
     * Mostrar todas las competiciones públicas
     */
    public function index()
    {
        $competiciones = Competicion::with(['creador', 'equipos'])
            ->where('activa', true)
            ->orderBy('fecha_inicio', 'desc')
            ->paginate(12);

        return view('public.competiciones.index', compact('competiciones'));
    }

    /**
     * Mostrar detalles de una competición pública
     */
    public function show(Competicion $competicion)
    {
        // Verificar que la competición esté activa
        if (!$competicion->activa) {
            abort(404, 'Competición no encontrada');
        }

        $competicion->load(['creador', 'equipos', 'jornadas', 'partidos', 'grupos.equipos']);
        
        $tablaPosiciones = $competicion->tablaPosiciones();
        $estadisticas = $competicion->estadisticas();
        
        return view('public.competiciones.show', compact('competicion', 'tablaPosiciones', 'estadisticas'));
    }

    /**
     * Mostrar tabla de posiciones de una competición
     */
    public function tablaPosiciones(Competicion $competicion)
    {
        if (!$competicion->activa) {
            abort(404, 'Competición no encontrada');
        }

        $competicion->load(['equipos', 'grupos.equipos']);
        
        $tablaPosiciones = $competicion->tablaPosiciones();
        
        return view('public.competiciones.tabla-posiciones', compact('competicion', 'tablaPosiciones'));
    }

    /**
     * Mostrar calendario de partidos de una competición
     */
    public function calendario(Competicion $competicion)
    {
        if (!$competicion->activa) {
            abort(404, 'Competición no encontrada');
        }

        $competicion->load(['jornadas.partidos.equipoLocal', 'jornadas.partidos.equipoVisitante']);
        
        $partidos = $competicion->partidos()
            ->with(['equipoLocal', 'equipoVisitante', 'jornada'])
            ->orderBy('fecha_hora')
            ->get();

        return view('public.competiciones.calendario', compact('competicion', 'partidos'));
    }

    /**
     * Mostrar detalles de un partido específico
     */
    public function partido(Competicion $competicion, Partido $partido)
    {
        if (!$competicion->activa) {
            abort(404, 'Competición no encontrada');
        }

        // Verificar que el partido pertenece a la competición
        if ($partido->competicion_id !== $competicion->id) {
            abort(404, 'Partido no encontrado');
        }

        $partido->load(['equipoLocal', 'equipoVisitante', 'jornada']);
        
        return view('public.competiciones.partido', compact('competicion', 'partido'));
    }

    /**
     * Mostrar estadísticas de una competición
     */
    public function estadisticas(Competicion $competicion)
    {
        if (!$competicion->activa) {
            abort(404, 'Competición no encontrada');
        }

        $competicion->load(['equipos', 'partidos']);
        
        $estadisticas = $competicion->estadisticas();
        
        // Estadísticas adicionales para la vista pública
        $estadisticasPublicas = [
            'total_goles' => $competicion->partidos()->where('estado', 'jugado')->sum(DB::raw('goles_local + goles_visitante')),
            'partidos_jugados' => $competicion->partidos()->where('estado', 'jugado')->count(),
            'partidos_pendientes' => $competicion->partidos()->where('estado', 'pendiente')->count(),
            'promedio_goles_por_partido' => $competicion->partidos()->where('estado', 'jugado')->count() > 0 
                ? round($competicion->partidos()->where('estado', 'jugado')->sum(DB::raw('goles_local + goles_visitante')) / $competicion->partidos()->where('estado', 'jugado')->count(), 2)
                : 0,
            'equipo_mas_goleador' => $this->getEquipoMasGoleador($competicion),
            'partido_mas_goleado' => $this->getPartidoMasGoleado($competicion),
        ];
        
        return view('public.competiciones.estadisticas', compact('competicion', 'estadisticas', 'estadisticasPublicas'));
    }

    /**
     * Obtener el equipo más goleador
     */
    private function getEquipoMasGoleador(Competicion $competicion)
    {
        $equipos = $competicion->equipos;
        $maxGoles = 0;
        $equipoMasGoleador = null;

        foreach ($equipos as $equipo) {
            $golesFavor = $competicion->partidos()
                ->where('estado', 'jugado')
                ->where(function($query) use ($equipo) {
                    $query->where('equipo_local_id', $equipo->id)
                          ->orWhere('equipo_visitante_id', $equipo->id);
                })
                ->sum(DB::raw('CASE 
                    WHEN equipo_local_id = ' . $equipo->id . ' THEN goles_local 
                    WHEN equipo_visitante_id = ' . $equipo->id . ' THEN goles_visitante 
                    ELSE 0 END'));

            if ($golesFavor > $maxGoles) {
                $maxGoles = $golesFavor;
                $equipoMasGoleador = $equipo;
            }
        }

        return $equipoMasGoleador ? [
            'equipo' => $equipoMasGoleador,
            'goles' => $maxGoles
        ] : null;
    }

    /**
     * Obtener el partido más goleado
     */
    private function getPartidoMasGoleado(Competicion $competicion)
    {
        $partido = $competicion->partidos()
            ->where('estado', 'jugado')
            ->with(['equipoLocal', 'equipoVisitante'])
            ->get()
            ->sortByDesc(function($partido) {
                return $partido->goles_local + $partido->goles_visitante;
            })
            ->first();

        return $partido ? [
            'partido' => $partido,
            'total_goles' => $partido->goles_local + $partido->goles_visitante
        ] : null;
    }

    /**
     * API pública para obtener datos de competiciones
     */
    public function apiIndex()
    {
        $competiciones = Competicion::with(['creador', 'equipos'])
            ->where('activa', true)
            ->select(['id', 'nombre', 'tipo', 'formato', 'fecha_inicio', 'fecha_fin', 'ubicacion'])
            ->orderBy('fecha_inicio', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $competiciones
        ]);
    }

    /**
     * API pública para obtener datos de una competición
     */
    public function apiShow(Competicion $competicion)
    {
        if (!$competicion->activa) {
            return response()->json([
                'success' => false,
                'message' => 'Competición no encontrada'
            ], 404);
        }

        $competicion->load(['equipos', 'jornadas', 'grupos.equipos']);
        
        return response()->json([
            'success' => true,
            'data' => $competicion
        ]);
    }
}
