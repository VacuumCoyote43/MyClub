<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ArtisanController;
use App\Http\Controllers\CompeticionController;
use App\Http\Controllers\DatabaseManagerController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\EquipoUsuarioController;
use App\Http\Controllers\JornadaController;
use App\Http\Controllers\JugadorController;
use App\Http\Controllers\PlantillaController;
use App\Http\Controllers\PlantillaHistorialController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return redirect()->route('public.competiciones.index');
});

// Ruta específica para servir archivos de storage
Route::get('/storage/{path}', function ($path) {
    $filePath = $path;
    
    // Verificar que el archivo existe
    if (!Storage::disk('public')->exists($filePath)) {
        abort(404);
    }
    
    $file = Storage::disk('public')->get($filePath);
    $mimeType = Storage::disk('public')->mimeType($filePath);
    
    return response($file, 200, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000',
        'Content-Disposition' => 'inline',
    ]);
})->where('path', '.*');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Rutas públicas para competiciones
Route::prefix('public')->name('public.')->group(function () {
    Route::get('competiciones', [App\Http\Controllers\PublicCompeticionController::class, 'index'])->name('competiciones.index');
    Route::get('competiciones/{competicion}', [App\Http\Controllers\PublicCompeticionController::class, 'show'])->name('competiciones.show');
    Route::get('competiciones/{competicion}/tabla-posiciones', [App\Http\Controllers\PublicCompeticionController::class, 'tablaPosiciones'])->name('competiciones.tabla-posiciones');
    Route::get('competiciones/{competicion}/calendario', [App\Http\Controllers\PublicCompeticionController::class, 'calendario'])->name('competiciones.calendario');
    Route::get('competiciones/{competicion}/partidos/{partido}', [App\Http\Controllers\PublicCompeticionController::class, 'partido'])->name('competiciones.partido');
    Route::get('competiciones/{competicion}/estadisticas', [App\Http\Controllers\PublicCompeticionController::class, 'estadisticas'])->name('competiciones.estadisticas');
    
    // APIs públicas
    Route::get('api/competiciones', [App\Http\Controllers\PublicCompeticionController::class, 'apiIndex'])->name('api.competiciones.index');
    Route::get('api/competiciones/{competicion}', [App\Http\Controllers\PublicCompeticionController::class, 'apiShow'])->name('api.competiciones.show');
});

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
    
    
    
    // Rutas específicas de plantillas (antes del resource para evitar conflictos)
    Route::get('equipos/{equipo}/plantillas/generate-name', [PlantillaController::class, 'generateName'])->name('equipos.plantillas.generate-name');
    Route::get('plantillas/formation-positions', [PlantillaController::class, 'getFormationPositions'])->name('plantillas.formation-positions');
    
    // Rutas de plantillas (anidadas en equipos)
    Route::resource('equipos.plantillas', PlantillaController::class)->except(['index'])->parameters(['plantillas' => 'plantilla']);
    Route::get('equipos/{equipo}/plantillas', [PlantillaController::class, 'index'])->name('equipos.plantillas.index');
    Route::post('equipos/{equipo}/plantillas/{plantilla}/activate', [PlantillaController::class, 'activate'])->name('equipos.plantillas.activate');
    
    // Rutas de historial de plantillas
    Route::get('equipos/{equipo}/plantillas-historial', [PlantillaHistorialController::class, 'index'])->name('equipos.plantillas.historial.index');
    Route::get('equipos/{equipo}/plantillas/{plantilla}/historial', [PlantillaHistorialController::class, 'show'])->name('equipos.plantillas.historial.show');
    Route::get('equipos/{equipo}/plantillas-historial-api', [PlantillaHistorialController::class, 'apiHistorial'])->name('equipos.plantillas.historial.api');
    Route::get('equipos/{equipo}/plantillas-historial-estadisticas', [PlantillaHistorialController::class, 'estadisticas'])->name('equipos.plantillas.historial.estadisticas');
    
    // Rutas de estadísticas
    Route::get('stats/dashboard', [StatsController::class, 'dashboard'])->name('stats.dashboard');
    Route::get('stats/equipo/{equipo}', [StatsController::class, 'equipo'])->name('stats.equipo');
    Route::get('api/stats/posiciones', [StatsController::class, 'apiPosiciones'])->name('api.stats.posiciones');
    Route::get('api/stats/formatos', [StatsController::class, 'apiFormatos'])->name('api.stats.formatos');
    Route::get('api/stats/edad', [StatsController::class, 'apiEdad'])->name('api.stats.edad');
    
    // Rutas de partidos (anidadas en equipos)
    
    // Rutas de usuarios del equipo
    Route::resource('equipos.usuarios', EquipoUsuarioController::class)->except(['index'])->parameters(['usuarios' => 'usuario']);
    Route::get('equipos/{equipo}/usuarios', [EquipoUsuarioController::class, 'index'])->name('equipos.usuarios.index');
    Route::get('api/usuarios/search', [EquipoUsuarioController::class, 'search'])->name('api.usuarios.search');
    
    // Rutas del log viewer (solo para administradores)
    Route::middleware('logviewer')->group(function () {
        Route::get('logs', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@index')->name('logs.index');
        Route::get('logs/{file}', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@show')->name('logs.show');
        Route::get('logs/{file}/download', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@download')->name('logs.download');
        Route::delete('logs/{file}', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@delete')->name('logs.delete');
    });
    
    // Rutas de administración de usuarios (solo para administradores)
    Route::middleware('logviewer')->group(function () {
        Route::get('admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::get('admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
        Route::post('admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::get('admin/users/{user}', [AdminUserController::class, 'show'])->name('admin.users.show');
        Route::get('admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
        Route::put('admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::delete('admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
        Route::post('admin/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle-status');
        Route::get('api/admin/users/search', [AdminUserController::class, 'search'])->name('api.admin.users.search');
        Route::get('api/admin/users/stats', [AdminUserController::class, 'stats'])->name('api.admin.users.stats');
    });
    
        // Rutas del gestor maestro de base de datos (solo para administradores)
        Route::middleware('admin')->group(function () {
            Route::get('admin/database', [DatabaseManagerController::class, 'index'])->name('admin.database.index');
            Route::get('admin/database/{table}', [DatabaseManagerController::class, 'show'])->name('admin.database.show');
            Route::get('admin/database/{table}/create', [DatabaseManagerController::class, 'create'])->name('admin.database.create');
            Route::post('admin/database/{table}', [DatabaseManagerController::class, 'store'])->name('admin.database.store');
            Route::get('admin/database/{table}/{id}/edit', [DatabaseManagerController::class, 'edit'])->name('admin.database.edit');
            Route::put('admin/database/{table}/{id}', [DatabaseManagerController::class, 'update'])->name('admin.database.update');
            Route::delete('admin/database/{table}/{id}', [DatabaseManagerController::class, 'destroy'])->name('admin.database.destroy');
            Route::get('admin/database/{table}/info', [DatabaseManagerController::class, 'tableInfo'])->name('admin.database.table-info');
        });

        // Rutas del panel de comandos Artisan (solo para administradores)
        Route::middleware('admin')->group(function () {
            Route::get('admin/artisan', [ArtisanController::class, 'index'])->name('admin.artisan.index');
            Route::post('admin/artisan/execute', [ArtisanController::class, 'execute'])->name('admin.artisan.execute');
            Route::get('admin/artisan/command/{command}', [ArtisanController::class, 'commandInfo'])->name('admin.artisan.command-info');
            Route::get('admin/artisan/commands', [ArtisanController::class, 'commands'])->name('admin.artisan.commands');
            Route::get('admin/artisan/history', [ArtisanController::class, 'history'])->name('admin.artisan.history');
        });

    // Rutas de competiciones para entrenadores
    Route::middleware('auth')->group(function () {
        Route::get('mis-competiciones', [App\Http\Controllers\EntrenadorCompeticionController::class, 'index'])->name('entrenador.competiciones.index');
        Route::get('mis-competiciones/{competicion}', [App\Http\Controllers\EntrenadorCompeticionController::class, 'show'])->name('entrenador.competiciones.show');
        Route::get('calendario-partidos', [App\Http\Controllers\EntrenadorCompeticionController::class, 'calendario'])->name('entrenador.competiciones.calendario');
        Route::get('api/calendario-eventos', [App\Http\Controllers\EntrenadorCompeticionController::class, 'apiEventos'])->name('entrenador.competiciones.api-eventos');
    });

    // Rutas de competiciones (solo para administradores)
    Route::middleware('admin')->group(function () {
            Route::get('admin/competiciones', [CompeticionController::class, 'index'])->name('admin.competiciones.index');
            Route::get('admin/competiciones/create', [CompeticionController::class, 'create'])->name('admin.competiciones.create');
            Route::post('admin/competiciones', [CompeticionController::class, 'store'])->name('admin.competiciones.store');
            Route::get('admin/competiciones/{competicion}', [CompeticionController::class, 'show'])->name('admin.competiciones.show');
            Route::get('admin/competiciones/{competicion}/edit', [CompeticionController::class, 'edit'])->name('admin.competiciones.edit');
            Route::put('admin/competiciones/{competicion}', [CompeticionController::class, 'update'])->name('admin.competiciones.update');
            Route::delete('admin/competiciones/{competicion}', [CompeticionController::class, 'destroy'])->name('admin.competiciones.destroy');
            Route::get('admin/competiciones/{competicion}/equipos', [CompeticionController::class, 'equipos'])->name('admin.competiciones.equipos');
            Route::post('admin/competiciones/{competicion}/inscribir-equipo', [CompeticionController::class, 'inscribirEquipo'])->name('admin.competiciones.inscribir-equipo');
            Route::delete('admin/competiciones/{competicion}/equipos/{equipo}', [CompeticionController::class, 'desinscribirEquipo'])->name('admin.competiciones.desinscribir-equipo');
            Route::post('admin/competiciones/{competicion}/generar-jornadas', [CompeticionController::class, 'generarJornadas'])->name('admin.competiciones.generar-jornadas');
            Route::post('admin/competiciones/{competicion}/regenerar-jornadas', [CompeticionController::class, 'regenerarJornadas'])->name('admin.competiciones.regenerar-jornadas');
            Route::delete('admin/competiciones/{competicion}/limpiar-jornadas', [CompeticionController::class, 'limpiarJornadas'])->name('admin.competiciones.limpiar-jornadas');
            Route::post('admin/competiciones/{competicion}/partidos/{partido}/actualizar-resultado', [CompeticionController::class, 'actualizarResultado'])->name('admin.competiciones.actualizar-resultado');
            
            // Rutas de grupos
            Route::get('admin/competiciones/{competicion}/grupos', [CompeticionController::class, 'grupos'])->name('admin.competiciones.grupos');
            Route::post('admin/competiciones/{competicion}/grupos', [CompeticionController::class, 'crearGrupo'])->name('admin.competiciones.crear-grupo');
            Route::post('admin/competiciones/{competicion}/grupos/{grupo}/asignar-equipo', [CompeticionController::class, 'asignarEquipoAGrupo'])->name('admin.competiciones.asignar-equipo-grupo');
            Route::delete('admin/competiciones/{competicion}/grupos/{grupo}/equipos/{equipo}', [CompeticionController::class, 'removerEquipoDeGrupo'])->name('admin.competiciones.remover-equipo-grupo');
            
            // Rutas de gestión manual de jornadas
            Route::get('admin/competiciones/{competicion}/jornadas-manual', [CompeticionController::class, 'jornadasManual'])->name('admin.competiciones.jornadas-manual');
            Route::post('admin/competiciones/{competicion}/jornadas-manual', [CompeticionController::class, 'crearJornadaManual'])->name('admin.competiciones.crear-jornada-manual');
            Route::post('admin/competiciones/{competicion}/jornadas-manual/{jornada}/partidos', [CompeticionController::class, 'crearPartidoManual'])->name('admin.competiciones.crear-partido-manual');
            Route::delete('admin/competiciones/{competicion}/jornadas-manual/{jornada}', [CompeticionController::class, 'eliminarJornada'])->name('admin.competiciones.eliminar-jornada');
            Route::delete('admin/competiciones/{competicion}/partidos/{partido}', [CompeticionController::class, 'eliminarPartido'])->name('admin.competiciones.eliminar-partido');
            Route::put('admin/competiciones/{competicion}/jornadas-manual/{jornada}', [CompeticionController::class, 'editarJornada'])->name('admin.competiciones.editar-jornada');
            Route::put('admin/competiciones/{competicion}/partidos-manual/{partido}', [CompeticionController::class, 'editarPartido'])->name('admin.competiciones.editar-partido');
        });

        // Rutas de jornadas (solo para administradores)
        Route::middleware('admin')->group(function () {
            Route::get('admin/competiciones/{competicion}/jornadas', [JornadaController::class, 'index'])->name('admin.competiciones.jornadas.index');
            Route::get('admin/competiciones/{competicion}/jornadas/create', [JornadaController::class, 'create'])->name('admin.competiciones.jornadas.create');
            Route::post('admin/competiciones/{competicion}/jornadas', [JornadaController::class, 'store'])->name('admin.competiciones.jornadas.store');
            Route::get('admin/competiciones/{competicion}/jornadas/{jornada}', [JornadaController::class, 'show'])->name('admin.competiciones.jornadas.show');
            Route::get('admin/competiciones/{competicion}/jornadas/{jornada}/edit', [JornadaController::class, 'edit'])->name('admin.competiciones.jornadas.edit');
            Route::put('admin/competiciones/{competicion}/jornadas/{jornada}', [JornadaController::class, 'update'])->name('admin.competiciones.jornadas.update');
            Route::delete('admin/competiciones/{competicion}/jornadas/{jornada}', [JornadaController::class, 'destroy'])->name('admin.competiciones.jornadas.destroy');
            Route::get('admin/competiciones/{competicion}/jornadas/{jornada}/crear-partido', [JornadaController::class, 'crearPartido'])->name('admin.jornadas.crear-partido');
            Route::post('admin/competiciones/{competicion}/jornadas/{jornada}/partidos', [JornadaController::class, 'storePartido'])->name('admin.jornadas.store-partido');
            Route::post('admin/competiciones/{competicion}/jornadas/{jornada}/marcar-en-curso', [JornadaController::class, 'marcarEnCurso'])->name('admin.jornadas.marcar-en-curso');
            Route::post('admin/competiciones/{competicion}/jornadas/{jornada}/marcar-finalizada', [JornadaController::class, 'marcarFinalizada'])->name('admin.jornadas.marcar-finalizada');
            Route::post('admin/competiciones/{competicion}/jornadas/{jornada}/duplicar', [JornadaController::class, 'duplicar'])->name('admin.jornadas.duplicar');
            Route::post('admin/competiciones/{competicion}/jornadas/reordenar', [JornadaController::class, 'reordenar'])->name('admin.jornadas.reordenar');
        });
    
});
