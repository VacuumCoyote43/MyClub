<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Helpers\ImageHelper;
use App\Services\CloudinaryService;

class Jugador extends Model
{
    protected $table = 'jugadors';
    
    protected $fillable = [
        'equipo_id',
        'nombre',
        'apellido',
        'posicion',
        'numero_camiseta',
        'fecha_nacimiento',
        'nacionalidad',
        'altura',
        'peso',
        'pie_dominante',
        'biografia',
        'foto',
        'foto_cloudinary',
        'activo',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'altura' => 'decimal:2',
        'peso' => 'decimal:2',
        'activo' => 'boolean',
    ];

    /**
     * Relación con el equipo
     */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class);
    }

    /**
     * Obtener el nombre completo del jugador
     */
    public function getNombreCompletoAttribute(): string
    {
        return $this->nombre . ' ' . $this->apellido;
    }

    /**
     * Obtener la edad del jugador
     */
    public function getEdadAttribute(): ?int
    {
        return $this->fecha_nacimiento ? $this->fecha_nacimiento->age : null;
    }

    /**
     * Scope para jugadores activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para jugadores por posición
     */
    public function scopePorPosicion($query, $posicion)
    {
        return $query->where('posicion', $posicion);
    }

    /**
     * Obtener la foto del jugador en Base64
     */
    public function getFotoBase64Attribute(): string
    {
        // Priorizar Cloudinary si está disponible
        if ($this->foto_cloudinary) {
            $cloudinaryService = app(CloudinaryService::class);
            $url = $cloudinaryService->getJugadorUrl($this->foto_cloudinary);
            if ($url) {
                return $url;
            }
        }
        
        // Fallback al sistema local
        return ImageHelper::getBase64WithPlaceholder(
            $this->foto, 
            'public', 
            ImageHelper::getJugadorPlaceholder()
        );
    }

    /**
     * Obtener la URL de la foto (para compatibilidad)
     */
    public function getFotoUrlAttribute(): string
    {
        // Priorizar Cloudinary si está disponible
        if ($this->foto_cloudinary) {
            $cloudinaryService = app(CloudinaryService::class);
            $url = $cloudinaryService->getJugadorUrl($this->foto_cloudinary);
            if ($url) {
                return $url;
            }
        }
        
        // Fallback al sistema local
        if (!$this->foto) {
            return '';
        }
        
        return asset('storage/' . $this->foto);
    }

    /**
     * Obtener URL de la foto en tamaño thumbnail
     */
    public function getFotoThumbUrlAttribute(): string
    {
        // Priorizar Cloudinary si está disponible
        if ($this->foto_cloudinary) {
            $cloudinaryService = app(CloudinaryService::class);
            $url = $cloudinaryService->getJugadorUrl($this->foto_cloudinary, 'thumb');
            if ($url) {
                return $url;
            }
        }
        
        // Fallback al sistema local
        if (!$this->foto) {
            return '';
        }
        
        return asset('storage/' . $this->foto);
    }
}
