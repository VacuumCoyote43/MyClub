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
        Schema::create('competiciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->enum('tipo', ['liga', 'copa', 'torneo', 'amistoso'])->default('liga');
            $table->enum('formato', ['todos_contra_todos', 'eliminacion_directa', 'grupos', 'mixto'])->default('todos_contra_todos');
            $table->integer('max_equipos')->default(20);
            $table->integer('min_equipos')->default(2);
            $table->boolean('jornadas_generadas')->default(false);
            $table->boolean('activa')->default(true);
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->string('ubicacion')->nullable();
            $table->text('reglas')->nullable();
            $table->json('configuracion')->nullable(); // Configuraciones específicas del formato
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Creador
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competiciones');
    }
};