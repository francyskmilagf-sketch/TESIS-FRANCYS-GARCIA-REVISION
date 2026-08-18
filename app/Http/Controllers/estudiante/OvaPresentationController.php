<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Actividades\ActividadRefuerzo;
use App\Models\EstudianteActividad;
use App\Models\Leccion;
use App\Models\Ova;
use App\Models\RepositorioArchivo;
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

        if (! $acceso) {
            abort(403, 'No tienes acceso a este OVA.');
        }

        // Cargar OVA con lecciones, actividades y glosario
        $ova = Ova::with([
            'lecciones.actividadesRefuerzo.dragdropItems',
            'lecciones.actividadesRefuerzo.crucigrama.palabras',
            'lecciones.actividadesRefuerzo.sopaDeLetras.palabras',
            'lecciones.actividadesRefuerzo.memoria.cartas',
            'lecciones.actividadesRefuerzo.preguntas.opciones',
            'lecciones.autoevaluacionRelacion.preguntas.opciones',
            'evaluaciones',
            'guia',
            'glosarioTerminos',
            'enlacesWeb',
            'referencias',
            'creditos',
        ])->findOrFail($id);
        $archivosRepositorio = $ova->profesor_id
            ? RepositorioArchivo::where('user_id', $ova->profesor_id)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        $progreso = $ova->progresoReal($user->id) ?? 0;

        $preEvaluacion = $ova->evaluaciones->where('tipo', 'pre')->first();
        $postEvaluacion = $ova->evaluaciones->where('tipo', 'post')->first();

        $resultadoPre = $preEvaluacion
            ? \App\Models\OvaEvaluacionResultado::where('user_id', $user->id)
                ->where('ova_evaluacion_id', $preEvaluacion->id)->first()
            : null;
        $resultadoPost = $postEvaluacion
            ? \App\Models\OvaEvaluacionResultado::where('user_id', $user->id)
                ->where('ova_evaluacion_id', $postEvaluacion->id)->first()
            : null;

        return view('estudiante.ova.show-encapsulado', [
            'ova' => $ova,
            'progreso' => $progreso,
            'modo' => 'estudiante',
            'archivosRepositorio' => $archivosRepositorio,
            'puntajePre' => $resultadoPre->puntaje ?? null,
            'totalPre' => $resultadoPre->total ?? null,
            'puntajePost' => $resultadoPost->puntaje ?? null,
            'totalPost' => $resultadoPost->total ?? null,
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
        if (! $this->validarAccesoOva($leccion)) {
            abort(403, 'No tienes acceso a esta lección.');
        }

        $ova = $leccion->ova;
        $progreso = $ova->progresoReal($user->id) ?? 0;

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

        if (! $this->validarAccesoOva($leccion)) {
            abort(403, 'No tienes permiso para acceder a esta actividad.');
        }

        $actividad = $leccion->actividadesRefuerzo->firstWhere('id', $actividadId);

        if (! $actividad) {
            abort(404, 'Actividad no encontrada');
        }

        $ova = $leccion->ova;
        $progreso = $ova->progresoReal(auth()->user()->id) ?? 0;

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

        if (! $this->validarAccesoOva($leccion)) {
            abort(403, 'No tienes permiso para acceder a esta autoevaluación.');
        }

        $autoeval = $leccion->autoevaluacionRelacion;

        if (! $autoeval) {
            abort(404, 'Esta lección no tiene autoevaluación.');
        }

        $ova = $leccion->ova;
        $progreso = $ova->progresoReal(auth()->user()->id) ?? 0;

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
     * Guardar el intento de una actividad completada por el estudiante.
     */
    public function completarActividad(Request $request, $actividadId)
    {
        $user = auth()->user();

        $actividad = ActividadRefuerzo::with('leccion.ova')->findOrFail($actividadId);

        if (! $this->validarAccesoOva($actividad->leccion)) {
            abort(403, 'No tienes acceso a esta actividad.');
        }

        $request->validate([
            'puntaje' => 'nullable|numeric|min:0|max:100',
        ]);

        EstudianteActividad::updateOrCreate(
            [
                'user_id' => $user->id,
                'actividad_refuerzo_id' => $actividad->id,
            ],
            [
                'puntaje' => $request->puntaje,
                'completed_at' => now(),
            ]
        );

        return response()->json(['success' => true]);
    }

    /**
     * Mostrar una evaluación (pre-test / post-test) del OVA.
     */
    public function showEvaluacion($ovaId, $tipo)
    {
        $user = auth()->user();

        $esModoProfesor = in_array($user->role, ['profesor', 'administrador']);

        if (! $esModoProfesor) {
            $acceso = DB::table('estudiante_ova')
                ->where('user_id', $user->id)
                ->where('ova_id', $ovaId)
                ->exists();

            if (! $acceso) {
                abort(403, 'No tienes acceso a este OVA.');
            }
        }

        $ova = Ova::with('evaluaciones.preguntas.opciones')->findOrFail($ovaId);

        $evaluacion = $ova->evaluaciones->where('tipo', $tipo)->first();

        if (! $evaluacion) {
            abort(404, 'Evaluación no encontrada.');
        }

        $progreso = $ova->progresoReal($user->id) ?? 0;

        $resultado = \App\Models\OvaEvaluacionResultado::where('user_id', $user->id)
            ->where('ova_evaluacion_id', $evaluacion->id)
            ->first();

        $respondido = ! is_null($resultado);
        $puntaje = $resultado->puntaje ?? 0;
        $total = $resultado->total ?? 0;

        $modo = $esModoProfesor ? 'profesor' : 'estudiante';

        return view('estudiante.ova.evaluacion', compact(
            'ova', 'evaluacion', 'tipo', 'progreso', 'respondido', 'puntaje', 'total', 'modo'
        ));
    }

    /**
     * Procesar respuestas de una evaluación (pre-test / post-test).
     */
    public function responderEvaluacion(Request $request, $ovaId, $tipo)
    {
        $user = auth()->user();

        $request->validate([
            'evaluacion_id' => 'required|exists:ova_evaluacions,id',
            'respuestas' => 'required|array',
        ]);

        $ova = Ova::findOrFail($ovaId);
        $evaluacion = \App\Models\OvaEvaluacion::with('preguntas.opciones')
            ->where('id', $request->evaluacion_id)
            ->where('ova_id', $ova->id)
            ->firstOrFail();

        $total = $evaluacion->preguntas->count();
        $correctas = 0;

        foreach ($evaluacion->preguntas as $pregunta) {
            $respuestaUsuario = $request->respuestas[$pregunta->id] ?? null;

            if ($respuestaUsuario !== null) {
                $opcionCorrecta = $pregunta->opciones->firstWhere('correcta', true);
                if ($opcionCorrecta) {
                    $opciones = $pregunta->opciones->values();
                    $indiceCorrecto = $opciones->search(function ($op) use ($opcionCorrecta) {
                        return $op->id === $opcionCorrecta->id;
                    });

                    if ((int) $respuestaUsuario === $indiceCorrecto) {
                        $correctas++;
                    }
                }
            }
        }

        $puntaje = $total > 0 ? round(($correctas / $total) * 100, 2) : 0;

        \App\Models\OvaEvaluacionResultado::updateOrCreate(
            [
                'user_id' => $user->id,
                'ova_evaluacion_id' => $evaluacion->id,
            ],
            [
                'puntaje' => $puntaje,
                'total' => $total,
                'fecha' => now(),
            ]
        );

        return redirect()->route('estudiante.ova.evaluacion', [$ova->id, $tipo])
            ->with('success', 'Evaluación completada.');
    }

    /**
     * Mostrar comparativa de resultados entre pre-test y post-test.
     */
    public function compararResultados($ovaId)
    {
        $user = auth()->user();

        $ova = Ova::with('evaluaciones')->findOrFail($ovaId);

        $acceso = DB::table('estudiante_ova')
            ->where('user_id', $user->id)
            ->where('ova_id', $ova->id)
            ->exists();

        if (! $acceso) {
            abort(403, 'No tienes acceso a este OVA.');
        }

        $preEvaluacion = $ova->evaluaciones->where('tipo', 'pre')->first();
        $postEvaluacion = $ova->evaluaciones->where('tipo', 'post')->first();

        $resultadoPre = $preEvaluacion
            ? \App\Models\OvaEvaluacionResultado::where('user_id', $user->id)
                ->where('ova_evaluacion_id', $preEvaluacion->id)->first()
            : null;
        $resultadoPost = $postEvaluacion
            ? \App\Models\OvaEvaluacionResultado::where('user_id', $user->id)
                ->where('ova_evaluacion_id', $postEvaluacion->id)->first()
            : null;

        if (! $resultadoPre && ! $resultadoPost) {
            return redirect()->route('estudiante.ova.show', $ova->id)
                ->with('error', 'No hay resultados disponibles. Completa al menos una evaluación.');
        }

        $pctPre = $resultadoPre ? round(($resultadoPre->puntaje / max($resultadoPre->total, 1)) * 100, 1) : null;
        $pctPost = $resultadoPost ? round(($resultadoPost->puntaje / max($resultadoPost->total, 1)) * 100, 1) : null;
        $diferencia = ($pctPre !== null && $pctPost !== null) ? round($pctPost - $pctPre, 1) : null;
        $progreso = $ova->progresoReal($user->id) ?? 0;

        return view('estudiante.ova.resultados', compact(
            'ova', 'resultadoPre', 'resultadoPost', 'pctPre', 'pctPost', 'diferencia', 'progreso'
        ));
    }

    /**
     * Validar que el estudiante tenga acceso al OVA de la lección.
     */
    private function validarAccesoOva(Leccion $leccion): bool
    {
        $user = auth()->user();
        $ova = $leccion->ova;

        if (! $ova) {
            return false;
        }

        return DB::table('estudiante_ova')
            ->where('user_id', $user->id)
            ->where('ova_id', $ova->id)
            ->exists();
    }
}
