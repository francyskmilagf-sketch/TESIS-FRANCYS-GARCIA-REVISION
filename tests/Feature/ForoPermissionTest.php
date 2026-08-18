<?php

namespace Tests\Feature;

use App\Models\ForoRespuesta;
use App\Models\ForoTema;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForoPermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_estudiante_cannot_access_profesor_foro_routes()
    {
        $estudiante = User::factory()->create(['role' => 'estudiante']);
        $tema = ForoTema::create([
            'user_id' => $estudiante->id,
            'titulo' => 'Tema',
            'contenido' => 'Contenido',
        ]);
        $respuesta = ForoRespuesta::create([
            'tema_id' => $tema->id,
            'user_id' => $estudiante->id,
            'contenido' => 'Respuesta',
        ]);

        $this->actingAs($estudiante);

        $routes = [
            ['GET', '/profesor/foro'],
            ['GET', '/profesor/foro/create'],
            ['GET', '/profesor/foro/config'],
            ['GET', "/profesor/foro/{$tema->id}"],
            ['GET', "/profesor/foro/{$tema->id}/edit"],
            ['POST', '/profesor/foro'],
            ['PUT', '/profesor/foro/config'],
            ['PUT', "/profesor/foro/{$tema->id}"],
            ['PUT', "/profesor/foro/{$tema->id}/cerrar"],
            ['DELETE', "/profesor/foro/{$tema->id}"],
            ['POST', "/profesor/foro/{$tema->id}/respuestas"],
            ['DELETE', "/profesor/foro/{$tema->id}/respuestas/{$respuesta->id}"],
        ];

        $allowed = [];

        foreach ($routes as [$method, $uri]) {
            $response = $this->call($method, $uri);
            if ($response->getStatusCode() !== 403) {
                $allowed[] = "{$method} {$uri} -> {$response->getStatusCode()}";
            }
        }

        $this->assertEmpty($allowed, 'Estudiante debería recibir 403 en estas rutas profesor: ' . implode(', ', $allowed));
    }
}
