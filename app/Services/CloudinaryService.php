<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Transformation\Resize;
use Cloudinary\Transformation\Gravity;
use Cloudinary\Transformation\Quality;
use Cloudinary\Transformation\Format;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class CloudinaryService
{
    private $cloudinary;
    private $uploadApi;

    public function __construct()
    {
        // Configurar Cloudinary usando variables de entorno directamente
        $this->cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                'api_key' => env('CLOUDINARY_API_KEY'),
                'api_secret' => env('CLOUDINARY_API_SECRET'),
            ],
            'url' => [
                'secure' => env('CLOUDINARY_SECURE', true),
            ],
        ]);
        
        $this->uploadApi = new UploadApi([
            'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
            'api_key' => env('CLOUDINARY_API_KEY'),
            'api_secret' => env('CLOUDINARY_API_SECRET'),
        ]);
    }

    /**
     * Subir imagen a Cloudinary
     */
    public function uploadImage(UploadedFile $file, string $folder = null, array $options = []): array
    {
        try {
            $folder = $folder ?? env('CLOUDINARY_FOLDER', 'myclub');
            
            $uploadOptions = array_merge([
                'folder' => $folder,
                'resource_type' => 'image',
            ], $options);

            $result = $this->uploadApi->upload($file->getRealPath(), $uploadOptions);

            return [
                'success' => true,
                'public_id' => $result['public_id'],
                'secure_url' => $result['secure_url'],
                'url' => $result['url'],
                'format' => $result['format'],
                'width' => $result['width'],
                'height' => $result['height'],
                'bytes' => $result['bytes'],
            ];
        } catch (\Exception $e) {
            Log::error('Error uploading image to Cloudinary: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Subir escudo de equipo
     */
    public function uploadEscudo(UploadedFile $file, string $equipoNombre): array
    {
        $folder = env('CLOUDINARY_FOLDER', 'myclub') . '/escudos';
        $publicId = 'escudo_' . \Str::slug($equipoNombre) . '_' . time();
        
        return $this->uploadImage($file, $folder, [
            'public_id' => $publicId,
        ]);
    }

    /**
     * Subir foto de jugador
     */
    public function uploadJugador(UploadedFile $file, string $jugadorNombre): array
    {
        $folder = env('CLOUDINARY_FOLDER', 'myclub') . '/jugadores';
        $publicId = 'jugador_' . \Str::slug($jugadorNombre) . '_' . time();
        
        return $this->uploadImage($file, $folder, [
            'public_id' => $publicId,
        ]);
    }

    /**
     * Eliminar imagen de Cloudinary
     */
    public function deleteImage(string $publicId): array
    {
        try {
            $result = $this->uploadApi->destroy($publicId);
            
            return [
                'success' => true,
                'result' => $result,
            ];
        } catch (\Exception $e) {
            Log::error('Error deleting image from Cloudinary: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Obtener URL transformada
     */
    public function getTransformedUrl(string $publicId, array $transformations = []): string
    {
        try {
            $width = $transformations['width'] ?? 200;
            $height = $transformations['height'] ?? 200;
            
            return $this->cloudinary->image($publicId)
                ->resize(Resize::fill($width, $height))
                ->quality(Quality::auto())
                ->format(Format::auto())
                ->toUrl();
        } catch (\Exception $e) {
            Log::error('Error generating transformed URL: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Obtener URL de escudo con transformación
     */
    public function getEscudoUrl(string $publicId, string $size = 'normal'): string
    {
        $transformations = [
            'width' => 200,
            'height' => 200,
            'crop' => 'fill',
            'gravity' => 'center',
            'quality' => 'auto',
            'format' => 'auto',
        ];
        
        if ($size === 'thumb') {
            $transformations = [
                'width' => 80,
                'height' => 80,
                'crop' => 'fill',
                'gravity' => 'center',
                'quality' => 'auto',
                'format' => 'auto',
            ];
        }
        
        return $this->getTransformedUrl($publicId, $transformations);
    }

    /**
     * Obtener URL de jugador con transformación
     */
    public function getJugadorUrl(string $publicId, string $size = 'normal'): string
    {
        $transformations = [
            'width' => 300,
            'height' => 300,
            'crop' => 'fill',
            'gravity' => 'face',
            'quality' => 'auto',
            'format' => 'auto',
        ];
        
        if ($size === 'thumb') {
            $transformations = [
                'width' => 100,
                'height' => 100,
                'crop' => 'fill',
                'gravity' => 'face',
                'quality' => 'auto',
                'format' => 'auto',
            ];
        }
        
        return $this->getTransformedUrl($publicId, $transformations);
    }

    /**
     * Migrar imagen desde URL local
     */
    public function migrateFromUrl(string $url, string $folder = null, array $options = []): array
    {
        try {
            $folder = $folder ?? env('CLOUDINARY_FOLDER', 'myclub');
            
            $uploadOptions = array_merge([
                'folder' => $folder,
                'resource_type' => 'image',
            ], $options);

            $result = $this->uploadApi->upload($url, $uploadOptions);

            return [
                'success' => true,
                'public_id' => $result['public_id'],
                'secure_url' => $result['secure_url'],
                'url' => $result['url'],
                'format' => $result['format'],
                'width' => $result['width'],
                'height' => $result['height'],
                'bytes' => $result['bytes'],
            ];
        } catch (\Exception $e) {
            Log::error('Error migrating image from URL to Cloudinary: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Obtener información de imagen
     */
    public function getImageInfo(string $publicId): array
    {
        try {
            $result = $this->cloudinary->adminApi()->asset($publicId);
            
            return [
                'success' => true,
                'info' => $result,
            ];
        } catch (\Exception $e) {
            Log::error('Error getting image info from Cloudinary: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
