<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('productos')->count() > 0) {
            return;
        }

        DB::table('productos')->insert([
            ['nombre' => 'Curso Redes Básico', 'descripcion' => 'Curso introductorio de redes de computadoras', 'precio' => 49.99, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Curso Redes Avanzado', 'descripcion' => 'Curso avanzado sobre protocolos y enrutamiento', 'precio' => 79.99, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Certificación TCP/IP', 'descripcion' => 'Certificación oficial en protocolos TCP/IP', 'precio' => 129.99, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Kit de Prácticas Redes', 'descripcion' => 'Kit de laboratorio para prácticas de redes', 'precio' => 199.99, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Libro: Comunicación de Datos', 'descripcion' => 'Libro digital completo sobre comunicación de datos', 'precio' => 34.99, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
