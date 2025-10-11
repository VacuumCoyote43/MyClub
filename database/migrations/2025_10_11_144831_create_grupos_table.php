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
        Schema::create('grupos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competicion_id')->constrained('competiciones')->onDelete('cascade');
            $table->string('nombre'); // A, B, C, etc.
            $table->text('descripcion')->nullable();
            $table->integer('orden')->default(1); // Orden del grupo en la competición
            $table->json('configuracion')->nullable(); // Configuraciones específicas del grupo
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['competicion_id', 'nombre']);
            $table->index(['competicion_id', 'orden']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grupos');
    }
};
