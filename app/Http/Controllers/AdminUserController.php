<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isAdmin()) {
                abort(403, 'No tienes permisos para acceder a esta sección.');
            }
            return $next($request);
        });
    }

    /**
     * Mostrar lista de usuarios
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filtros
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $users = $query->withCount(['equipos', 'equiposCompartidos'])
                      ->orderBy('created_at', 'desc')
                      ->paginate(15);

        // Estadísticas
        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'entrenadores' => User::where('role', 'entrenador')->count(),
            'jugadores' => User::where('role', 'jugador')->count(),
            'activos' => User::where('is_active', true)->count(),
            'inactivos' => User::where('is_active', false)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $equipos = Equipo::orderBy('nombre')->get();
        return view('admin.users.create', compact('equipos'));
    }

    /**
     * Crear nuevo usuario
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,entrenador,jugador',
            'is_active' => 'boolean',
            'equipos' => 'array',
            'equipos.*' => 'exists:equipos,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        // Asignar equipos si se proporcionaron
        if ($request->filled('equipos')) {
            $equiposData = [];
            foreach ($request->equipos as $equipoId) {
                $equiposData[$equipoId] = [
                    'role' => 'entrenador',
                    'can_edit' => true,
                    'can_add_players' => true,
                    'can_add_lineups' => true,
                    'can_add_matches' => true,
                    'joined_at' => now(),
                ];
            }
            $user->equiposCompartidos()->attach($equiposData);
        }

        return redirect()->route('admin.users.index')
                        ->with('success', 'Usuario creado exitosamente.');
    }

    /**
     * Mostrar detalles del usuario
     */
    public function show(User $user)
    {
        $user->load(['equipos', 'equiposCompartidos']);
        
        // Estadísticas del usuario
        $stats = [
            'equipos_propios' => $user->equipos->count(),
            'equipos_compartidos' => $user->equiposCompartidos->count(),
            'plantillas_totales' => $user->equipos->sum(function($equipo) {
                return $equipo->plantillas->count();
            }),
            'jugadores_totales' => $user->equipos->sum(function($equipo) {
                return $equipo->jugadores->count();
            }),
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(User $user)
    {
        $equipos = Equipo::orderBy('nombre')->get();
        $userEquipos = $user->equiposCompartidos->pluck('id')->toArray();
        
        return view('admin.users.edit', compact('user', 'equipos', 'userEquipos'));
    }

    /**
     * Actualizar usuario
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,entrenador,jugador',
            'is_active' => 'boolean',
            'equipos' => 'array',
            'equipos.*' => 'exists:equipos,id',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Actualizar equipos compartidos
        if ($request->has('equipos')) {
            $equiposData = [];
            foreach ($request->equipos as $equipoId) {
                $equiposData[$equipoId] = [
                    'role' => 'entrenador',
                    'can_edit' => true,
                    'can_add_players' => true,
                    'can_add_lineups' => true,
                    'can_add_matches' => true,
                    'joined_at' => now(),
                ];
            }
            $user->equiposCompartidos()->sync($equiposData);
        } else {
            $user->equiposCompartidos()->detach();
        }

        return redirect()->route('admin.users.show', $user)
                        ->with('success', 'Usuario actualizado exitosamente.');
    }

    /**
     * Eliminar usuario
     */
    public function destroy(User $user)
    {
        // No permitir eliminar el último admin
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['error' => 'No se puede eliminar el último administrador del sistema.']);
        }

        // No permitir eliminar usuarios que tienen equipos propios
        if ($user->equipos->count() > 0) {
            return back()->withErrors(['error' => 'No se puede eliminar un usuario que tiene equipos propios.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
                        ->with('success', 'Usuario eliminado exitosamente.');
    }

    /**
     * Toggle estado activo/inactivo
     */
    public function toggleStatus(User $user)
    {
        // No permitir desactivar el último admin
        if ($user->role === 'admin' && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            return back()->withErrors(['error' => 'No se puede desactivar el último administrador activo del sistema.']);
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activado' : 'desactivado';
        return back()->with('success', "Usuario {$status} exitosamente.");
    }

    /**
     * API para búsqueda de usuarios
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        $users = User::where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->limit(10)
                    ->get(['id', 'name', 'email', 'role']);

        return response()->json($users);
    }

    /**
     * Estadísticas de usuarios
     */
    public function stats()
    {
        $stats = [
            'total_users' => User::count(),
            'users_by_role' => User::selectRaw('role, count(*) as count')
                                  ->groupBy('role')
                                  ->pluck('count', 'role'),
            'users_by_status' => User::selectRaw('is_active, count(*) as count')
                                   ->groupBy('is_active')
                                   ->pluck('count', 'is_active'),
            'recent_users' => User::where('created_at', '>=', now()->subDays(30))->count(),
            'users_with_teams' => User::whereHas('equipos')->count(),
            'users_with_shared_teams' => User::whereHas('equiposCompartidos')->count(),
        ];

        return response()->json($stats);
    }
}