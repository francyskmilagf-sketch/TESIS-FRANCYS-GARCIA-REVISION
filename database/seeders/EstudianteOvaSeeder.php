<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstudianteOvaSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('estudiante_ova')->count() > 0) {
            return;
        }

        DB::table('estudiante_ova')->insert([
            ['id' => 19, 'user_id' => 3, 'ova_id' => 1, 'created_at' => '2026-04-11 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 20, 'user_id' => 3, 'ova_id' => 3, 'created_at' => '2026-04-13 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 21, 'user_id' => 3, 'ova_id' => 4, 'created_at' => '2026-04-15 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 22, 'user_id' => 4, 'ova_id' => 2, 'created_at' => '2026-04-06 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 23, 'user_id' => 4, 'ova_id' => 3, 'created_at' => '2026-04-30 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 24, 'user_id' => 4, 'ova_id' => 4, 'created_at' => '2026-04-25 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 25, 'user_id' => 5, 'ova_id' => 1, 'created_at' => '2026-05-02 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 26, 'user_id' => 6, 'ova_id' => 1, 'created_at' => '2026-04-15 01:57:38', 'updated_at' => '2026-05-03 01:57:38'],
            ['id' => 27, 'user_id' => 6, 'ova_id' => 3, 'created_at' => '2026-04-11 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 28, 'user_id' => 6, 'ova_id' => 4, 'created_at' => '2026-04-03 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 29, 'user_id' => 7, 'ova_id' => 4, 'created_at' => '2026-04-20 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 30, 'user_id' => 8, 'ova_id' => 5, 'created_at' => '2026-05-01 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 31, 'user_id' => 9, 'ova_id' => 5, 'created_at' => '2026-04-09 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 32, 'user_id' => 10, 'ova_id' => 2, 'created_at' => '2026-04-28 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 33, 'user_id' => 10, 'ova_id' => 5, 'created_at' => '2026-04-22 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 34, 'user_id' => 11, 'ova_id' => 1, 'created_at' => '2026-04-10 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 35, 'user_id' => 11, 'ova_id' => 5, 'created_at' => '2026-04-15 01:57:39', 'updated_at' => '2026-05-03 01:57:39'],
            ['id' => 36, 'user_id' => 12, 'ova_id' => 1, 'created_at' => '2026-04-16 01:57:40', 'updated_at' => '2026-05-03 01:57:40'],
            ['id' => 37, 'user_id' => 12, 'ova_id' => 3, 'created_at' => '2026-04-18 01:57:40', 'updated_at' => '2026-05-03 01:57:40'],
            ['id' => 38, 'user_id' => 12, 'ova_id' => 4, 'created_at' => '2026-04-07 01:57:40', 'updated_at' => '2026-05-03 01:57:40'],
        ]);
    }
}
