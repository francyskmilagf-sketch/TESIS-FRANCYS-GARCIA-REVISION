<?php

namespace Tests\Feature;

use App\Models\Leccion;
use App\Models\Ova;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudentProgressCalculationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
    }

    public function test_student_without_ovas_has_zero_progress(): void
    {
        $estudiante = User::factory()->create(['role' => 'estudiante']);

        $ova = Ova::factory()->create();

        $estudiante->ovas()->attach($ova->id);

        $progreso = $ova->progreso($estudiante->id);

        $this->assertEquals(0, $progreso);
    }

    public function test_student_with_some_completed_lessons_has_partial_progress(): void
    {
        $profesor = User::factory()->create(['role' => 'profesor']);
        $estudiante = User::factory()->create(['role' => 'estudiante']);

        $ova = Ova::factory()->create(['profesor_id' => $profesor->id]);

        $leccion1 = Leccion::factory()->create(['ova_id' => $ova->id]);
        $leccion2 = Leccion::factory()->create(['ova_id' => $ova->id]);
        $leccion3 = Leccion::factory()->create(['ova_id' => $ova->id]);
        $leccion4 = Leccion::factory()->create(['ova_id' => $ova->id]);

        $estudiante->ovas()->attach($ova->id);

        DB::table('estudiante_leccion')->insert([
            'user_id' => $estudiante->id,
            'leccion_id' => $leccion1->id,
            'completed_at' => now(),
            'nota' => 8.5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('estudiante_leccion')->insert([
            'user_id' => $estudiante->id,
            'leccion_id' => $leccion2->id,
            'completed_at' => now(),
            'nota' => 9.0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $progreso = $ova->progreso($estudiante->id);

        $this->assertEquals(50, $progreso);
    }

    public function test_student_with_all_completed_lessons_has_full_progress(): void
    {
        $profesor = User::factory()->create(['role' => 'profesor']);
        $estudiante = User::factory()->create(['role' => 'estudiante']);

        $ova = Ova::factory()->create(['profesor_id' => $profesor->id]);

        $leccion1 = Leccion::factory()->create(['ova_id' => $ova->id]);
        $leccion2 = Leccion::factory()->create(['ova_id' => $ova->id]);

        $estudiante->ovas()->attach($ova->id);

        DB::table('estudiante_leccion')->insert([
            'user_id' => $estudiante->id,
            'leccion_id' => $leccion1->id,
            'completed_at' => now(),
            'nota' => 10.0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('estudiante_leccion')->insert([
            'user_id' => $estudiante->id,
            'leccion_id' => $leccion2->id,
            'completed_at' => now(),
            'nota' => 9.5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $progreso = $ova->progreso($estudiante->id);

        $this->assertEquals(100, $progreso);
    }

    public function test_ova_with_no_lessons_returns_zero_progress(): void
    {
        $estudiante = User::factory()->create(['role' => 'estudiante']);

        $ova = Ova::factory()->create();

        $estudiante->ovas()->attach($ova->id);

        $progreso = $ova->progreso($estudiante->id);

        $this->assertEquals(0, $progreso);
    }

    public function test_progress_is_calculated_correctly_with_three_of_five_lessons(): void
    {
        $profesor = User::factory()->create(['role' => 'profesor']);
        $estudiante = User::factory()->create(['role' => 'estudiante']);

        $ova = Ova::factory()->create(['profesor_id' => $profesor->id]);

        for ($i = 1; $i <= 5; $i++) {
            Leccion::factory()->create(['ova_id' => $ova->id]);
        }

        $estudiante->ovas()->attach($ova->id);

        $lecciones = $ova->lecciones()->take(3)->get();
        foreach ($lecciones as $leccion) {
            DB::table('estudiante_leccion')->insert([
                'user_id' => $estudiante->id,
                'leccion_id' => $leccion->id,
                'completed_at' => now(),
                'nota' => 8.0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $progreso = $ova->progreso($estudiante->id);

        $this->assertEquals(60, $progreso);
    }

    public function test_global_progress_is_calculated_for_student_with_multiple_ovas(): void
    {
        $profesor = User::factory()->create(['role' => 'profesor']);
        $estudiante = User::factory()->create(['role' => 'estudiante']);

        $ova1 = Ova::factory()->create(['profesor_id' => $profesor->id]);
        $ova2 = Ova::factory()->create(['profesor_id' => $profesor->id]);

        $leccionOva1 = Leccion::factory()->create(['ova_id' => $ova1->id]);
        $leccionOva2 = Leccion::factory()->create(['ova_id' => $ova2->id]);

        $estudiante->ovas()->attach([$ova1->id, $ova2->id]);

        DB::table('estudiante_leccion')->insert([
            'user_id' => $estudiante->id,
            'leccion_id' => $leccionOva1->id,
            'completed_at' => now(),
            'nota' => 10.0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $progresoOva1 = $ova1->progreso($estudiante->id);
        $progresoOva2 = $ova2->progreso($estudiante->id);

        $progresoGlobal = round(($progresoOva1 + $progresoOva2) / 2);

        $this->assertEquals(50, $progresoGlobal);
    }

    public function test_completed_at_null_means_lesson_not_completed(): void
    {
        $profesor = User::factory()->create(['role' => 'profesor']);
        $estudiante = User::factory()->create(['role' => 'estudiante']);

        $ova = Ova::factory()->create(['profesor_id' => $profesor->id]);

        $leccion = Leccion::factory()->create(['ova_id' => $ova->id]);

        $estudiante->ovas()->attach($ova->id);

        DB::table('estudiante_leccion')->insert([
            'user_id' => $estudiante->id,
            'leccion_id' => $leccion->id,
            'completed_at' => null,
            'nota' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $progreso = $ova->progreso($estudiante->id);

        $this->assertEquals(0, $progreso);
    }
}
