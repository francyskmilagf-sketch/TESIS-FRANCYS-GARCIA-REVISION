<?php

namespace Database\Factories;

use App\Models\Ova;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OvaFactory extends Factory
{
    protected $model = Ova::class;

    public function definition(): array
    {
        return [
            'numero_modulo' => $this->faker->unique()->numberBetween(1, 10),
            'titulo' => $this->faker->sentence(3),
            'descripcion' => $this->faker->paragraph(),
            'profesor_id' => User::factory(),
        ];
    }
}
