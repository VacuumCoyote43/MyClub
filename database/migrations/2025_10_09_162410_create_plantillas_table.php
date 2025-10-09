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
        Schema::create('plantillas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained()->onDelete('cascade');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->enum('formato', ['11', '7', '8'])->default('11');
            $table->json('alineacion'); // JSON con las posiciones y jugadores
            $table->json('suplentes')->nullable(); // JSON con los jugadores suplentes
            $table->date('fecha_partido')->nullable();
            $table->string('rival')->nullable();
            $table->string('competencia')->nullable();
            $table->boolean('activa')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plantillas');
    }
};
