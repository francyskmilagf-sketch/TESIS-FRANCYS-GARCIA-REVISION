<?php

namespace Tests\Feature;

use App\Models\RepositorioArchivo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RepositorioPermissionTest extends TestCase
{
    use RefreshDatabase;

    private $profesor;
    private $estudiante;
    private $archivo;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->profesor = User::factory()->create(['role' => 'profesor']);
        $this->estudiante = User::factory()->create(['role' => 'estudiante']);

        $this->actingAs($this->profesor)->post(route('profesor.repositorio.store'), [
            'titulo' => 'Documento de prueba',
            'archivo' => UploadedFile::fake()->create('test.pdf', 1024),
        ]);

        $this->archivo = RepositorioArchivo::first();
    }

    public function test_estudiante_cannot_access_management_routes()
    {
        $this->actingAs($this->estudiante);

        $routes = [
            ['GET', '/profesor/repositorio'],
            ['GET', '/profesor/repositorio/create'],
            ['GET', "/profesor/repositorio/{$this->archivo->id}/edit"],
            ['POST', '/profesor/repositorio'],
            ['PUT', "/profesor/repositorio/{$this->archivo->id}"],
            ['DELETE', "/profesor/repositorio/{$this->archivo->id}"],
        ];

        $allowed = [];

        foreach ($routes as [$method, $uri]) {
            $response = $this->call($method, $uri);
            if ($response->getStatusCode() !== 403) {
                $allowed[] = "{$method} {$uri} -> {$response->getStatusCode()}";
            }
        }

        $this->assertEmpty($allowed, 'Estudiante debería recibir 403 en rutas gestión repositorio: ' . implode(', ', $allowed));
    }

    public function test_profesor_can_access_management_routes()
    {
        $this->actingAs($this->profesor);

        $response = $this->get(route('profesor.repositorio.index'));
        $response->assertStatus(200);

        $response = $this->get(route('profesor.repositorio.create'));
        $response->assertStatus(200);

        $response = $this->get(route('profesor.repositorio.edit', $this->archivo));
        $response->assertStatus(200);
    }

    public function test_estudiante_can_access_readonly_routes()
    {
        $this->actingAs($this->estudiante);

        $response = $this->get(route('estudiante.repositorio'));
        $response->assertStatus(200);

        $response = $this->get(route('estudiante.repositorio.download', $this->archivo));
        $response->assertStatus(200);
    }
}
