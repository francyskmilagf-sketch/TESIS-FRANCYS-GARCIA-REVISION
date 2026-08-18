<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CreditoSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('ova_creditos')->count() > 0) {
            return;
        }

        DB::table('ova_creditos')->insert([
            [
                'id' => 1,
                'ova_id' => 1,
                'tesista' => 'Francys García',
                'asesor_academico' => 'Dianelina Aguiar',
                'asesor_contenido' => 'José Sifontes',
                'anio_produccion' => '2026',
                'derechos_reservados' => 'Universidad de Oriente',
                'created_at' => '2026-06-07 18:06:27',
                'updated_at' => '2026-06-07 18:06:27',
            ],
        ]);
    }
}
