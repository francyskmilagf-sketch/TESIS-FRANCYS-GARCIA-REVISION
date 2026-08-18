<?php

namespace Tests\Feature;

use App\Models\ForoTema;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForoClosureTest extends TestCase
{
    use RefreshDatabase;

    public function test_profesor_can_close_topic()
    {
        $profesor = User::factory()->create(['role' => 'profesor']);
        $tema = ForoTema::create([
            'user_id' => $profesor->id,
            'titulo' => 'Tema para cerrar',
            'contenido' => 'Contenido del tema',
        ]);

        $this->actingAs($profesor);

        $response = $this->put(route('profesor.foro.cerrar', $tema), [
            'conclusion' => 'Conclusión del tema cerrado',
        ]);

        $response->assertRedirect(route('profesor.foro.show', $tema));

        $this->assertDatabaseHas('foro_temas', [
            'id' => $tema->id,
            'cerrado' => true,
            'conclusion' => 'Conclusión del tema cerrado',
        ]);
    }

    public function test_estudiante_cannot_close_topic()
    {
        $estudiante = User::factory()->create(['role' => 'estudiante']);
        $profesor = User::factory()->create(['role' => 'profesor']);
        $tema = ForoTema::create([
            'user_id' => $profesor->id,
            'titulo' => 'Tema para cerrar',
            'contenido' => 'Contenido',
        ]);

        $this->actingAs($estudiante);

        $response = $this->put(route('profesor.foro.cerrar', $tema), [
            'conclusion' => 'Intento de cierre',
        ]);

        $response->assertStatus(403);
    }

    public function test_closure_requires_conclusion()
    {
        $profesor = User::factory()->create(['role' => 'profesor']);
        $tema = ForoTema::create([
            'user_id' => $profesor->id,
            'titulo' => 'Tema para cerrar',
            'contenido' => 'Contenido',
        ]);

        $this->actingAs($profesor);

        $response = $this->put(route('profesor.foro.cerrar', $tema), [
            'conclusion' => '',
        ]);

        $response->assertSessionHasErrors('conclusion');
    }
}
