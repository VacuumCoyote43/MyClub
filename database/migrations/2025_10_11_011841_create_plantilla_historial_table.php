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
        Schema::create('plantilla_historial', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plantilla_id')->constrained()->onDelete('cascade');
            $table->foreignId('partido_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('accion', ['creada', 'activada', 'editada', 'utilizada', 'desactivada', 'eliminada'])->default('creada');
            $table->text('descripcion')->nullable();
            $table->json('datos_anteriores')->nullable(); // Para almacenar datos antes de cambios
            $table->json('datos_nuevos')->nullable(); // Para almacenar datos después de cambios
            $table->timestamp('fecha_accion')->useCurrent();
            $table->timestamps();
            
            $table->index(['plantilla_id', 'fecha_accion']);
            $table->index(['user_id', 'fecha_accion']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plantilla_historial');
    }
};