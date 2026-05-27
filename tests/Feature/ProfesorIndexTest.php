<?php

namespace Tests\Feature;

use App\Models\Ova;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class ProfesorIndexTest extends TestCase
{
    use DatabaseMigrations;

    public function test_profesor_can_access_estudiantes_page(): void
    {
        $profesor = User::factory()->create([
            'role' => 'profesor',
        ]);

        $response = $this->actingAs($profesor)
            ->get(route('profesor.estudiantes.index'));

        $response->assertStatus(200);
        $response->assertSee('Gestión de Estudiantes');
    }

    public function test_profesor_sees_all_students(): void
    {
        $estudiante1 = User::factory()->create(['role' => 'estudiante']);
        $estudiante2 = User::factory()->create(['role' => 'estudiante']);

        $response = $this->actingAs(User::factory()->create(['role' => 'profesor']))
            ->get(route('profesor.estudiantes.index'));

        $response->assertStatus(200);
        $response->assertSee($estudiante1->name);
        $response->assertSee($estudiante2->name);
    }

    public function test_admin_can_access_estudiantes_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'administrador',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('profesor.estudiantes.index'));

        $response->assertStatus(200);
        $response->assertSee('Gestión de Estudiantes');
    }

    public function test_admin_sees_all_students(): void
    {
        $profesor = User::factory()->create(['role' => 'profesor']);
        $ova = Ova::create([
            'numero_modulo' => 1,
            'titulo' => 'OVA Test',
            'descripcion' => 'Test OVA',
            'profesor_id' => $profesor->id,
        ]);

        $estudiante1 = User::factory()->create(['role' => 'estudiante']);
        $estudiante2 = User::factory()->create(['role' => 'estudiante']);

        $estudiante1->ovas()->attach($ova->id);
        $estudiante2->ovas()->attach($ova->id);

        $admin = User::factory()->create(['role' => 'administrador']);

        $response = $this->actingAs($admin)
            ->get(route('profesor.estudiantes.index'));

        $response->assertStatus(200);
        $response->assertSee($estudiante1->name);
        $response->assertSee($estudiante2->name);
    }

    public function test_estudiante_cannot_access_estudiantes_page(): void
    {
        $estudiante = User::factory()->create([
            'role' => 'estudiante',
        ]);

        $response = $this->actingAs($estudiante)
            ->get(route('profesor.estudiantes.index'));

        $response->assertStatus(403);
    }

    public function test_unauthenticated_user_cannot_access_estudiantes_page(): void
    {
        $response = $this->get(route('profesor.estudiantes.index'));

        $response->assertRedirect('/login');
    }
}
