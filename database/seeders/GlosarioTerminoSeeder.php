<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GlosarioTerminoSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('glosario_terminos')->count() > 0) {
            return;
        }

        DB::table('glosario_terminos')->insert([
            [
                'id' => 1,
                'ova_id' => 1,
                'termino' => 'Paradigma',
                'definicion' => 'Un paradigma es un modelo, patrón o ejemplo a seguir. En un sentido amplio, funciona como un marco de referencia o una "lente" a través de la cual entendemos la realidad y abordamos los problemas.',
                'created_at' => '2026-06-07 18:03:57',
                'updated_at' => '2026-06-07 18:03:57',
            ],
            [
                'id' => 2,
                'ova_id' => 1,
                'termino' => 'Estándar',
                'definicion' => 'Conjunto de reglas, normas y protocolos técnicos documentados. Garantizan que el hardware y el software de diferentes fabricantes sean compatibles y funcionen juntos de manera fluida. Esto evita monopolios y facilita la innovación.',
                'created_at' => '2026-06-07 18:04:17',
                'updated_at' => '2026-06-07 18:04:17',
            ],
        ]);
    }
}
