<?php

namespace App\Http\Controllers\profesor;

use App\Http\Controllers\Controller;
use App\Models\Autoevaluacion\Opcion;
use App\Models\Autoevaluacion\Pregunta;
use App\Models\Ova;
use App\Models\OvaEvaluacion;
use Illuminate\Http\Request;

class OvaEvaluacionController extends Controller
{
    public function index(Ova $ova, string $tipo)
    {
        $evaluacion = $ova->evaluaciones()->where('tipo', $tipo)->first();

        return view('profesor.ova.evaluacion', compact('ova', 'tipo', 'evaluacion'));
    }

    public function store(Request $request, Ova $ova, string $tipo)
    {
        $request->validate([
            'titulo' => 'nullable|string|max:255',
        ]);

        $evaluacion = $ova->evaluaciones()->updateOrCreate(
            ['tipo' => $tipo],
            ['titulo' => $request->titulo ?? ucfirst($tipo) . ' Test - ' . $ova->titulo]
        );

        return redirect()->route('profesor.ova.evaluacion.edit', [$ova->id, $tipo])
            ->with('success', ucfirst($tipo) . '-test creado correctamente.');
    }

    public function edit(Ova $ova, string $tipo)
    {
        $evaluacion = $ova->evaluaciones()->where('tipo', $tipo)->with('preguntas.opciones')->first();

        if (!$evaluacion) {
            return redirect()->route('profesor.ova.evaluacion.index', [$ova->id, $tipo])
                ->with('error', 'Primero crea la evaluación.');
        }

        return view('profesor.ova.evaluacion', compact('ova', 'tipo', 'evaluacion'));
    }

    public function update(Request $request, Ova $ova, string $tipo)
    {
        $evaluacion = $ova->evaluaciones()->where('tipo', $tipo)->firstOrFail();

        $evaluacion->update([
            'titulo' => $request->titulo ?? $evaluacion->titulo,
        ]);

        if ($request->has('preguntas')) {
            $preguntasIds = [];

            foreach ($request->preguntas as $preg) {
                if (empty($preg['texto'])) {
                    continue;
                }

                $pregunta = Pregunta::updateOrCreate(
                    ['id' => $preg['id'] ?? null],
                    [
                        'pregunta' => $preg['texto'],
                        'ova_evaluacion_id' => $evaluacion->id,
                        'tipo' => 'autoevaluacion',
                        'explicacion' => $preg['explicacion'] ?? null,
                    ]
                );

                $preguntasIds[] = $pregunta->id;

                $opcionesIds = [];
                foreach ($preg['opciones'] as $i => $op) {
                    if (empty($op['texto'])) {
                        continue;
                    }

                    $opcion = Opcion::updateOrCreate(
                        ['id' => $op['id'] ?? null],
                        [
                            'pregunta_id' => $pregunta->id,
                            'texto' => $op['texto'],
                            'correcta' => (int) $i === (int) ($preg['correcta'] ?? 0),
                        ]
                    );
                    $opcionesIds[] = $opcion->id;
                }

                Opcion::where('pregunta_id', $pregunta->id)
                    ->whereNotIn('id', $opcionesIds)
                    ->delete();
            }

            Pregunta::where('ova_evaluacion_id', $evaluacion->id)
                ->whereNotIn('id', $preguntasIds)
                ->delete();
        }

        return redirect()->route('profesor.ova.show', $ova->id)
            ->with('success', ucfirst($tipo) . '-test guardado correctamente.');
    }

    public function destroy(Ova $ova, string $tipo)
    {
        $evaluacion = $ova->evaluaciones()->where('tipo', $tipo)->first();

        if ($evaluacion) {
            foreach ($evaluacion->preguntas as $pregunta) {
                $pregunta->opciones()->delete();
                $pregunta->delete();
            }
            $evaluacion->delete();
        }

        return redirect()->route('profesor.ova.show', $ova->id)
            ->with('success', ucfirst($tipo) . '-test eliminado correctamente.');
    }
}
