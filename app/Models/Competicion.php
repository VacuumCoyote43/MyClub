<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\CompeticionEquipo;
use App\Models\Partido;

class Competicion extends Model
{
    protected $table = 'competiciones';

    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo',
        'formato',
        'max_equipos',
        'min_equipos',
        'jornadas_generadas',
        'activa',
        'fecha_inicio',
        'fecha_fin',
        'ubicacion',
        'reglas',
        'configuracion',
        'user_id',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'jornadas_generadas' => 'boolean',
        'activa' => 'boolean',
        'configuracion' => 'array',
    ];

    /**
     * Relación con el usuario creador
     */
    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación con los equipos participantes
     */
    public function equipos(): BelongsToMany
    {
        return $this->belongsToMany(Equipo::class, 'competicion_equipo')
                    ->using(CompeticionEquipo::class)
                    ->withPivot([
                        'posicion', 'partidos_jugados', 'partidos_ganados', 
                        'partidos_empatados', 'partidos_perdidos', 'goles_favor', 
                        'goles_contra', 'diferencia_goles', 'puntos', 'activo', 
                        'fecha_inscripcion'
                    ])
                    ->withTimestamps();
    }

    /**
     * Relación con las jornadas
     */
    public function jornadas(): HasMany
    {
        return $this->hasMany(Jornada::class)->orderBy('numero');
    }

    /**
     * Relación con los partidos
     */
    public function partidos(): HasMany
    {
        return $this->hasMany(Partido::class);
    }

    /**
     * Relación con los grupos
     */
    public function grupos(): HasMany
    {
        return $this->hasMany(Grupo::class)->orderBy('orden');
    }

    /**
     * Obtener equipos activos
     */
    public function equiposActivos()
    {
        return $this->equipos()->wherePivot('activo', true);
    }

    /**
     * Obtener tabla de posiciones
     */
    public function tablaPosiciones()
    {
        return $this->equiposActivos()
                    ->orderByDesc('competicion_equipo.puntos')
                    ->orderByDesc('competicion_equipo.diferencia_goles')
                    ->orderByDesc('competicion_equipo.goles_favor')
                    ->get();
    }

    /**
     * Verificar si la competición puede generar jornadas
     */
    public function puedeGenerarJornadas(): bool
    {
        $equiposActivos = $this->equiposActivos()->count();
        return $equiposActivos >= $this->min_equipos && 
               $equiposActivos <= $this->max_equipos && 
               !$this->jornadas_generadas;
    }

    /**
     * Obtener estadísticas de la competición
     */
    public function estadisticas(): array
    {
        $equipos = $this->equiposActivos();
        $partidosJugados = $this->partidos()->where('estado', 'jugado');
        $partidosPendientes = $this->partidos()->where('estado', 'pendiente');
        
        // Calcular total de goles
        $totalGoles = $partidosJugados->sum('goles_local') + $partidosJugados->sum('goles_visitante');
        
        // Calcular promedio de goles por partido
        $partidosJugadosCount = $partidosJugados->count();
        $promedioGolesPorPartido = $partidosJugadosCount > 0 ? round($totalGoles / $partidosJugadosCount, 2) : 0;
        
        return [
            'total_equipos' => $equipos->count(),
            'total_jornadas' => $this->jornadas()->count(),
            'partidos_jugados' => $partidosJugadosCount,
            'partidos_pendientes' => $partidosPendientes->count(),
            'total_goles' => $totalGoles,
            'promedio_goles_por_partido' => $promedioGolesPorPartido,
            'jornadas_generadas' => $this->jornadas_generadas,
        ];
    }

    /**
     * Accessor para el estado de la competición
     */
    public function getEstadoAttribute(): string
    {
        if (!$this->activa) {
            return 'inactiva';
        }

        if (!$this->jornadas_generadas) {
            return 'inscripciones';
        }

        $partidosPendientes = $this->partidos()->where('estado', 'pendiente')->count();
        if ($partidosPendientes > 0) {
            return 'en_curso';
        }

        return 'finalizada';
    }

    /**
     * Accessor para el color del estado
     */
    public function getColorEstadoAttribute(): string
    {
        return match ($this->estado) {
            'inactiva' => 'secondary',
            'inscripciones' => 'info',
            'en_curso' => 'warning',
            'finalizada' => 'success',
            default => 'light',
        };
    }

    /**
     * Accessor para el tipo formateado
     */
    public function getTipoFormateadoAttribute(): string
    {
        return match ($this->tipo) {
            'liga' => 'Liga',
            'copa' => 'Copa',
            'torneo' => 'Torneo',
            'amistoso' => 'Amistoso',
            default => 'Desconocido',
        };
    }

    /**
     * Accessor para el formato formateado
     */
    public function getFormatoFormateadoAttribute(): string
    {
        return match ($this->formato) {
            'todos_contra_todos' => 'Todos contra todos',
            'eliminacion_directa' => 'Eliminación directa',
            'grupos' => 'Grupos',
            'mixto' => 'Mixto',
            default => 'Desconocido',
        };
    }
}