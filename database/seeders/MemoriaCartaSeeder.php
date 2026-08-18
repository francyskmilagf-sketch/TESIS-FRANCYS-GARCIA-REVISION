<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemoriaCartaSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('memoria_cartas')->count() > 0) {
            return;
        }

        DB::table('memoria_cartas')->insert([
            ['id' => 351, 'memoria_id' => 21, 'contenido' => '❤', 'contenido_2' => null, 'pair_id' => 1, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 352, 'memoria_id' => 21, 'contenido' => 'YONA', 'contenido_2' => 'memoria/SJgFU2r6T1VcZRU9KBOe7CId6fv8QmCLsjOgBcGN.jpg', 'pair_id' => 2, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 353, 'memoria_id' => 21, 'contenido' => 'YONA 2', 'contenido_2' => 'memoria/9mn8hLITYJa6sN2Jx6IN1hogfTDw3XEDUcMCpQ90.jpg', 'pair_id' => 3, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 354, 'memoria_id' => 21, 'contenido' => 'AMOR', 'contenido_2' => 'memoria/faHT7BrbW08vTa1IaFk2MVkIlN9PJUmuiDbIQl30.jpg', 'pair_id' => 4, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 355, 'memoria_id' => 21, 'contenido' => 'LA TECNOLOGIA ES IMPORTANTE', 'contenido_2' => 'TAMBIEN LO CREO', 'pair_id' => 5, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 356, 'memoria_id' => 21, 'contenido' => '561265', 'contenido_2' => null, 'pair_id' => 6, 'created_at' => '2026-01-16 03:22:38', 'updated_at' => '2026-01-16 03:22:38'],
            ['id' => 359, 'memoria_id' => 22, 'contenido' => '❤', 'contenido_2' => null, 'pair_id' => 1, 'created_at' => '2026-01-17 04:09:40', 'updated_at' => '2026-01-17 04:09:40'],
        ]);
    }
}
