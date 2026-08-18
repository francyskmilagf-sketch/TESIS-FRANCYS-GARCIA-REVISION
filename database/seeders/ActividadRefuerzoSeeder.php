<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActividadRefuerzoSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('actividades_refuerzo')->count() > 0) {
            return;
        }

        DB::table('actividades_refuerzo')->insert([
            ['id' => 192, 'leccion_id' => 1, 'titulo' => 'YA PROBADO, EXCELENTE DRAG AND DROP', 'subtipo' => 'dragdrop', 'instrucciones' => 'ARRASTRA LAS TARJETAS AL LUGAR CORRECTO', 'created_at' => '2025-12-30 05:24:52', 'updated_at' => '2026-01-05 03:31:49'],
            ['id' => 194, 'leccion_id' => 1, 'titulo' => 'YA PROBADO, EXCELENTE SOPA DE LETRAS', 'subtipo' => 'sopa', 'instrucciones' => 'PROBANDO LA SOPITA', 'created_at' => '2026-01-05 03:29:41', 'updated_at' => '2026-01-05 03:31:49'],
            ['id' => 195, 'leccion_id' => 1, 'titulo' => 'YA PROBADO, EXCELENTE CRUCIGRAMA', 'subtipo' => 'crucigrama', 'instrucciones' => 'YA PROBADO', 'created_at' => '2026-01-05 04:02:33', 'updated_at' => '2026-01-09 03:54:21'],
            ['id' => 196, 'leccion_id' => 1, 'titulo' => 'YA PROBADO, EXCELENTE MEMORIAAA', 'subtipo' => 'memoria', 'instrucciones' => 'DESCUBRE LAS CARTAS', 'created_at' => '2026-01-09 04:01:55', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 209, 'leccion_id' => 1, 'titulo' => 'YA PROBADO, EXCELENTE QUIZZZZ', 'subtipo' => 'quiz', 'instrucciones' => null, 'created_at' => '2026-01-14 03:07:59', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 210, 'leccion_id' => 44, 'titulo' => 'FUNCIONA EXCELENTEEEE, DRAG AND DROP', 'subtipo' => 'dragdrop', 'instrucciones' => 'PROBANDO PROBANDO', 'created_at' => '2026-01-16 03:46:17', 'updated_at' => '2026-01-16 03:51:13'],
            ['id' => 211, 'leccion_id' => 44, 'titulo' => 'FUNCIONA EXCELENTE QUIZZZZZ', 'subtipo' => 'quiz', 'instrucciones' => null, 'created_at' => '2026-01-16 03:46:18', 'updated_at' => '2026-01-17 04:09:40'],
            ['id' => 212, 'leccion_id' => 44, 'titulo' => 'FUNCIONA EXCELENTE SOPA DE LETRASSSSS', 'subtipo' => 'sopa', 'instrucciones' => 'SERA QUE VA A FUNCIONAR', 'created_at' => '2026-01-16 03:46:18', 'updated_at' => '2026-01-16 03:51:13'],
            ['id' => 213, 'leccion_id' => 44, 'titulo' => 'NO FUNCIONA CRUCIGRAMA', 'subtipo' => 'crucigrama', 'instrucciones' => 'PROBANDOOO', 'created_at' => '2026-01-16 03:46:19', 'updated_at' => '2026-01-16 03:51:13'],
            ['id' => 214, 'leccion_id' => 44, 'titulo' => 'SI FUNCIONA EXCELENTE MEMORIAAAA', 'subtipo' => 'memoria', 'instrucciones' => 'ESPERO QUE FUNCIONE', 'created_at' => '2026-01-16 03:46:19', 'updated_at' => '2026-01-16 03:51:13'],
            ['id' => 225, 'leccion_id' => 55, 'titulo' => 'PROBANDO CRUCI', 'subtipo' => 'crucigrama', 'instrucciones' => 'PROBANDO CRUCI', 'created_at' => '2026-01-17 04:58:11', 'updated_at' => '2026-01-17 04:58:11'],
        ]);
    }
}
