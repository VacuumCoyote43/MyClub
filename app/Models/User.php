<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Relación con los equipos del usuario (como propietario)
     */
    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class);
    }

    /**
     * Relación muchos a muchos con equipos
     */
    public function equiposCompartidos()
    {
        return $this->belongsToMany(Equipo::class, 'equipo_usuario')
                    ->using(EquipoUsuario::class)
                    ->withPivot(['role', 'can_edit', 'can_delete', 'can_add_players', 'can_add_lineups', 'can_add_matches', 'joined_at'])
                    ->withTimestamps();
    }

    /**
     * Verificar si el usuario es admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Verificar si el usuario es entrenador
     */
    public function isEntrenador(): bool
    {
        return $this->role === 'entrenador';
    }

    /**
     * Verificar si el usuario es jugador
     */
    public function isJugador(): bool
    {
        return $this->role === 'jugador';
    }

    /**
     * Verificar si el usuario está activo
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Verificar si el usuario puede editar un equipo
     */
    public function canEditEquipo(Equipo $equipo): bool
    {
        // Si es el propietario del equipo
        if ($this->id === $equipo->user_id) {
            return true;
        }

        // Si es admin
        if ($this->isAdmin()) {
            return true;
        }

        // Verificar permisos en la tabla pivot
        $equipoUsuario = $this->equiposCompartidos()->where('equipo_id', $equipo->id)->first();
        return $equipoUsuario && $equipoUsuario->pivot->can_edit;
    }

    /**
     * Verificar si el usuario puede eliminar un equipo
     */
    public function canDeleteEquipo(Equipo $equipo): bool
    {
        // Solo el propietario o admin puede eliminar
        return $this->id === $equipo->user_id || $this->isAdmin();
    }

    /**
     * Verificar si el usuario puede agregar jugadores
     */
    public function canAddPlayers(Equipo $equipo): bool
    {
        if ($this->canEditEquipo($equipo)) {
            return true;
        }

        $equipoUsuario = $this->equiposCompartidos()->where('equipo_id', $equipo->id)->first();
        return $equipoUsuario && $equipoUsuario->pivot->can_add_players;
    }

    /**
     * Verificar si el usuario puede agregar plantillas
     */
    public function canAddLineups(Equipo $equipo): bool
    {
        if ($this->canEditEquipo($equipo)) {
            return true;
        }

        $equipoUsuario = $this->equiposCompartidos()->where('equipo_id', $equipo->id)->first();
        return $equipoUsuario && $equipoUsuario->pivot->can_add_lineups;
    }

    /**
     * Verificar si el usuario puede agregar partidos
     */
    public function canAddMatches(Equipo $equipo): bool
    {
        if ($this->canEditEquipo($equipo)) {
            return true;
        }

        $equipoUsuario = $this->equiposCompartidos()->where('equipo_id', $equipo->id)->first();
        return $equipoUsuario && $equipoUsuario->pivot->can_add_matches;
    }

    /**
     * Obtener todos los equipos a los que tiene acceso
     */
    public function getAllEquipos()
    {
        $equiposPropios = $this->equipos;
        $equiposCompartidos = $this->equiposCompartidos;
        
        return $equiposPropios->merge($equiposCompartidos)->unique('id');
    }
}
