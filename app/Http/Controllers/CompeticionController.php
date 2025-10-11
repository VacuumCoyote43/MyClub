<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\Equipo;
use App\Models\Grupo;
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
        $competicion->load(['creador', 'equipos', 'jornadas', 'partidos', 'grupos.equipos']);
        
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

        // Verificar si ya existen jornadas para esta competición
        if ($competicion->jornadas()->count() > 0) {
            return redirect()->back()->with('error', 'Ya existen jornadas creadas para esta competición. Elimine las jornadas existentes antes de generar nuevas.');
        }

        DB::transaction(function () use ($competicion) {
            $equipos = $competicion->equiposActivos()->get();
            $numEquipos = $equipos->count();
            
            if ($competicion->formato === 'todos_contra_todos') {
                $this->generarJornadasTodosContraTodos($competicion, $equipos);
            } elseif ($competicion->formato === 'eliminacion_directa') {
                $this->generarJornadasEliminacionDirecta($competicion, $equipos);
            } elseif ($competicion->formato === 'grupos') {
                $this->generarJornadasGrupos($competicion, $equipos);
            } elseif ($competicion->formato === 'mixto') {
                $this->generarJornadasMixto($competicion, $equipos);
            }
            
            $competicion->update(['jornadas_generadas' => true]);
        });

        return redirect()->back()->with('success', 'Jornadas generadas exitosamente. Ahora puedes gestionar los partidos manualmente desde "Gestionar Jornadas Manualmente".');
    }

    /**
     * Generar jornadas para formato todos contra todos
     */
    private function generarJornadasTodosContraTodos(Competicion $competicion, $equipos)
    {
        $numEquipos = $equipos->count();
        $numJornadas = $numEquipos - 1;
        
        // Obtener el siguiente número de jornada disponible
        $ultimoNumeroJornada = $competicion->jornadas()->max('numero') ?? 0;
        $numeroJornadaBase = $ultimoNumeroJornada + 1;
        
        // Crear jornadas
        for ($i = 1; $i <= $numJornadas; $i++) {
            $fechaInicio = $competicion->fecha_inicio ? 
                $competicion->fecha_inicio->addDays(($i - 1) * 7) : 
                now()->addDays(($i - 1) * 7);
            
            $fechaFin = $fechaInicio->copy()->addDays(6);
            
            $jornada = Jornada::create([
                'competicion_id' => $competicion->id,
                'numero' => $numeroJornadaBase + ($i - 1),
                'nombre' => "Jornada {$i}",
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'estado' => 'pendiente',
            ]);
            
                // No generar partidos automáticamente - el usuario los creará manualmente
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
        
        // Obtener el siguiente número de jornada disponible
        $ultimoNumeroJornada = $competicion->jornadas()->max('numero') ?? 0;
        $numeroJornadaBase = $ultimoNumeroJornada + 1;
        
        for ($i = 1; $i <= $numJornadas; $i++) {
            $fechaInicio = $competicion->fecha_inicio ? 
                $competicion->fecha_inicio->addDays(($i - 1) * 7) : 
                now()->addDays(($i - 1) * 7);
            
            $fechaFin = $fechaInicio->copy()->addDays(6);
            
            $nombreJornada = $nombresJornadas[$i] ?? "Jornada {$i}";
            
            Jornada::create([
                'competicion_id' => $competicion->id,
                'numero' => $numeroJornadaBase + ($i - 1),
                'nombre' => $nombreJornada,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'estado' => 'pendiente',
            ]);
        }
    }

    /**
     * Generar jornadas para formato grupos
     */
    private function generarJornadasGrupos(Competicion $competicion, $equipos)
    {
        $numEquipos = $equipos->count();
        $numGrupos = $this->calcularNumeroGrupos($numEquipos);
        $equiposPorGrupo = ceil($numEquipos / $numGrupos);
        
        // Crear grupos y asignar equipos
        $grupos = $this->crearGrupos($competicion, $equipos, $numGrupos);
        
        // Obtener el siguiente número de jornada disponible
        $ultimoNumeroJornada = $competicion->jornadas()->max('numero') ?? 0;
        $numeroJornadaBase = $ultimoNumeroJornada + 1;
        
        // Generar jornadas para cada grupo
        foreach ($grupos as $grupo) {
            $equiposGrupo = $grupo['equipos'];
            $numJornadas = count($equiposGrupo) - 1;
            
            for ($i = 1; $i <= $numJornadas; $i++) {
                $fechaInicio = $competicion->fecha_inicio ? 
                    $competicion->fecha_inicio->addDays(($i - 1) * 7) : 
                    now()->addDays(($i - 1) * 7);
                
                $fechaFin = $fechaInicio->copy()->addDays(6);
                
                // Usar un número único para cada jornada
                $numeroJornada = $numeroJornadaBase + ($i - 1);
                
                $jornada = Jornada::create([
                    'competicion_id' => $competicion->id,
                    'numero' => $numeroJornada,
                    'nombre' => "Grupo {$grupo['nombre']} - Jornada {$i}",
                    'fecha_inicio' => $fechaInicio,
                    'fecha_fin' => $fechaFin,
                    'estado' => 'pendiente',
                ]);
                
                // No generar partidos automáticamente - el usuario los creará manualmente
            }
            
            // Actualizar el número base para el siguiente grupo
            $numeroJornadaBase += $numJornadas;
        }
    }

    /**
     * Generar jornadas para formato mixto (grupos + eliminación directa)
     */
    private function generarJornadasMixto(Competicion $competicion, $equipos)
    {
        // Primero generar jornadas de grupos
        $this->generarJornadasGrupos($competicion, $equipos);
        
        // Luego generar jornadas de eliminación directa para los clasificados
        $numEquipos = $equipos->count();
        $numGrupos = $this->calcularNumeroGrupos($numEquipos);
        $equiposClasificados = $numGrupos * 2; // 2 por grupo (puede ser configurable)
        
        $numJornadasEliminacion = ceil(log($equiposClasificados, 2));
        
        $nombresJornadas = [
            1 => 'Final',
            2 => 'Semifinales',
            3 => 'Cuartos de final',
            4 => 'Octavos de final',
            5 => 'Dieciseisavos de final',
        ];
        
        // Obtener el siguiente número de jornada disponible después de las jornadas de grupos
        $ultimoNumeroJornada = $competicion->jornadas()->max('numero') ?? 0;
        $numeroJornadaBase = $ultimoNumeroJornada + 1;
        
        for ($i = 1; $i <= $numJornadasEliminacion; $i++) {
            $fechaInicio = $competicion->fecha_inicio ? 
                $competicion->fecha_inicio->addDays(($i + 10) * 7) : // Después de las jornadas de grupos
                now()->addDays(($i + 10) * 7);
            
            $fechaFin = $fechaInicio->copy()->addDays(6);
            
            $nombreJornada = $nombresJornadas[$i] ?? "Eliminación {$i}";
            
            Jornada::create([
                'competicion_id' => $competicion->id,
                'numero' => $numeroJornadaBase + ($i - 1), // Números únicos secuenciales
                'nombre' => $nombreJornada,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'estado' => 'pendiente',
            ]);
        }
    }

    /**
     * Calcular número óptimo de grupos
     */
    private function calcularNumeroGrupos($numEquipos)
    {
        if ($numEquipos <= 4) return 1;
        if ($numEquipos <= 8) return 2;
        if ($numEquipos <= 12) return 3;
        if ($numEquipos <= 16) return 4;
        if ($numEquipos <= 20) return 4;
        if ($numEquipos <= 24) return 6;
        if ($numEquipos <= 32) return 8;
        
        return ceil($numEquipos / 4); // 4 equipos por grupo como máximo
    }

    /**
     * Crear grupos y asignar equipos
     */
    private function crearGrupos(Competicion $competicion, $equipos, $numGrupos)
    {
        $equiposArray = $equipos->shuffle()->toArray(); // Mezclar equipos
        $grupos = [];
        
        // Verificar si ya existen grupos para esta competición
        $gruposExistentes = $competicion->grupos()->get();
        
        if ($gruposExistentes->count() > 0) {
            // Usar grupos existentes
            foreach ($gruposExistentes as $grupoExistente) {
                $equiposGrupo = $grupoExistente->equipos->toArray();
                $grupos[] = [
                    'modelo' => $grupoExistente,
                    'nombre' => $grupoExistente->nombre,
                    'equipos' => $equiposGrupo
                ];
            }
        } else {
            // Crear nuevos grupos en la base de datos
            for ($i = 0; $i < $numGrupos; $i++) {
                $nombreGrupo = chr(65 + $i); // A, B, C, etc.
                
                // Verificar que no exista ya un grupo con ese nombre
                $grupoExistente = $competicion->grupos()->where('nombre', $nombreGrupo)->first();
                
                if (!$grupoExistente) {
                    $grupo = Grupo::create([
                        'competicion_id' => $competicion->id,
                        'nombre' => $nombreGrupo,
                        'descripcion' => "Grupo {$nombreGrupo} de la competición {$competicion->nombre}",
                        'orden' => $i + 1,
                        'activo' => true,
                    ]);
                } else {
                    $grupo = $grupoExistente;
                }
                
                $grupos[] = [
                    'modelo' => $grupo,
                    'nombre' => $grupo->nombre,
                    'equipos' => []
                ];
            }
        }
        
        // Solo distribuir equipos si no están ya asignados
        $equiposYaAsignados = collect();
        foreach ($grupos as $grupo) {
            $equiposYaAsignados = $equiposYaAsignados->merge($grupo['equipos']);
        }
        
        $equiposSinAsignar = collect($equiposArray)->whereNotIn('id', $equiposYaAsignados->pluck('id'));
        
        // Distribuir equipos sin asignar en grupos
        $equipoIndex = 0;
        foreach ($equiposSinAsignar as $equipo) {
            $grupoIndex = $equipoIndex % count($grupos);
            $grupos[$grupoIndex]['equipos'][] = $equipo;
            
            // Asignar equipo al grupo en la base de datos
            $grupos[$grupoIndex]['modelo']->equipos()->attach($equipo['id'], [
                'activo' => true,
                'fecha_inscripcion' => now(),
            ]);
            
            $equipoIndex++;
        }
        
        return $grupos;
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

    /**
     * Mostrar grupos de una competición
     */
    public function grupos(Competicion $competicion)
    {
        $competicion->load(['grupos.equipos']);
        return view('admin.competiciones.grupos', compact('competicion'));
    }

    /**
     * Crear grupo manualmente
     */
    public function crearGrupo(Request $request, Competicion $competicion)
    {
        $request->validate([
            'nombre' => 'required|string|max:10',
            'descripcion' => 'nullable|string',
        ]);

        // Verificar que el nombre del grupo no exista
        if ($competicion->grupos()->where('nombre', $request->nombre)->exists()) {
            return redirect()->back()->with('error', 'Ya existe un grupo con ese nombre.');
        }

        $grupo = Grupo::create([
            'competicion_id' => $competicion->id,
            'nombre' => strtoupper($request->nombre),
            'descripcion' => $request->descripcion,
            'orden' => $competicion->grupos()->count() + 1,
            'activo' => true,
        ]);

        return redirect()->back()->with('success', 'Grupo creado exitosamente.');
    }

    /**
     * Asignar equipo a grupo
     */
    public function asignarEquipoAGrupo(Request $request, Competicion $competicion, Grupo $grupo)
    {
        $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
        ]);

        // Verificar que el equipo esté inscrito en la competición
        if (!$competicion->equipos()->where('equipos.id', $request->equipo_id)->exists()) {
            return redirect()->back()->with('error', 'El equipo no está inscrito en esta competición.');
        }

        // Verificar que el equipo no esté ya en otro grupo
        if ($competicion->grupos()->whereHas('equipos', function($query) use ($request) {
            $query->where('equipos.id', $request->equipo_id);
        })->exists()) {
            return redirect()->back()->with('error', 'El equipo ya está asignado a otro grupo.');
        }

        $grupo->equipos()->attach($request->equipo_id, [
            'activo' => true,
            'fecha_inscripcion' => now(),
        ]);

        return redirect()->back()->with('success', 'Equipo asignado al grupo exitosamente.');
    }

    /**
     * Remover equipo de grupo
     */
    public function removerEquipoDeGrupo(Competicion $competicion, Grupo $grupo, Equipo $equipo)
    {
        if (!$grupo->equipos()->where('equipos.id', $equipo->id)->exists()) {
            return redirect()->back()->with('error', 'El equipo no está en este grupo.');
        }

        $grupo->equipos()->detach($equipo->id);

        return redirect()->back()->with('success', 'Equipo removido del grupo exitosamente.');
    }

    /**
     * Limpiar grupos y jornadas existentes
     */
    public function limpiarJornadas(Competicion $competicion)
    {
        DB::transaction(function () use ($competicion) {
            // Eliminar partidos
            $competicion->partidos()->delete();
            
            // Eliminar jornadas
            $competicion->jornadas()->delete();
            
            // Eliminar grupos
            $competicion->grupos()->delete();
            
            // Resetear flag de jornadas generadas
            $competicion->update(['jornadas_generadas' => false]);
        });

        return redirect()->back()->with('success', 'Jornadas y grupos eliminados exitosamente. Ahora puede generar nuevas jornadas.');
    }

    /**
     * Regenerar jornadas (limpiar y generar nuevas)
     */
    public function regenerarJornadas(Competicion $competicion)
    {
        if (!$competicion->puedeGenerarJornadas()) {
            return redirect()->back()->with('error', 'No se pueden generar jornadas. Verifique el número de equipos inscritos.');
        }

        DB::transaction(function () use ($competicion) {
            // Limpiar existente
            $competicion->partidos()->delete();
            $competicion->jornadas()->delete();
            $competicion->grupos()->delete();
            
            // Generar nuevas
            $equipos = $competicion->equiposActivos()->get();
            $numEquipos = $equipos->count();
            
            if ($competicion->formato === 'todos_contra_todos') {
                $this->generarJornadasTodosContraTodos($competicion, $equipos);
            } elseif ($competicion->formato === 'eliminacion_directa') {
                $this->generarJornadasEliminacionDirecta($competicion, $equipos);
            } elseif ($competicion->formato === 'grupos') {
                $this->generarJornadasGrupos($competicion, $equipos);
            } elseif ($competicion->formato === 'mixto') {
                $this->generarJornadasMixto($competicion, $equipos);
            }
            
            $competicion->update(['jornadas_generadas' => true]);
        });

        return redirect()->back()->with('success', 'Jornadas regeneradas exitosamente.');
    }

    /**
     * Mostrar gestión manual de jornadas
     */
    public function jornadasManual(Competicion $competicion)
    {
        $competicion->load(['jornadas.partidos.equipoLocal', 'jornadas.partidos.equipoVisitante', 'equipos']);
        return view('admin.competiciones.jornadas-manual', compact('competicion'));
    }

    /**
     * Crear jornada manualmente
     */
    public function crearJornadaManual(Request $request, Competicion $competicion)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        // Obtener el siguiente número de jornada disponible
        $ultimoNumeroJornada = $competicion->jornadas()->max('numero') ?? 0;
        $numeroJornada = $ultimoNumeroJornada + 1;

        $jornada = Jornada::create([
            'competicion_id' => $competicion->id,
            'numero' => $numeroJornada,
            'nombre' => $request->nombre,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'estado' => 'pendiente',
        ]);

        return redirect()->back()->with('success', 'Jornada creada exitosamente.');
    }

    /**
     * Crear partido manualmente
     */
    public function crearPartidoManual(Request $request, Competicion $competicion, Jornada $jornada)
    {
        $request->validate([
            'equipo_local_id' => 'required|exists:equipos,id',
            'equipo_visitante_id' => 'required|exists:equipos,id|different:equipo_local_id',
            'fecha_hora' => 'required|date|after:now',
            'ubicacion' => 'nullable|string|max:255',
        ]);

        // Verificar que ambos equipos estén inscritos en la competición
        $equiposInscritos = $competicion->equipos()->pluck('equipos.id');
        if (!$equiposInscritos->contains($request->equipo_local_id) || 
            !$equiposInscritos->contains($request->equipo_visitante_id)) {
            return redirect()->back()->with('error', 'Ambos equipos deben estar inscritos en la competición.');
        }

        // Verificar que no exista ya un partido entre estos equipos en esta jornada
        $partidoExistente = $jornada->partidos()
            ->where('competicion_id', $competicion->id)
            ->where(function($q) use ($request) {
                $q->where(function($query) use ($request) {
                    $query->where('equipo_local_id', $request->equipo_local_id)
                          ->where('equipo_visitante_id', $request->equipo_visitante_id);
                })
                ->orWhere(function($query) use ($request) {
                    $query->where('equipo_local_id', $request->equipo_visitante_id)
                          ->where('equipo_visitante_id', $request->equipo_local_id);
                });
            })
            ->exists();

        if ($partidoExistente) {
            return redirect()->back()->with('error', 'Ya existe un partido entre estos equipos en esta jornada.');
        }

        $partido = Partido::create([
            'competicion_id' => $competicion->id,
            'jornada_id' => $jornada->id,
            'equipo_local_id' => $request->equipo_local_id,
            'equipo_visitante_id' => $request->equipo_visitante_id,
            'fecha_hora' => $request->fecha_hora,
            'ubicacion' => $request->ubicacion,
            'estado' => 'pendiente',
        ]);

        return redirect()->back()->with('success', 'Partido creado exitosamente.');
    }

    /**
     * Eliminar jornada
     */
    public function eliminarJornada(Competicion $competicion, Jornada $jornada)
    {
        DB::transaction(function () use ($jornada) {
            // Eliminar partidos de la jornada
            $jornada->partidos()->delete();
            
            // Eliminar jornada
            $jornada->delete();
        });

        return redirect()->back()->with('success', 'Jornada eliminada exitosamente.');
    }

    /**
     * Eliminar partido
     */
    public function eliminarPartido(Competicion $competicion, Partido $partido)
    {
        $partido->delete();

        return redirect()->back()->with('success', 'Partido eliminado exitosamente.');
    }

    /**
     * Editar jornada
     */
    public function editarJornada(Request $request, Competicion $competicion, Jornada $jornada)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $jornada->update([
            'nombre' => $request->nombre,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
        ]);

        return redirect()->back()->with('success', 'Jornada actualizada exitosamente.');
    }

    /**
     * Editar partido
     */
    public function editarPartido(Request $request, Competicion $competicion, Partido $partido)
    {
        $request->validate([
            'equipo_local_id' => 'required|exists:equipos,id',
            'equipo_visitante_id' => 'required|exists:equipos,id|different:equipo_local_id',
            'fecha_hora' => 'required|date',
            'ubicacion' => 'nullable|string|max:255',
            'goles_local' => 'nullable|integer|min:0',
            'goles_visitante' => 'nullable|integer|min:0',
        ]);

        $partido->update([
            'equipo_local_id' => $request->equipo_local_id,
            'equipo_visitante_id' => $request->equipo_visitante_id,
            'fecha_hora' => $request->fecha_hora,
            'ubicacion' => $request->ubicacion,
            'goles_local' => $request->goles_local,
            'goles_visitante' => $request->goles_visitante,
            'estado' => ($request->goles_local !== null && $request->goles_visitante !== null) ? 'jugado' : 'pendiente',
        ]);

        return redirect()->back()->with('success', 'Partido actualizado exitosamente.');
    }
}