<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\Jornada;
use App\Models\Partido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JornadaController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Competicion $competicion)
    {
        $jornadas = $competicion->jornadas()->with('partidos')->get();
        
        return view('admin.jornadas.index', compact('competicion', 'jornadas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Competicion $competicion)
    {
        return view('admin.jornadas.create', compact('competicion'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Competicion $competicion)
    {
        $request->validate([
            'numero' => 'required|integer|min:1',
            'nombre' => 'nullable|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'descripcion' => 'nullable|string',
        ]);

        // Verificar que el número de jornada no exista
        if ($competicion->jornadas()->where('numero', $request->numero)->exists()) {
            return redirect()->back()->with('error', 'Ya existe una jornada con ese número.');
        }

        $data = $request->all();
        $data['competicion_id'] = $competicion->id;
        $data['estado'] = 'pendiente';

        $jornada = Jornada::create($data);

        return redirect()->route('admin.jornadas.show', [$competicion, $jornada])
            ->with('success', 'Jornada creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Competicion $competicion, Jornada $jornada)
    {
        $jornada->load(['partidos.equipoLocal', 'partidos.equipoVisitante']);
        $estadisticas = $jornada->estadisticas();
        
        return view('admin.jornadas.show', compact('competicion', 'jornada', 'estadisticas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Competicion $competicion, Jornada $jornada)
    {
        return view('admin.jornadas.edit', compact('competicion', 'jornada'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Competicion $competicion, Jornada $jornada)
    {
        $request->validate([
            'numero' => 'required|integer|min:1',
            'nombre' => 'nullable|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:pendiente,en_curso,finalizada',
        ]);

        // Verificar que el número de jornada no exista en otra jornada
        if ($competicion->jornadas()->where('numero', $request->numero)->where('id', '!=', $jornada->id)->exists()) {
            return redirect()->back()->with('error', 'Ya existe una jornada con ese número.');
        }

        $jornada->update($request->all());

        return redirect()->route('admin.jornadas.show', [$competicion, $jornada])
            ->with('success', 'Jornada actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Competicion $competicion, Jornada $jornada)
    {
        DB::transaction(function () use ($jornada) {
            // Eliminar partidos de la jornada
            $jornada->partidos()->delete();
            
            // Eliminar jornada
            $jornada->delete();
        });

        return redirect()->route('admin.jornadas.index', $competicion)
            ->with('success', 'Jornada eliminada exitosamente.');
    }

    /**
     * Mostrar formulario para crear partido
     */
    public function crearPartido(Competicion $competicion, Jornada $jornada)
    {
        $equipos = $competicion->equiposActivos()->get();
        
        return view('admin.jornadas.crear-partido', compact('competicion', 'jornada', 'equipos'));
    }

    /**
     * Almacenar nuevo partido
     */
    public function storePartido(Request $request, Competicion $competicion, Jornada $jornada)
    {
        $request->validate([
            'equipo_local_id' => 'required|exists:equipos,id',
            'equipo_visitante_id' => 'required|exists:equipos,id|different:equipo_local_id',
            'nombre' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha_hora' => 'required|date|after:now',
            'ubicacion' => 'nullable|string|max:255',
        ]);

        // Verificar que ambos equipos estén inscritos en la competición
        $equiposInscritos = $competicion->equipos()->pluck('equipos.id')->toArray();
        
        if (!in_array($request->equipo_local_id, $equiposInscritos) || 
            !in_array($request->equipo_visitante_id, $equiposInscritos)) {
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

        $data = $request->all();
        $data['competicion_id'] = $competicion->id;
        $data['jornada_id'] = $jornada->id;
        $data['estado'] = 'pendiente';

        Partido::create($data);

        return redirect()->route('admin.jornadas.show', [$competicion, $jornada])
            ->with('success', 'Partido creado exitosamente.');
    }

    /**
     * Marcar jornada como en curso
     */
    public function marcarEnCurso(Competicion $competicion, Jornada $jornada)
    {
        if ($jornada->marcarEnCurso()) {
            return redirect()->back()->with('success', 'Jornada marcada como en curso.');
        }
        
        return redirect()->back()->with('error', 'No se puede marcar la jornada como en curso.');
    }

    /**
     * Marcar jornada como finalizada
     */
    public function marcarFinalizada(Competicion $competicion, Jornada $jornada)
    {
        if ($jornada->marcarFinalizada()) {
            return redirect()->back()->with('success', 'Jornada marcada como finalizada.');
        }
        
        return redirect()->back()->with('error', 'No se puede marcar la jornada como finalizada. Verifique que todos los partidos estén jugados.');
    }

    /**
     * Duplicar jornada
     */
    public function duplicar(Competicion $competicion, Jornada $jornada)
    {
        $nuevaJornada = $jornada->replicate();
        $nuevaJornada->numero = $competicion->jornadas()->max('numero') + 1;
        $nuevaJornada->nombre = $jornada->nombre ? $jornada->nombre . ' (Copia)' : "Jornada {$nuevaJornada->numero}";
        $nuevaJornada->estado = 'pendiente';
        $nuevaJornada->fecha_inicio = $jornada->fecha_inicio->addWeek();
        $nuevaJornada->fecha_fin = $jornada->fecha_fin->addWeek();
        $nuevaJornada->save();

        // Duplicar partidos
        foreach ($jornada->partidos as $partido) {
            $nuevoPartido = $partido->replicate();
            $nuevoPartido->jornada_id = $nuevaJornada->id;
            $nuevoPartido->fecha_hora = $partido->fecha_hora->addWeek();
            $nuevoPartido->estado = 'pendiente';
            $nuevoPartido->goles_local = null;
            $nuevoPartido->goles_visitante = null;
            $nuevoPartido->observaciones = null;
            $nuevoPartido->save();
        }

        return redirect()->route('admin.jornadas.show', [$competicion, $nuevaJornada])
            ->with('success', 'Jornada duplicada exitosamente.');
    }

    /**
     * Reordenar jornadas
     */
    public function reordenar(Request $request, Competicion $competicion)
    {
        $request->validate([
            'jornadas' => 'required|array',
            'jornadas.*' => 'integer|exists:jornadas,id',
        ]);

        DB::transaction(function () use ($request, $competicion) {
            foreach ($request->jornadas as $index => $jornadaId) {
                $competicion->jornadas()->where('id', $jornadaId)->update(['numero' => $index + 1]);
            }
        });

        return redirect()->back()->with('success', 'Jornadas reordenadas exitosamente.');
    }
}