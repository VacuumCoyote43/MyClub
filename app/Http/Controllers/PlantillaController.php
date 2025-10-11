<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Plantilla;
use App\Traits\RegistraHistorialPlantilla;
use Illuminate\Http\Request;

class PlantillaController extends Controller
{
    use RegistraHistorialPlantilla;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Equipo $equipo)
    {
        $this->authorize('view', $equipo);
        
        $plantillas = $equipo->plantillas()->orderBy('activa', 'desc')->orderBy('created_at', 'desc')->get();
        return view('plantillas.index', compact('equipo', 'plantillas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Equipo $equipo)
    {
        $this->authorize('update', $equipo);
        
        $jugadores = $equipo->jugadoresActivos()->orderBy('posicion')->orderBy('numero_camiseta')->get();
        $suggestedName = $this->generatePlantillaName($equipo);
        
        return view('plantillas.create', compact('equipo', 'jugadores', 'suggestedName'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Equipo $equipo)
    {
        $this->authorize('update', $equipo);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'formato' => 'required|in:11,7,8',
            'alineacion' => 'required|array',
            'suplentes' => 'nullable|array',
            'fecha_partido' => 'nullable|date',
            'rival' => 'nullable|string|max:255',
            'competencia' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $data['equipo_id'] = $equipo->id;

        // Validar que los jugadores pertenezcan al equipo
        $jugadorIds = collect($request->alineacion)->pluck('jugador_id')->filter();
        $jugadoresValidos = $equipo->jugadoresActivos()->whereIn('id', $jugadorIds)->pluck('id');
        
        if ($jugadorIds->diff($jugadoresValidos)->isNotEmpty()) {
            return back()->withErrors(['alineacion' => 'Algunos jugadores no pertenecen al equipo o no están activos.'])->withInput();
        }

        // Validar número de jugadores según formato
        $numJugadores = count($request->alineacion);
        $formato = $request->formato;
        
        // Validar que haya al menos un jugador por posición básica
        $posiciones = $this->getPosicionesFormacion($formato);
        $totalPosiciones = array_sum(array_map('count', $posiciones));
        
        if ($numJugadores != $totalPosiciones) {
            return back()->withErrors(['alineacion' => "Debes seleccionar exactamente {$totalPosiciones} jugadores para esta formación."])->withInput();
        }

        $plantilla = Plantilla::create($data);
        
        // Registrar en historial
        $this->registrarCreacion($plantilla);

        return redirect()->route('equipos.plantillas.index', $equipo)->with('success', 'Plantilla creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipo $equipo, Plantilla $plantilla)
    {
        $this->authorize('view', $equipo);
        
        if ($plantilla->equipo_id !== $equipo->id) {
            abort(404);
        }

        $jugadoresAlineacion = $plantilla->getJugadoresAlineacion();
        $jugadoresSuplentes = $plantilla->getJugadoresSuplentes();

        return view('plantillas.show', compact('equipo', 'plantilla', 'jugadoresAlineacion', 'jugadoresSuplentes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipo $equipo, Plantilla $plantilla)
    {
        $this->authorize('update', $equipo);
        
        if ($plantilla->equipo_id !== $equipo->id) {
            abort(404);
        }

        $jugadores = $equipo->jugadoresActivos()->orderBy('posicion')->orderBy('numero_camiseta')->get();
        return view('plantillas.edit', compact('equipo', 'plantilla', 'jugadores'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipo $equipo, Plantilla $plantilla)
    {
        $this->authorize('update', $equipo);
        
        // dd($request->all());
        if ($plantilla->equipo_id !== $equipo->id) {
            abort(404);
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'formato' => 'required|in:11,7,8',
            'alineacion' => 'required|array',
            'suplentes' => 'nullable|array',
            'fecha_partido' => 'nullable|date',
            'rival' => 'nullable|string|max:255',
            'competencia' => 'nullable|string|max:255',
        ]);

        // Validar que los jugadores pertenezcan al equipo
        $jugadorIds = collect($request->alineacion)->pluck('jugador_id')->filter();
        $jugadoresValidos = $equipo->jugadoresActivos()->whereIn('id', $jugadorIds)->pluck('id');
        
        if ($jugadorIds->diff($jugadoresValidos)->isNotEmpty()) {
            return back()->withErrors(['alineacion' => 'Algunos jugadores no pertenecen al equipo o no están activos.'])->withInput();
        }

        // Validar número de jugadores según formato
        $numJugadores = count($request->alineacion);
        $formato = $request->formato;
        
        // Validar que haya al menos un jugador por posición básica
        $posiciones = $this->getPosicionesFormacion($formato);
        $totalPosiciones = array_sum(array_map('count', $posiciones));
        
        if ($numJugadores != $totalPosiciones) {
            return back()->withErrors(['alineacion' => "Debes seleccionar exactamente {$totalPosiciones} jugadores para esta formación."])->withInput();
        }

        // Guardar datos anteriores para el historial
        $datosAnteriores = [
            'nombre' => $plantilla->nombre,
            'formato' => $plantilla->formato,
            'alineacion' => $plantilla->alineacion,
            'suplentes' => $plantilla->suplentes,
            'fecha_partido' => $plantilla->fecha_partido,
            'rival' => $plantilla->rival,
            'competencia' => $plantilla->competencia,
        ];

        $plantilla->update($request->all());
        
        // Registrar en historial
        $this->registrarEdicion($plantilla, $datosAnteriores);

        return redirect()->route('equipos.plantillas.show', [$equipo, $plantilla])->with('success', 'Plantilla actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipo $equipo, Plantilla $plantilla)
    {
        $this->authorize('update', $equipo);
        
        if ($plantilla->equipo_id !== $equipo->id) {
            abort(404);
        }

        // Registrar en historial antes de eliminar
        $this->registrarEliminacion($plantilla);
        
        $plantilla->delete();

        return redirect()->route('equipos.plantillas.index', $equipo)->with('success', 'Plantilla eliminada exitosamente.');
    }

    /**
     * Activate plantilla
     */
    public function activate(Equipo $equipo, Plantilla $plantilla)
    {
        $this->authorize('update', $equipo);
        
        if ($plantilla->equipo_id !== $equipo->id) {
            abort(404);
        }

        $plantilla->activar();
        
        // Registrar en historial
        $this->registrarActivacion($plantilla);

        return redirect()->back()->with('success', 'Plantilla activada exitosamente.');
    }

    /**
     * Get formation positions for a given format
     */
    public function getFormationPositions(Request $request)
    {
        $formato = $request->formato;
        $defensas = $request->defensas ?? null;
        $mediocampistas = $request->mediocampistas ?? null;
        $delanteros = $request->delanteros ?? null;
        
        $posiciones = $this->getPosicionesFormacion($formato, $defensas, $mediocampistas, $delanteros);
        
        return response()->json($posiciones);
    }

    /**
     * Generate plantilla name via AJAX
     */
    public function generateName(Equipo $equipo)
    {
        $this->authorize('update', $equipo);
        
        $name = $this->generatePlantillaName($equipo);
        
        return response()->json(['name' => $name]);
    }

    /**
     * Get formation positions based on format and custom counts
     */
    private function getPosicionesFormacion($formato, $defensas = null, $mediocampistas = null, $delanteros = null)
    {
        // Valores por defecto según formato
        $defaultCounts = [
            '11' => ['defensas' => 4, 'mediocampistas' => 3, 'delanteros' => 3],
            '7' => ['defensas' => 2, 'mediocampistas' => 2, 'delanteros' => 2],
            '8' => ['defensas' => 3, 'mediocampistas' => 2, 'delanteros' => 2]
        ];

        $counts = $defaultCounts[$formato] ?? ['defensas' => 0, 'mediocampistas' => 0, 'delanteros' => 0];
        
        // Usar valores personalizados si se proporcionan
        if ($defensas !== null) $counts['defensas'] = (int)$defensas;
        if ($mediocampistas !== null) $counts['mediocampistas'] = (int)$mediocampistas;
        if ($delanteros !== null) $counts['delanteros'] = (int)$delanteros;

        $posiciones = [
            'Portero' => ['POR']
        ];

        // Generar posiciones dinámicamente
        for ($i = 1; $i <= $counts['defensas']; $i++) {
            $posiciones['Defensa'][] = "DEF{$i}";
        }

        for ($i = 1; $i <= $counts['mediocampistas']; $i++) {
            $posiciones['Mediocampista'][] = "MED{$i}";
        }

        for ($i = 1; $i <= $counts['delanteros']; $i++) {
            $posiciones['Delantero'][] = "DEL{$i}";
        }

        return $posiciones;
    }

    /**
     * Generate automatic plantilla name
     */
    private function generatePlantillaName(Equipo $equipo)
    {
        $currentYear = date('y'); // Año corto (ej: 24)
        $currentMonth = date('m'); // Mes con ceros (ej: 01, 12)
        
        // Buscar el último numerador para este equipo en el mes actual
        $lastPlantilla = $equipo->plantillas()
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', date('m'))
            ->orderBy('created_at', 'desc')
            ->first();
        
        // Si no hay plantillas este mes, empezar en 0001
        $nextNumber = 1;
        if ($lastPlantilla) {
            // Extraer el número del nombre de la última plantilla
            $pattern = '/P' . $currentYear . $currentMonth . '(\d{4})/';
            if (preg_match($pattern, $lastPlantilla->nombre, $matches)) {
                $nextNumber = (int)$matches[1] + 1;
            }
        }
        
        // Formatear el número con 4 dígitos
        $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        
        return "P{$currentYear}{$currentMonth}{$formattedNumber}";
    }
}
