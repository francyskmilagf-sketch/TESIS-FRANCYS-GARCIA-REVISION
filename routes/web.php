<?php

use App\Http\Controllers\administrador\ActividadController;
use App\Http\Controllers\administrador\AdministradorController;
use App\Http\Controllers\estudiante\EstudianteController;
use App\Http\Controllers\estudiante\OvaEstudianteController;
use App\Http\Controllers\estudiante\ForoController as EstudianteForoController;
use App\Http\Controllers\estudiante\OvaPresentationController;
use App\Http\Controllers\estudiante\RepositorioController as EstudianteRepositorioController;
use App\Http\Controllers\OvaRuntimeController;
use App\Http\Controllers\profesor\CreditoController;
use App\Http\Controllers\profesor\EnlaceWebController;
use App\Http\Controllers\profesor\GlosarioController;
use App\Http\Controllers\profesor\LeccionController;
use App\Http\Controllers\profesor\OvaController;
use App\Http\Controllers\profesor\ProfesorController;
use App\Http\Controllers\profesor\ForoController;
use App\Http\Controllers\profesor\OvaEvaluacionController;
use App\Http\Controllers\profesor\ReferenciaController;
use App\Http\Controllers\profesor\RepositorioController as ProfesorRepositorioController;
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

    // Monitorear Actividades de Refuerzo (solo lectura)
    Route::get('/actividades', [ActividadController::class, 'index'])->name('actividades.index');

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

        // 🔔 Últimas notificaciones del profesor
        $notificaciones = \App\Models\Notificacion::where('user_id', auth()->id())->latest()->take(5)->get();

        // Lecciones por OVA (gráfico de barras)
        $ovasConLecciones = \App\Models\Ova::where('profesor_id', auth()->id())
            ->withCount('lecciones')
            ->get();

        $chartH = 180;
        $chartW = max(count($ovasConLecciones) * 70 + 20, 140);
        $topGap = 28;
        $botGap = 44;
        $barMaxH = $chartH - $topGap - $botGap;
        $maxCount = $ovasConLecciones->max('lecciones_count') ?: 1;

        $bars = [];
        foreach ($ovasConLecciones as $i => $ova) {
            $barH = ($ova->lecciones_count / $maxCount) * $barMaxH;
            $bars[] = [
                'x' => 10 + $i * 70,
                'y' => $chartH - $botGap - $barH,
                'w' => 40,
                'h' => $barH,
                'count' => $ova->lecciones_count,
                'title' => $ova->titulo,
                'label' => (function () use ($ova) {
                    $t = $ova->titulo;
                    if (mb_strlen($t) <= 10) {
                        return [$t];
                    }
                    $words = explode(' ', $t);
                    if (count($words) === 1) {
                        return [mb_substr($t, 0, 8), mb_substr($t, 8)];
                    }
                    $line1 = $words[0];
                    $line2 = implode(' ', array_slice($words, 1));
                    if (mb_strlen($line2) > 10) {
                        $line2 = \Illuminate\Support\Str::limit($line2, 9, '');
                    }

                    return [$line1, $line2];
                })(),
            ];
        }

        return view('profesor.dashboard', compact(
            'totalOvas', 'ultimoOva', 'totalLecciones',
            'totalEstudiantes', 'activos', 'inactivos',
            'rankingEstudiantes', 'ovasPopulares', 'promedioNotas',
            'notificaciones', 'bars', 'chartW'
        ));
    })->name('dashboard');

    // OVAs y Lecciones
    // Importar OVA desde JSON (ANTES del resource para evitar conflicto de rutas)
    Route::get('ova/import', [OvaController::class, 'importJson'])->name('ova.import');
    Route::post('ova/import', [OvaController::class, 'storeImport'])->name('ova.import.store');

    Route::resource('ova', OvaController::class);
    Route::resource('ova.lecciones', LeccionController::class)
        ->parameters(['lecciones' => 'leccion']);

    Route::post('lecciones/upload-imagen', [LeccionController::class, 'uploadImagen'])
        ->name('lecciones.upload-imagen');

    Route::resource('ova.glosario', GlosarioController::class)
        ->parameters(['glosario' => 'glosarioTermino']);

    Route::resource('ova.enlaces-web', EnlaceWebController::class)
        ->parameters(['enlaces-web' => 'enlaceWeb']);

    Route::resource('ova.referencias', ReferenciaController::class)
        ->parameters(['referencias' => 'referencium']);

    Route::resource('ova.creditos', CreditoController::class)
        ->parameters(['creditos' => 'credito'])
        ->only(['create', 'store', 'edit', 'update']);

    // Foro
    Route::get('foro/config', [ForoController::class, 'config'])->name('foro.config');
    Route::put('foro/config', [ForoController::class, 'updateConfig'])->name('foro.config.update');
    Route::resource('foro', ForoController::class)->except(['show'])->parameters(['foro' => 'foroTema']);
    Route::get('foro/{foroTema}', [ForoController::class, 'show'])->name('foro.show');
    Route::post('foro/{foroTema}/respuestas', [ForoController::class, 'storeRespuesta'])->name('foro.respuestas.store');
    Route::put('foro/{foroTema}/cerrar', [ForoController::class, 'cerrar'])->name('foro.cerrar');
    Route::delete('foro/{foroTema}/respuestas/{respuesta}', [ForoController::class, 'destroyRespuesta'])->name('foro.respuestas.destroy');

    // Repositorio
    Route::resource('repositorio', ProfesorRepositorioController::class)
        ->parameters(['repositorio' => 'repositorioArchivo'])
        ->except(['show']);
    Route::get('repositorio/{repositorioArchivo}/download', [ProfesorRepositorioController::class, 'download'])
        ->name('repositorio.download');
    Route::get('repositorio/{repositorioArchivo}/preview', [ProfesorRepositorioController::class, 'preview'])
        ->name('repositorio.preview');

    // Calificaciones (desglose de notas de todos los estudiantes)
    Route::get('/calificaciones', [ProfesorController::class, 'calificaciones'])
        ->name('calificaciones');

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
    Route::get('ova/{ova}/estudiantes/descargar', [ProfesorController::class, 'descargarListaEstudiantes'])
        ->name('ova.estudiantes.descargar');

    // Lecciones
    Route::get('lecciones/{id}/preview', [LeccionController::class, 'preview'])
        ->name('lecciones.preview');

    // Autoevaluaciones
    Route::get('leccion/{leccion}/autoevaluacion', [LeccionController::class, 'autoevaluacionPreview'])
        ->name('leccion.autoevaluacion');
    Route::post('lecciones/{leccion}/autoevaluacion', [LeccionController::class, 'storeAutoevaluacion'])
        ->name('lecciones.autoevaluacion.store');

    // Evaluaciones OVA (Pre-test / Post-test)
    Route::prefix('ova/{ova}/evaluacion')->name('ova.evaluacion.')->group(function () {
        Route::get('{tipo}', [OvaEvaluacionController::class, 'index'])->name('index');
        Route::post('{tipo}', [OvaEvaluacionController::class, 'store'])->name('store');
        Route::get('{tipo}/edit', [OvaEvaluacionController::class, 'edit'])->name('edit');
        Route::put('{tipo}', [OvaEvaluacionController::class, 'update'])->name('update');
        Route::delete('{tipo}', [OvaEvaluacionController::class, 'destroy'])->name('destroy');
    });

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
    Route::post('/actividades/{actividad}/completar', [OvaPresentationController::class, 'completarActividad'])
        ->name('actividades.completar');
    Route::get('/lecciones/{leccion}/juego', [EstudianteController::class, 'juego'])
        ->name('lecciones.juego');
    Route::get('/lecciones/{leccion}/autoevaluacion', [OvaPresentationController::class, 'showAutoevaluacion'])
        ->name('lecciones.autoevaluacion');

    // Foro
    Route::get('ovas/{ova}/foro', [EstudianteForoController::class, 'porOva'])->name('ova.foro');
    Route::get('foro', [EstudianteForoController::class, 'index'])->name('foro');
    Route::get('foro/create', [EstudianteForoController::class, 'create'])->name('foro.create');
    Route::post('foro', [EstudianteForoController::class, 'store'])->name('foro.store');
    Route::get('foro/{foroTema}', [EstudianteForoController::class, 'show'])->name('foro.show');
    Route::get('foro/{foroTema}/edit', [EstudianteForoController::class, 'edit'])->name('foro.edit');
    Route::put('foro/{foroTema}', [EstudianteForoController::class, 'update'])->name('foro.update');
    Route::delete('foro/{foroTema}', [EstudianteForoController::class, 'destroy'])->name('foro.destroy');
    Route::post('foro/{foroTema}/respuestas', [EstudianteForoController::class, 'storeRespuesta'])->name('foro.respuestas.store');
    Route::delete('foro/{foroTema}/respuestas/{respuesta}', [EstudianteForoController::class, 'destroyRespuesta'])->name('foro.respuestas.destroy');

    // Repositorio
    Route::get('/repositorio', [EstudianteRepositorioController::class, 'index'])->name('repositorio');
    Route::get('repositorio/{repositorioArchivo}/download', [EstudianteRepositorioController::class, 'download'])
        ->name('repositorio.download');
    Route::get('repositorio/{repositorioArchivo}/preview', [EstudianteRepositorioController::class, 'preview'])
        ->name('repositorio.preview');

    // Calificaciones
    Route::get('/calificaciones', [EstudianteController::class, 'calificaciones'])
        ->name('calificaciones');

    // Evaluaciones OVA (Pre-test / Post-test)
    Route::get('/ovas/{ova}/evaluacion/{tipo}', [OvaPresentationController::class, 'showEvaluacion'])
        ->name('ova.evaluacion');
    Route::post('/ovas/{ova}/evaluacion/{tipo}', [OvaPresentationController::class, 'responderEvaluacion'])
        ->name('ova.evaluacion.responder');
    Route::get('/ovas/{ova}/resultados', [OvaPresentationController::class, 'compararResultados'])
        ->name('ova.resultados');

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
