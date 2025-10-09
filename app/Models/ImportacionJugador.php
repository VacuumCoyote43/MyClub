<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportacionJugador extends Model
{
    protected $fillable = [
        'equipo_id',
        'user_id',
        'archivo_nombre',
        'archivo_ruta',
        'total_filas',
        'filas_procesadas',
        'jugadores_creados',
        'errores',
        'errores_detalle',
        'estado',
        'fecha_finalizacion'
    ];

    protected $casts = [
        'errores_detalle' => 'array',
        'fecha_finalizacion' => 'datetime'
    ];

    /**
     * Relación con el equipo
     */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class);
    }

    /**
     * Relación con el usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope para importaciones completadas
     */
    public function scopeCompletadas($query)
    {
        return $query->where('estado', 'completado');
    }

    /**
     * Scope para importaciones con errores
     */
    public function scopeConErrores($query)
    {
        return $query->where('estado', 'error');
    }

    /**
     * Scope para importaciones en proceso
     */
    public function scopeEnProceso($query)
    {
        return $query->where('estado', 'procesando');
    }

    /**
     * Marcar como completada
     */
    public function marcarCompletada()
    {
        $this->update([
            'estado' => 'completado',
            'fecha_finalizacion' => now()
        ]);
    }

    /**
     * Marcar como error
     */
    public function marcarError($errores = [])
    {
        $this->update([
            'estado' => 'error',
            'errores_detalle' => $errores,
            'fecha_finalizacion' => now()
        ]);
    }

    /**
     * Incrementar contadores
     */
    public function incrementarProcesados($jugadoresCreados = 0, $errores = 0)
    {
        $this->increment('filas_procesadas');
        $this->increment('jugadores_creados', $jugadoresCreados);
        $this->increment('errores', $errores);
    }
}
