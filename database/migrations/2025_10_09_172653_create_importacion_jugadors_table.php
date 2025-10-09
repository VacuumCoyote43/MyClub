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
        Schema::create('importacion_jugadors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('archivo_nombre');
            $table->string('archivo_ruta');
            $table->integer('total_filas')->default(0);
            $table->integer('filas_procesadas')->default(0);
            $table->integer('jugadores_creados')->default(0);
            $table->integer('errores')->default(0);
            $table->json('errores_detalle')->nullable();
            $table->enum('estado', ['procesando', 'completado', 'error'])->default('procesando');
            $table->timestamp('fecha_finalizacion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('importacion_jugadors');
    }
};
