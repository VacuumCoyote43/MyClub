<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plantilla extends Model
{
    protected $table = 'plantillas';
    
    protected $fillable = [
        'equipo_id',
        'nombre',
        'descripcion',
        'formato',
        'alineacion',
        'suplentes',
        'fecha_partido',
        'rival',
        'competencia',
        'activa',
    ];

    protected $casts = [
        'alineacion' => 'array',
        'suplentes' => 'array',
        'fecha_partido' => 'date',
        'activa' => 'boolean',
    ];

    /**
     * Relación con el equipo
     */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class);
    }

    /**
     * Relación con los partidos que usaron esta plantilla
     */
    public function partidos(): HasMany
    {
        return $this->hasMany(Partido::class);
    }

    /**
     * Relación con el historial de la plantilla
     */
    public function historial(): HasMany
    {
        return $this->hasMany(PlantillaHistorial::class);
    }

    /**
     * Obtener jugadores de la alineación
     */
    public function getJugadoresAlineacion()
    {
        if (!$this->alineacion) {
            return collect();
        }

        // La alineación es un array asociativo posicion => jugador_id
        $jugadorIds = collect($this->alineacion)->values()->filter();
        return Jugador::whereIn('id', $jugadorIds)->get();
    }

    /**
     * Obtener jugadores suplentes
     */
    public function getJugadoresSuplentes()
    {
        if (!$this->suplentes) {
            return collect();
        }

        // Los suplentes son un array simple de jugador_ids
        $jugadorIds = collect($this->suplentes)->filter();
        return Jugador::whereIn('id', $jugadorIds)->get();
    }

    /**
     * Scope para plantillas activas
     */
    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }

    /**
     * Scope para plantillas por formato
     */
    public function scopePorFormato($query, $formato)
    {
        return $query->where('formato', $formato);
    }

    /**
     * Activar esta plantilla y desactivar las demás del equipo
     */
    public function activar()
    {
        // Desactivar todas las plantillas del equipo
        static::where('equipo_id', $this->equipo_id)->update(['activa' => false]);
        
        // Activar esta plantilla
        $this->update(['activa' => true]);
    }
}
