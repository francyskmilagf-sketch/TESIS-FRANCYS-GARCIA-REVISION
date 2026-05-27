<?php

namespace App\Http\Controllers\profesor;

use App\Http\Controllers\Controller;
use App\Models\Leccion;
use App\Models\Notificacion;
use App\Models\Ova;
use App\Models\User;
use Illuminate\Http\Request;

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
                return $ova->progreso($est->id);
            }) ?? 0;

            return $est;
        })->sortByDesc('progreso_total')->take(5);

        // OVAs más populares
        $ovasPopulares = \App\Models\Ova::where('profesor_id', $user->id)
            ->withCount('estudiantes')->orderByDesc('estudiantes_count')->take(5)->get();

        // Promedio de calificaciones
        $promedioNotas = \DB::table('estudiante_leccion')->whereIn('leccion_id', function ($q) use ($user) {
            $q->select('lecciones.id')->from('lecciones')
                ->join('ovas', 'lecciones.ova_id', '=', 'ovas.id')
                ->where('ovas.profesor_id', $user->id);
        })->avg('nota');

        // Últimas notificaciones
        $notificaciones = \App\Models\Notificacion::latest()->take(5)->get();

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
                    return $ova->progreso($estudiante->id) ?? 0;
                });
                $progreso = round($suma / $totalOvas);
            }

            $estudiante->progreso_global = $progreso;
        }

        return view('profesor.estudiantes.index', compact('estudiantes'));
    }

    public function show($id)
    {
        // Optimizado: cargar lecciones con estudiantes para evitar N+1 en progreso()
        $estudiante = User::with([
            'ovas.lecciones' => function ($q) {
                $q->orderBy('created_at', 'desc');
            },
            'ovas.lecciones.estudiantes',
            'comentarios.profesor',
        ])->findOrFail($id);

        // Calcular progreso de cada OVA
        foreach ($estudiante->ovas as $ova) {
            $ova->progreso_estudiante = $ova->progreso($estudiante->id);
        }

        // Últimas lecciones completadas
        $ultimasLecciones = $estudiante->lecciones()
            ->orderByPivot('completed_at', 'desc')
            ->take(5)
            ->get();

        return view('profesor.estudiantes.show', compact('estudiante', 'ultimasLecciones'));
    }

    public function guardarComentario(Request $request, $id)
    {
        $request->validate([
            'contenido' => 'required|string|max:1000',
        ]);

        $estudiante = User::findOrFail($id);

        // Opción A: usando la relación en el User
        $estudiante->comentarios()->create([
            'profesor_id' => auth()->id(),
            'contenido' => $request->contenido,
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
