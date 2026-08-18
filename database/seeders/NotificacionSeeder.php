<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificacionSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('notificaciones')->count() > 0) {
            return;
        }

        DB::table('notificaciones')->insert([
            ['user_id' => 3, 'tipo' => 'OVA asignado', 'mensaje' => 'Se te ha asignado el OVA: Comunicación de Datos', 'leida' => false, 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 3, 'tipo' => 'Lección completada', 'mensaje' => 'Has completado la lección Tipos de redes', 'leida' => true, 'created_at' => now()->subDays(3), 'updated_at' => now()->subDays(3)],
            ['user_id' => 6, 'tipo' => 'OVA asignado', 'mensaje' => 'Se te ha asignado el OVA: Comunicación de Datos', 'leida' => false, 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 6, 'tipo' => 'OVA asignado', 'mensaje' => 'Se te ha asignado el OVA: Capa de enlace de datos', 'leida' => false, 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 6, 'tipo' => 'OVA asignado', 'mensaje' => 'Se te ha asignado el OVA: Capa de red', 'leida' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
