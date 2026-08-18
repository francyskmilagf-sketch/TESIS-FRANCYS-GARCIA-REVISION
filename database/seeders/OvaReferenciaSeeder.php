<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OvaReferenciaSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('ova_referencias')->count() > 0) {
            return;
        }

        DB::table('ova_referencias')->insert([
            [
                'id' => 1,
                'ova_id' => 1,
                'tipo_fuente' => 'libro',
                'referencia_apa' => 'Fontaines, T. (2012) Metodología de la investigación: Pasos para realizar el proyecto de investigación. Editorial Júpiter.',
                'created_at' => '2026-06-07 18:05:36',
                'updated_at' => '2026-06-07 18:05:36',
            ],
            [
                'id' => 2,
                'ova_id' => 1,
                'tipo_fuente' => 'libro',
                'referencia_apa' => 'Arias, F. (2012). El proyecto de investigación. Editorial Episteme.',
                'created_at' => '2026-06-07 18:05:45',
                'updated_at' => '2026-06-07 18:05:45',
            ],
            [
                'id' => 3,
                'ova_id' => 1,
                'tipo_fuente' => 'web',
                'referencia_apa' => 'Colaboradores de Wikipedia. (25 de abril de 2026). Comunicación de datos. En Wikipedia, la enciclopedia libre . Recuperado el 7 de junio de 2026 a las 18:06 de https://en.wikipedia.org/w/index.php?title=Data_communication&oldid=1351033091',
                'created_at' => '2026-06-07 18:06:11',
                'updated_at' => '2026-06-07 18:06:11',
            ],
        ]);
    }
}
