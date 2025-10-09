<?php

namespace Database\Seeders;

use App\Models\PlantillaTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlantillaTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            // PLANTILLA 11 JUGADORES - GENERAL
            [
                'nombre' => 'Plantilla Base 11v11',
                'descripcion' => 'Plantilla estándar para fútbol 11 con formación 4-4-2',
                'formato' => '11',
                'categoria' => 'general',
                'jugadores' => [
                    // Porteros
                    ['nombre' => 'Portero', 'apellido' => 'Principal', 'posicion' => 'Portero', 'numero_camiseta' => 1, 'fecha_nacimiento' => '1995-01-01', 'nacionalidad' => 'España', 'altura' => 1.85, 'peso' => 80.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Portero', 'apellido' => 'Suplente', 'posicion' => 'Portero', 'numero_camiseta' => 13, 'fecha_nacimiento' => '1996-01-01', 'nacionalidad' => 'España', 'altura' => 1.82, 'peso' => 78.0, 'pie_dominante' => 'Derecho'],
                    
                    // Defensas
                    ['nombre' => 'Lateral', 'apellido' => 'Derecho', 'posicion' => 'Defensa', 'numero_camiseta' => 2, 'fecha_nacimiento' => '1994-01-01', 'nacionalidad' => 'España', 'altura' => 1.78, 'peso' => 75.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Central', 'apellido' => 'Derecho', 'posicion' => 'Defensa', 'numero_camiseta' => 3, 'fecha_nacimiento' => '1993-01-01', 'nacionalidad' => 'España', 'altura' => 1.85, 'peso' => 82.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Central', 'apellido' => 'Izquierdo', 'posicion' => 'Defensa', 'numero_camiseta' => 4, 'fecha_nacimiento' => '1992-01-01', 'nacionalidad' => 'España', 'altura' => 1.83, 'peso' => 80.0, 'pie_dominante' => 'Izquierdo'],
                    ['nombre' => 'Lateral', 'apellido' => 'Izquierdo', 'posicion' => 'Defensa', 'numero_camiseta' => 5, 'fecha_nacimiento' => '1995-01-01', 'nacionalidad' => 'España', 'altura' => 1.76, 'peso' => 72.0, 'pie_dominante' => 'Izquierdo'],
                    
                    // Mediocampistas
                    ['nombre' => 'Mediocampista', 'apellido' => 'Defensivo', 'posicion' => 'Mediocampista', 'numero_camiseta' => 6, 'fecha_nacimiento' => '1991-01-01', 'nacionalidad' => 'España', 'altura' => 1.80, 'peso' => 78.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Mediocampista', 'apellido' => 'Central', 'posicion' => 'Mediocampista', 'numero_camiseta' => 8, 'fecha_nacimiento' => '1990-01-01', 'nacionalidad' => 'España', 'altura' => 1.82, 'peso' => 76.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Mediocampista', 'apellido' => 'Izquierdo', 'posicion' => 'Mediocampista', 'numero_camiseta' => 10, 'fecha_nacimiento' => '1989-01-01', 'nacionalidad' => 'España', 'altura' => 1.75, 'peso' => 70.0, 'pie_dominante' => 'Izquierdo'],
                    ['nombre' => 'Mediocampista', 'apellido' => 'Derecho', 'posicion' => 'Mediocampista', 'numero_camiseta' => 11, 'fecha_nacimiento' => '1994-01-01', 'nacionalidad' => 'España', 'altura' => 1.77, 'peso' => 74.0, 'pie_dominante' => 'Derecho'],
                    
                    // Delanteros
                    ['nombre' => 'Delantero', 'apellido' => 'Centro', 'posicion' => 'Delantero', 'numero_camiseta' => 9, 'fecha_nacimiento' => '1988-01-01', 'nacionalidad' => 'España', 'altura' => 1.84, 'peso' => 85.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Delantero', 'apellido' => 'Segundo', 'posicion' => 'Delantero', 'numero_camiseta' => 7, 'fecha_nacimiento' => '1993-01-01', 'nacionalidad' => 'España', 'altura' => 1.79, 'peso' => 77.0, 'pie_dominante' => 'Izquierdo'],
                ],
                'alineacion' => [
                    'formacion' => '4-4-2',
                    'titulares' => [1, 2, 3, 4, 5, 6, 8, 10, 11, 9, 7],
                    'suplentes' => [13]
                ],
                'activo' => true
            ],

            // PLANTILLA 7 JUGADORES - GENERAL
            [
                'nombre' => 'Plantilla Base 7v7',
                'descripcion' => 'Plantilla estándar para fútbol 7 con formación 2-3-1',
                'formato' => '7',
                'categoria' => 'general',
                'jugadores' => [
                    // Portero
                    ['nombre' => 'Portero', 'apellido' => 'Principal', 'posicion' => 'Portero', 'numero_camiseta' => 1, 'fecha_nacimiento' => '1995-01-01', 'nacionalidad' => 'España', 'altura' => 1.80, 'peso' => 75.0, 'pie_dominante' => 'Derecho'],
                    
                    // Defensas
                    ['nombre' => 'Defensa', 'apellido' => 'Derecho', 'posicion' => 'Defensa', 'numero_camiseta' => 2, 'fecha_nacimiento' => '1994-01-01', 'nacionalidad' => 'España', 'altura' => 1.75, 'peso' => 70.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Defensa', 'apellido' => 'Izquierdo', 'posicion' => 'Defensa', 'numero_camiseta' => 3, 'fecha_nacimiento' => '1993-01-01', 'nacionalidad' => 'España', 'altura' => 1.78, 'peso' => 72.0, 'pie_dominante' => 'Izquierdo'],
                    
                    // Mediocampistas
                    ['nombre' => 'Mediocampista', 'apellido' => 'Central', 'posicion' => 'Mediocampista', 'numero_camiseta' => 6, 'fecha_nacimiento' => '1992-01-01', 'nacionalidad' => 'España', 'altura' => 1.80, 'peso' => 75.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Mediocampista', 'apellido' => 'Izquierdo', 'posicion' => 'Mediocampista', 'numero_camiseta' => 8, 'fecha_nacimiento' => '1991-01-01', 'nacionalidad' => 'España', 'altura' => 1.77, 'peso' => 73.0, 'pie_dominante' => 'Izquierdo'],
                    ['nombre' => 'Mediocampista', 'apellido' => 'Derecho', 'posicion' => 'Mediocampista', 'numero_camiseta' => 10, 'fecha_nacimiento' => '1990-01-01', 'nacionalidad' => 'España', 'altura' => 1.76, 'peso' => 71.0, 'pie_dominante' => 'Derecho'],
                    
                    // Delantero
                    ['nombre' => 'Delantero', 'apellido' => 'Centro', 'posicion' => 'Delantero', 'numero_camiseta' => 9, 'fecha_nacimiento' => '1989-01-01', 'nacionalidad' => 'España', 'altura' => 1.82, 'peso' => 80.0, 'pie_dominante' => 'Derecho'],
                ],
                'alineacion' => [
                    'formacion' => '2-3-1',
                    'titulares' => [1, 2, 3, 6, 8, 10, 9],
                    'suplentes' => []
                ],
                'activo' => true
            ],

            // PLANTILLA 8 JUGADORES - GENERAL
            [
                'nombre' => 'Plantilla Base 8v8',
                'descripcion' => 'Plantilla estándar para fútbol 8 con formación 3-3-1',
                'formato' => '8',
                'categoria' => 'general',
                'jugadores' => [
                    // Portero
                    ['nombre' => 'Portero', 'apellido' => 'Principal', 'posicion' => 'Portero', 'numero_camiseta' => 1, 'fecha_nacimiento' => '1995-01-01', 'nacionalidad' => 'España', 'altura' => 1.82, 'peso' => 78.0, 'pie_dominante' => 'Derecho'],
                    
                    // Defensas
                    ['nombre' => 'Defensa', 'apellido' => 'Derecho', 'posicion' => 'Defensa', 'numero_camiseta' => 2, 'fecha_nacimiento' => '1994-01-01', 'nacionalidad' => 'España', 'altura' => 1.78, 'peso' => 75.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Defensa', 'apellido' => 'Central', 'posicion' => 'Defensa', 'numero_camiseta' => 3, 'fecha_nacimiento' => '1993-01-01', 'nacionalidad' => 'España', 'altura' => 1.85, 'peso' => 82.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Defensa', 'apellido' => 'Izquierdo', 'posicion' => 'Defensa', 'numero_camiseta' => 4, 'fecha_nacimiento' => '1992-01-01', 'nacionalidad' => 'España', 'altura' => 1.80, 'peso' => 77.0, 'pie_dominante' => 'Izquierdo'],
                    
                    // Mediocampistas
                    ['nombre' => 'Mediocampista', 'apellido' => 'Defensivo', 'posicion' => 'Mediocampista', 'numero_camiseta' => 6, 'fecha_nacimiento' => '1991-01-01', 'nacionalidad' => 'España', 'altura' => 1.82, 'peso' => 80.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Mediocampista', 'apellido' => 'Central', 'posicion' => 'Mediocampista', 'numero_camiseta' => 8, 'fecha_nacimiento' => '1990-01-01', 'nacionalidad' => 'España', 'altura' => 1.79, 'peso' => 76.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Mediocampista', 'apellido' => 'Ofensivo', 'posicion' => 'Mediocampista', 'numero_camiseta' => 10, 'fecha_nacimiento' => '1989-01-01', 'nacionalidad' => 'España', 'altura' => 1.77, 'peso' => 74.0, 'pie_dominante' => 'Izquierdo'],
                    
                    // Delantero
                    ['nombre' => 'Delantero', 'apellido' => 'Centro', 'posicion' => 'Delantero', 'numero_camiseta' => 9, 'fecha_nacimiento' => '1988-01-01', 'nacionalidad' => 'España', 'altura' => 1.84, 'peso' => 85.0, 'pie_dominante' => 'Derecho'],
                ],
                'alineacion' => [
                    'formacion' => '3-3-1',
                    'titulares' => [1, 2, 3, 4, 6, 8, 10, 9],
                    'suplentes' => []
                ],
                'activo' => true
            ],

            // PLANTILLA JUVENIL 11 JUGADORES
            [
                'nombre' => 'Plantilla Juvenil 11v11',
                'descripcion' => 'Plantilla específica para categoría juvenil con jugadores más jóvenes',
                'formato' => '11',
                'categoria' => 'juvenil',
                'jugadores' => [
                    // Porteros
                    ['nombre' => 'Portero', 'apellido' => 'Juvenil', 'posicion' => 'Portero', 'numero_camiseta' => 1, 'fecha_nacimiento' => '2005-01-01', 'nacionalidad' => 'España', 'altura' => 1.80, 'peso' => 70.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Portero', 'apellido' => 'Suplente', 'posicion' => 'Portero', 'numero_camiseta' => 13, 'fecha_nacimiento' => '2006-01-01', 'nacionalidad' => 'España', 'altura' => 1.78, 'peso' => 68.0, 'pie_dominante' => 'Derecho'],
                    
                    // Defensas
                    ['nombre' => 'Lateral', 'apellido' => 'Derecho', 'posicion' => 'Defensa', 'numero_camiseta' => 2, 'fecha_nacimiento' => '2004-01-01', 'nacionalidad' => 'España', 'altura' => 1.75, 'peso' => 65.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Central', 'apellido' => 'Derecho', 'posicion' => 'Defensa', 'numero_camiseta' => 3, 'fecha_nacimiento' => '2003-01-01', 'nacionalidad' => 'España', 'altura' => 1.82, 'peso' => 72.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Central', 'apellido' => 'Izquierdo', 'posicion' => 'Defensa', 'numero_camiseta' => 4, 'fecha_nacimiento' => '2004-01-01', 'nacionalidad' => 'España', 'altura' => 1.80, 'peso' => 70.0, 'pie_dominante' => 'Izquierdo'],
                    ['nombre' => 'Lateral', 'apellido' => 'Izquierdo', 'posicion' => 'Defensa', 'numero_camiseta' => 5, 'fecha_nacimiento' => '2005-01-01', 'nacionalidad' => 'España', 'altura' => 1.73, 'peso' => 62.0, 'pie_dominante' => 'Izquierdo'],
                    
                    // Mediocampistas
                    ['nombre' => 'Mediocampista', 'apellido' => 'Defensivo', 'posicion' => 'Mediocampista', 'numero_camiseta' => 6, 'fecha_nacimiento' => '2003-01-01', 'nacionalidad' => 'España', 'altura' => 1.78, 'peso' => 68.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Mediocampista', 'apellido' => 'Central', 'posicion' => 'Mediocampista', 'numero_camiseta' => 8, 'fecha_nacimiento' => '2002-01-01', 'nacionalidad' => 'España', 'altura' => 1.80, 'peso' => 70.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Mediocampista', 'apellido' => 'Izquierdo', 'posicion' => 'Mediocampista', 'numero_camiseta' => 10, 'fecha_nacimiento' => '2003-01-01', 'nacionalidad' => 'España', 'altura' => 1.72, 'peso' => 65.0, 'pie_dominante' => 'Izquierdo'],
                    ['nombre' => 'Mediocampista', 'apellido' => 'Derecho', 'posicion' => 'Mediocampista', 'numero_camiseta' => 11, 'fecha_nacimiento' => '2004-01-01', 'nacionalidad' => 'España', 'altura' => 1.74, 'peso' => 66.0, 'pie_dominante' => 'Derecho'],
                    
                    // Delanteros
                    ['nombre' => 'Delantero', 'apellido' => 'Centro', 'posicion' => 'Delantero', 'numero_camiseta' => 9, 'fecha_nacimiento' => '2002-01-01', 'nacionalidad' => 'España', 'altura' => 1.81, 'peso' => 75.0, 'pie_dominante' => 'Derecho'],
                    ['nombre' => 'Delantero', 'apellido' => 'Segundo', 'posicion' => 'Delantero', 'numero_camiseta' => 7, 'fecha_nacimiento' => '2003-01-01', 'nacionalidad' => 'España', 'altura' => 1.76, 'peso' => 68.0, 'pie_dominante' => 'Izquierdo'],
                ],
                'alineacion' => [
                    'formacion' => '4-4-2',
                    'titulares' => [1, 2, 3, 4, 5, 6, 8, 10, 11, 9, 7],
                    'suplentes' => [13]
                ],
                'activo' => true
            ]
        ];

        foreach ($templates as $template) {
            PlantillaTemplate::create($template);
        }
    }
}
