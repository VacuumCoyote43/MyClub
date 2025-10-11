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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partidos');
    }
};