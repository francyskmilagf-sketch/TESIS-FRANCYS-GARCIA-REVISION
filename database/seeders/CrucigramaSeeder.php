<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrucigramaSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('crucigramas')->count() > 0) {
            return;
        }

        DB::table('crucigramas')->insert([
            ['id' => 4, 'actividad_refuerzo_id' => 195, 'filas' => 10, 'columnas' => 10, 'created_at' => '2026-01-05 04:02:33', 'updated_at' => '2026-01-05 04:33:40'],
            ['id' => 5, 'actividad_refuerzo_id' => 213, 'filas' => 10, 'columnas' => 10, 'created_at' => '2026-01-16 03:46:19', 'updated_at' => '2026-01-16 03:46:19'],
            ['id' => 6, 'actividad_refuerzo_id' => 225, 'filas' => 10, 'columnas' => 10, 'created_at' => '2026-01-17 04:58:11', 'updated_at' => '2026-01-17 04:58:11'],
        ]);
    }
}
