<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Primero, hacer campos nullable temporalmente para la migración
        Schema::table('partidos_competicion', function (Blueprint $table) {
            $table->foreignId('competicion_id')->nullable()->change();
            $table->foreignId('jornada_id')->nullable()->change();
            $table->foreignId('equipo_visitante_id')->nullable()->change();
        });

        // Añadir campos faltantes a partidos_competicion para unificar funcionalidad
        Schema::table('partidos_competicion', function (Blueprint $table) {
            // Campos de partidos que no existen en partidos_competicion
            $table->string('titulo')->nullable()->after('nombre'); // Para compatibilidad con titulo
            $table->string('rival')->nullable()->after('titulo'); // Para partidos amistosos sin equipo específico
            $table->string('competencia')->nullable()->after('rival'); // Para identificar tipo de competición
            $table->enum('tipo', ['amistoso', 'liga', 'copa', 'torneo', 'entrenamiento'])->default('liga')->after('competencia');
            $table->integer('goles_favor')->nullable()->after('goles_local'); // Para compatibilidad
            $table->integer('goles_contra')->nullable()->after('goles_visitante'); // Para compatibilidad
            $table->foreignId('plantilla_id')->nullable()->constrained('plantillas')->onDelete('set null')->after('observaciones');
            
            // Renombrar campos para mayor claridad
            $table->renameColumn('ubicacion', 'lugar'); // Para compatibilidad con lugar
            
            // Añadir índices adicionales
            $table->index(['tipo']);
            $table->index(['plantilla_id']);
        });

        // Migrar datos de partidos a partidos_competicion
        $this->migratePartidosData();

        // Eliminar foreign key constraint de plantilla_historial
        Schema::table('plantilla_historial', function (Blueprint $table) {
            $table->dropForeign(['partido_id']);
        });

        // Eliminar la tabla partidos
        Schema::dropIfExists('partidos');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recrear tabla partidos
        Schema::create('partidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained()->onDelete('cascade');
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->datetime('fecha_hora');
            $table->string('rival')->nullable();
            $table->string('competencia')->nullable();
            $table->string('lugar')->nullable();
            $table->enum('tipo', ['amistoso', 'liga', 'copa', 'torneo', 'entrenamiento'])->default('amistoso');
            $table->enum('estado', ['programado', 'en_curso', 'finalizado', 'cancelado'])->default('programado');
            $table->integer('goles_favor')->nullable();
            $table->integer('goles_contra')->nullable();
            $table->text('observaciones')->nullable();
            $table->foreignId('plantilla_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });

        // Migrar datos de vuelta (solo partidos que no tienen competición)
        $this->migrateBackPartidosData();

        // Recrear foreign key constraint de plantilla_historial
        Schema::table('plantilla_historial', function (Blueprint $table) {
            $table->foreignId('partido_id')->nullable()->constrained()->onDelete('set null');
        });

        // Revertir cambios en partidos_competicion
        Schema::table('partidos_competicion', function (Blueprint $table) {
            $table->dropColumn([
                'titulo', 'rival', 'competencia', 'tipo', 
                'goles_favor', 'goles_contra', 'plantilla_id'
            ]);
            $table->renameColumn('lugar', 'ubicacion');
            $table->dropIndex(['tipo']);
            $table->dropIndex(['plantilla_id']);
        });
    }

    /**
     * Migrar datos de partidos a partidos_competicion
     */
    private function migratePartidosData(): void
    {
        // Obtener todos los partidos existentes
        $partidos = DB::table('partidos')->get();

        foreach ($partidos as $partido) {
            // Determinar competición y jornada basado en el tipo
            $competicionId = null;
            $jornadaId = null;

            if ($partido->tipo === 'liga' || $partido->tipo === 'copa' || $partido->tipo === 'torneo') {
                // Buscar competición activa del mismo tipo
                $competicion = DB::table('competiciones')
                    ->where('tipo', $partido->tipo)
                    ->where('activa', true)
                    ->first();
                
                if ($competicion) {
                    $competicionId = $competicion->id;
                    
                    // Buscar o crear jornada
                    $jornada = DB::table('jornadas')
                        ->where('competicion_id', $competicionId)
                        ->where('fecha_inicio', '<=', $partido->fecha_hora)
                        ->where('fecha_fin', '>=', $partido->fecha_hora)
                        ->first();
                    
                    if (!$jornada) {
                        // Buscar el siguiente número de jornada disponible
                        $maxNumero = DB::table('jornadas')
                            ->where('competicion_id', $competicionId)
                            ->max('numero') ?? 0;
                        
                        // Crear jornada automática
                        $jornadaId = DB::table('jornadas')->insertGetId([
                            'competicion_id' => $competicionId,
                            'numero' => $maxNumero + 1,
                            'nombre' => 'Jornada Automática',
                            'fecha_inicio' => $partido->fecha_hora,
                            'fecha_fin' => $partido->fecha_hora,
                            'estado' => 'pendiente',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $jornadaId = $jornada->id;
                    }
                }
            }

            // Determinar equipos local y visitante
            $equipoLocalId = $partido->equipo_id;
            $equipoVisitanteId = null;

            if ($partido->rival) {
                // Buscar equipo rival por nombre
                $rival = DB::table('equipos')
                    ->where('nombre', 'LIKE', '%' . $partido->rival . '%')
                    ->first();
                
                if ($rival) {
                    $equipoVisitanteId = $rival->id;
                } else {
                    // Crear equipo ficticio para rivales externos
                    $equipoVisitanteId = DB::table('equipos')->insertGetId([
                        'user_id' => $partido->equipo_id, // Usar el mismo propietario
                        'nombre' => $partido->rival,
                        'descripcion' => 'Equipo rival externo',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // Mapear estados
            $estado = match($partido->estado) {
                'programado' => 'pendiente',
                'en_curso' => 'pendiente',
                'finalizado' => 'jugado',
                'cancelado' => 'cancelado',
                default => 'pendiente'
            };

            // Insertar en partidos_competicion
            DB::table('partidos_competicion')->insert([
                'competicion_id' => $competicionId,
                'jornada_id' => $jornadaId,
                'equipo_local_id' => $equipoLocalId,
                'equipo_visitante_id' => $equipoVisitanteId,
                'nombre' => $partido->titulo,
                'titulo' => $partido->titulo,
                'descripcion' => $partido->descripcion,
                'fecha_hora' => $partido->fecha_hora,
                'lugar' => $partido->lugar,
                'estado' => $estado,
                'goles_local' => $partido->goles_favor,
                'goles_visitante' => $partido->goles_contra,
                'observaciones' => $partido->observaciones,
                'plantilla_id' => $partido->plantilla_id,
                'rival' => $partido->rival,
                'competencia' => $partido->competencia,
                'tipo' => $partido->tipo,
                'goles_favor' => $partido->goles_favor,
                'goles_contra' => $partido->goles_contra,
                'created_at' => $partido->created_at,
                'updated_at' => $partido->updated_at,
            ]);
        }
    }

    /**
     * Migrar datos de vuelta (solo partidos sin competición)
     */
    private function migrateBackPartidosData(): void
    {
        // Obtener partidos sin competición
        $partidosSinCompeticion = DB::table('partidos_competicion')
            ->whereNull('competicion_id')
            ->get();

        foreach ($partidosSinCompeticion as $partido) {
            DB::table('partidos')->insert([
                'equipo_id' => $partido->equipo_local_id,
                'titulo' => $partido->titulo ?? $partido->nombre,
                'descripcion' => $partido->descripcion,
                'fecha_hora' => $partido->fecha_hora,
                'rival' => $partido->rival,
                'competencia' => $partido->competencia,
                'lugar' => $partido->lugar,
                'tipo' => $partido->tipo,
                'estado' => match($partido->estado) {
                    'pendiente' => 'programado',
                    'jugado' => 'finalizado',
                    'cancelado' => 'cancelado',
                    'aplazado' => 'programado',
                    default => 'programado'
                },
                'goles_favor' => $partido->goles_favor ?? $partido->goles_local,
                'goles_contra' => $partido->goles_contra ?? $partido->goles_visitante,
                'observaciones' => $partido->observaciones,
                'plantilla_id' => $partido->plantilla_id,
                'created_at' => $partido->created_at,
                'updated_at' => $partido->updated_at,
            ]);
        }
    }
};