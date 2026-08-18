<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PreguntaSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('preguntas')->count() > 0) {
            return;
        }

        DB::table('preguntas')->insert([
            ['id' => 33, 'autoevaluacion_id' => 27, 'actividad_refuerzo_id' => null, 'pregunta' => 'donde esta el amor', 'tipo' => 'autoevaluacion', 'explicacion' => null, 'created_at' => '2026-01-11 06:10:28', 'updated_at' => '2026-01-11 06:10:28'],
            ['id' => 41, 'autoevaluacion_id' => null, 'actividad_refuerzo_id' => 209, 'pregunta' => 'LA VIDA ES BELLA? TODO A TU CRITERIO REAL ??????', 'tipo' => 'quiz', 'explicacion' => 'NO LO CREO', 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
        ]);
    }
}
