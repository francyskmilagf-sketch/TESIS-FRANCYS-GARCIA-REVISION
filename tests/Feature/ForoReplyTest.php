<?php

namespace Tests\Feature;

use App\Models\ForoTema;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForoReplyTest extends TestCase
{
    use RefreshDatabase;

    private $profesor;
    private $estudiante;
    private $tema;

    protected function setUp(): void
    {
        parent::setUp();

        $this->profesor = User::factory()->create(['role' => 'profesor']);
        $this->estudiante = User::factory()->create(['role' => 'estudiante']);

        $this->tema = ForoTema::create([
            'user_id' => $this->profesor->id,
            'titulo' => 'Tema para pruebas de respuesta',
            'contenido' => 'Contenido del tema de prueba',
        ]);
    }

    public function test_profesor_can_reply_to_topic()
    {
        $this->actingAs($this->profesor);

        $response = $this->post(route('profesor.foro.respuestas.store', $this->tema), [
            'contenido' => 'Respuesta del profesor al tema',
        ]);

        $response->assertRedirect(route('profesor.foro.show', $this->tema));

        $this->assertDatabaseHas('foro_respuestas', [
            'tema_id' => $this->tema->id,
            'user_id' => $this->profesor->id,
            'contenido' => 'Respuesta del profesor al tema',
        ]);
    }

    public function test_estudiante_can_reply_to_topic()
    {
        $this->actingAs($this->estudiante);

        $response = $this->post(route('estudiante.foro.respuestas.store', $this->tema), [
            'contenido' => 'Respuesta del estudiante al tema',
        ]);

        $response->assertRedirect(route('estudiante.foro.show', $this->tema));

        $this->assertDatabaseHas('foro_respuestas', [
            'tema_id' => $this->tema->id,
            'user_id' => $this->estudiante->id,
            'contenido' => 'Respuesta del estudiante al tema',
        ]);
    }

    public function test_reply_requires_contenido()
    {
        $this->actingAs($this->profesor);

        $response = $this->post(route('profesor.foro.respuestas.store', $this->tema), [
            'contenido' => '',
        ]);

        $response->assertSessionHasErrors('contenido');
    }
}
