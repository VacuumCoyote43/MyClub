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
        Schema::create('competicion_equipo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competicion_id')->constrained('competiciones')->onDelete('cascade');
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->integer('posicion')->nullable(); // Posición en la tabla
            $table->integer('partidos_jugados')->default(0);
            $table->integer('partidos_ganados')->default(0);
            $table->integer('partidos_empatados')->default(0);
            $table->integer('partidos_perdidos')->default(0);
            $table->integer('goles_favor')->default(0);
            $table->integer('goles_contra')->default(0);
            $table->integer('diferencia_goles')->default(0);
            $table->integer('puntos')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamp('fecha_inscripcion')->useCurrent();
            $table->timestamps();

            $table->unique(['competicion_id', 'equipo_id']);
            $table->index(['competicion_id', 'posicion']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competicion_equipo');
    }
};