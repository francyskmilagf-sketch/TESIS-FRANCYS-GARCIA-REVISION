<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemoriaSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('memorias')->count() > 0) {
            return;
        }

        DB::table('memorias')->insert([
            ['id' => 21, 'actividad_refuerzo_id' => 196, 'filas' => 5, 'columnas' => 5, 'created_at' => '2026-01-09 04:01:55', 'updated_at' => '2026-01-09 04:04:32'],
            ['id' => 22, 'actividad_refuerzo_id' => 214, 'filas' => 2, 'columnas' => 2, 'created_at' => '2026-01-16 03:46:19', 'updated_at' => '2026-01-16 03:46:19'],
        ]);
    }
}
