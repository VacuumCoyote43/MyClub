<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EquipoUsuarioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar usuarios del equipo
     */
    public function index(Equipo $equipo)
    {
        $this->authorize('view', $equipo);
        
        $usuarios = $equipo->usuariosCompartidos()->orderBy('pivot_role')->get();
        $propietario = $equipo->user;
        
        return view('equipos.usuarios.index', compact('equipo', 'usuarios', 'propietario'));
    }

    /**
     * Mostrar formulario para agregar usuario
     */
    public function create(Equipo $equipo)
    {
        $this->authorize('update', $equipo);
        
        return view('equipos.usuarios.create', compact('equipo'));
    }

    /**
     * Agregar usuario al equipo
     */
    public function store(Request $request, Equipo $equipo)
    {
        $this->authorize('update', $equipo);

        $request->validate([
            'email' => 'required|email|exists:users,email',
            'role' => 'required|in:entrenador,asistente,jugador,invitado',
            'can_edit' => 'boolean',
            'can_delete' => 'boolean',
            'can_add_players' => 'boolean',
            'can_add_lineups' => 'boolean',
            'can_add_matches' => 'boolean',
        ]);

        $usuario = User::where('email', $request->email)->first();
        
        if (!$usuario) {
            return back()->withErrors(['email' => 'Usuario no encontrado.'])->withInput();
        }

        // Verificar que el usuario no sea ya el propietario
        if ($usuario->id === $equipo->user_id) {
            return back()->withErrors(['email' => 'Este usuario ya es el propietario del equipo.'])->withInput();
        }

        // Verificar que el usuario no esté ya agregado
        if ($equipo->usuariosCompartidos()->where('user_id', $usuario->id)->exists()) {
            return back()->withErrors(['email' => 'Este usuario ya está agregado al equipo.'])->withInput();
        }

        // Agregar usuario al equipo
        $equipo->usuariosCompartidos()->attach($usuario->id, [
            'role' => $request->role,
            'can_edit' => $request->boolean('can_edit'),
            'can_delete' => $request->boolean('can_delete'),
            'can_add_players' => $request->boolean('can_add_players'),
            'can_add_lineups' => $request->boolean('can_add_lineups'),
            'can_add_matches' => $request->boolean('can_add_matches'),
            'joined_at' => now(),
        ]);

        return redirect()->route('equipos.usuarios.index', $equipo)->with('success', 'Usuario agregado al equipo exitosamente.');
    }

    /**
     * Mostrar formulario para editar permisos
     */
    public function edit(Equipo $equipo, User $usuario)
    {
        $this->authorize('update', $equipo);
        
        $usuarioEquipo = $equipo->usuariosCompartidos()->where('user_id', $usuario->id)->first();
        
        if (!$usuarioEquipo) {
            abort(404);
        }

        return view('equipos.usuarios.edit', compact('equipo', 'usuario', 'usuarioEquipo'));
    }

    /**
     * Actualizar permisos del usuario
     */
    public function update(Request $request, Equipo $equipo, User $usuario)
    {
        $this->authorize('update', $equipo);

        $request->validate([
            'role' => 'required|in:entrenador,asistente,jugador,invitado',
            'can_edit' => 'boolean',
            'can_delete' => 'boolean',
            'can_add_players' => 'boolean',
            'can_add_lineups' => 'boolean',
            'can_add_matches' => 'boolean',
        ]);

        $equipo->usuariosCompartidos()->updateExistingPivot($usuario->id, [
            'role' => $request->role,
            'can_edit' => $request->boolean('can_edit'),
            'can_delete' => $request->boolean('can_delete'),
            'can_add_players' => $request->boolean('can_add_players'),
            'can_add_lineups' => $request->boolean('can_add_lineups'),
            'can_add_matches' => $request->boolean('can_add_matches'),
        ]);

        return redirect()->route('equipos.usuarios.index', $equipo)->with('success', 'Permisos actualizados exitosamente.');
    }

    /**
     * Remover usuario del equipo
     */
    public function destroy(Equipo $equipo, User $usuario)
    {
        $this->authorize('update', $equipo);

        $equipo->usuariosCompartidos()->detach($usuario->id);

        return redirect()->route('equipos.usuarios.index', $equipo)->with('success', 'Usuario removido del equipo exitosamente.');
    }

    /**
     * Buscar usuarios por email
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 3) {
            return response()->json([]);
        }

        $usuarios = User::where('email', 'like', "%{$query}%")
                       ->where('is_active', true)
                       ->limit(10)
                       ->get(['id', 'name', 'email']);

        return response()->json($usuarios);
    }
}
