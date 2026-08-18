<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuiaSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('guias')->count() > 0) {
            return;
        }

        DB::table('guias')->insert([
            [
                'id' => 1,
                'ova_id' => 1,
                'titulo' => 'Guía del Módulo 1: Comunicación',
                'descripcion' => 'Esta guía proporciona los conceptos fundamentales para comprender la comunicación de datos en sistemas modernos, incluyendo tipos de redes, transmisión de datos y modelos de referencia.',
                'objetivos' => "1. Entender los tipos de redes.\n2. Comprender la transmisión de datos y canales.\n3. Conocer los modelos TCP/IP y OSI.\n4. Aplicar conceptos básicos en ejemplos prácticos.",
                'material_apoyo' => 'guias/nF9SlfzhSVRGqX8lPpOpuvvfUhTctmzfxwlIYezT.pdf',
                'created_at' => '2025-12-06 04:07:43',
                'updated_at' => '2025-12-08 01:10:22',
            ],
        ]);
    }
}
