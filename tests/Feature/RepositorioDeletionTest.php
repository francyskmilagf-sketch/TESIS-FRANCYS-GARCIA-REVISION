<?php

namespace Tests\Feature;

use App\Models\RepositorioArchivo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RepositorioDeletionTest extends TestCase
{
    use RefreshDatabase;

    private $profesor;
    private $archivo;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->profesor = User::factory()->create(['role' => 'profesor']);

        $file = UploadedFile::fake()->create('documento.pdf', 1024);

        $this->actingAs($this->profesor)->post(route('profesor.repositorio.store'), [
            'titulo' => 'Test',
            'archivo' => $file,
        ]);

        $this->archivo = RepositorioArchivo::first();
    }

    public function test_profesor_can_delete_file()
    {
        $this->actingAs($this->profesor);

        $response = $this->delete(route('profesor.repositorio.destroy', $this->archivo));

        $response->assertRedirect(route('profesor.repositorio.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('repositorio_archivos', ['id' => $this->archivo->id]);
    }

    public function test_delete_removes_physical_file_from_disk()
    {
        $this->actingAs($this->profesor);

        Storage::disk('public')->assertExists($this->archivo->archivo_path);

        $this->delete(route('profesor.repositorio.destroy', $this->archivo));

        Storage::disk('public')->assertMissing($this->archivo->archivo_path);
    }

    public function test_estudiante_cannot_delete_file()
    {
        $estudiante = User::factory()->create(['role' => 'estudiante']);

        $this->actingAs($estudiante);

        $response = $this->delete(route('profesor.repositorio.destroy', $this->archivo));

        $response->assertStatus(403);

        $this->assertDatabaseHas('repositorio_archivos', ['id' => $this->archivo->id]);
    }

    public function test_delete_nonexistent_file_returns_404()
    {
        $this->actingAs($this->profesor);

        $response = $this->delete('/profesor/repositorio/99999');

        $response->assertStatus(404);
    }
}
