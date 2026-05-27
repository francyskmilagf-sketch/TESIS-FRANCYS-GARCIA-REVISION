<?php

namespace Database\Factories;

use App\Models\Leccion;
use App\Models\Ova;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeccionFactory extends Factory
{
    protected $model = Leccion::class;

    public function definition(): array
    {
        return [
            'ova_id' => Ova::factory(),
            'titulo' => $this->faker->sentence(3),
            'objetivo' => $this->faker->sentence(5),
            'introduccion' => $this->faker->paragraph(),
            'refuerzo' => json_encode([
                'tipo' => 'texto',
                'contenido' => $this->faker->paragraph(),
            ]),
            'bloques' => json_encode([]),
        ];
    }
}
