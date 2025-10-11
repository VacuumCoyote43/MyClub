<?php

namespace App\Console\Commands;

use App\Models\Equipo;
use App\Models\Partido;
use App\Models\Plantilla;
use Illuminate\Console\Command;
use Carbon\Carbon;

class GenerateTestPartidos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'partidos:test {--equipo= : ID del equipo para crear partidos}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar partidos de prueba para testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $equipoId = $this->option('equipo');
        
        if ($equipoId) {
            $equipo = Equipo::find($equipoId);
            if (!$equipo) {
                $this->error("No se encontró el equipo con ID: {$equipoId}");
                return;
            }
        } else {
            $equipo = Equipo::first();
            if (!$equipo) {
                $this->error('No hay equipos en la base de datos. Crea un equipo primero.');
                return;
            }
        }

        $this->info("Generando partidos de prueba para: {$equipo->nombre}");

        // Obtener plantillas del equipo
        $plantillas = $equipo->plantillas;
        $plantillaId = $plantillas->isNotEmpty() ? $plantillas->first()->id : null;

        // Partidos de prueba
        $partidos = [
            [
                'titulo' => 'Partido de Liga vs Real Madrid',
                'descripcion' => 'Partido importante de liga contra el Real Madrid',
                'fecha_hora' => Carbon::now()->addDays(3)->setTime(20, 0),
                'rival' => 'Real Madrid',
                'competencia' => 'Liga Española',
                'lugar' => 'Estadio Santiago Bernabéu',
                'tipo' => 'liga',
                'estado' => 'programado',
                'plantilla_id' => $plantillaId,
            ],
            [
                'titulo' => 'Amistoso vs Barcelona',
                'descripcion' => 'Partido amistoso de preparación',
                'fecha_hora' => Carbon::now()->addDays(7)->setTime(18, 30),
                'rival' => 'Barcelona',
                'competencia' => 'Amistoso',
                'lugar' => 'Camp Nou',
                'tipo' => 'amistoso',
                'estado' => 'programado',
                'plantilla_id' => $plantillaId,
            ],
            [
                'titulo' => 'Copa del Rey - Octavos',
                'descripcion' => 'Partido de Copa del Rey en octavos de final',
                'fecha_hora' => Carbon::now()->addDays(14)->setTime(21, 0),
                'rival' => 'Atlético de Madrid',
                'competencia' => 'Copa del Rey',
                'lugar' => 'Wanda Metropolitano',
                'tipo' => 'copa',
                'estado' => 'programado',
                'plantilla_id' => $plantillaId,
            ],
            [
                'titulo' => 'Entrenamiento Técnico',
                'descripcion' => 'Sesión de entrenamiento técnico',
                'fecha_hora' => Carbon::now()->addDays(1)->setTime(10, 0),
                'rival' => null,
                'competencia' => null,
                'lugar' => 'Campo de Entrenamiento',
                'tipo' => 'entrenamiento',
                'estado' => 'programado',
                'plantilla_id' => null,
            ],
            [
                'titulo' => 'Partido Finalizado vs Valencia',
                'descripcion' => 'Partido ya jugado contra Valencia',
                'fecha_hora' => Carbon::now()->subDays(5)->setTime(20, 0),
                'rival' => 'Valencia',
                'competencia' => 'Liga Española',
                'lugar' => 'Mestalla',
                'tipo' => 'liga',
                'estado' => 'finalizado',
                'goles_favor' => 2,
                'goles_contra' => 1,
                'plantilla_id' => $plantillaId,
            ],
            [
                'titulo' => 'Partido Cancelado vs Sevilla',
                'descripcion' => 'Partido cancelado por mal tiempo',
                'fecha_hora' => Carbon::now()->subDays(2)->setTime(19, 0),
                'rival' => 'Sevilla',
                'competencia' => 'Liga Española',
                'lugar' => 'Ramón Sánchez-Pizjuán',
                'tipo' => 'liga',
                'estado' => 'cancelado',
                'plantilla_id' => $plantillaId,
            ],
        ];

        $created = 0;
        foreach ($partidos as $partidoData) {
            $partidoData['equipo_id'] = $equipo->id;
            
            $partido = Partido::create($partidoData);
            $created++;
            
            $this->line("✓ Creado: {$partido->titulo} - {$partido->fecha_hora->format('d/m/Y H:i')}");
        }

        $this->info("Se crearon {$created} partidos de prueba.");
        $this->line("Puedes verlos en: " . route('equipos.partidos.index', $equipo));
        $this->line("Calendario: " . route('equipos.partidos.calendario', $equipo));
    }
}