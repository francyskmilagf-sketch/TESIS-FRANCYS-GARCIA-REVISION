<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OvaSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('ovas')->count() > 0) {
            return;
        }

        $profesor = \App\Models\User::where('email', 'profesor@tesis.com')->first();

        if (! $profesor) {
            throw new \Exception('User "profesor@tesis.com" not found. Run UserSeeder first.');
        }

        DB::table('ovas')->insert([
            [
                'id' => 1,
                'numero_modulo' => 1,
                'titulo' => 'Comunicación de Datos',
                'descripcion' => 'La comunicación de datos es el eje fundamental que permite a los sistemas informáticos y a las redes modernas intercambiar información de manera eficiente, segura y confiable. En un mundo cada vez más interconectado, comprender cómo viajan los datos, qué tecnologías los soportan y cuáles son los principios que garantizan su transmisión resulta esencial para estudiantes, profesionales y cualquier persona interesada en el ámbito digital.',
                'profesor_id' => $profesor->id,
                'created_at' => '2025-09-20 04:15:07',
                'updated_at' => '2026-05-03 07:01:41',
            ],
            [
                'id' => 2,
                'numero_modulo' => 2,
                'titulo' => 'Capa física',
                'descripcion' => 'La capa física es la base del modelo de referencia OSI y constituye el primer nivel en el proceso de comunicación de datos. Su función principal es garantizar que los bits —las unidades más pequeñas de información digital— puedan transmitirse de un dispositivo a otro a través de distintos medios físicos, como cables de cobre, fibra óptica o señales inalámbricas.',
                'profesor_id' => $profesor->id,
                'created_at' => '2025-12-04 05:14:49',
                'updated_at' => '2026-05-03 07:01:41',
            ],
            [
                'id' => 3,
                'numero_modulo' => 3,
                'titulo' => 'Capa de enlace de datos',
                'descripcion' => 'La capa de enlace de datos ocupa el segundo nivel dentro del modelo OSI y cumple un papel esencial en la transmisión confiable de la información entre dos dispositivos conectados a través de un mismo medio físico.',
                'profesor_id' => $profesor->id,
                'created_at' => '2025-12-04 05:21:12',
                'updated_at' => '2026-05-03 07:01:41',
            ],
            [
                'id' => 4,
                'numero_modulo' => 4,
                'titulo' => 'Capa de red',
                'descripcion' => 'La capa de red es el tercer nivel del modelo OSI y tiene como misión principal garantizar que los datos lleguen desde el dispositivo de origen hasta el dispositivo de destino, incluso cuando se encuentran en redes diferentes.',
                'profesor_id' => $profesor->id,
                'created_at' => '2025-12-04 05:25:19',
                'updated_at' => '2026-05-03 07:01:41',
            ],
            [
                'id' => 5,
                'numero_modulo' => 5,
                'titulo' => 'Capas superiores',
                'descripcion' => 'Las capas superiores del modelo OSI representan los niveles más cercanos al usuario y a las aplicaciones que hacen posible la comunicación digital.',
                'profesor_id' => $profesor->id,
                'created_at' => '2025-12-04 05:29:55',
                'updated_at' => '2026-05-03 07:01:41',
            ],
        ]);
    }
}
