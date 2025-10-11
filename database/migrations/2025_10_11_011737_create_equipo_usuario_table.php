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
        Schema::create('equipo_usuario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['propietario', 'entrenador', 'asistente', 'jugador', 'invitado'])->default('invitado');
            $table->boolean('can_edit')->default(false);
            $table->boolean('can_delete')->default(false);
            $table->boolean('can_add_players')->default(false);
            $table->boolean('can_add_lineups')->default(false);
            $table->boolean('can_add_matches')->default(false);
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamps();
            
            $table->unique(['equipo_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipo_usuario');
    }
};