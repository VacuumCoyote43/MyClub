<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Helpers\ImageHelper;
use App\Services\CloudinaryService;
use App\Models\CompeticionEquipo;
use App\Models\Partido;

class Equipo extends Model
{
    protected $fillable = [
        'user_id',
        'nombre',
        'descripcion',
        'escudo',
        'escudo_cloudinary',
        'colores_principales',
        'colores_secundarios',
        'fecha_fundacion',
        'ciudad',
        'estadio',
    ];

    protected $casts = [
        'fecha_fundacion' => 'date',
    ];

    /**
     * Relación con el usuario propietario del equipo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con los jugadores del equipo
     */
    public function jugadores(): HasMany
    {
        return $this->hasMany(Jugador::class);
    }

    /**
     * Relación con las plantillas del equipo
     */
    public function plantillas(): HasMany
    {
        return $this->hasMany(Plantilla::class);
    }

    /**
     * Relación con los partidos del equipo
     */
    public function partidos(): HasMany
    {
        return $this->hasMany(Partido::class);
    }

    /**
     * Relación muchos a muchos con usuarios
     */
    public function usuariosCompartidos()
    {
        return $this->belongsToMany(User::class, 'equipo_usuario')
                    ->using(EquipoUsuario::class)
                    ->withPivot(['role', 'can_edit', 'can_delete', 'can_add_players', 'can_add_lineups', 'can_add_matches', 'joined_at'])
                    ->withTimestamps();
    }

    /**
     * Obtener jugadores activos
     */
    public function jugadoresActivos(): HasMany
    {
        return $this->hasMany(Jugador::class)->where('activo', true);
    }

    /**
     * Obtener el escudo del equipo en Base64
     */
    public function getEscudoBase64Attribute(): string
    {
        // Priorizar Cloudinary si está disponible
        if ($this->escudo_cloudinary) {
            $cloudinaryService = app(CloudinaryService::class);
            $url = $cloudinaryService->getEscudoUrl($this->escudo_cloudinary);
            if ($url) {
                return $url;
            }
        }
        
        // Fallback al sistema local
        return ImageHelper::getBase64WithPlaceholder(
            $this->escudo, 
            'public', 
            ImageHelper::getEscudoPlaceholder()
        );
    }

    /**
     * Obtener la URL del escudo (para compatibilidad)
     */
    public function getEscudoUrlAttribute(): string
    {
        // Priorizar Cloudinary si está disponible
        if ($this->escudo_cloudinary) {
            $cloudinaryService = app(CloudinaryService::class);
            $url = $cloudinaryService->getEscudoUrl($this->escudo_cloudinary);
            if ($url) {
                return $url;
            }
        }
        
        // Fallback al sistema local
        if (!$this->escudo) {
            return '';
        }
        
        return asset('storage/' . $this->escudo);
    }

    /**
     * Obtener URL del escudo en tamaño thumbnail
     */
    public function getEscudoThumbUrlAttribute(): string
    {
        // Priorizar Cloudinary si está disponible
        if ($this->escudo_cloudinary) {
            $cloudinaryService = app(CloudinaryService::class);
            $url = $cloudinaryService->getEscudoUrl($this->escudo_cloudinary, 'thumb');
            if ($url) {
                return $url;
            }
        }
        
        // Fallback al sistema local
        if (!$this->escudo) {
            return '';
        }
        
        return asset('storage/' . $this->escudo);
    }

    /**
     * Relación con las competiciones
     */
    public function competiciones(): BelongsToMany
    {
        return $this->belongsToMany(Competicion::class, 'competicion_equipo')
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
     * Relación con los partidos como equipo local
     */
    public function partidosComoLocal(): HasMany
    {
        return $this->hasMany(Partido::class, 'equipo_local_id');
    }

    /**
     * Relación con los partidos como equipo visitante
     */
    public function partidosComoVisitante(): HasMany
    {
        return $this->hasMany(Partido::class, 'equipo_visitante_id');
    }

    /**
     * Obtener todos los partidos del equipo
     */
    public function partidosCompeticion()
    {
        return PartidoCompeticion::where(function($query) {
            $query->where('equipo_local_id', $this->id)
                  ->orWhere('equipo_visitante_id', $this->id);
        });
    }

    /**
     * Obtener competiciones activas
     */
    public function competicionesActivas()
    {
        return $this->competiciones()->wherePivot('activo', true);
    }

    /**
     * Obtener estadísticas del equipo en una competición
     */
    public function estadisticasEnCompeticion(Competicion $competicion): array
    {
        $pivot = $this->competiciones()->where('competiciones.id', $competicion->id)->first();
        
        if (!$pivot) {
            return [
                'posicion' => null,
                'partidos_jugados' => 0,
                'partidos_ganados' => 0,
                'partidos_empatados' => 0,
                'partidos_perdidos' => 0,
                'goles_favor' => 0,
                'goles_contra' => 0,
                'diferencia_goles' => 0,
                'puntos' => 0,
            ];
        }

        return [
            'posicion' => $pivot->pivot->posicion,
            'partidos_jugados' => $pivot->pivot->partidos_jugados,
            'partidos_ganados' => $pivot->pivot->partidos_ganados,
            'partidos_empatados' => $pivot->pivot->partidos_empatados,
            'partidos_perdidos' => $pivot->pivot->partidos_perdidos,
            'goles_favor' => $pivot->pivot->goles_favor,
            'goles_contra' => $pivot->pivot->goles_contra,
            'diferencia_goles' => $pivot->pivot->diferencia_goles,
            'puntos' => $pivot->pivot->puntos,
        ];
    }
}
