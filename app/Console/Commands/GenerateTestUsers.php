<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Equipo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class GenerateTestUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:test {--count=5 : Número de usuarios a crear}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar usuarios de prueba para testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = $this->option('count');
        
        $this->info("Generando {$count} usuarios de prueba...");

        // Obtener equipos para asignar
        $equipos = Equipo::all();
        
        // Usuarios de prueba
        $usersData = [
            [
                'name' => 'Carlos Entrenador',
                'email' => 'carlos.entrenador@myclub.com',
                'role' => 'entrenador',
                'password' => 'password123',
            ],
            [
                'name' => 'María Entrenadora',
                'email' => 'maria.entrenadora@myclub.com',
                'role' => 'entrenador',
                'password' => 'password123',
            ],
            [
                'name' => 'Pedro Jugador',
                'email' => 'pedro.jugador@myclub.com',
                'role' => 'jugador',
                'password' => 'password123',
            ],
            [
                'name' => 'Ana Jugadora',
                'email' => 'ana.jugadora@myclub.com',
                'role' => 'jugador',
                'password' => 'password123',
            ],
            [
                'name' => 'Luis Admin',
                'email' => 'luis.admin@myclub.com',
                'role' => 'admin',
                'password' => 'password123',
            ],
            [
                'name' => 'Sofia Entrenadora',
                'email' => 'sofia.entrenadora@myclub.com',
                'role' => 'entrenador',
                'password' => 'password123',
            ],
            [
                'name' => 'Diego Jugador',
                'email' => 'diego.jugador@myclub.com',
                'role' => 'jugador',
                'password' => 'password123',
            ],
            [
                'name' => 'Laura Entrenadora',
                'email' => 'laura.entrenadora@myclub.com',
                'role' => 'entrenador',
                'password' => 'password123',
            ],
        ];

        $created = 0;
        $usersToCreate = array_slice($usersData, 0, $count);

        foreach ($usersToCreate as $userData) {
            // Verificar si el usuario ya existe
            if (User::where('email', $userData['email'])->exists()) {
                $this->line("⚠ Usuario ya existe: {$userData['email']}");
                continue;
            }

            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make($userData['password']),
                'role' => $userData['role'],
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            // Asignar equipos aleatorios si es entrenador
            if ($user->role === 'entrenador' && $equipos->count() > 0) {
                $randomEquipos = $equipos->random(rand(1, min(3, $equipos->count())));
                $equiposData = [];
                
                foreach ($randomEquipos as $equipo) {
                    $equiposData[$equipo->id] = [
                        'role' => 'entrenador',
                        'can_edit' => true,
                        'can_add_players' => true,
                        'can_add_lineups' => true,
                        'can_add_matches' => true,
                        'joined_at' => now(),
                    ];
                }
                
                $user->equiposCompartidos()->attach($equiposData);
            }

            $created++;
            $this->line("✓ Creado: {$user->name} ({$user->email}) - {$user->role}");
        }

        $this->info("Se crearon {$created} usuarios de prueba.");
        $this->line("Puedes verlos en: " . route('admin.users.index'));
        
        if ($created > 0) {
            $this->line("\nCredenciales de acceso:");
            $this->line("Email: usuario@myclub.com");
            $this->line("Contraseña: password123");
        }
    }
}