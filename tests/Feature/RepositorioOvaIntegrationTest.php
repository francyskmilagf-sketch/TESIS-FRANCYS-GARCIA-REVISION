<?php

namespace Tests\Feature;

use App\Models\Ova;
use App\Models\RepositorioArchivo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RepositorioOvaIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private $profesor;
    private $otroProfesor;
    private $estudiante;
    private $ova;
    private $archivoProfesor;
    private $archivoOtro;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->profesor = User::factory()->create(['role' => 'profesor']);
        $this->otroProfesor = User::factory()->create(['role' => 'profesor']);
        $this->estudiante = User::factory()->create(['role' => 'estudiante']);

        $this->ova = Ova::factory()->create([
            'profesor_id' => $this->profesor->id,
        ]);

        $this->actingAs($this->profesor)->post(route('profesor.repositorio.store'), [
            'titulo' => 'Archivo del profesor',
            'descripcion' => 'Descripción del profesor',
            'archivo' => UploadedFile::fake()->create('documento.pdf', 1024),
        ]);

        $this->archivoProfesor = RepositorioArchivo::where('user_id', $this->profesor->id)->first();

        $this->actingAs($this->otroProfesor)->post(route('profesor.repositorio.store'), [
            'titulo' => 'Archivo de otro profesor',
            'descripcion' => 'No debería aparecer',
            'archivo' => UploadedFile::fake()->create('otro.pdf', 1024),
        ]);

        $this->archivoOtro = RepositorioArchivo::where('user_id', $this->otroProfesor->id)->first();
    }

    public function test_ova_runtime_shows_profesor_repositorio_files()
    {
        $response = $this->get('/ova-runtime/' . $this->ova->id);

        $response->assertStatus(200);
        $response->assertSee('Materiales Complementarios');
        $response->assertSee('Archivo del profesor');
        $response->assertSee('Ver PDF');
        $response->assertSee('Descargar');
    }

    public function test_ova_runtime_does_not_show_other_profesor_files()
    {
        $response = $this->get('/ova-runtime/' . $this->ova->id);

        $response->assertStatus(200);
        $response->assertDontSee('Archivo de otro profesor');
    }

    public function test_ova_runtime_hides_section_when_profesor_has_no_files()
    {
        $profesorSinArchivos = User::factory()->create(['role' => 'profesor']);
        $ovaSinArchivos = Ova::factory()->create([
            'profesor_id' => $profesorSinArchivos->id,
        ]);

        $response = $this->get('/ova-runtime/' . $ovaSinArchivos->id);

        $response->assertStatus(200);
        $response->assertDontSee('Materiales Complementarios');
    }

    public function test_estudiante_ova_view_shows_profesor_repositorio_files()
    {
        \DB::table('estudiante_ova')->insert([
            'user_id' => $this->estudiante->id,
            'ova_id' => $this->ova->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($this->estudiante)
            ->get(route('estudiante.ova.show', $this->ova->id));

        $response->assertStatus(200);
        $response->assertSee('Materiales Complementarios');
        $response->assertSee('Archivo del profesor');
    }

    public function test_profesor_vista_estudiante_shows_repositorio_files()
    {
        $response = $this->actingAs($this->profesor)
            ->get(route('profesor.ova.vistaEstudiante', $this->ova->id));

        $response->assertStatus(200);
        $response->assertSee('Materiales Complementarios');
        $response->assertSee('Archivo del profesor');
    }
}
