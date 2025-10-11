<?php

namespace App\Console\Commands;

use App\Models\Equipo;
use App\Models\User;
use Illuminate\Console\Command;

class GenerateTestEquipos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'equipos:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar equipos de prueba para testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generando equipos de prueba...');

        // Obtener un usuario entrenador
        $entrenador = User::where('role', 'entrenador')->first();
        if (!$entrenador) {
            $this->error('No hay usuarios entrenadores en la base de datos.');
            return;
        }

        $equipos = [
            ['nombre' => 'Real Madrid CF', 'descripcion' => 'Equipo de fútbol profesional'],
            ['nombre' => 'FC Barcelona', 'descripcion' => 'Club de fútbol catalán'],
            ['nombre' => 'Atlético de Madrid', 'descripcion' => 'Equipo madrileño'],
            ['nombre' => 'Valencia CF', 'descripcion' => 'Club valenciano'],
            ['nombre' => 'Sevilla FC', 'descripcion' => 'Equipo sevillano'],
            ['nombre' => 'Real Sociedad', 'descripcion' => 'Club de San Sebastián'],
            ['nombre' => 'Athletic Club', 'descripcion' => 'Club bilbaíno'],
            ['nombre' => 'Villarreal CF', 'descripcion' => 'Club castellonense'],
        ];

        foreach ($equipos as $equipoData) {
            $equipoData['user_id'] = $entrenador->id;
            $equipo = Equipo::create($equipoData);
            $this->line("✓ Equipo creado: {$equipo->nombre}");
        }

        $this->info('Equipos de prueba generados exitosamente.');
        $this->line('Total de equipos: ' . Equipo::count());
    }
}