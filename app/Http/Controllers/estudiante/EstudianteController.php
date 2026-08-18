<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Leccion;
use App\Models\Notificacion;
use App\Models\Ova;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstudianteController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Optimizado: cargar ovas con lecciones y estudiantes para evitar N+1 en progreso()
        $user->load(['ovas.lecciones.estudiantes']);

        // Estadísticas generales
        $totalOvasAsignados = $user->ovas()->count();
        $totalLecciones = $user->ovas->sum(function ($ova) {
            return $ova->lecciones->count();
        });

        $ultimasLecciones = $user->lecciones()
            ->orderByPivot('completed_at', 'desc')
            ->take(5)
            ->get();

        // Progreso global
        $progresoGeneral = 0;
        if ($totalOvasAsignados > 0) {
            $sumaProgreso = 0;
            foreach ($user->ovas as $ova) {
                $sumaProgreso += $ova->progresoReal($user->id) ?? 0;
            }
            $progresoGeneral = $sumaProgreso / $totalOvasAsignados;
        }

        // Notificaciones recientes
        $notificaciones = Notificacion::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // OVAs con progreso individual y lecciones completadas
        $ovas = $user->ovas()->with('lecciones')->get()->map(function ($ova) use ($user) {
            $ova->progreso_estudiante = $ova->progresoReal($user->id) ?? 0;
            $ova->lecciones_completadas = $ova->lecciones->filter(fn ($l) => $l->pivot?->completed_at)->count();

            return $ova;
        });

        // Próxima lección pendiente
        $proximaLeccion = $user->lecciones()
            ->wherePivot('completed_at', null)
            ->with('ova')
            ->orderBy('pivot_created_at') // Ajusta según tu lógica de prioridad
            ->first();

        return view('estudiante.dashboard', compact(
            'user',
            'totalOvasAsignados',
            'totalLecciones',
            'ultimasLecciones',
            'progresoGeneral',
            'notificaciones',
            'ovas',
            'proximaLeccion'
        ));
    }

    public function ovas()
    {
        $user = auth()->user();

        // Optimizado: cargar lecciones con estudiantes para evitar N+1 en progreso()
        $ovas = $user->ovas()->with(['lecciones.estudiantes'])->get()->map(function ($ova) use ($user) {
            $ova->progreso_estudiante = $ova->progresoReal($user->id) ?? 0;
            $ova->lecciones_completadas = $ova->lecciones->filter(fn ($l) => $l->pivot?->completed_at)->count();

            return $ova;
        });

        return view('estudiante.ova.index', compact('ovas'));
    }

    public function showOva($id)
    {
        $user = auth()->user();

        // Optimizado: cargar lecciones con estudiantes para evitar N+1 en progreso()
        $ova = Ova::with(['lecciones.estudiantes'])->findOrFail($id);
        $progreso = $ova->progresoReal($user->id) ?? 0;

        return view('estudiante.ova.show', [
            'ova' => $ova,
            'progreso' => $progreso,
            'modo' => 'estudiante',
        ]);
    }

    public function showLeccion($id)
    {
        $user = auth()->user();
        $leccion = \App\Models\Leccion::with('ova')->findOrFail($id);

        // Marcar como completada (si aún no lo estaba)
        $user->lecciones()->syncWithoutDetaching([
            $leccion->id => ['completed_at' => now()],
        ]);

        $escenarios = $leccion->escenarios ?? [];
        $modo = 'estudiante';

        return view('estudiante.lecciones.show', compact('leccion', 'escenarios', 'modo'));
    }

    public function editPerfil()
    {
        $user = auth()->user()->load('comentarios.profesor');

        return view('estudiante.perfil.edit', compact('user'));
    }

    public function updatePerfil(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($request->hasFile('avatar')) {
            $this->deleteOldAvatar($user);
            $this->storeAvatar($user, $request->file('avatar'));
        }

        $user->save();

        return redirect()->route('estudiante.perfil.edit')->with('success', 'Perfil actualizado correctamente');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! \Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual no es correcta']);
        }

        $user->password = \Hash::make($validated['password']);
        $user->save();

        return redirect()->route('estudiante.perfil.edit')->with('success', 'Contraseña actualizada correctamente');
    }

    private function deleteOldAvatar($user): void
    {
        if ($user->profile_photo_path && \Storage::disk('public')->exists($user->profile_photo_path)) {
            \Storage::disk('public')->delete($user->profile_photo_path);
        }
    }

    private function storeAvatar($user, $file): void
    {
        $filename = 'avatar-'.$user->id.'-'.time().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('avatars', $filename, 'public');
        $user->profile_photo_path = $path;
    }

    public function calificaciones()
    {
        $user = auth()->user();

        $ovas = $user->ovas()->with(['lecciones' => function ($query) use ($user) {
            $query->with(['estudiantes' => function ($q) use ($user) {
                $q->where('estudiante_leccion.user_id', $user->id);
            }]);
        }])->get()->map(function ($ova) {
            $ova->lecciones_data = $ova->lecciones->map(function ($leccion) {
                $nota = $leccion->estudiantes->first()?->pivot?->nota;
                $completedAt = $leccion->estudiantes->first()?->pivot?->completed_at;

                return [
                    'id' => $leccion->id,
                    'titulo' => $leccion->titulo,
                    'nota' => $nota,
                    'completed_at' => $completedAt,
                    'completado' => $completedAt !== null,
                ];
            });

            $leccionesCompletadas = $ova->lecciones_data->where('completado', true);
            $promedio = $leccionesCompletadas->count() > 0
                ? $leccionesCompletadas->avg('nota')
                : null;

            $ova->lecciones_data = $ova->lecciones_data->sortBy('id')->values();
            $ova->promedio = $promedio !== null ? round($promedio, 1) : null;
            $ova->completadas_count = $leccionesCompletadas->count();
            $ova->total_lecciones = $ova->lecciones->count();

            return $ova;
        });

        return view('estudiante.calificaciones.index', compact('ovas'));
    }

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

    public function actividad($leccionId, $actividadId)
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

        switch ($actividad->subtipo) {
            case 'crucigrama':
                return view('profesor.lecciones.crucigrama', compact('leccion', 'actividad', 'ova'));

            case 'sopa':
                return view('profesor.lecciones.sopa', compact('leccion', 'actividad', 'ova'));

            case 'memoria':
                return view('profesor.lecciones.memoria', compact('leccion', 'actividad', 'ova'));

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

                return view('profesor.lecciones.quiz', compact('leccion', 'actividad', 'ova', 'quizData'));

            case 'dragdrop':
            default:
                return view('profesor.lecciones.dragdrop', compact('leccion', 'actividad', 'ova'));
        }
    }

    public function juego($leccionId)
    {
        $leccion = Leccion::with('actividadesRefuerzo')->findOrFail($leccionId);

        if (! $this->validarAccesoOva($leccion)) {
            abort(403, 'No tienes permiso para acceder a este juego.');
        }

        $ova = $leccion->ova;

        return view('profesor.lecciones.leccion-preview', compact('leccion', 'ova'));
    }

    public function autoevaluacion($leccionId)
    {
        $leccion = Leccion::with('autoevaluacionRelacion.preguntas.opciones')->findOrFail($leccionId);

        if (! $this->validarAccesoOva($leccion)) {
            abort(403, 'No tienes permiso para acceder a esta autoevaluación.');
        }

        $autoeval = $leccion->autoevaluacionRelacion;

        if (! $autoeval) {
            abort(404, 'Esta lección no tiene autoevaluación.');
        }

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

        $leccionData = [
            'id' => $leccion->id,
            'titulo' => $leccion->titulo,
            'autoevaluacion' => [
                'id' => $autoeval->id,
                'titulo' => $autoeval->titulo,
                'descripcion' => $autoeval->descripcion,
            ],
        ];

        return view('profesor.lecciones.autoevaluacion', compact('leccion', 'leccionData', 'quizData'));
    }
}
