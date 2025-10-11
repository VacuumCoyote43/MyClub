<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\Equipo;
use App\Models\Jornada;
use App\Models\Partido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CompeticionController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $competiciones = Competicion::with(['creador', 'equipos'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.competiciones.index', compact('competiciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.competiciones.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|in:liga,copa,torneo,amistoso',
            'formato' => 'required|in:todos_contra_todos,eliminacion_directa,grupos,mixto',
            'max_equipos' => 'required|integer|min:2|max:100',
            'min_equipos' => 'required|integer|min:2|max:100',
            'fecha_inicio' => 'nullable|date|after_or_equal:today',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'ubicacion' => 'nullable|string|max:255',
            'reglas' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        $competicion = Competicion::create($data);

        return redirect()->route('admin.competiciones.show', $competicion)
            ->with('success', 'Competición creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Competicion $competicion)
    {
        $competicion->load(['creador', 'equipos', 'jornadas', 'partidos']);
        
        $tablaPosiciones = $competicion->tablaPosiciones();
        $estadisticas = $competicion->estadisticas();
        
        return view('admin.competiciones.show', compact('competicion', 'tablaPosiciones', 'estadisticas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Competicion $competicion)
    {
        return view('admin.competiciones.edit', compact('competicion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Competicion $competicion)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|in:liga,copa,torneo,amistoso',
            'formato' => 'required|in:todos_contra_todos,eliminacion_directa,grupos,mixto',
            'max_equipos' => 'required|integer|min:2|max:100',
            'min_equipos' => 'required|integer|min:2|max:100',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'ubicacion' => 'nullable|string|max:255',
            'reglas' => 'nullable|string',
            'activa' => 'boolean',
        ]);

        $competicion->update($request->all());

        return redirect()->route('admin.competiciones.show', $competicion)
            ->with('success', 'Competición actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Competicion $competicion)
    {
        DB::transaction(function () use ($competicion) {
            // Eliminar partidos
            $competicion->partidos()->delete();
            
            // Eliminar jornadas
            $competicion->jornadas()->delete();
            
            // Desvincular equipos
            $competicion->equipos()->detach();
            
            // Eliminar competición
            $competicion->delete();
        });

        return redirect()->route('admin.competiciones.index')
            ->with('success', 'Competición eliminada exitosamente.');
    }

    /**
     * Mostrar equipos disponibles para inscribir
     */
    public function equipos(Competicion $competicion)
    {
        $equiposInscritos = $competicion->equipos()->pluck('equipos.id');
        $equiposDisponibles = Equipo::whereNotIn('id', $equiposInscritos)->get();
        
        return view('admin.competiciones.equipos', compact('competicion', 'equiposDisponibles'));
    }

    /**
     * Inscribir equipo en competición
     */
    public function inscribirEquipo(Request $request, Competicion $competicion)
    {
        $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
        ]);

        $equipoId = $request->equipo_id;
        
        // Verificar que el equipo no esté ya inscrito
        if ($competicion->equipos()->where('equipos.id', $equipoId)->exists()) {
            return redirect()->back()->with('error', 'El equipo ya está inscrito en esta competición.');
        }

        // Verificar límite de equipos
        if ($competicion->equipos()->count() >= $competicion->max_equipos) {
            return redirect()->back()->with('error', 'Se ha alcanzado el límite máximo de equipos.');
        }

        $competicion->equipos()->attach($equipoId, [
            'activo' => true,
            'fecha_inscripcion' => now(),
        ]);

        return redirect()->back()->with('success', 'Equipo inscrito exitosamente.');
    }

    /**
     * Desinscribir equipo de competición
     */
    public function desinscribirEquipo(Competicion $competicion, Equipo $equipo)
    {
        // Verificar que el equipo esté inscrito
        if (!$competicion->equipos()->where('equipos.id', $equipo->id)->exists()) {
            return redirect()->back()->with('error', 'El equipo no está inscrito en esta competición.');
        }

        DB::transaction(function () use ($competicion, $equipo) {
            // Eliminar partidos del equipo
            $competicion->partidos()
                ->where(function($query) use ($equipo) {
                    $query->where('equipo_local_id', $equipo->id)
                          ->orWhere('equipo_visitante_id', $equipo->id);
                })
                ->delete();
            
            // Desvincular equipo
            $competicion->equipos()->detach($equipo->id);
        });

        return redirect()->back()->with('success', 'Equipo desinscrito exitosamente.');
    }

    /**
     * Generar jornadas automáticamente
     */
    public function generarJornadas(Competicion $competicion)
    {
        if (!$competicion->puedeGenerarJornadas()) {
            return redirect()->back()->with('error', 'No se pueden generar jornadas. Verifique el número de equipos inscritos.');
        }

        if ($competicion->jornadas_generadas) {
            return redirect()->back()->with('error', 'Las jornadas ya han sido generadas para esta competición.');
        }

        DB::transaction(function () use ($competicion) {
            $equipos = $competicion->equiposActivos()->get();
            $numEquipos = $equipos->count();
            
            if ($competicion->formato === 'todos_contra_todos') {
                $this->generarJornadasTodosContraTodos($competicion, $equipos);
            } elseif ($competicion->formato === 'eliminacion_directa') {
                $this->generarJornadasEliminacionDirecta($competicion, $equipos);
            }
            
            $competicion->update(['jornadas_generadas' => true]);
        });

        return redirect()->back()->with('success', 'Jornadas generadas exitosamente.');
    }

    /**
     * Generar jornadas para formato todos contra todos
     */
    private function generarJornadasTodosContraTodos(Competicion $competicion, $equipos)
    {
        $numEquipos = $equipos->count();
        $numJornadas = $numEquipos - 1;
        
        // Crear jornadas
        for ($i = 1; $i <= $numJornadas; $i++) {
            $fechaInicio = $competicion->fecha_inicio ? 
                $competicion->fecha_inicio->addDays(($i - 1) * 7) : 
                now()->addDays(($i - 1) * 7);
            
            $fechaFin = $fechaInicio->copy()->addDays(6);
            
            $jornada = Jornada::create([
                'competicion_id' => $competicion->id,
                'numero' => $i,
                'nombre' => "Jornada {$i}",
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'estado' => 'pendiente',
            ]);
            
            // Generar partidos para esta jornada
            $this->generarPartidosJornada($jornada, $equipos, $i);
        }
    }

    /**
     * Generar jornadas para formato eliminación directa
     */
    private function generarJornadasEliminacionDirecta(Competicion $competicion, $equipos)
    {
        $numEquipos = $equipos->count();
        $numJornadas = ceil(log($numEquipos, 2));
        
        $nombresJornadas = [
            1 => 'Final',
            2 => 'Semifinales',
            3 => 'Cuartos de final',
            4 => 'Octavos de final',
            5 => 'Dieciseisavos de final',
        ];
        
        for ($i = 1; $i <= $numJornadas; $i++) {
            $fechaInicio = $competicion->fecha_inicio ? 
                $competicion->fecha_inicio->addDays(($i - 1) * 7) : 
                now()->addDays(($i - 1) * 7);
            
            $fechaFin = $fechaInicio->copy()->addDays(6);
            
            $nombreJornada = $nombresJornadas[$i] ?? "Jornada {$i}";
            
            Jornada::create([
                'competicion_id' => $competicion->id,
                'numero' => $i,
                'nombre' => $nombreJornada,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'estado' => 'pendiente',
            ]);
        }
    }

    /**
     * Generar partidos para una jornada específica
     */
    private function generarPartidosJornada(Jornada $jornada, $equipos, $numeroJornada)
    {
        $equiposArray = $equipos->toArray();
        $numEquipos = count($equiposArray);
        
        // Algoritmo de round-robin para generar partidos
        for ($i = 0; $i < $numEquipos / 2; $i++) {
            $local = $equiposArray[$i];
            $visitante = $equiposArray[$numEquipos - 1 - $i];
            
            Partido::create([
                'competicion_id' => $jornada->competicion_id,
                'jornada_id' => $jornada->id,
                'equipo_local_id' => $local['id'],
                'equipo_visitante_id' => $visitante['id'],
                'fecha_hora' => $jornada->fecha_inicio->addHours(15), // 3 PM por defecto
                'estado' => 'pendiente',
            ]);
        }
    }

    /**
     * Actualizar resultado de partido
     */
    public function actualizarResultado(Request $request, Partido $partido)
    {
        $request->validate([
            'goles_local' => 'required|integer|min:0',
            'goles_visitante' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($partido, $request) {
            $partido->update([
                'goles_local' => $request->goles_local,
                'goles_visitante' => $request->goles_visitante,
                'estado' => 'jugado',
            ]);

            // Actualizar estadísticas de los equipos
            $this->actualizarEstadisticasEquipos($partido);
        });

        return redirect()->back()->with('success', 'Resultado actualizado exitosamente.');
    }

    /**
     * Actualizar estadísticas de equipos después de un partido
     */
    private function actualizarEstadisticasEquipos(Partido $partido)
    {
        $competicion = $partido->competicion;
        $equipoLocal = $partido->equipoLocal;
        $equipoVisitante = $partido->equipoVisitante;

        // Actualizar estadísticas del equipo local
        $pivotLocal = $competicion->equipos()->where('equipos.id', $equipoLocal->id)->first();
        $pivotLocal->pivot->increment('partidos_jugados');
        $pivotLocal->pivot->increment('goles_favor', $partido->goles_local);
        $pivotLocal->pivot->increment('goles_contra', $partido->goles_visitante);

        // Actualizar estadísticas del equipo visitante
        $pivotVisitante = $competicion->equipos()->where('equipos.id', $equipoVisitante->id)->first();
        $pivotVisitante->pivot->increment('partidos_jugados');
        $pivotVisitante->pivot->increment('goles_favor', $partido->goles_visitante);
        $pivotVisitante->pivot->increment('goles_contra', $partido->goles_local);

        // Determinar ganador y actualizar puntos
        if ($partido->goles_local > $partido->goles_visitante) {
            $pivotLocal->pivot->increment('partidos_ganados');
            $pivotLocal->pivot->increment('puntos', 3);
            $pivotVisitante->pivot->increment('partidos_perdidos');
        } elseif ($partido->goles_visitante > $partido->goles_local) {
            $pivotVisitante->pivot->increment('partidos_ganados');
            $pivotVisitante->pivot->increment('puntos', 3);
            $pivotLocal->pivot->increment('partidos_perdidos');
        } else {
            $pivotLocal->pivot->increment('partidos_empatados');
            $pivotLocal->pivot->increment('puntos', 1);
            $pivotVisitante->pivot->increment('partidos_empatados');
            $pivotVisitante->pivot->increment('puntos', 1);
        }

        // Actualizar diferencia de goles
        $pivotLocal->pivot->update(['diferencia_goles' => $pivotLocal->pivot->goles_favor - $pivotLocal->pivot->goles_contra]);
        $pivotVisitante->pivot->update(['diferencia_goles' => $pivotVisitante->pivot->goles_favor - $pivotVisitante->pivot->goles_contra]);
    }
}