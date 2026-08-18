<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrucigramaPalabraSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('crucigrama_palabras')->count() > 0) {
            return;
        }

        DB::table('crucigrama_palabras')->insert([
            ['id' => 422, 'crucigrama_id' => 4, 'palabra' => 'wifi', 'pista' => 'tecnología de comunicación inalámbrica basada en el estándar IEEE 802.11', 'fila_inicio' => 0, 'col_inicio' => 0, 'direccion' => 'horizontal', 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 423, 'crucigrama_id' => 4, 'palabra' => 'amor', 'pista' => 'MI AMOCHITO', 'fila_inicio' => 4, 'col_inicio' => 4, 'direccion' => 'vertical', 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 424, 'crucigrama_id' => 4, 'palabra' => 'alma', 'pista' => 'quizas existe', 'fila_inicio' => 4, 'col_inicio' => 4, 'direccion' => 'horizontal', 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 425, 'crucigrama_id' => 4, 'palabra' => 'malo', 'pista' => 'sdfsdf', 'fila_inicio' => 6, 'col_inicio' => 7, 'direccion' => 'vertical', 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 428, 'crucigrama_id' => 5, 'palabra' => 'PAÑO', 'pista' => 'LO USAS PARA BAÑARLO', 'fila_inicio' => 0, 'col_inicio' => 0, 'direccion' => 'horizontal', 'created_at' => '2026-01-17 04:09:40', 'updated_at' => '2026-01-17 04:09:40'],
            ['id' => 429, 'crucigrama_id' => 6, 'palabra' => 'red', 'pista' => 'es una red', 'fila_inicio' => 0, 'col_inicio' => 0, 'direccion' => 'horizontal', 'created_at' => '2026-01-17 04:58:11', 'updated_at' => '2026-01-17 04:58:11'],
        ]);
    }
}
