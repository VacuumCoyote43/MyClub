<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Partido;

class Jornada extends Model
{
    protected $fillable = [
        'competicion_id',
        'numero',
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'descripcion',
        'configuracion',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'configuracion' => 'array',
    ];

    /**
     * Relación con la competición
     */
    public function competicion(): BelongsTo
    {
        return $this->belongsTo(Competicion::class);
    }

    /**
     * Relación con los partidos
     */
    public function partidos(): HasMany
    {
        return $this->hasMany(Partido::class)->orderBy('fecha_hora');
    }

    /**
     * Obtener partidos por estado
     */
    public function partidosPorEstado(string $estado)
    {
        return $this->partidos()->where('estado', $estado);
    }

    /**
     * Verificar si la jornada está completa
     */
    public function estaCompleta(): bool
    {
        $totalPartidos = $this->partidos()->count();
        $partidosJugados = $this->partidos()->where('estado', 'jugado')->count();
        
        return $totalPartidos > 0 && $totalPartidos === $partidosJugados;
    }

    /**
     * Verificar si la jornada puede comenzar
     */
    public function puedeComenzar(): bool
    {
        return $this->estado === 'pendiente' && 
               $this->fecha_inicio <= now()->toDateString() &&
               $this->partidos()->count() > 0;
    }

    /**
     * Marcar jornada como en curso
     */
    public function marcarEnCurso(): bool
    {
        if ($this->puedeComenzar()) {
            $this->update(['estado' => 'en_curso']);
            return true;
        }
        return false;
    }

    /**
     * Marcar jornada como finalizada
     */
    public function marcarFinalizada(): bool
    {
        if ($this->estaCompleta()) {
            $this->update(['estado' => 'finalizada']);
            return true;
        }
        return false;
    }

    /**
     * Obtener estadísticas de la jornada
     */
    public function estadisticas(): array
    {
        $partidos = $this->partidos;
        
        return [
            'total_partidos' => $partidos->count(),
            'partidos_jugados' => $partidos->where('estado', 'jugado')->count(),
            'partidos_pendientes' => $partidos->where('estado', 'pendiente')->count(),
            'partidos_cancelados' => $partidos->where('estado', 'cancelado')->count(),
            'partidos_aplazados' => $partidos->where('estado', 'aplazado')->count(),
            'porcentaje_completado' => $partidos->count() > 0 ? 
                round(($partidos->where('estado', 'jugado')->count() / $partidos->count()) * 100, 2) : 0,
        ];
    }

    /**
     * Accessor para el color del estado
     */
    public function getColorEstadoAttribute(): string
    {
        return match ($this->estado) {
            'pendiente' => 'secondary',
            'en_curso' => 'warning',
            'finalizada' => 'success',
            default => 'light',
        };
    }


    /**
     * Accessor para el estado formateado
     */
    public function getEstadoFormateadoAttribute(): string
    {
        return match ($this->estado) {
            'pendiente' => 'Pendiente',
            'en_curso' => 'En curso',
            'finalizada' => 'Finalizada',
            default => 'Desconocido',
        };
    }

    /**
     * Accessor para el nombre completo
     */
    public function getNombreCompletoAttribute(): string
    {
        if ($this->nombre) {
            return $this->nombre;
        }
        return "Jornada {$this->numero}";
    }

    /**
     * Accessor para verificar si es hoy
     */
    public function getEsHoyAttribute(): bool
    {
        $hoy = now()->toDateString();
        return $this->fecha_inicio->toDateString() <= $hoy && 
               $this->fecha_fin->toDateString() >= $hoy;
    }

    /**
     * Accessor para verificar si es próxima
     */
    public function getEsProximaAttribute(): bool
    {
        return $this->fecha_inicio->isFuture() && 
               $this->fecha_inicio->diffInDays(now()) <= 7;
    }

    /**
     * Accessor para obtener días hasta el inicio
     */
    public function getDiasHastaInicioAttribute(): int
    {
        return max(0, $this->fecha_inicio->diffInDays(now()));
    }
}