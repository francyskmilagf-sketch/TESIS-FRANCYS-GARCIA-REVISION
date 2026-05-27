<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Leccion;
use App\Models\Ova;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OvaPresentationController extends Controller
{
    /**
     * Mostrar el OVA con el layout independiente (sin sidebar).
     * Esta es la vista "encapsulada" del OVA.
     */
    public function showOva($id)
    {
        $user = auth()->user();

        // Verificar que el estudiante tenga acceso al OVA
        $acceso = DB::table('estudiante_ova')
            ->where('user_id', $user->id)
            ->where('ova_id', $id)
            ->exists();

        if (!$acceso) {
            abort(403, 'No tienes acceso a este OVA.');
        }

        // Cargar OVA con lecciones
        $ova = Ova::with(['lecciones', 'guia'])->findOrFail($id);
        $progreso = $ova->progreso($user->id) ?? 0;

        // Usar el nuevo layout independiente
        return view('estudiante.ova.show-encapsulado', [
            'ova' => $ova,
            'progreso' => $progreso,
            'modo' => 'estudiante',
        ]);
    }

    /**
     * Mostrar una lección específica dentro del OVA encapsulado.
     */
    public function showLeccion($leccionId)
    {
        $user = auth()->user();

        // Cargar lección con relaciones
        $leccion = Leccion::with([
            'ova',
            'actividadesRefuerzo.dragdropItems',
            'actividadesRefuerzo.crucigrama.palabras',
            'actividadesRefuerzo.sopaDeLetras.palabras',
            'actividadesRefuerzo.memoria.cartas',
            'actividadesRefuerzo.preguntas.opciones',
            'autoevaluacionRelacion.preguntas.opciones',
        ])->findOrFail($leccionId);

        // Verificar acceso
        if (!$this->validarAccesoOva($leccion)) {
            abort(403, 'No tienes acceso a esta lección.');
        }

        $ova = $leccion->ova;
        $progreso = $ova->progreso($user->id) ?? 0;

        // Marcar como completada (si aún no lo estaba)
        $user->lecciones()->syncWithoutDetaching([
            $leccion->id => ['completed_at' => now()],
        ]);

        $escenarios = $leccion->escenarios ?? [];
        $modo = 'estudiante';

        // Usar el layout encapsulado para lecciones
        return view('estudiante.lecciones.show-encapsulado', compact(
            'leccion',
            'ova',
            'progreso',
            'escenarios',
            'modo'
        ));
    }

    /**
     * Mostrar una actividad de refuerzo dentro del OVA encapsulado.
     */
    public function showActividad($leccionId, $actividadId)
    {
        $leccion = Leccion::with([
            'actividadesRefuerzo.dragdropItems',
            'actividadesRefuerzo.crucigrama.palabras',
            'actividadesRefuerzo.sopaDeLetras.palabras',
            'actividadesRefuerzo.memoria.cartas',
            'actividadesRefuerzo.preguntas.opciones',
        ])->findOrFail($leccionId);

        if (!$this->validarAccesoOva($leccion)) {
            abort(403, 'No tienes permiso para acceder a esta actividad.');
        }

        $actividad = $leccion->actividadesRefuerzo->firstWhere('id', $actividadId);

        if (!$actividad) {
            abort(404, 'Actividad no encontrada');
        }

        $ova = $leccion->ova;
        $progreso = $ova->progreso(auth()->user()->id) ?? 0;

        // Renderizar según el tipo de actividad - usar vistas dedicadas del estudiante
        switch ($actividad->subtipo) {
            case 'crucigrama':
                return view('estudiante.lecciones.crucigrama', compact('leccion', 'actividad', 'ova'));

            case 'sopa':
                return view('estudiante.lecciones.sopa', compact('leccion', 'actividad', 'ova'));

            case 'memoria':
                return view('estudiante.lecciones.memoria', compact('leccion', 'actividad', 'ova'));

            case 'quiz':
                $preguntas = $actividad->preguntas()->with('opciones')->get();
                $quizData = $preguntas->map(function ($pregunta) {
                    return [
                        'question' => $pregunta->pregunta,
                        'options' => $pregunta->opciones->map(function ($opcion) {
                            return [
                                'text' => $opcion->texto,
                                'correct' => (bool) $opcion->correcta,
                                'rationale' => $opcion->explicacion ?? '',
                            ];
                        })->toArray(),
                    ];
                })->toArray();
                return view('estudiante.lecciones.quiz', compact('leccion', 'actividad', 'ova', 'quizData'));

            case 'dragdrop':
            default:
                return view('estudiante.lecciones.dragdrop', compact('leccion', 'actividad', 'ova'));
        }
    }

    /**
     * Mostrar la autoevaluación dentro del OVA encapsulado.
     */
    public function showAutoevaluacion($leccionId)
    {
        $leccion = Leccion::with('autoevaluacionRelacion.preguntas.opciones', 'ova')->findOrFail($leccionId);

        if (!$this->validarAccesoOva($leccion)) {
            abort(403, 'No tienes permiso para acceder a esta autoevaluación.');
        }

        $autoeval = $leccion->autoevaluacionRelacion;

        if (!$autoeval) {
            abort(404, 'Esta lección no tiene autoevaluación.');
        }

        $ova = $leccion->ova;
        $progreso = $ova->progreso(auth()->user()->id) ?? 0;

        $preguntas = $autoeval->preguntas()->with('opciones')->get();

        $quizData = $preguntas->map(function ($pregunta) {
            return [
                'question' => $pregunta->pregunta,
                'options' => $pregunta->opciones->map(function ($opcion) {
                    return [
                        'text' => $opcion->texto,
                        'correct' => (bool) $opcion->correcta,
                    ];
                })->toArray(),
            ];
        })->toArray();

        return view('profesor.lecciones.autoevaluacion', compact('leccion', 'quizData'));
    }

    /**
     * Validar que el estudiante tenga acceso al OVA de la lección.
     */
    private function validarAccesoOva(Leccion $leccion): bool
    {
        $user = auth()->user();
        $ova = $leccion->ova;

        if (!$ova) {
            return false;
        }

        return DB::table('estudiante_ova')
            ->where('user_id', $user->id)
            ->where('ova_id', $ova->id)
            ->exists();
    }
}