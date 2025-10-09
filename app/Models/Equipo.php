<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Helpers\ImageHelper;

class Equipo extends Model
{
    protected $fillable = [
        'user_id',
        'nombre',
        'descripcion',
        'escudo',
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
        if (!$this->escudo) {
            return '';
        }
        
        return asset('storage/' . $this->escudo);
    }
}
