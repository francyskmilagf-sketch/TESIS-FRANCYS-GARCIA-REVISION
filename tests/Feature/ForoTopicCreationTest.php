<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForoTopicCreationTest extends TestCase
{
    use RefreshDatabase;

    private $profesor;
    private $estudiante;

    protected function setUp(): void
    {
        parent::setUp();

        $this->profesor = User::factory()->create(['role' => 'profesor']);
        $this->estudiante = User::factory()->create(['role' => 'estudiante']);
    }

    public function test_profesor_can_create_topic()
    {
        $this->actingAs($this->profesor);

        $response = $this->post(route('profesor.foro.store'), [
            'titulo' => 'Tema de prueba del profesor',
            'contenido' => 'Contenido de prueba del profesor',
        ]);

        $response->assertRedirect(route('profesor.foro.index'));

        $this->assertDatabaseHas('foro_temas', [
            'titulo' => 'Tema de prueba del profesor',
            'user_id' => $this->profesor->id,
        ]);
    }

    public function test_estudiante_can_create_topic()
    {
        $this->actingAs($this->estudiante);

        $response = $this->post(route('estudiante.foro.store'), [
            'titulo' => 'Tema de prueba del estudiante',
            'contenido' => 'Contenido de prueba del estudiante',
        ]);

        $response->assertRedirect(route('estudiante.foro'));

        $this->assertDatabaseHas('foro_temas', [
            'titulo' => 'Tema de prueba del estudiante',
            'user_id' => $this->estudiante->id,
        ]);
    }

    public function test_topic_requires_titulo()
    {
        $this->actingAs($this->profesor);

        $response = $this->post(route('profesor.foro.store'), [
            'titulo' => '',
            'contenido' => 'Contenido válido',
        ]);

        $response->assertSessionHasErrors('titulo');
    }

    public function test_topic_requires_contenido()
    {
        $this->actingAs($this->estudiante);

        $response = $this->post(route('estudiante.foro.store'), [
            'titulo' => 'Título válido',
            'contenido' => '',
        ]);

        $response->assertSessionHasErrors('contenido');
    }
}
