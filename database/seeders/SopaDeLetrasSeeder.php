<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SopaDeLetrasSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('sopas_de_letras')->count() > 0) {
            return;
        }

        DB::table('sopas_de_letras')->insert([
            ['id' => 8, 'actividad_id' => 194, 'filas' => 15, 'columnas' => 15, 'mostrar_lista_palabras' => 1, 'created_at' => '2026-01-05 03:29:41', 'updated_at' => '2026-01-05 03:30:31'],
            ['id' => 9, 'actividad_id' => 212, 'filas' => 10, 'columnas' => 10, 'mostrar_lista_palabras' => 1, 'created_at' => '2026-01-16 03:46:18', 'updated_at' => '2026-01-16 03:46:18'],
        ]);
    }
}
