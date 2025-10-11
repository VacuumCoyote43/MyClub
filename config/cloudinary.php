<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cloudinary Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for Cloudinary integration.
    | You can get your credentials from https://cloudinary.com/console
    |
    */

    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
    'api_key' => env('CLOUDINARY_API_KEY'),
    'api_secret' => env('CLOUDINARY_API_SECRET'),
    'secure' => env('CLOUDINARY_SECURE', true),
    
    /*
    |--------------------------------------------------------------------------
    | Default Settings
    |--------------------------------------------------------------------------
    |
    | Default settings for image uploads and transformations
    |
    */
    
    'defaults' => [
        'folder' => env('CLOUDINARY_FOLDER', 'myclub'),
        'quality' => 'auto',
        'format' => 'auto',
        'fetch_format' => 'auto',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Transformations
    |--------------------------------------------------------------------------
    |
    | Predefined transformations for different image types
    |
    */
    
    'transformations' => [
        'escudo' => [
            'width' => 200,
            'height' => 200,
            'crop' => 'fill',
            'gravity' => 'center',
            'quality' => 'auto',
            'format' => 'auto',
        ],
        'escudo_thumb' => [
            'width' => 80,
            'height' => 80,
            'crop' => 'fill',
            'gravity' => 'center',
            'quality' => 'auto',
            'format' => 'auto',
        ],
        'jugador' => [
            'width' => 300,
            'height' => 300,
            'crop' => 'fill',
            'gravity' => 'face',
            'quality' => 'auto',
            'format' => 'auto',
        ],
        'jugador_thumb' => [
            'width' => 100,
            'height' => 100,
            'crop' => 'fill',
            'gravity' => 'face',
            'quality' => 'auto',
            'format' => 'auto',
        ],
    ],
];
