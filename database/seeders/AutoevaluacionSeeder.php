<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AutoevaluacionSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('autoevaluacions')->count() > 0) {
            return;
        }

        DB::table('autoevaluacions')->insert([
            ['id' => 27, 'leccion_id' => 1, 'titulo' => null, 'created_at' => '2026-01-11 05:06:58', 'updated_at' => '2026-01-11 05:06:58'],
            ['id' => 28, 'leccion_id' => 44, 'titulo' => null, 'created_at' => '2026-01-16 03:51:13', 'updated_at' => '2026-01-16 03:51:13'],
        ]);
    }
}
