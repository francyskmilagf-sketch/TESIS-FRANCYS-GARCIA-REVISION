<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DragDropItemSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('dragdrop_items')) {
            return;
        }

        if (DB::table('dragdrop_items')->count() > 0) {
            return;
        }

        DB::table('dragdrop_items')->insert([
            ['id' => 39, 'actividad_refuerzo_id' => 192, 'texto' => 'biblioteca: conjunto de computadoras conjuntas en un mismo piso', 'zona' => 'LAN', 'imagen' => 'actividades/fKkGkKEinb5Ezm6syk8KHcWvxxtAgkbUvcUA8dTa.jpg', 'orden' => 0, 'created_at' => '2025-12-30 05:24:53', 'updated_at' => '2026-01-05 03:28:47'],
            ['id' => 40, 'actividad_refuerzo_id' => 192, 'texto' => 'gobierno: varios edificios juntos que permiten el desarrollo de diferentes areas del gobierno.', 'zona' => 'MAN', 'imagen' => 'actividades/P8Knp6bs7Frahal3vDmq1y37jehMFXrwAEhqPhWF.jpg', 'orden' => 1, 'created_at' => '2025-12-30 05:24:53', 'updated_at' => '2026-01-05 02:45:08'],
            ['id' => 41, 'actividad_refuerzo_id' => 192, 'texto' => 'Red de fibra que une 5 campus universitarios en distintas partes de la ciudad', 'zona' => 'LAN', 'imagen' => 'actividades/WJ4m7a2OTF6gtHnsQoP0Mifud0Fu5U5LNau9qBmq.png', 'orden' => 2, 'created_at' => '2025-12-30 05:27:39', 'updated_at' => '2026-01-05 02:45:08'],
            ['id' => 42, 'actividad_refuerzo_id' => 192, 'texto' => 'HOSPITAL', 'zona' => 'MAN', 'imagen' => 'actividades/eFhU4HY6aONYj3saNkqBgJqWIf5E26M8WAVGwRIs.jpg', 'orden' => 3, 'created_at' => '2026-01-05 02:46:14', 'updated_at' => '2026-01-05 03:25:38'],
            ['id' => 43, 'actividad_refuerzo_id' => 210, 'texto' => 'biblioteca: conjunto de computadoras conjuntas en un mismo piso', 'zona' => 'LAN', 'imagen' => 'actividades/efiZJyszTFZTYfSl5Lxwteo6WQldgoWxOQkRjH9F.jpg', 'orden' => 0, 'created_at' => '2026-01-16 03:46:18', 'updated_at' => '2026-01-16 03:46:18'],
            ['id' => 44, 'actividad_refuerzo_id' => 210, 'texto' => 'gobierno: varios edificios juntos que permiten el desarrollo de diferentes areas del gobierno.', 'zona' => 'MAN', 'imagen' => 'actividades/fqpxkSa9bdXX6Ht6Mo2UMHo4VrIWaiJ98JUJdQTD.jpg', 'orden' => 1, 'created_at' => '2026-01-16 03:46:18', 'updated_at' => '2026-01-16 03:46:18'],
        ]);
    }
}
