<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Services\CloudinaryService;

class EquipoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipos = Auth::user()->getAllEquipos();
        return view('equipos.index', compact('equipos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('equipos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'escudo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'colores_principales' => 'nullable|string|max:255',
            'colores_secundarios' => 'nullable|string|max:255',
            'fecha_fundacion' => 'nullable|date',
            'ciudad' => 'nullable|string|max:255',
            'estadio' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        // Manejar subida de escudo
        if ($request->hasFile('escudo')) {
            $escudo = $request->file('escudo');
            $cloudinaryService = app(CloudinaryService::class);
            
            // Intentar subir a Cloudinary primero
            $cloudinaryResult = $cloudinaryService->uploadEscudo($escudo, $data['nombre']);
            
            if ($cloudinaryResult['success']) {
                $data['escudo_cloudinary'] = $cloudinaryResult['public_id'];
            } else {
                // Fallback al sistema local si Cloudinary falla
                $nombreArchivo = time() . '_' . $escudo->getClientOriginalName();
                $rutaEscudo = $escudo->storeAs('escudos', $nombreArchivo, 'public');
                $data['escudo'] = $rutaEscudo;
            }
        }

        Equipo::create($data);

        return redirect()->route('equipos.index')->with('success', 'Equipo creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipo $equipo)
    {
        $this->authorize('view', $equipo);
        
        $equipo->load(['jugadores', 'plantillas']);
        return view('equipos.show', compact('equipo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipo $equipo)
    {
        $this->authorize('update', $equipo);
        return view('equipos.edit', compact('equipo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipo $equipo)
    {
        $this->authorize('update', $equipo);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'escudo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'colores_principales' => 'nullable|string|max:255',
            'colores_secundarios' => 'nullable|string|max:255',
            'fecha_fundacion' => 'nullable|date',
            'ciudad' => 'nullable|string|max:255',
            'estadio' => 'nullable|string|max:255',
        ]);

        $data = $request->all();

        // Manejar subida de escudo
        if ($request->hasFile('escudo')) {
            $cloudinaryService = app(CloudinaryService::class);
            
            // Eliminar escudo anterior si existe
            if ($equipo->escudo_cloudinary) {
                $cloudinaryService->deleteImage($equipo->escudo_cloudinary);
            } elseif ($equipo->escudo) {
                Storage::disk('public')->delete($equipo->escudo);
            }
            
            $escudo = $request->file('escudo');
            
            // Intentar subir a Cloudinary primero
            $cloudinaryResult = $cloudinaryService->uploadEscudo($escudo, $data['nombre']);
            
            if ($cloudinaryResult['success']) {
                $data['escudo_cloudinary'] = $cloudinaryResult['public_id'];
                $data['escudo'] = null; // Limpiar el campo local
            } else {
                // Fallback al sistema local si Cloudinary falla
                $nombreArchivo = time() . '_' . $escudo->getClientOriginalName();
                $rutaEscudo = $escudo->storeAs('escudos', $nombreArchivo, 'public');
                $data['escudo'] = $rutaEscudo;
                $data['escudo_cloudinary'] = null; // Limpiar el campo Cloudinary
            }
        }

        $equipo->update($data);

        return redirect()->route('equipos.show', $equipo)->with('success', 'Equipo actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipo $equipo)
    {
        $this->authorize('delete', $equipo);

        // Eliminar escudo si existe
        if ($equipo->escudo) {
            Storage::disk('public')->delete($equipo->escudo);
        }

        $equipo->delete();

        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado exitosamente.');
    }
}
