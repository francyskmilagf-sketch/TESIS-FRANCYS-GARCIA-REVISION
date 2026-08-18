<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EscenarioSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('escenarios')->count() > 0) {
            return;
        }

        DB::table('escenarios')->insert([
            ['leccion_id' => 1, 'descripcion' => 'Red de oficina pequeña con 5 computadoras', 'imagen' => 'escenarios/oficina.jpg', 'tipo' => 'LAN', 'created_at' => now(), 'updated_at' => now()],
            ['leccion_id' => 1, 'descripcion' => 'Campus universitario con edificios interconectados', 'imagen' => 'escenarios/campus.jpg', 'tipo' => 'MAN', 'created_at' => now(), 'updated_at' => now()],
            ['leccion_id' => 2, 'descripcion' => 'Transmisión de datos por fibra óptica', 'imagen' => 'escenarios/fibra.jpg', 'tipo' => 'WAN', 'created_at' => now(), 'updated_at' => now()],
            ['leccion_id' => 24, 'descripcion' => 'Señal con atenuación en cable de cobre', 'imagen' => 'escenarios/atenuacion.jpg', 'tipo' => 'LAN', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
