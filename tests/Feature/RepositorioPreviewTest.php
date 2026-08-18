<?php

namespace Tests\Feature;

use App\Models\RepositorioArchivo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RepositorioPreviewTest extends TestCase
{
    use RefreshDatabase;

    private $profesor;
    private $estudiante;
    private $pdf;
    private $docx;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->profesor = User::factory()->create(['role' => 'profesor']);
        $this->estudiante = User::factory()->create(['role' => 'estudiante']);

        $this->actingAs($this->profesor)->post(route('profesor.repositorio.store'), [
            'titulo' => 'PDF de prueba',
            'archivo' => UploadedFile::fake()->create('doc.pdf', 1024),
        ]);
        $this->pdf = RepositorioArchivo::where('tipo_archivo', 'pdf')->first();

        $this->actingAs($this->profesor)->post(route('profesor.repositorio.store'), [
            'titulo' => 'Word de prueba',
            'archivo' => UploadedFile::fake()->create('doc.docx', 1024),
        ]);
        $this->docx = RepositorioArchivo::where('tipo_archivo', 'docx')->first();
    }

    public function test_profesor_can_preview_pdf()
    {
        $this->actingAs($this->profesor);

        $response = $this->get(route('profesor.repositorio.preview', $this->pdf));

        $response->assertStatus(200);
        $response->assertSee('Vista previa');
        $response->assertSee('application/pdf', false);
    }

    public function test_estudiante_can_preview_pdf()
    {
        $this->actingAs($this->estudiante);

        $response = $this->get(route('estudiante.repositorio.preview', $this->pdf));

        $response->assertStatus(200);
        $response->assertSee('Vista previa');
    }

    public function test_preview_rejects_non_pdf()
    {
        $this->actingAs($this->profesor);

        $response = $this->get(route('profesor.repositorio.preview', $this->docx));

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_preview_nonexistent_file_returns_404()
    {
        $this->actingAs($this->profesor);

        $id = $this->pdf->id;
        $this->pdf->delete();
        Storage::disk('public')->delete($this->pdf->archivo_path);

        $response = $this->get(route('profesor.repositorio.preview', $id));

        $response->assertStatus(404);
    }

    public function test_preview_view_has_embed_and_download_link()
    {
        $this->actingAs($this->profesor);

        $response = $this->get(route('profesor.repositorio.preview', $this->pdf));

        $response->assertSee('embed');
        $response->assertSee('Descargar');
        $response->assertSee('Volver al repositorio');
    }
}
