<?php

use App\Http\Controllers\administrador\AdministradorController;
use App\Http\Controllers\estudiante\EstudianteController;
use App\Http\Controllers\estudiante\OvaEstudianteController;
use App\Http\Controllers\estudiante\OvaPresentationController;
use App\Http\Controllers\OvaRuntimeController;
use App\Http\Controllers\profesor\LeccionController;
use App\Http\Controllers\profesor\OvaController;
use App\Http\Controllers\profesor\ProfesorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (Guest)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if ($user->isProfesor()) {
        return redirect()->route('profesor.dashboard');
    }
    if ($user->isEstudiante()) {
        return redirect()->route('estudiante.dashboard');
    }
    abort(403, 'Rol no reconocido');
});

Route::get('/inicio', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return view('inicio');
})->name('inicio');

// Custom login route (guest only)
Route::get('/login-custom', function () {
    return view('auth.login-custom');
})->name('login.custom')->middleware('guest');

// Public evaluations
Route::get('/autoevaluacion', function () {
    $quizData = [];

    try {
        $preguntas = \App\Models\Autoevaluacion\Pregunta::with('opciones')->get();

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
    } catch (\Exception $e) {
        $quizData = [];
    }

    return view('autoevaluacion', compact('quizData'));
});

Route::get('/OVA1/leccion1/evaluacion1', [\App\Http\Controllers\profesor\LeccionController::class, 'OVA1'])
    ->name('OVA1.leccion1.evaluacion1');

/*
|--------------------------------------------------------------------------
| Dashboard General (Auth + Role Redirect)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if ($user->isProfesor()) {
        return redirect()->route('profesor.dashboard');
    }
    if ($user->isEstudiante()) {
        return redirect()->route('estudiante.dashboard');
    }
    abort(403, 'Rol no reconocido');
})->name('dashboard')->middleware('auth');

Route::get('/perfil', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.perfil.edit');
    }
    if ($user->isProfesor()) {
        return redirect()->route('profesor.perfil.edit');
    }
    if ($user->isEstudiante()) {
        return redirect()->route('estudiante.perfil.edit');
    }
    abort(403, 'Rol no reconocido');
})->name('perfil')->middleware('auth');

Route::get('/notificaciones', [\App\Http\Controllers\NotificacionesController::class, 'index'])
    ->name('notificaciones')->middleware('auth');

/*
|--------------------------------------------------------------------------
| ADMINISTRADOR (Auth)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdministradorController::class, 'index'])->name('dashboard');

    // OVAs
    Route::get('/ova', [AdministradorController::class, 'ovaIndex'])->name('ova.index');
    Route::get('/ova/create', [AdministradorController::class, 'create'])->name('ova.create');
    Route::post('/ova', [AdministradorController::class, 'store'])->name('ova.store');
    Route::get('/ova/{ova}/edit', [AdministradorController::class, 'edit'])->name('ova.edit');
    Route::put('/ova/{ova}', [AdministradorController::class, 'update'])->name('ova.update');
    Route::delete('/ova/{ova}', [AdministradorController::class, 'destroy'])->name('ova.destroy');

    // Usuarios
    Route::get('/usuarios', [AdministradorController::class, 'usersIndex'])->name('user.index');
    Route::get('/usuarios/create', [AdministradorController::class, 'createUser'])->name('user.create');
    Route::post('/usuarios', [AdministradorController::class, 'storeUser'])->name('user.store');
    Route::get('/usuarios/{user}/edit', [AdministradorController::class, 'editUser'])->name('user.edit');
    Route::put('/usuarios/{user}', [AdministradorController::class, 'updateUser'])->name('user.update');
    Route::delete('/usuarios/{user}', [AdministradorController::class, 'destroyUser'])->name('user.destroy');

    // Reportes
    Route::get('/reportes', [AdministradorController::class, 'reportes'])->name('reportes');

    // Perfil
    Route::get('/perfil/edit', [AdministradorController::class, 'editPerfil'])->name('perfil.edit');
    Route::put('/perfil', [AdministradorController::class, 'updatePerfil'])->name('perfil.update');
    Route::put('/perfil/password', [AdministradorController::class, 'updatePassword'])->name('perfil.password.update');
});

/*
|--------------------------------------------------------------------------
| PROFESOR (Auth)
|--------------------------------------------------------------------------
*/

Route::prefix('profesor')->name('profesor.')->middleware(['auth', 'role:profesor,administrador'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        // Estadísticas existentes
        $totalOvas = \App\Models\Ova::count();
        $ultimoOva = \App\Models\Ova::latest()->first();
        $totalLecciones = \App\Models\Leccion::count();

        // Estudiantes
        $totalEstudiantes = \App\Models\User::whereHas('ovas')->count();
        $activos = $totalEstudiantes;
        $inactivos = 0;

        // Ranking estudiantes
        $rankingEstudiantes = \App\Models\User::whereHas('ovas')
            ->with('ovas')
            ->get()
            ->map(function ($est) {
                $est->progreso_total = $est->ovas->avg(function ($ova) use ($est) {
                    return $ova->progreso($est->id);
                }) ?? 0;

                return $est;
            })
            ->sortByDesc('progreso_total')
            ->take(5);

        // OVAs más populares
        $ovasPopulares = \App\Models\Ova::withCount('estudiantes')
            ->orderByDesc('estudiantes_count')
            ->take(5)
            ->get();

        // Promedio global de calificaciones
        $promedioNotas = \DB::table('estudiante_leccion')->avg('nota');

        // 🔔 Últimas notificaciones
        $notificaciones = \App\Models\Notificacion::latest()->take(5)->get();

        return view('profesor.dashboard', compact(
            'totalOvas', 'ultimoOva', 'totalLecciones',
            'totalEstudiantes', 'activos', 'inactivos',
            'rankingEstudiantes', 'ovasPopulares', 'promedioNotas',
            'notificaciones'
        ));
    })->name('dashboard');

    // OVAs y Lecciones
    // Importar OVA desde JSON (ANTES del resource para evitar conflicto de rutas)
    Route::get('ova/import', [OvaController::class, 'importJson'])->name('ova.import');
    Route::post('ova/import', [OvaController::class, 'storeImport'])->name('ova.import.store');

    Route::resource('ova', OvaController::class);
    Route::resource('ova.lecciones', LeccionController::class)
        ->parameters(['lecciones' => 'leccion']);

    // Foro
    Route::get('/foro', function () {
        return view('profesor.foro.index');
    })->name('foro.index');

    // Repositorio
    Route::get('/repositorio', function () {
        return view('profesor.repositorio.index');
    })->name('repositorio.index');

    // Estudiantes
    Route::resource('estudiantes', ProfesorController::class);

    // Rutas extra para estudiantes
    Route::get('estudiantes/{estudiante}/asignar', [ProfesorController::class, 'asignar'])
        ->name('estudiantes.asignar');
    Route::post('estudiantes/{estudiante}/asignar', [ProfesorController::class, 'storeAsignacion'])
        ->name('estudiantes.storeAsignacion');
    Route::post('estudiantes/{id}/comentarios', [ProfesorController::class, 'guardarComentario'])
        ->name('estudiantes.comentarios.store');

    // Vista estudiante
    Route::get('ova/{id}/vista-estudiante', [OvaController::class, 'vistaEstudiante'])
        ->name('ova.vistaEstudiante');
    Route::get('ova/{ova}/estudiantes', [ProfesorController::class, 'verEstudiantesOva'])
        ->name('ova.estudiantes');

    // Lecciones
    Route::get('lecciones/{id}/preview', [LeccionController::class, 'preview'])
        ->name('lecciones.preview');

    // Autoevaluaciones
    Route::get('leccion/{leccion}/autoevaluacion', [LeccionController::class, 'autoevaluacionPreview'])
        ->name('leccion.autoevaluacion');
    Route::post('lecciones/{leccion}/autoevaluacion', [LeccionController::class, 'storeAutoevaluacion'])
        ->name('lecciones.autoevaluacion.store');

    // Actividades
    Route::prefix('ova/{ova}/lecciones')->name('ova.lecciones.')->group(function () {
        Route::get('actividad/create/{leccion}', [LeccionController::class, 'createActividad'])
            ->name('actividad.create');
        Route::post('actividad/store/{leccion}', [LeccionController::class, 'storeActividad'])
            ->name('actividad.store');
        Route::get('actividad/preview/{leccion}/{actividad}', [LeccionController::class, 'showPreview'])
            ->name('actividad.preview');
        Route::post('actividad/{id}/sopa', [LeccionController::class, 'showSopa'])
            ->name('actividad.sopa');
        Route::get('{leccion}/actividad/{actividad}/quiz', [LeccionController::class, 'quizShow'])
            ->name('actividad.quiz');
    });

    // Guía del módulo
    Route::prefix('ova/{ova}')->group(function () {
        Route::get('guia/create', [OvaController::class, 'createGuia'])->name('guia.create');
        Route::post('guia/store', [OvaController::class, 'storeGuia'])->name('guia.store');
        Route::get('guia', [OvaController::class, 'showGuia'])->name('guia.show');
        Route::get('guia/edit', [OvaController::class, 'editGuia'])->name('guia.edit');
        Route::put('guia/update', [OvaController::class, 'updateGuia'])->name('guia.update');
        Route::delete('guia/delete', [OvaController::class, 'destroyGuia'])->name('guia.destroy');
    });

    // Metadatos del OVA (JSON)
    Route::get('ova/{ova}/metadata/edit', [OvaController::class, 'editMetadata'])->name('ova.metadata.edit');
    Route::put('ova/{ova}/metadata', [OvaController::class, 'updateMetadata'])->name('ova.metadata.update');

    // Exportar OVA como JSON
    Route::get('ova/{ova}/export', [OvaController::class, 'exportJson'])->name('ova.export');

    // Exportar OVA como HTML+ZIP
    Route::get('ova/{ova}/export-html', [OvaController::class, 'exportHtml'])->name('ova.exportHtml');

    // Exportar OVA como SCORM
    Route::get('ova/{ova}/export-scorm', [OvaController::class, 'exportScorm'])->name('ova.exportScorm');

    // Ruta para estudiante completar OVA (fuera del grupo profesor pero pertenece aquí)
    Route::post('/alumno/ova/{id}/completar', [OvaController::class, 'completarOva'])->name('alumno.ova.completar');

    // Perfil
    Route::get('/perfil/edit', [ProfesorController::class, 'editPerfil'])->name('perfil.edit');
    Route::put('/perfil', [ProfesorController::class, 'updatePerfil'])->name('perfil.update');
    Route::put('/perfil/password', [ProfesorController::class, 'updatePassword'])->name('perfil.password.update');
});

/*
|--------------------------------------------------------------------------
| ESTUDIANTE (Auth)
|--------------------------------------------------------------------------
*/

Route::prefix('estudiante')->name('estudiante.')->middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [EstudianteController::class, 'index'])->name('dashboard');

    // OVAs - Usando controlador de presentación (layout encapsulado)
    Route::get('/ovas', [EstudianteController::class, 'ovas'])->name('ova.index');
    Route::get('/ovas/{ova}', [OvaPresentationController::class, 'showOva'])->name('ova.show');

    // Lecciones - Usando controlador de presentación (layout encapsulado)
    Route::get('/lecciones/{leccion}', [OvaPresentationController::class, 'showLeccion'])->name('leccion.show');

    // Actividades de Refuerzo - Usando controlador de presentación (layout encapsulado)
    Route::get('/lecciones/{leccion}/actividad/{actividad}', [OvaPresentationController::class, 'showActividad'])
        ->name('lecciones.actividad');
    Route::get('/lecciones/{leccion}/juego', [EstudianteController::class, 'juego'])
        ->name('lecciones.juego');
    Route::get('/lecciones/{leccion}/autoevaluacion', [OvaPresentationController::class, 'showAutoevaluacion'])
        ->name('lecciones.autoevaluacion');

    // Foro
    Route::get('/foro', function () {
        return view('estudiante.foro.index');
    })->name('foro');

    // Repositorio
    Route::get('/repositorio', function () {
        return view('estudiante.repositorio.index');
    })->name('repositorio');

    // Calificaciones
    Route::get('/calificaciones', [EstudianteController::class, 'calificaciones'])
        ->name('calificaciones');

    // Guía del OVA
    Route::get('/ovas/{ova}/guia', [OvaEstudianteController::class, 'showGuia'])
        ->name('ova.guia.show');

    // Exportar OVA como JSON
    Route::get('/ovas/{ova}/export', [OvaEstudianteController::class, 'exportJson'])
        ->name('ova.export');

    // Exportar OVA como HTML+ZIP
    Route::get('/ovas/{ova}/export-html', [OvaEstudianteController::class, 'exportHtml'])
        ->name('ova.exportHtml');

    // Exportar OVA como SCORM
    Route::get('/ovas/{ova}/export-scorm', [OvaEstudianteController::class, 'exportScorm'])
        ->name('ova.exportScorm');

    // Perfil
    Route::get('/perfil/edit', [EstudianteController::class, 'editPerfil'])
        ->name('perfil.edit');
    Route::put('/perfil', [EstudianteController::class, 'updatePerfil'])
        ->name('perfil.update');
    Route::put('/perfil/password', [EstudianteController::class, 'updatePassword'])
        ->name('perfil.password.update');
});

/*
|--------------------------------------------------------------------------
| PRESENTACIÓN OVA ENCAPSULADO (Rutas alternativas - ya no necesarias)
|--------------------------------------------------------------------------
| NOTA: Las rutas de estudiante ahora usan directamente OvaPresentationController
| Las rutas /learn/ ya no son necesarias ya que las rutas de estudiante (/estudiante/ovas/1)
| ahora usan el nuevo layout encapsulado.
 */

// OVA Runtime - standalone controller with minimal layout (no Livewire/Jetstream)
Route::get('/ova-runtime/{id}', [OvaRuntimeController::class, 'showOva']);
