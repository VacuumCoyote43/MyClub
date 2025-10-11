<?php

namespace App\Console\Commands;

use App\Models\Competicion;
use App\Models\Equipo;
use App\Models\User;
use Illuminate\Console\Command;

class GenerateTestCompeticiones extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'competiciones:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar competiciones de prueba para testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generando competiciones de prueba...');

        // Obtener un usuario administrador
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $this->error('No hay usuarios administradores en la base de datos.');
            return;
        }

        // Obtener equipos existentes
        $equipos = Equipo::all();
        if ($equipos->count() < 4) {
            $this->error('Se necesitan al menos 4 equipos para crear competiciones de prueba.');
            return;
        }

        // Crear competiciones de prueba
        $competiciones = [
            [
                'nombre' => 'Liga Local 2025',
                'descripcion' => 'Competición de liga local para equipos de la zona',
                'tipo' => 'liga',
                'formato' => 'todos_contra_todos',
                'max_equipos' => 10,
                'min_equipos' => 4,
                'fecha_inicio' => now()->addDays(7),
                'fecha_fin' => now()->addDays(60),
                'ubicacion' => 'Campo Municipal',
                'reglas' => 'Partidos de 90 minutos, 3 puntos por victoria, 1 por empate',
            ],
            [
                'nombre' => 'Copa de Verano',
                'descripcion' => 'Torneo de eliminación directa',
                'tipo' => 'copa',
                'formato' => 'eliminacion_directa',
                'max_equipos' => 16,
                'min_equipos' => 4,
                'fecha_inicio' => now()->addDays(14),
                'fecha_fin' => now()->addDays(45),
                'ubicacion' => 'Estadio Principal',
                'reglas' => 'Eliminación directa, partidos de 90 minutos',
            ],
            [
                'nombre' => 'Torneo Amistoso',
                'descripcion' => 'Competición amistosa para preparación',
                'tipo' => 'amistoso',
                'formato' => 'grupos',
                'max_equipos' => 8,
                'min_equipos' => 4,
                'fecha_inicio' => now()->addDays(21),
                'fecha_fin' => now()->addDays(35),
                'ubicacion' => 'Centro Deportivo',
                'reglas' => 'Partidos de 60 minutos, sin puntos en la tabla',
            ],
        ];

        foreach ($competiciones as $competicionData) {
            $competicionData['user_id'] = $admin->id;
            $competicion = Competicion::create($competicionData);

            // Inscribir equipos aleatorios
            $equiposParaInscribir = $equipos->random(min(6, $equipos->count()));
            foreach ($equiposParaInscribir as $equipo) {
                $competicion->equipos()->attach($equipo->id, [
                    'activo' => true,
                    'fecha_inscripcion' => now(),
                ]);
            }

            $this->line("✓ Competición creada: {$competicion->nombre} ({$equiposParaInscribir->count()} equipos)");
        }

        $this->info('Competiciones de prueba generadas exitosamente.');
        $this->line('Puedes verlas en: ' . route('admin.competiciones.index'));
    }
}