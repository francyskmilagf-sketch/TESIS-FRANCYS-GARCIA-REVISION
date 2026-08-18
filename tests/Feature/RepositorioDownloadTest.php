<?php

namespace Tests\Feature;

use App\Models\RepositorioArchivo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RepositorioDownloadTest extends TestCase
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
            'titulo' => 'Archivo de prueba',
            'descripcion' => 'Descripción',
            'archivo' => UploadedFile::fake()->create('documento.pdf', 2048),
        ]);

        $this->archivo = RepositorioArchivo::first();
    }

    public function test_profesor_can_download_file()
    {
        $this->actingAs($this->profesor);

        $response = $this->get(route('profesor.repositorio.download', $this->archivo));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_estudiante_can_download_file()
    {
        $this->actingAs($this->estudiante);

        $response = $this->get(route('estudiante.repositorio.download', $this->archivo));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_download_nonexistent_file_returns_404()
    {
        $this->actingAs($this->profesor);

        $id = $this->archivo->id;
        $this->archivo->delete();

        Storage::disk('public')->delete($this->archivo->archivo_path);

        $response = $this->get(route('profesor.repositorio.download', $id));

        $response->assertStatus(404);
    }

    public function test_profesor_download_increments_counter()
    {
        $this->actingAs($this->profesor);

        $this->assertEquals(0, $this->archivo->fresh()->descargas);

        $this->get(route('profesor.repositorio.download', $this->archivo));
        $this->assertEquals(1, $this->archivo->fresh()->descargas);

        $this->get(route('profesor.repositorio.download', $this->archivo));
        $this->assertEquals(2, $this->archivo->fresh()->descargas);
    }

    public function test_estudiante_download_increments_counter()
    {
        $this->actingAs($this->estudiante);

        $this->assertEquals(0, $this->archivo->fresh()->descargas);

        $this->get(route('estudiante.repositorio.download', $this->archivo));
        $this->assertEquals(1, $this->archivo->fresh()->descargas);
    }
}
