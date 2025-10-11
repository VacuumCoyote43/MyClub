<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario administrador por defecto
        User::firstOrCreate(
            ['email' => 'admin@myclub.com'],
            [
                'name' => 'Administrador',
                'email' => 'admin@myclub.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Actualizar el primer usuario existente para que sea admin si no hay admin
        $adminExists = User::where('role', 'admin')->exists();
        
        if (!$adminExists) {
            $firstUser = User::first();
            if ($firstUser) {
                $firstUser->update([
                    'role' => 'admin',
                    'is_active' => true,
                ]);
            }
        }
    }
}