<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComentarioSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('comentarios')->count() > 0) {
            return;
        }

        DB::table('comentarios')->insert([
            [
                'id' => 1,
                'user_id' => 1,
                'profesor_id' => 1,
                'contenido' => 'Bien hecho mi estimado estudiante',
                'created_at' => '2025-09-24 00:00:00',
                'updated_at' => '2025-09-24 00:00:00',
            ],
        ]);
    }
}
