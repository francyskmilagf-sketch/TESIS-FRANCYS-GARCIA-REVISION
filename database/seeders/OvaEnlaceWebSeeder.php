<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OvaEnlaceWebSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('ova_enlaces_web')->count() > 0) {
            return;
        }

        DB::table('ova_enlaces_web')->insert([
            [
                'id' => 1,
                'ova_id' => 1,
                'titulo' => 'Comunicación de Datos',
                'url' => 'https://en.wikipedia.org/wiki/Data_communication',
                'descripcion' => 'La comunicación de datos...',
                'created_at' => '2026-06-07 18:05:02',
                'updated_at' => '2026-06-07 18:05:02',
            ],
            [
                'id' => 2,
                'ova_id' => 1,
                'titulo' => 'Transmisión de datos',
                'url' => 'https://es.wikipedia.org/wiki/Transmisión_de_datos',
                'descripcion' => 'La transmisión de datos...',
                'created_at' => '2026-06-07 18:05:15',
                'updated_at' => '2026-06-07 18:05:15',
            ],
        ]);
    }
}
