<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class ImageHelper
{
    /**
     * Convierte una imagen del storage a Base64
     *
     * @param string|null $path Ruta de la imagen en el storage
     * @param string $disk Disco de storage a usar
     * @return string|null Imagen en formato Base64 o null si no existe
     */
    public static function toBase64(?string $path, string $disk = 'public'): ?string
    {
        if (!$path || !Storage::disk($disk)->exists($path)) {
            return null;
        }

        $file = Storage::disk($disk)->get($path);
        $mimeType = Storage::disk($disk)->mimeType($path);
        
        return 'data:' . $mimeType . ';base64,' . base64_encode($file);
    }

    /**
     * Obtiene la imagen Base64 con un placeholder por defecto
     *
     * @param string|null $path Ruta de la imagen en el storage
     * @param string $disk Disco de storage a usar
     * @param string $placeholder Placeholder SVG por defecto
     * @return string Imagen en formato Base64 o placeholder
     */
    public static function getBase64WithPlaceholder(?string $path, string $disk = 'public', string $placeholder = null): string
    {
        $base64 = self::toBase64($path, $disk);
        
        if ($base64) {
            return $base64;
        }

        // Placeholder por defecto si no se proporciona uno
        if (!$placeholder) {
            $placeholder = self::getDefaultPlaceholder();
        }

        return 'data:image/svg+xml;base64,' . base64_encode($placeholder);
    }

    /**
     * Genera un placeholder SVG por defecto
     *
     * @param string $text Texto a mostrar en el placeholder
     * @param string $color Color del placeholder
     * @return string SVG como string
     */
    public static function getDefaultPlaceholder(string $text = 'Sin imagen', string $color = '#6c757d'): string
    {
        return '<svg width="200" height="200" xmlns="http://www.w3.org/2000/svg">
            <rect width="200" height="200" fill="' . $color . '" opacity="0.1"/>
            <text x="50%" y="50%" text-anchor="middle" dy=".3em" font-family="Arial, sans-serif" font-size="14" fill="' . $color . '">
                ' . htmlspecialchars($text) . '
            </text>
        </svg>';
    }

    /**
     * Genera un placeholder específico para escudos de equipos
     *
     * @return string SVG del escudo placeholder
     */
    public static function getEscudoPlaceholder(): string
    {
        return '<svg width="80" height="80" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#4CAF50;stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#2E7D32;stop-opacity:1" />
                </linearGradient>
            </defs>
            <circle cx="40" cy="40" r="35" fill="url(#grad1)" stroke="#fff" stroke-width="3"/>
            <path d="M25 25 L40 15 L55 25 L55 45 L40 55 L25 45 Z" fill="#fff" opacity="0.9"/>
            <text x="40" y="42" text-anchor="middle" font-family="Arial, sans-serif" font-size="12" font-weight="bold" fill="#2E7D32">ESC</text>
        </svg>';
    }

    /**
     * Genera un placeholder específico para fotos de jugadores
     *
     * @return string SVG del jugador placeholder
     */
    public static function getJugadorPlaceholder(): string
    {
        return '<svg width="150" height="150" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#2196F3;stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#1976D2;stop-opacity:1" />
                </linearGradient>
            </defs>
            <rect width="150" height="150" fill="url(#grad2)" rx="10"/>
            <circle cx="75" cy="60" r="25" fill="#fff" opacity="0.9"/>
            <path d="M40 120 Q75 100 110 120 L110 150 L40 150 Z" fill="#fff" opacity="0.9"/>
            <text x="75" y="140" text-anchor="middle" font-family="Arial, sans-serif" font-size="10" fill="#1976D2">JUGADOR</text>
        </svg>';
    }
}
