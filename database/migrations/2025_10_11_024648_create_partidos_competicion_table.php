<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('partidos_competicion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competicion_id')->constrained('competiciones')->onDelete('cascade');
            $table->foreignId('jornada_id')->constrained('jornadas')->onDelete('cascade');
            $table->foreignId('equipo_local_id')->constrained('equipos')->onDelete('cascade');
            $table->foreignId('equipo_visitante_id')->constrained('equipos')->onDelete('cascade');
            $table->string('nombre')->nullable(); // Ej: "Final", "Semifinal"
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha_hora');
            $table->string('ubicacion')->nullable();
            $table->enum('estado', ['pendiente', 'jugado', 'cancelado', 'aplazado'])->default('pendiente');
            $table->integer('goles_local')->nullable();
            $table->integer('goles_visitante')->nullable();
            $table->text('observaciones')->nullable();
            $table->json('estadisticas')->nullable(); // Estadísticas adicionales del partido
            $table->timestamps();

            $table->index(['competicion_id', 'jornada_id']);
            $table->index(['fecha_hora']);
            $table->index(['estado']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partidos_competicion');
    }
};