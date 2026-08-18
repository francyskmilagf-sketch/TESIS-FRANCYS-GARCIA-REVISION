<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class OvaDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Independientes (sin FK)
            UserSeeder::class,
            TipoActividadSeeder::class,
            ProductoSeeder::class,

            // Dependen de users (profesor_id)
            OvaSeeder::class,

            // Dependen de ovas (contenido OVA)
            GlosarioTerminoSeeder::class,
            OvaEnlaceWebSeeder::class,
            OvaReferenciaSeeder::class,
            CreditoSeeder::class,

            // Dependen de ovas
            LeccionSeeder::class,
            GuiaSeeder::class,

            // Dependen de leccions
            EscenarioSeeder::class,
            ActividadRefuerzoSeeder::class,
            AutoevaluacionSeeder::class,

            // Dependen de actividades_refuerzo
            SopaDeLetrasSeeder::class,
            CrucigramaSeeder::class,
            MemoriaSeeder::class,
            DragDropItemSeeder::class,

            // Dependen de sopas_de_letras
            SopaPalabraSeeder::class,

            // Dependen de crucigramas
            CrucigramaPalabraSeeder::class,

            // Dependen de memorias
            MemoriaCartaSeeder::class,

            // Dependen de autoevaluacions y actividades_refuerzo
            PreguntaSeeder::class,

            // Dependen de preguntas
            OpcionSeeder::class,

            // Dependen de users y ovas/leccions
            EstudianteOvaSeeder::class,
            EstudianteLeccionSeeder::class,

            // Dependen de users
            ComentarioSeeder::class,
            NotificacionSeeder::class,
        ]);
    }
}
