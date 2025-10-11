<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CompeticionEquipo extends Pivot
{
    protected $table = 'competicion_equipo';

    protected $casts = [
        'fecha_inscripcion' => 'datetime',
        'partidos_jugados' => 'integer',
        'partidos_ganados' => 'integer',
        'partidos_empatados' => 'integer',
        'partidos_perdidos' => 'integer',
        'goles_favor' => 'integer',
        'goles_contra' => 'integer',
        'diferencia_goles' => 'integer',
        'puntos' => 'integer',
        'activo' => 'boolean',
    ];
}