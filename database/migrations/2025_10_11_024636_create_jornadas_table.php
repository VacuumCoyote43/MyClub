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
        Schema::create('jornadas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competicion_id')->constrained('competiciones')->onDelete('cascade');
            $table->integer('numero');
            $table->string('nombre')->nullable(); // Ej: "Jornada 1", "Cuartos de final"
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->enum('estado', ['pendiente', 'en_curso', 'finalizada'])->default('pendiente');
            $table->text('descripcion')->nullable();
            $table->json('configuracion')->nullable(); // Configuraciones específicas de la jornada
            $table->timestamps();

            $table->unique(['competicion_id', 'numero']);
            $table->index(['competicion_id', 'fecha_inicio']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jornadas');
    }
};