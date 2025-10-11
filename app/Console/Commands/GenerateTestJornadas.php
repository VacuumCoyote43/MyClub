<?php

namespace App\Console\Commands;

use App\Models\Competicion;
use App\Models\Jornada;
use App\Models\PartidoCompeticion;
use Illuminate\Console\Command;

class GenerateTestJornadas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jornadas:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar jornadas de prueba para testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generando jornadas de prueba...');

        $competicion = Competicion::first();
        if (!$competicion) {
            $this->error('No hay competiciones en la base de datos.');
            return;
        }

        $this->line("Competición: {$competicion->nombre}");
        $this->line("Equipos inscritos: {$competicion->equipos->count()}");
        $this->line("Puede generar jornadas: " . ($competicion->puedeGenerarJornadas() ? 'Sí' : 'No'));
        $this->line("Jornadas generadas: " . ($competicion->jornadas_generadas ? 'Sí' : 'No'));

        if (!$competicion->puedeGenerarJornadas()) {
            $this->error('No se pueden generar jornadas para esta competición.');
            return;
        }

        if ($competicion->jornadas_generadas) {
            $this->warn('Las jornadas ya han sido generadas para esta competición.');
            return;
        }

        // Generar jornadas automáticamente
        $competicion->update(['jornadas_generadas' => true]);
        
        $equipos = $competicion->equiposActivos()->get();
        $numEquipos = $equipos->count();
        
        if ($competicion->formato === 'todos_contra_todos') {
            $this->generarJornadasTodosContraTodos($competicion, $equipos);
        } elseif ($competicion->formato === 'eliminacion_directa') {
            $this->generarJornadasEliminacionDirecta($competicion, $equipos);
        }

        $this->info('Jornadas generadas exitosamente.');
        $this->line('Total de jornadas: ' . $competicion->jornadas()->count());
        $this->line('Total de partidos: ' . $competicion->partidos()->count());
    }

    private function generarJornadasTodosContraTodos($competicion, $equipos)
    {
        $numEquipos = $equipos->count();
        $numJornadas = $numEquipos - 1;
        
        for ($i = 1; $i <= $numJornadas; $i++) {
            $fechaInicio = $competicion->fecha_inicio ? 
                $competicion->fecha_inicio->addDays(($i - 1) * 7) : 
                now()->addDays(($i - 1) * 7);
            
            $fechaFin = $fechaInicio->copy()->addDays(6);
            
            $jornada = Jornada::create([
                'competicion_id' => $competicion->id,
                'numero' => $i,
                'nombre' => "Jornada {$i}",
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'estado' => 'pendiente',
            ]);
            
            $this->generarPartidosJornada($jornada, $equipos, $i);
            $this->line("✓ Jornada {$i} creada con " . $jornada->partidos()->count() . " partidos");
        }
    }

    private function generarJornadasEliminacionDirecta($competicion, $equipos)
    {
        $numEquipos = $equipos->count();
        $numJornadas = ceil(log($numEquipos, 2));
        
        $nombresJornadas = [
            1 => 'Final',
            2 => 'Semifinales',
            3 => 'Cuartos de final',
            4 => 'Octavos de final',
            5 => 'Dieciseisavos de final',
        ];
        
        for ($i = 1; $i <= $numJornadas; $i++) {
            $fechaInicio = $competicion->fecha_inicio ? 
                $competicion->fecha_inicio->addDays(($i - 1) * 7) : 
                now()->addDays(($i - 1) * 7);
            
            $fechaFin = $fechaInicio->copy()->addDays(6);
            
            $nombreJornada = $nombresJornadas[$i] ?? "Jornada {$i}";
            
            $jornada = Jornada::create([
                'competicion_id' => $competicion->id,
                'numero' => $i,
                'nombre' => $nombreJornada,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'estado' => 'pendiente',
            ]);
            
            $this->line("✓ Jornada {$i} ({$nombreJornada}) creada");
        }
    }

    private function generarPartidosJornada($jornada, $equipos, $numeroJornada)
    {
        $equiposArray = $equipos->toArray();
        $numEquipos = count($equiposArray);
        
        // Algoritmo de round-robin para generar partidos
        for ($i = 0; $i < $numEquipos / 2; $i++) {
            $local = $equiposArray[$i];
            $visitante = $equiposArray[$numEquipos - 1 - $i];
            
            PartidoCompeticion::create([
                'competicion_id' => $jornada->competicion_id,
                'jornada_id' => $jornada->id,
                'equipo_local_id' => $local['id'],
                'equipo_visitante_id' => $visitante['id'],
                'fecha_hora' => $jornada->fecha_inicio->addHours(15), // 3 PM por defecto
                'estado' => 'pendiente',
            ]);
        }
    }
}