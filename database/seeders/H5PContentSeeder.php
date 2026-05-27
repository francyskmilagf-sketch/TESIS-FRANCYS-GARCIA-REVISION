<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class H5PContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('h5p_contents')->insert([
            ['title' => 'Video interactivo - Capa física', 'parameters' => '{"video":{"startScreenOptions":{"title":"Capa Física"}}}', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Juego de memoria - Protocolos', 'parameters' => '{"cards":[{"image":{"path":"memory.jpg"}}]}', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Cuestionario - Redes', 'parameters' => '{"questions":[{"question":"¿Qué es TCP/IP?"}]}', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
