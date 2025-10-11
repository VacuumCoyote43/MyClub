<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Jugador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Services\CloudinaryService;

class JugadorController extends Controller
{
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
        
        $jugadores = $equipo->jugadores()->orderBy('posicion')->orderBy('numero_camiseta')->get();
        return view('jugadores.index', compact('equipo', 'jugadores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Equipo $equipo)
    {
        $this->authorize('update', $equipo);
        return view('jugadores.create', compact('equipo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Equipo $equipo)
    {
        $this->authorize('update', $equipo);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'posicion' => 'required|string|in:Portero,Defensa,Mediocampista,Delantero',
            'numero_camiseta' => 'nullable|integer|min:1|max:99|unique:jugadors,numero_camiseta,NULL,id,equipo_id,' . $equipo->id,
            'fecha_nacimiento' => 'nullable|date|before:today',
            'nacionalidad' => 'nullable|string|max:255',
            'altura' => 'nullable|numeric|min:1.20|max:2.50',
            'peso' => 'nullable|numeric|min:30|max:200',
            'pie_dominante' => 'nullable|string|in:Izquierdo,Derecho,Ambidiestro',
            'biografia' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['equipo_id'] = $equipo->id;

        // Manejar subida de foto
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $cloudinaryService = app(CloudinaryService::class);
            
            // Intentar subir a Cloudinary primero
            $jugadorNombre = $data['nombre'] . ' ' . $data['apellido'];
            $cloudinaryResult = $cloudinaryService->uploadJugador($foto, $jugadorNombre);
            
            if ($cloudinaryResult['success']) {
                $data['foto_cloudinary'] = $cloudinaryResult['public_id'];
            } else {
                // Fallback al sistema local si Cloudinary falla
                $nombreArchivo = time() . '_' . $foto->getClientOriginalName();
                $rutaFoto = $foto->storeAs('jugadores', $nombreArchivo, 'public');
                $data['foto'] = $rutaFoto;
            }
        }

        Jugador::create($data);

        return redirect()->route('equipos.jugadores.index', $equipo)->with('success', 'Jugador creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipo $equipo, Jugador $jugador)
    {
        $this->authorize('view', $equipo);
        
        if ($jugador->equipo_id !== $equipo->id) {
            abort(404);
        }

        return view('jugadores.show', compact('equipo', 'jugador'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipo $equipo, Jugador $jugador)
    {
        $this->authorize('update', $equipo);
        
        if ($jugador->equipo_id !== $equipo->id) {
            abort(404);
        }

        return view('jugadores.edit', compact('equipo', 'jugador'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipo $equipo, Jugador $jugador)
    {
        $this->authorize('update', $equipo);
        
        if ($jugador->equipo_id !== $equipo->id) {
            abort(404);
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'posicion' => 'required|string|in:Portero,Defensa,Mediocampista,Delantero',
            'numero_camiseta' => 'nullable|integer|min:1|max:99|unique:jugadors,numero_camiseta,' . $jugador->id . ',id,equipo_id,' . $equipo->id,
            'fecha_nacimiento' => 'nullable|date|before:today',
            'nacionalidad' => 'nullable|string|max:255',
            'altura' => 'nullable|numeric|min:1.20|max:2.50',
            'peso' => 'nullable|numeric|min:30|max:200',
            'pie_dominante' => 'nullable|string|in:Izquierdo,Derecho,Ambidiestro',
            'biografia' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Manejar subida de foto
        if ($request->hasFile('foto')) {
            $cloudinaryService = app(CloudinaryService::class);
            
            // Eliminar foto anterior si existe
            if ($jugador->foto_cloudinary) {
                $cloudinaryService->deleteImage($jugador->foto_cloudinary);
            } elseif ($jugador->foto) {
                Storage::disk('public')->delete($jugador->foto);
            }
            
            $foto = $request->file('foto');
            $jugadorNombre = $data['nombre'] . ' ' . $data['apellido'];
            
            // Intentar subir a Cloudinary primero
            $cloudinaryResult = $cloudinaryService->uploadJugador($foto, $jugadorNombre);
            
            if ($cloudinaryResult['success']) {
                $data['foto_cloudinary'] = $cloudinaryResult['public_id'];
                $data['foto'] = null; // Limpiar el campo local
            } else {
                // Fallback al sistema local si Cloudinary falla
                $nombreArchivo = time() . '_' . $foto->getClientOriginalName();
                $rutaFoto = $foto->storeAs('jugadores', $nombreArchivo, 'public');
                $data['foto'] = $rutaFoto;
                $data['foto_cloudinary'] = null; // Limpiar el campo Cloudinary
            }
        }

        $jugador->update($data);

        return redirect()->route('equipos.jugadores.show', [$equipo, $jugador])->with('success', 'Jugador actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipo $equipo, Jugador $jugador)
    {
        $this->authorize('update', $equipo);
        
        if ($jugador->equipo_id !== $equipo->id) {
            abort(404);
        }

        // Eliminar foto si existe
        if ($jugador->foto) {
            Storage::disk('public')->delete($jugador->foto);
        }

        $jugador->delete();

        return redirect()->route('equipos.jugadores.index', $equipo)->with('success', 'Jugador eliminado exitosamente.');
    }

    /**
     * Toggle active status
     */
    public function toggleStatus(Equipo $equipo, Jugador $jugador)
    {
        $this->authorize('update', $equipo);
        
        if ($jugador->equipo_id !== $equipo->id) {
            abort(404);
        }

        $jugador->update(['activo' => !$jugador->activo]);

        $status = $jugador->activo ? 'activado' : 'desactivado';
        return redirect()->back()->with('success', "Jugador {$status} exitosamente.");
    }
}
