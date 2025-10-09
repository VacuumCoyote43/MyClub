<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlantillaTemplate extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'formato',
        'jugadores',
        'alineacion',
        'categoria',
        'activo'
    ];

    protected $casts = [
        'jugadores' => 'array',
        'alineacion' => 'array',
        'activo' => 'boolean'
    ];

    /**
     * Scope para plantillas activas
     */
    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para filtrar por formato
     */
    public function scopePorFormato($query, $formato)
    {
        return $query->where('formato', $formato);
    }

    /**
     * Scope para filtrar por categoría
     */
    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    /**
     * Obtener el número de jugadores en la plantilla
     */
    public function getNumeroJugadoresAttribute()
    {
        return count($this->jugadores ?? []);
    }

    /**
     * Obtener jugadores por posición
     */
    public function getJugadoresPorPosicion($posicion)
    {
        return collect($this->jugadores)->where('posicion', $posicion);
    }
}
