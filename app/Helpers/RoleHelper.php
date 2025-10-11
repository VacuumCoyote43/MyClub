<?php

namespace App\Helpers;

class RoleHelper
{
    /**
     * Obtener color del rol
     */
    public static function getRoleColor($role)
    {
        return match($role) {
            'entrenador' => 'success',
            'asistente' => 'info',
            'jugador' => 'warning',
            'invitado' => 'secondary',
            default => 'secondary'
        };
    }

    /**
     * Obtener icono del rol
     */
    public static function getRoleIcon($role)
    {
        return match($role) {
            'entrenador' => 'fas fa-whistle',
            'asistente' => 'fas fa-user-tie',
            'jugador' => 'fas fa-user',
            'invitado' => 'fas fa-user-friends',
            default => 'fas fa-user'
        };
    }

    /**
     * Obtener descripción del rol
     */
    public static function getRoleDescription($role)
    {
        return match($role) {
            'entrenador' => 'Puede gestionar completamente el equipo',
            'asistente' => 'Puede ayudar en la gestión del equipo',
            'jugador' => 'Acceso limitado como jugador',
            'invitado' => 'Solo puede ver información básica',
            default => 'Rol no definido'
        };
    }
}
