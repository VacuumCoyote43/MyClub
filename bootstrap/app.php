<?php

// Cargar configuración específica de Railway
if (file_exists(__DIR__.'/../config/railway.php')) {
    require_once __DIR__.'/../config/railway.php';
}

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::model('jornada', \App\Models\Jornada::class);
            Route::model('competicion', \App\Models\Competicion::class);
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Registrar middlewares globales
        $middleware->web(append: [
            \App\Http\Middleware\TrustProxies::class,
            \App\Http\Middleware\ForceHttps::class,
            \App\Http\Middleware\ServeStorageFiles::class,
        ]);
        
        // Registrar middleware con alias
        $middleware->alias([
            'logviewer' => \App\Http\Middleware\LogViewerMiddleware::class,
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
        
        // Registrar middlewares de API si es necesario
        $middleware->api(append: [
            \App\Http\Middleware\TrustProxies::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->withProviders([
        App\Providers\AuthServiceProvider::class,
    ])
    ->create();
