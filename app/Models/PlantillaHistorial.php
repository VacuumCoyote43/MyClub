<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlantillaHistorial extends Model
{
    protected $table = 'plantilla_historial';
    
    protected $fillable = [
        'plantilla_id',
        'partido_id',
        'user_id',
        'accion',
        'descripcion',
        'datos_anteriores',
        'datos_nuevos',
        'fecha_accion',
    ];

    protected $casts = [
        'datos_anteriores' => 'array',
        'datos_nuevos' => 'array',
        'fecha_accion' => 'datetime',
    ];

    /**
     * Relación con la plantilla
     */
    public function plantilla(): BelongsTo
    {
        return $this->belongsTo(Plantilla::class);
    }

    /**
     * Relación con el partido
     */
    public function partido(): BelongsTo
    {
        return $this->belongsTo(Partido::class);
    }

    /**
     * Relación con el usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope para acciones por tipo
     */
    public function scopePorAccion($query, $accion)
    {
        return $query->where('accion', $accion);
    }

    /**
     * Scope para historial de una plantilla
     */
    public function scopeDePlantilla($query, $plantillaId)
    {
        return $query->where('plantilla_id', $plantillaId);
    }

    /**
     * Scope para historial de un usuario
     */
    public function scopeDeUsuario($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope para historial reciente
     */
    public function scopeReciente($query, $dias = 30)
    {
        return $query->where('fecha_accion', '>=', now()->subDays($dias));
    }

    /**
     * Obtener el color de la acción
     */
    public function getColorAccionAttribute(): string
    {
        return match($this->accion) {
            'creada' => 'success',
            'activada' => 'primary',
            'editada' => 'warning',
            'utilizada' => 'info',
            'desactivada' => 'secondary',
            'eliminada' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Obtener el icono de la acción
     */
    public function getIconoAccionAttribute(): string
    {
        return match($this->accion) {
            'creada' => 'fas fa-plus',
            'activada' => 'fas fa-star',
            'editada' => 'fas fa-edit',
            'utilizada' => 'fas fa-play',
            'desactivada' => 'fas fa-pause',
            'eliminada' => 'fas fa-trash',
            default => 'fas fa-circle'
        };
    }

    /**
     * Obtener descripción de la acción
     */
    public function getDescripcionAccionAttribute(): string
    {
        if ($this->descripcion) {
            return $this->descripcion;
        }

        return match($this->accion) {
            'creada' => 'Plantilla creada',
            'activada' => 'Plantilla activada',
            'editada' => 'Plantilla editada',
            'utilizada' => 'Plantilla utilizada en partido',
            'desactivada' => 'Plantilla desactivada',
            'eliminada' => 'Plantilla eliminada',
            default => 'Acción realizada'
        };
    }
}
