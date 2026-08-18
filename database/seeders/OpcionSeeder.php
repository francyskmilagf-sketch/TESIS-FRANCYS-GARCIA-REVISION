<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OpcionSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('opciones')->count() > 0) {
            return;
        }

        DB::table('opciones')->insert([
            ['id' => 793, 'pregunta_id' => 33, 'texto' => 'cerebro', 'correcta' => 1, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 794, 'pregunta_id' => 33, 'texto' => 'corazon', 'correcta' => 0, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 795, 'pregunta_id' => 33, 'texto' => 'pulmon', 'correcta' => 0, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 796, 'pregunta_id' => 33, 'texto' => 'alma', 'correcta' => 0, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 797, 'pregunta_id' => 41, 'texto' => 'QUIZAS', 'correcta' => 0, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 798, 'pregunta_id' => 41, 'texto' => 'SI TE ESFUERZAS', 'correcta' => 0, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 799, 'pregunta_id' => 41, 'texto' => 'SI NO ERES SOCIALISTA', 'correcta' => 1, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 800, 'pregunta_id' => 41, 'texto' => 'SI TE AMAS', 'correcta' => 0, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
        ]);
    }
}
