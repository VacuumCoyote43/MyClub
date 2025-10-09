<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\Plantilla;
use App\Models\PlantillaTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PlantillaImportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar plantillas disponibles para importar
     */
    public function index(Equipo $equipo)
    {
        $this->authorize('view', $equipo);
        
        $templates = PlantillaTemplate::activas()
            ->orderBy('categoria')
            ->orderBy('formato')
            ->orderBy('nombre')
            ->get()
            ->groupBy(['categoria', 'formato']);

        return view('plantillas.import.index', compact('equipo', 'templates'));
    }

    /**
     * Mostrar detalles de una plantilla template
     */
    public function show(Equipo $equipo, PlantillaTemplate $template)
    {
        $this->authorize('view', $equipo);
        
        return view('plantillas.import.show', compact('equipo', 'template'));
    }

    /**
     * Importar plantilla y crear jugadores
     */
    public function import(Request $request, Equipo $equipo, PlantillaTemplate $template)
    {
        $this->authorize('update', $equipo);
        
        $request->validate([
            'nombre_plantilla' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:500',
            'fecha_partido' => 'nullable|date',
            'rival' => 'nullable|string|max:255',
            'competencia' => 'nullable|string|max:255',
            'crear_jugadores' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            // Crear la plantilla
            $plantilla = Plantilla::create([
                'equipo_id' => $equipo->id,
                'nombre' => $request->nombre_plantilla,
                'descripcion' => $request->descripcion,
                'formato' => $template->formato,
                'alineacion' => $template->alineacion ?? [],
                'suplentes' => [],
                'fecha_partido' => $request->fecha_partido,
                'rival' => $request->rival,
                'competencia' => $request->competencia,
                'activa' => false
            ]);

            $jugadoresCreados = 0;

            // Crear jugadores si se solicita
            if ($request->crear_jugadores) {
                foreach ($template->jugadores as $jugadorData) {
                    // Verificar si ya existe un jugador con este número
                    $numeroExistente = Jugador::where('equipo_id', $equipo->id)
                        ->where('numero_camiseta', $jugadorData['numero_camiseta'])
                        ->exists();

                    if (!$numeroExistente) {
                        Jugador::create([
                            'equipo_id' => $equipo->id,
                            'nombre' => $jugadorData['nombre'],
                            'apellido' => $jugadorData['apellido'],
                            'posicion' => $jugadorData['posicion'],
                            'numero_camiseta' => $jugadorData['numero_camiseta'],
                            'fecha_nacimiento' => $jugadorData['fecha_nacimiento'] ?? null,
                            'nacionalidad' => $jugadorData['nacionalidad'] ?? null,
                            'altura' => $jugadorData['altura'] ?? null,
                            'peso' => $jugadorData['peso'] ?? null,
                            'pie_dominante' => $jugadorData['pie_dominante'] ?? null,
                            'biografia' => $jugadorData['biografia'] ?? null,
                            'activo' => true
                        ]);
                        $jugadoresCreados++;
                    }
                }
            }

            DB::commit();

            $message = "Plantilla '{$plantilla->nombre}' creada exitosamente.";
            if ($jugadoresCreados > 0) {
                $message .= " Se crearon {$jugadoresCreados} jugadores.";
            }

            return redirect()
                ->route('equipos.plantillas.show', [$equipo, $plantilla])
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with('error', 'Error al importar la plantilla: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Obtener plantillas por formato (AJAX)
     */
    public function getByFormat(Request $request, Equipo $equipo)
    {
        $this->authorize('view', $equipo);
        
        $formato = $request->get('formato');
        $categoria = $request->get('categoria');

        $query = PlantillaTemplate::activas();

        if ($formato) {
            $query->porFormato($formato);
        }

        if ($categoria) {
            $query->porCategoria($categoria);
        }

        $templates = $query->orderBy('nombre')->get();

        return response()->json($templates);
    }
}
