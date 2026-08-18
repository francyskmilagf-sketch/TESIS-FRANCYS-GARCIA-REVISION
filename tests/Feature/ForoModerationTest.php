<?php

namespace Tests\Feature;

use App\Models\ForoRespuesta;
use App\Models\ForoTema;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForoModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_profesor_can_delete_any_reply()
    {
        $profesor = User::factory()->create(['role' => 'profesor']);
        $estudiante = User::factory()->create(['role' => 'estudiante']);

        $tema = ForoTema::create([
            'user_id' => $estudiante->id,
            'titulo' => 'Tema del estudiante',
            'contenido' => 'Contenido',
        ]);

        $respuesta = ForoRespuesta::create([
            'tema_id' => $tema->id,
            'user_id' => $estudiante->id,
            'contenido' => 'Respuesta del estudiante',
        ]);

        $this->actingAs($profesor);

        $response = $this->delete(route('profesor.foro.respuestas.destroy', [$tema, $respuesta]));

        $response->assertRedirect(route('profesor.foro.show', $tema));

        $this->assertDatabaseMissing('foro_respuestas', ['id' => $respuesta->id]);
    }

    public function test_estudiante_can_delete_own_reply()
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
            'contenido' => 'Mi propia respuesta',
        ]);

        $this->actingAs($estudiante);

        $response = $this->delete(route('estudiante.foro.respuestas.destroy', [$tema, $respuesta]));

        $response->assertRedirect(route('estudiante.foro.show', $tema));

        $this->assertDatabaseMissing('foro_respuestas', ['id' => $respuesta->id]);
    }

    public function test_estudiante_cannot_delete_others_reply()
    {
        $estudianteA = User::factory()->create(['role' => 'estudiante']);
        $estudianteB = User::factory()->create(['role' => 'estudiante']);

        $tema = ForoTema::create([
            'user_id' => $estudianteA->id,
            'titulo' => 'Tema',
            'contenido' => 'Contenido',
        ]);

        $respuesta = ForoRespuesta::create([
            'tema_id' => $tema->id,
            'user_id' => $estudianteB->id,
            'contenido' => 'Respuesta de B',
        ]);

        $this->actingAs($estudianteA);

        $response = $this->delete(route('estudiante.foro.respuestas.destroy', [$tema, $respuesta]));

        $response->assertStatus(403);
    }
}
