<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RepositorioUploadTest extends TestCase
{
    use RefreshDatabase;

    private $profesor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->profesor = User::factory()->create(['role' => 'profesor']);
    }

    public function test_profesor_can_upload_pdf()
    {
        Storage::fake('public');

        $this->actingAs($this->profesor);

        $archivo = UploadedFile::fake()->create('documento.pdf', 1024);

        $response = $this->post(route('profesor.repositorio.store'), [
            'titulo' => 'Guía de Redes',
            'descripcion' => 'Material de apoyo para la lección 1',
            'archivo' => $archivo,
        ]);

        $response->assertRedirect(route('profesor.repositorio.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('repositorio_archivos', [
            'titulo' => 'Guía de Redes',
            'descripcion' => 'Material de apoyo para la lección 1',
            'user_id' => $this->profesor->id,
            'tipo_archivo' => 'pdf',
        ]);

        $registro = \App\Models\RepositorioArchivo::first();
        Storage::disk('public')->assertExists($registro->archivo_path);
    }

    public function test_profesor_can_upload_docx()
    {
        Storage::fake('public');

        $this->actingAs($this->profesor);

        $archivo = UploadedFile::fake()->create('informe.docx', 2048);

        $response = $this->post(route('profesor.repositorio.store'), [
            'titulo' => 'Informe de Prácticas',
            'archivo' => $archivo,
        ]);

        $response->assertRedirect(route('profesor.repositorio.index'));

        $this->assertDatabaseHas('repositorio_archivos', [
            'titulo' => 'Informe de Prácticas',
            'user_id' => $this->profesor->id,
            'tipo_archivo' => 'docx',
        ]);
    }

    public function test_profesor_can_upload_pptx()
    {
        Storage::fake('public');

        $this->actingAs($this->profesor);

        $archivo = UploadedFile::fake()->create('presentacion.pptx', 3072);

        $response = $this->post(route('profesor.repositorio.store'), [
            'titulo' => 'Presentación del Módulo',
            'archivo' => $archivo,
        ]);

        $response->assertRedirect(route('profesor.repositorio.index'));

        $this->assertDatabaseHas('repositorio_archivos', [
            'titulo' => 'Presentación del Módulo',
            'user_id' => $this->profesor->id,
            'tipo_archivo' => 'pptx',
        ]);
    }

    public function test_upload_rejects_invalid_file_type()
    {
        $this->actingAs($this->profesor);

        $archivo = UploadedFile::fake()->create('virus.exe', 1024);

        $response = $this->post(route('profesor.repositorio.store'), [
            'titulo' => 'Archivo malicioso',
            'archivo' => $archivo,
        ]);

        $response->assertSessionHasErrors('archivo');
    }

    public function test_upload_rejects_file_too_large()
    {
        $this->actingAs($this->profesor);

        $archivo = UploadedFile::fake()->create('grande.pdf', 60000);

        $response = $this->post(route('profesor.repositorio.store'), [
            'titulo' => 'Archivo muy grande',
            'archivo' => $archivo,
        ]);

        $response->assertSessionHasErrors('archivo');
    }

    public function test_upload_requires_titulo()
    {
        $this->actingAs($this->profesor);

        $archivo = UploadedFile::fake()->create('documento.pdf', 1024);

        $response = $this->post(route('profesor.repositorio.store'), [
            'titulo' => '',
            'archivo' => $archivo,
        ]);

        $response->assertSessionHasErrors('titulo');
    }

    public function test_upload_requires_archivo()
    {
        $this->actingAs($this->profesor);

        $response = $this->post(route('profesor.repositorio.store'), [
            'titulo' => 'Sin archivo',
        ]);

        $response->assertSessionHasErrors('archivo');
    }

    public function test_estudiante_cannot_upload()
    {
        $estudiante = User::factory()->create(['role' => 'estudiante']);

        $this->actingAs($estudiante);

        $archivo = UploadedFile::fake()->create('documento.pdf', 1024);

        $response = $this->post(route('profesor.repositorio.store'), [
            'titulo' => 'Intento de subida',
            'archivo' => $archivo,
        ]);

        $response->assertStatus(403);
    }
}
