<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class EquipoUsuario extends Pivot
{
    protected $table = 'equipo_usuario';

    protected $fillable = [
        'equipo_id',
        'user_id',
        'role',
        'can_edit',
        'can_delete',
        'can_add_players',
        'can_add_lineups',
        'can_add_matches',
        'joined_at',
    ];

    protected $casts = [
        'can_edit' => 'boolean',
        'can_delete' => 'boolean',
        'can_add_players' => 'boolean',
        'can_add_lineups' => 'boolean',
        'can_add_matches' => 'boolean',
        'joined_at' => 'datetime',
    ];
}