<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Partido extends Model
{
    protected $table = 'partidos_competicion';

    protected $fillable = [
        'competicion_id',
        'jornada_id',
        'equipo_local_id',
        'equipo_visitante_id',
        'nombre',
        'titulo',
        'descripcion',
        'fecha_hora',
        'lugar',
        'latitud',
        'longitud',
        'direccion_completa',
        'estado',
        'goles_local',
        'goles_visitante',
        'goles_favor',
        'goles_contra',
        'observaciones',
        'estadisticas',
        'rival',
        'competencia',
        'tipo',
        'plantilla_id',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'estadisticas' => 'array',
    ];

    /**
     * Relación con la competición
     */
    public function competicion(): BelongsTo
    {
        return $this->belongsTo(Competicion::class);
    }

    /**
     * Relación con la jornada
     */
    public function jornada(): BelongsTo
    {
        return $this->belongsTo(Jornada::class);
    }

    /**
     * Relación con el equipo local
     */
    public function equipoLocal(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_local_id');
    }

    /**
     * Relación con el equipo visitante
     */
    public function equipoVisitante(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_visitante_id');
    }

    /**
     * Relación con la plantilla utilizada
     */
    public function plantilla(): BelongsTo
    {
        return $this->belongsTo(Plantilla::class);
    }

    /**
     * Relación con el equipo (para compatibilidad con Partido)
     */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_local_id');
    }

    /**
     * Verificar si el partido está jugado
     */
    public function estaJugado(): bool
    {
        return $this->estado === 'jugado' && 
               $this->goles_local !== null && 
               $this->goles_visitante !== null;
    }

    /**
     * Verificar si el partido puede jugarse
     */
    public function puedeJugarse(): bool
    {
        return $this->estado === 'pendiente' && 
               $this->fecha_hora <= now();
    }

    /**
     * Obtener el resultado del partido
     */
    public function getResultadoAttribute(): ?string
    {
        if (!$this->estaJugado()) {
            return null;
        }
        return "{$this->goles_local}-{$this->goles_visitante}";
    }

    /**
     * Obtener el marcador formateado
     */
    public function getMarcadorAttribute(): string
    {
        if (!$this->estaJugado()) {
            return 'vs';
        }
        return "{$this->goles_local} - {$this->goles_visitante}";
    }

    /**
     * Obtener el ganador del partido
     */
    public function getGanadorAttribute(): ?Equipo
    {
        if (!$this->estaJugado()) {
            return null;
        }

        if ($this->goles_local > $this->goles_visitante) {
            return $this->equipoLocal;
        } elseif ($this->goles_visitante > $this->goles_local) {
            return $this->equipoVisitante;
        }

        return null; // Empate
    }

    /**
     * Verificar si es empate
     */
    public function getEsEmpateAttribute(): bool
    {
        return $this->estaJugado() && $this->goles_local === $this->goles_visitante;
    }

    /**
     * Obtener el color del estado
     */
    public function getColorEstadoAttribute(): string
    {
        return match ($this->estado) {
            'pendiente' => 'secondary',
            'jugado' => 'success',
            'cancelado' => 'danger',
            'aplazado' => 'warning',
            default => 'light',
        };
    }

    /**
     * Obtener el estado formateado
     */
    public function getEstadoFormateadoAttribute(): string
    {
        return match ($this->estado) {
            'pendiente' => 'Pendiente',
            'jugado' => 'Jugado',
            'cancelado' => 'Cancelado',
            'aplazado' => 'Aplazado',
            default => 'Desconocido',
        };
    }

    /**
     * Verificar si es hoy
     */
    public function getEsHoyAttribute(): bool
    {
        return $this->fecha_hora->isToday();
    }

    /**
     * Verificar si es mañana
     */
    public function getEsMananaAttribute(): bool
    {
        return $this->fecha_hora->isTomorrow();
    }

    /**
     * Obtener días hasta el partido
     */
    public function getDiasHastaAttribute(): int
    {
        return $this->fecha_hora->diffInDays(now());
    }

    /**
     * Obtener horas hasta el partido
     */
    public function getHorasHastaAttribute(): int
    {
        return $this->fecha_hora->diffInHours(now());
    }

    /**
     * Obtener el nombre del partido
     */
    public function getNombreCompletoAttribute(): string
    {
        if ($this->nombre) {
            return $this->nombre;
        }
        return "{$this->equipoLocal->nombre} vs {$this->equipoVisitante->nombre}";
    }

    /**
     * Scope para partidos por estado
     */
    public function scopePorEstado($query, string $estado)
    {
        return $query->where('estado', $estado);
    }

    /**
     * Scope para partidos jugados
     */
    public function scopeJugados($query)
    {
        return $query->where('estado', 'jugado');
    }

    /**
     * Scope para partidos pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    /**
     * Scope para partidos de hoy
     */
    public function scopeHoy($query)
    {
        return $query->whereDate('fecha_hora', now()->toDateString());
    }

    /**
     * Scope para partidos próximos
     */
    public function scopeProximos($query, int $dias = 7)
    {
        return $query->whereBetween('fecha_hora', [
            now(),
            now()->addDays($dias)
        ]);
    }

    /**
     * Scope para partidos por tipo
     */
    public function scopePorTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Scope para partidos pasados
     */
    public function scopePasados($query)
    {
        return $query->where('fecha_hora', '<', now())
                    ->orderBy('fecha_hora', 'desc');
    }

    /**
     * Accessor para compatibilidad con goles_favor
     */
    public function getGolesFavorAttribute(): ?int
    {
        return $this->goles_local;
    }

    /**
     * Accessor para compatibilidad con goles_contra
     */
    public function getGolesContraAttribute(): ?int
    {
        return $this->goles_visitante;
    }

    /**
     * Accessor para compatibilidad con ubicacion
     */
    public function getUbicacionAttribute(): ?string
    {
        return $this->lugar;
    }

    /**
     * Accessor para compatibilidad con titulo
     */
    public function getTituloAttribute(): ?string
    {
        return $this->nombre;
    }

    /**
     * Mutator para compatibilidad con goles_favor
     */
    public function setGolesFavorAttribute($value): void
    {
        $this->attributes['goles_local'] = $value;
    }

    /**
     * Mutator para compatibilidad con goles_contra
     */
    public function setGolesContraAttribute($value): void
    {
        $this->attributes['goles_visitante'] = $value;
    }

    /**
     * Mutator para compatibilidad con ubicacion
     */
    public function setUbicacionAttribute($value): void
    {
        $this->attributes['lugar'] = $value;
    }

    /**
     * Mutator para compatibilidad con titulo
     */
    public function setTituloAttribute($value): void
    {
        $this->attributes['nombre'] = $value;
    }
}