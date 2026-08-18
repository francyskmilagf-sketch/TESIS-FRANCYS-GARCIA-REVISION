<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstudianteLeccionSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('estudiante_leccion')->count() > 0) {
            return;
        }

        DB::table('estudiante_leccion')->insert([
            ['id' => 53, 'user_id' => 3, 'leccion_id' => 55, 'completed_at' => '2026-04-28 01:57:38', 'nota' => 12.00, 'created_at' => '2026-05-01 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 54, 'user_id' => 3, 'leccion_id' => 28, 'completed_at' => '2026-05-03 01:57:38', 'nota' => 20.00, 'created_at' => '2026-04-07 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 55, 'user_id' => 3, 'leccion_id' => 29, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-09 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 56, 'user_id' => 3, 'leccion_id' => 31, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-08 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 57, 'user_id' => 3, 'leccion_id' => 32, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-05 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 58, 'user_id' => 3, 'leccion_id' => 33, 'completed_at' => '2026-05-02 01:57:38', 'nota' => 17.00, 'created_at' => '2026-04-17 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 59, 'user_id' => 3, 'leccion_id' => 34, 'completed_at' => '2026-04-25 01:57:38', 'nota' => 20.00, 'created_at' => '2026-04-12 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 60, 'user_id' => 3, 'leccion_id' => 35, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-20 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 61, 'user_id' => 4, 'leccion_id' => 25, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-25 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 62, 'user_id' => 4, 'leccion_id' => 29, 'completed_at' => '2026-04-26 01:57:38', 'nota' => 15.00, 'created_at' => '2026-04-26 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 63, 'user_id' => 5, 'leccion_id' => 2, 'completed_at' => '2026-04-23 01:57:38', 'nota' => 14.00, 'created_at' => '2026-04-24 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 64, 'user_id' => 5, 'leccion_id' => 55, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-26 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 65, 'user_id' => 6, 'leccion_id' => 1, 'completed_at' => '2026-04-22 01:57:38', 'nota' => 14.00, 'created_at' => '2026-04-03 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 66, 'user_id' => 6, 'leccion_id' => 2, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-12 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 67, 'user_id' => 6, 'leccion_id' => 21, 'completed_at' => '2026-04-22 01:57:38', 'nota' => 13.00, 'created_at' => '2026-04-13 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 68, 'user_id' => 6, 'leccion_id' => 22, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-05-02 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 69, 'user_id' => 6, 'leccion_id' => 23, 'completed_at' => '2026-04-21 01:57:38', 'nota' => 12.00, 'created_at' => '2026-04-23 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 70, 'user_id' => 6, 'leccion_id' => 43, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-10 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 71, 'user_id' => 6, 'leccion_id' => 55, 'completed_at' => '2026-05-01 01:57:39', 'nota' => 10.00, 'created_at' => '2026-04-18 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 72, 'user_id' => 6, 'leccion_id' => 29, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-25 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 73, 'user_id' => 6, 'leccion_id' => 32, 'completed_at' => '2026-04-28 01:57:39', 'nota' => 12.00, 'created_at' => '2026-04-17 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 74, 'user_id' => 6, 'leccion_id' => 33, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-08 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 75, 'user_id' => 6, 'leccion_id' => 34, 'completed_at' => '2026-04-22 01:57:39', 'nota' => 13.00, 'created_at' => '2026-04-30 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 76, 'user_id' => 6, 'leccion_id' => 35, 'completed_at' => '2026-05-03 01:57:39', 'nota' => 11.00, 'created_at' => '2026-04-16 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 77, 'user_id' => 7, 'leccion_id' => 32, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-17 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 78, 'user_id' => 7, 'leccion_id' => 33, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-03 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 79, 'user_id' => 7, 'leccion_id' => 34, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-07 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 80, 'user_id' => 8, 'leccion_id' => 39, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-09 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 81, 'user_id' => 9, 'leccion_id' => 37, 'completed_at' => '2026-04-28 01:57:39', 'nota' => 19.00, 'created_at' => '2026-04-18 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 82, 'user_id' => 9, 'leccion_id' => 38, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-05-02 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 83, 'user_id' => 9, 'leccion_id' => 39, 'completed_at' => '2026-05-02 01:57:39', 'nota' => 10.00, 'created_at' => '2026-04-05 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 84, 'user_id' => 10, 'leccion_id' => 24, 'completed_at' => '2026-04-19 01:57:39', 'nota' => 11.00, 'created_at' => '2026-04-25 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 85, 'user_id' => 10, 'leccion_id' => 25, 'completed_at' => '2026-05-03 01:57:39', 'nota' => 18.00, 'created_at' => '2026-04-20 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 86, 'user_id' => 10, 'leccion_id' => 27, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-03 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 87, 'user_id' => 10, 'leccion_id' => 36, 'completed_at' => '2026-04-24 01:57:39', 'nota' => 13.00, 'created_at' => '2026-04-16 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 88, 'user_id' => 10, 'leccion_id' => 37, 'completed_at' => '2026-04-25 01:57:39', 'nota' => 15.00, 'created_at' => '2026-04-12 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 89, 'user_id' => 10, 'leccion_id' => 38, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-05-01 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 90, 'user_id' => 10, 'leccion_id' => 39, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-10 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 91, 'user_id' => 11, 'leccion_id' => 43, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-25 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 92, 'user_id' => 11, 'leccion_id' => 55, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-27 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 93, 'user_id' => 12, 'leccion_id' => 2, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-25 01:57:40', 'updated_at' => '2026-05-03 01:57:40'],
            ['id' => 94, 'user_id' => 12, 'leccion_id' => 21, 'completed_at' => '2026-04-18 01:57:40', 'nota' => 12.00, 'created_at' => '2026-04-11 01:57:40', 'updated_at' => '2026-05-03 01:57:40'],
            ['id' => 95, 'user_id' => 12, 'leccion_id' => 22, 'completed_at' => '2026-04-25 01:57:40', 'nota' => 11.00, 'created_at' => '2026-04-26 01:57:40', 'updated_at' => '2026-05-03 01:57:40'],
            ['id' => 96, 'user_id' => 12, 'leccion_id' => 23, 'completed_at' => '2026-04-25 01:57:40', 'nota' => 16.00, 'created_at' => '2026-04-03 01:57:40', 'updated_at' => '2026-05-03 01:57:40'],
            ['id' => 97, 'user_id' => 12, 'leccion_id' => 55, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-10 01:57:40', 'updated_at' => '2026-05-03 01:57:40'],
            ['id' => 98, 'user_id' => 12, 'leccion_id' => 33, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-03 01:57:40', 'updated_at' => '2026-05-03 01:57:40'],
            ['id' => 99, 'user_id' => 12, 'leccion_id' => 35, 'completed_at' => null, 'nota' => null, 'created_at' => '2026-04-09 01:57:40', 'updated_at' => '2026-05-03 01:57:40'],
        ]);
    }
}
