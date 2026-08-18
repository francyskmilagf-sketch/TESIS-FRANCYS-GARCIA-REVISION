<?php

namespace App\Http\Controllers\profesor;

use App\Http\Controllers\Controller;
use App\Models\Leccion;
use App\Models\Notificacion;
use App\Models\Ova;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfesorController extends Controller
{
    public function __invoke(Request $request)
    {
        $coursesCount = auth()->user()->courses()->count();

        return view('profesor.dashboard', compact('coursesCount'));
    }

    public function dashboard()
    {
        $user = auth()->user();

        $totalOvas = \App\Models\Ova::where('profesor_id', $user->id)->count();
        $ultimoOva = \App\Models\Ova::where('profesor_id', $user->id)->latest()->first();
        $totalLecciones = \App\Models\Leccion::whereHas('ova', function ($q) use ($user) {
            $q->where('profesor_id', $user->id);
        })->count();

        // Estudiantes con OVAs asignados
        $totalEstudiantes = \App\Models\User::whereHas('ovas', function ($q) use ($user) {
            $q->where('ovas.profesor_id', $user->id);
        })->count();

        // Ranking de estudiantes por progreso
        // Optimizado: cargar lecciones con eager loading para evitar N+1 en progreso()
        $rankingEstudiantes = \App\Models\User::whereHas('ovas', function ($q) use ($user) {
            $q->where('ovas.profesor_id', $user->id);
        })->with(['ovas', 'ovas.lecciones'])->get()->map(function ($est) {
            $est->progreso_total = $est->ovas->avg(function ($ova) use ($est) {
                return $ova->progresoReal($est->id);
            }) ?? 0;

            return $est;
        })->sortByDesc('progreso_total')->take(5);

        // OVAs más populares
        $ovasPopulares = \App\Models\Ova::where('profesor_id', $user->id)
            ->withCount('estudiantes')->orderByDesc('estudiantes_count')->take(5)->get();

        return view('profesor.dashboard', compact(
            'user', 'totalOvas', 'ultimoOva', 'totalLecciones',
            'totalEstudiantes', 'rankingEstudiantes', 'ovasPopulares', 'promedioNotas', 'notificaciones'
        ));
    }

    public function index()
    {
        $user = auth()->user();

        // Optimizado: cargar ovas con lecciones para evitar N+1 en progreso()
        if ($user->role === 'administrador') {
            $estudiantes = \App\Models\User::where('role', 'estudiante')
                ->whereHas('ovas')
                ->with(['ovas.profesor', 'ovas.lecciones'])
                ->get();
        } else {
            $estudiantes = \App\Models\User::where('role', 'estudiante')
                ->with(['ovas.profesor', 'ovas.lecciones'])
                ->get();
        }

        foreach ($estudiantes as $estudiante) {
            $ovasAsignadas = $estudiante->ovas;
            $totalOvas = $ovasAsignadas->count();
            $progreso = 0;

            if ($totalOvas > 0) {
                $suma = $ovasAsignadas->sum(function ($ova) use ($estudiante) {
                    return $ova->progresoReal($estudiante->id) ?? 0;
                });
                $progreso = round($suma / $totalOvas);
            }

            $estudiante->progreso_global = $progreso;
        }

        return view('profesor.estudiantes.index', compact('estudiantes'));
    }

    public function show($id)
    {
        $estudiante = User::with([
            'ovas.lecciones' => function ($q) {
                $q->orderBy('created_at', 'desc');
            },
            'ovas.lecciones.estudiantes',
            'comentarios.profesor',
        ])->findOrFail($id);

        $totalOvas = $estudiante->ovas->count();
        $ovasCompletadas = 0;
        $sumaPromedios = 0;
        $ovasConNota = 0;
        $totalLeccionesCompletadas = 0;
        $totalLecciones = 0;

        foreach ($estudiante->ovas as $ova) {
            $ova->progreso_estudiante = $ova->progresoReal($estudiante->id);

            if ($ova->progreso_estudiante === 100) {
                $ovasCompletadas++;
            }

            $leccionesIds = $ova->lecciones->pluck('id');
            $pivots = \DB::table('estudiante_leccion')
                ->where('user_id', $estudiante->id)
                ->whereIn('leccion_id', $leccionesIds)
                ->get()
                ->keyBy('leccion_id');

            $completadas = 0;
            $sumaNotas = 0;

            foreach ($ova->lecciones as $leccion) {
                $pivot = $pivots->get($leccion->id);
                $leccion->nota = $pivot?->nota;
                $leccion->completed_at = $pivot?->completed_at;
                $leccion->completado = $pivot?->completed_at !== null;

                if ($leccion->completado) {
                    $completadas++;
                    $sumaNotas += $pivot->nota ?? 0;
                }
            }

            $totalLeccionesCompletadas += $completadas;
            $totalLecciones += $ova->lecciones->count();

            $ova->promedio = $completadas > 0 ? round($sumaNotas / $completadas, 1) : null;
            $ova->completadas = $completadas;
            $ova->total_lecciones = $ova->lecciones->count();

            if ($ova->promedio !== null) {
                $sumaPromedios += $ova->promedio;
                $ovasConNota++;
            }
        }

        $progresoGlobal = $totalOvas > 0
            ? round($estudiante->ovas->sum('progreso_estudiante') / $totalOvas)
            : 0;

        $promedioGlobal = $ovasConNota > 0
            ? round($sumaPromedios / $ovasConNota, 1)
            : null;

        $ultimasLecciones = $estudiante->lecciones()
            ->orderByPivot('completed_at', 'desc')
            ->take(5)
            ->get();

        return view('profesor.estudiantes.show', compact(
            'estudiante', 'ultimasLecciones',
            'totalOvas', 'ovasCompletadas',
            'totalLecciones', 'totalLeccionesCompletadas',
            'progresoGlobal', 'promedioGlobal'
        ));
    }

    public function guardarComentario(Request $request, $id)
    {
        $request->validate([
            'contenido' => 'required|string|max:1000',
        ]);

        $estudiante = User::findOrFail($id);

        $estudiante->comentarios()->create([
            'profesor_id' => auth()->id(),
            'contenido' => $request->contenido,
        ]);

        Notificacion::create([
            'user_id' => $id,
            'tipo' => 'comentario',
            'mensaje' => auth()->user()->name.' te ha dejado un comentario.',
            'leida' => false,
        ]);

        return redirect()->route('profesor.estudiantes.show', $id)
            ->with('success', 'Comentario agregado correctamente.');
    }

    public function asignar($id)
    {
        $estudiante = User::findOrFail($id);
        // Optimizado: cargar lecciones con eager loading para evitar N+1 en la vista
        $ovas = \App\Models\Ova::with('lecciones')->get();

        return view('profesor.estudiantes.asignar', compact('estudiante', 'ovas'));
    }

    public function storeAsignacion(Request $request, $id)
    {
        $estudiante = User::findOrFail($id);

        // Validación: asegurar que haya al menos un OVA seleccionado
        $request->validate([
            'ovas' => 'required|array',
            'ovas.*' => 'exists:ovas,id',
        ]);

        // Asignar OVAs al estudiante sin eliminar los existentes
        $estudiante->ovas()->syncWithoutDetaching($request->ovas);

        // Obtener los OVAs asignados para enviar notificaciones
        // Optimizado: eager loading para evitar consulta adicional
        $ovasAsignados = Ova::with('lecciones')->whereIn('id', $request->ovas)->get();

        // Enviar notificación a cada estudiante por cada OVA asignado
        foreach ($ovasAsignados as $ova) {
            Notificacion::create([
                'user_id' => $estudiante->id,
                'tipo' => 'ova_asignado',
                'mensaje' => 'Se te ha asignado el OVA: '.$ova->titulo,
                'leida' => false,
            ]);
        }

        return redirect()->route('profesor.estudiantes.show', $id)
            ->with('success', 'OVA(s) asignados correctamente.');
    }

    public function verEstudiantesOva(Ova $ova)
    {
        // Optimizado: cargar estudiantes con relaciones para evitar N+1
        $estudiantes = $ova->estudiantes()->with('ovas')->get();

        return view('profesor.ova.estudiantes', compact('ova', 'estudiantes'));
    }

    public function descargarListaEstudiantes(Ova $ova)
    {
        $estudiantes = $ova->estudiantes()->get();

        $filename = 'estudiantes-' . Str::slug($ova->titulo) . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($estudiantes) {
            $output = fopen('php://output', 'w');
            fputs($output, "\xEF\xBB\xBF"); // BOM para UTF-8
            fputcsv($output, ['Nombre', 'Email']);

            foreach ($estudiantes as $estudiante) {
                fputcsv($output, [$estudiante->name, $estudiante->email]);
            }

            fclose($output);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ==================== CALIFICACIONES ====================
    public function calificaciones()
    {
        $profesorId = auth()->id();

        $estudiantes = User::where('role', 'estudiante')
            ->whereHas('ovas', fn ($q) => $q->where('profesor_id', $profesorId))
            ->with(['ovas' => fn ($q) => $q->where('profesor_id', $profesorId)->with('lecciones')])
            ->get()
            ->map(function ($estudiante) {
                $sumaPromedios = 0;
                $ovasConNota = 0;

                foreach ($estudiante->ovas as $ova) {
                    $leccionesIds = $ova->lecciones->pluck('id');

                    $pivots = \DB::table('estudiante_leccion')
                        ->where('user_id', $estudiante->id)
                        ->whereIn('leccion_id', $leccionesIds)
                        ->get()
                        ->keyBy('leccion_id');

                    $completadas = 0;
                    $sumaNotas = 0;

                    foreach ($ova->lecciones as $leccion) {
                        $pivot = $pivots->get($leccion->id);
                        $leccion->nota = $pivot?->nota;
                        $leccion->completed_at = $pivot?->completed_at;
                        $leccion->completado = $pivot?->completed_at !== null;

                        if ($leccion->completado) {
                            $completadas++;
                            $sumaNotas += $pivot->nota ?? 0;
                        }
                    }

                    $ova->promedio = $completadas > 0 ? round($sumaNotas / $completadas, 1) : null;
                    $ova->completadas = $completadas;
                    $ova->total_lecciones = $ova->lecciones->count();

                    if ($ova->promedio !== null) {
                        $sumaPromedios += $ova->promedio;
                        $ovasConNota++;
                    }
                }

                $estudiante->promedio_global = $ovasConNota > 0
                    ? round($sumaPromedios / $ovasConNota, 1)
                    : null;

                return $estudiante;
            });

        return view('profesor.calificaciones.index', compact('estudiantes'));
    }

    // ==================== PREVIEW OVA ====================
    public function previewOva(Ova $ova)
    {
        return view('profesor.ova.preview', compact('ova'));
    }

    // ==================== ACTIVIDADES ====================
    public function storeActividad(Request $request, Ova $ova, Leccion $leccion)
    {
        $data = $request->validate([
            'tipo' => 'required|in:dragdrop,sopa_letras,quiz,crucigrama,memoria',
            'contenido' => 'required|json',
        ]);

        $actividad = $leccion->actividades()->create($data);

        return redirect()->back()->with('success', 'Actividad guardada correctamente.');
    }

    public function previewActividad(Leccion $leccion, $actividad)
    {
        $contenido = $leccion->{'actividad_'.$actividad};

        return view('profesor.preview-actividad', compact('leccion', 'contenido', 'actividad'));
    }

    public function showSopa(Request $request, Leccion $leccion, $actividad)
    {
        $sopa = $leccion->{'actividad_'.$actividad};

        return response()->json($sopa);
    }

    public function quizShow(Leccion $leccion, $actividad)
    {
        $quiz = $leccion->{'actividad_'.$actividad};

        return view('profesor.quiz-show', compact('leccion', 'quiz', 'actividad'));
    }

    // ==================== JUEGO ====================
    public function previewJuego(Leccion $leccion)
    {
        $juego = $leccion->juego;

        return view('profesor.preview-juego', compact('leccion', 'juego'));
    }

    // ==================== AUTORVALUACIONES ====================
    public function previewAutoevaluacion(Leccion $leccion)
    {
        $leccion->load('autoevaluacion.preguntas.opciones');

        return view('profesor.lecciones.autoevaluacion', compact('leccion'));
    }

    public function storeAutoevaluacion(Request $request, Leccion $leccion)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'preguntas' => 'required|array',
            'preguntas.*.pregunta' => 'required|string',
            'preguntas.*.opciones' => 'required|array|min:1',
            'preguntas.*.opciones.*.texto' => 'required|string',
            'preguntas.*.opciones.*.correcta' => 'nullable|boolean',
        ]);

        // Crear o actualizar la autoevaluación
        $autoeval = $leccion->autoevaluacion()->updateOrCreate([], [
            'titulo' => $data['titulo'],
        ]);

        // Eliminar preguntas anteriores y opciones
        $autoeval->preguntas()->delete();

        foreach ($request->preguntas as $preguntaData) {
            if (empty($preguntaData['texto'])) {
                continue;
            } // saltar preguntas vacías

            $pregunta = $autoeval->preguntas()->create([
                'pregunta' => $preguntaData['texto'],
            ]);

            foreach ($preguntaData['opciones'] as $index => $opcionData) {
                $pregunta->opciones()->create([
                    'texto' => $opcionData['texto'] ?? '',
                    'correcta' => ($index == $preguntaData['correcta']),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Autoevaluación guardada correctamente.');
    }

    public function editPerfil()
    {
        $user = auth()->user();

        return view('profesor.perfil.edit', compact('user'));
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

        return redirect()->route('profesor.perfil.edit')->with('success', 'Perfil actualizado correctamente');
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

        return redirect()->route('profesor.perfil.edit')->with('success', 'Contraseña actualizada correctamente');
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
}
