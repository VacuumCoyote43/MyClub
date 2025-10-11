<?php

namespace App\Policies;

use App\Models\Equipo;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EquipoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Equipo $equipo): bool
    {
        // El propietario puede ver
        if ($user->id === $equipo->user_id) {
            return true;
        }
        
        // Los usuarios compartidos también pueden ver
        $usuarioCompartido = $equipo->usuariosCompartidos()->where('user_id', $user->id)->exists();
        if ($usuarioCompartido) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Equipo $equipo): bool
    {
        // El propietario puede actualizar
        if ($user->id === $equipo->user_id) {
            return true;
        }
        
        // Los usuarios compartidos con permisos de edición también pueden actualizar
        $usuarioCompartido = $equipo->usuariosCompartidos()->where('user_id', $user->id)->first();
        if ($usuarioCompartido && $usuarioCompartido->pivot->can_edit) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Equipo $equipo): bool
    {
        return $user->id === $equipo->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Equipo $equipo): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Equipo $equipo): bool
    {
        return false;
    }
}
