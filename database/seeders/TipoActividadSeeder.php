<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoActividadSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('tipos_actividad')->count() > 0) {
            return;
        }

        DB::table('tipos_actividad')->insert([
            ['nombre' => 'Drag & Drop', 'componente' => 'dragdrop', 'descripcion' => 'Arrastrar y soltar elementos en zonas correctas', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Sopa de Letras', 'componente' => 'sopa', 'descripcion' => 'Encontrar palabras ocultas en una cuadrícula', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Crucigrama', 'componente' => 'crucigrama', 'descripcion' => 'Resolver palabras cruzadas con pistas', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Memoria', 'componente' => 'memoria', 'descripcion' => 'Juego de pares para desarrollar la memoria', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Quiz', 'componente' => 'quiz', 'descripcion' => 'Preguntas de opción múltiple', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
