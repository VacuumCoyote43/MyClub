<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grupo extends Model
{
    protected $fillable = [
        'competicion_id',
        'nombre',
        'descripcion',
        'orden',
        'configuracion',
        'activo',
    ];

    protected $casts = [
        'configuracion' => 'array',
        'activo' => 'boolean',
    ];

    /**
     * Relación con la competición
     */
    public function competicion(): BelongsTo
    {
        return $this->belongsTo(Competicion::class);
    }

    /**
     * Relación con los equipos del grupo
     */
    public function equipos(): BelongsToMany
    {
        return $this->belongsToMany(Equipo::class, 'grupo_equipo')
                    ->withPivot([
                        'posicion', 'partidos_jugados', 'partidos_ganados', 
                        'partidos_empatados', 'partidos_perdidos', 'goles_favor', 
                        'goles_contra', 'diferencia_goles', 'puntos', 'activo', 
                        'fecha_inscripcion'
                    ])
                    ->withTimestamps();
    }

    /**
     * Relación con las jornadas del grupo
     */
    public function jornadas(): HasMany
    {
        return $this->hasMany(Jornada::class)->where('nombre', 'like', "Grupo {$this->nombre}%");
    }

    /**
     * Obtener equipos activos del grupo
     */
    public function equiposActivos()
    {
        return $this->equipos()->wherePivot('activo', true);
    }

    /**
     * Obtener tabla de posiciones del grupo
     */
    public function tablaPosiciones()
    {
        return $this->equiposActivos()
                    ->orderByDesc('grupo_equipo.puntos')
                    ->orderByDesc('grupo_equipo.diferencia_goles')
                    ->orderByDesc('grupo_equipo.goles_favor')
                    ->get();
    }

    /**
     * Obtener estadísticas del grupo
     */
    public function estadisticas(): array
    {
        $equipos = $this->equiposActivos();
        $partidos = $this->competicion->partidos()
                    ->where('nombre', 'like', "Grupo {$this->nombre}%")
                    ->where('estado', 'jugado');
        
        return [
            'total_equipos' => $equipos->count(),
            'partidos_jugados' => $partidos->count(),
            'partidos_pendientes' => $this->competicion->partidos()
                ->where('nombre', 'like', "Grupo {$this->nombre}%")
                ->where('estado', 'pendiente')
                ->count(),
        ];
    }

    /**
     * Verificar si el grupo puede generar jornadas
     */
    public function puedeGenerarJornadas(): bool
    {
        $equiposActivos = $this->equiposActivos()->count();
        return $equiposActivos >= 2 && $equiposActivos <= 8; // Máximo 8 equipos por grupo
    }
}
