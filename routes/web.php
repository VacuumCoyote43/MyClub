<?php

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\JugadorController;
use App\Http\Controllers\PlantillaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('equipos.index');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Rutas protegidas por autenticación
Route::middleware('auth')->group(function () {
    // Rutas de equipos
    Route::resource('equipos', EquipoController::class);

    // Rutas de importación de plantillas
    Route::get('equipos/{equipo}/plantillas-import', [App\Http\Controllers\PlantillaImportController::class, 'index'])->name('equipos.plantillas.import.index');
    Route::get('equipos/{equipo}/plantillas-import/{template}', [App\Http\Controllers\PlantillaImportController::class, 'show'])->name('equipos.plantillas.import.show');
    Route::post('equipos/{equipo}/plantillas-import/{template}', [App\Http\Controllers\PlantillaImportController::class, 'import'])->name('equipos.plantillas.import.import');
    Route::get('equipos/{equipo}/plantillas-templates', [App\Http\Controllers\PlantillaImportController::class, 'getByFormat'])->name('equipos.plantillas.templates');
    
    // Rutas de jugadores (anidadas en equipos)
    Route::resource('equipos.jugadores', JugadorController::class)->except(['index'])->parameters(['jugadores' => 'jugador']);
    Route::get('equipos/{equipo}/jugadores', [JugadorController::class, 'index'])->name('equipos.jugadores.index');
    Route::post('equipos/{equipo}/jugadores/{jugador}/toggle-status', [JugadorController::class, 'toggleStatus'])->name('equipos.jugadores.toggle-status');
    
    // Rutas de importación de jugadores desde Excel
    Route::get('equipos/{equipo}/jugadores-import', [App\Http\Controllers\ExcelImportController::class, 'index'])->name('equipos.jugadores.import.index');
    Route::get('equipos/{equipo}/jugadores-import/plantilla', [App\Http\Controllers\ExcelImportController::class, 'plantilla'])->name('equipos.jugadores.import.plantilla');
    Route::post('equipos/{equipo}/jugadores-import', [App\Http\Controllers\ExcelImportController::class, 'import'])->name('equipos.jugadores.import.store');
    Route::get('equipos/{equipo}/jugadores-import/{importacion}', [App\Http\Controllers\ExcelImportController::class, 'show'])->name('equipos.jugadores.import.show');
    
    
    // Rutas específicas de plantillas (antes del resource para evitar conflictos)
    Route::get('equipos/{equipo}/plantillas/generate-name', [PlantillaController::class, 'generateName'])->name('equipos.plantillas.generate-name');
    Route::get('plantillas/formation-positions', [PlantillaController::class, 'getFormationPositions'])->name('plantillas.formation-positions');
    
    // Rutas de plantillas (anidadas en equipos)
    Route::resource('equipos.plantillas', PlantillaController::class)->except(['index'])->parameters(['plantillas' => 'plantilla']);
    Route::get('equipos/{equipo}/plantillas', [PlantillaController::class, 'index'])->name('equipos.plantillas.index');
    Route::post('equipos/{equipo}/plantillas/{plantilla}/activate', [PlantillaController::class, 'activate'])->name('equipos.plantillas.activate');
    
});
