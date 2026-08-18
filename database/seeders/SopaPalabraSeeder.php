<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SopaPalabraSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('sopa_palabras')->count() > 0) {
            return;
        }

        DB::table('sopa_palabras')->insert([
            ['id' => 647, 'sopa_id' => 8, 'palabra' => 'WIFI', 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 648, 'sopa_id' => 8, 'palabra' => 'ETHERNET', 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 649, 'sopa_id' => 8, 'palabra' => 'amor', 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 650, 'sopa_id' => 8, 'palabra' => 'MADURO', 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 659, 'sopa_id' => 9, 'palabra' => 'red', 'created_at' => '2026-01-17 04:09:40', 'updated_at' => '2026-01-17 04:09:40'],
            ['id' => 660, 'sopa_id' => 9, 'palabra' => 'wifi', 'created_at' => '2026-01-17 04:09:40', 'updated_at' => '2026-01-17 04:09:40'],
            ['id' => 661, 'sopa_id' => 9, 'palabra' => 'ethernet', 'created_at' => '2026-01-17 04:09:40', 'updated_at' => '2026-01-17 04:09:40'],
            ['id' => 662, 'sopa_id' => 9, 'palabra' => 'AMOR', 'created_at' => '2026-01-17 04:09:40', 'updated_at' => '2026-01-17 04:09:40'],
        ]);
    }
}
