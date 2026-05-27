<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin Principal', 'email' => 'pama205@gmail.com', 'role' => 'administrador'],
            ['name' => 'Profesor Demo', 'email' => 'profesor@tesis.com', 'role' => 'profesor'],
            ['name' => 'Estudiante Uno', 'email' => 'estudiante1@tesis.com', 'role' => 'estudiante'],
            ['name' => 'Estudiante Dos', 'email' => 'estudiante2@tesis.com', 'role' => 'estudiante'],
            ['name' => 'Estudiante Tres', 'email' => 'estudiante3@tesis.com', 'role' => 'estudiante'],
            ['name' => 'Estudiante Cuatro', 'email' => 'estudiante4@tesis.com', 'role' => 'estudiante'],
            ['name' => 'Estudiante Cinco', 'email' => 'estudiante5@tesis.com', 'role' => 'estudiante'],
            ['name' => 'Estudiante Seis', 'email' => 'estudiante6@tesis.com', 'role' => 'estudiante'],
            ['name' => 'Estudiante Siete', 'email' => 'estudiante7@tesis.com', 'role' => 'estudiante'],
            ['name' => 'Estudiante Ocho', 'email' => 'estudiante8@tesis.com', 'role' => 'estudiante'],
            ['name' => 'Estudiante Nueve', 'email' => 'estudiante9@tesis.com', 'role' => 'estudiante'],
            ['name' => 'Estudiante Diez', 'email' => 'estudiante10@tesis.com', 'role' => 'estudiante'],
        ];

        foreach ($users as $i => $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => $data['role'],
                    'estado' => 'activo',
                    'email_verified_at' => now(),
                    'created_at' => now()->subDays(5),
                    'updated_at' => $i < 2 ? now()->subDays(3) : now()->subDays(2),
                ]
            );
        }
    }
}
