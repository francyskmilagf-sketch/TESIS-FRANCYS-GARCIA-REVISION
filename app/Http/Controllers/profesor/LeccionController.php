<?php

namespace App\Http\Controllers\profesor;

use App\Http\Controllers\Controller;
use App\Models\Actividades\ActividadRefuerzo;
use App\Models\Actividades\Crucigrama\Crucigrama;
use App\Models\Actividades\DragDrop\DragDropItem;
use App\Models\Actividades\Memoria\Memoria;
use App\Models\Actividades\Memoria\MemoriaCarta;
use App\Models\Actividades\SopaDeLetras\SopaDeLetras;
use App\Models\Autoevaluacion\Pregunta;
use App\Models\Leccion;
use App\Models\Ova;
use Illuminate\Http\Request;

class LeccionController extends Controller
{
    /**
     * Valida que el estudiante tenga acceso al OVA de la lección.
     * Retorna true si tiene acceso, false si no.
     */
    private function validarAccesoEstudiante(Leccion $leccion): bool
    {
        $user = auth()->user();

        // Si no hay usuario autenticado, denegar acceso
        if (! $user) {
            return false;
        }

        // Si es profesor o admin, permitir acceso siempre
        if (in_array($user->role, ['profesor', 'admin'])) {
            return true;
        }

        // Si es estudiante, verificar que tenga asignado el OVA
        if ($user->role === 'estudiante') {
            $ova = $leccion->ova;
            if (! $ova) {
                return false;
            }

            $tieneAcceso = \DB::table('estudiante_ova')
                ->where('user_id', $user->id)
                ->where('ova_id', $ova->id)
                ->exists();

            return $tieneAcceso;
        }

        // Para cualquier otro caso, denegar
        return false;
    }

    public function index($ovaId)
    {
        return redirect()->route('profesor.ova.show', $ovaId);
    }

    public function create($ovaId)
    {
        $ova = Ova::findOrFail($ovaId);

        // Creamos un objeto Leccion vacío para que el formulario tenga algo que mostrar
        $leccion = new Leccion;
        $leccion->bloques = [];
        $leccion->refuerzo = '';
        $leccion->actividadesRefuerzo = collect(); // relación vacía
        $leccion->autoevaluacionRelacion = null;

        $zonas = collect(); // para el dragdrop
        $quizData = []; // no hay preguntas aún
        $crosswordData = [];

        return view('profesor.lecciones.create', compact('ova', 'leccion', 'zonas', 'quizData', 'crosswordData'));
    }

    public function store(Request $request, $ovaId)
    {
        $ova = Ova::findOrFail($ovaId);

        // 1️⃣ Validación básica
        $request->validate([
            'titulo' => 'required|string|max:255',
            'objetivo' => 'nullable|string',
            'introduccion' => 'nullable|string',
            'bloques' => 'nullable|array',
            'autoevaluacion' => 'nullable|string',
            'refuerzo' => 'nullable|string',
            'preguntas' => 'nullable|array',
        ]);

        // 2️⃣ Preparar bloques si vienen
        $bloques = [];
        if ($request->has('bloques')) {
            foreach ($request->bloques as $b) {
                $bloques[] = is_string($b) ? json_decode($b, true) : $b;
            }
        }

        // 3️⃣ Crear la lección
        $leccion = new Leccion;
        $leccion->ova_id = $ova->id;
        $leccion->titulo = $request->titulo;
        $leccion->objetivo = $request->objetivo;
        $leccion->introduccion = $request->introduccion;
        $leccion->bloques = $bloques;
        $leccion->autoevaluacion = $request->autoevaluacion;
        $leccion->refuerzo = $request->refuerzo;
        $leccion->save();

        // 4️⃣ Guardar autoevaluación si hay preguntas válidas
        if ($request->preguntas && count($request->preguntas) > 0) {

            // Filtrar preguntas incompletas
            $preguntas = array_filter($request->preguntas, function ($p) {
                if (! isset($p['texto']) || trim($p['texto']) === '') {
                    return false;
                }
                if (! isset($p['opciones']) || count($p['opciones']) !== 4) {
                    return false;
                }
                foreach ($p['opciones'] as $op) {
                    if (! isset($op['texto']) || trim($op['texto']) === '') {
                        return false;
                    }
                }

                return true;
            });

            if (count($preguntas) === 0) {
                return redirect()->back()->with('error', 'Debes agregar al menos una pregunta completa con todas las opciones.');
            }

            foreach ($preguntas as $preguntaData) {

                $tipo = $preguntaData['tipo'] ?? 'autoevaluacion';

                if ($tipo === 'autoevaluacion') {
                    $autoeval = $leccion->autoevaluacionRelacion()->firstOrCreate([
                        'titulo' => $request->titulo.' - Autoevaluación',
                    ]);

                    $pregunta = $autoeval->preguntas()->create([
                        'pregunta' => $preguntaData['texto'],
                        'tipo' => 'autoevaluacion',
                    ]);
                } elseif ($tipo === 'quiz') {
                    $quiz = $leccion->actividadesRefuerzo()->firstOrCreate([
                        'titulo' => $request->titulo.' - Quiz',
                        'subtipo' => 'quiz', // Especificar el subtipo para saber que es un quiz
                    ]);
                    $pregunta = $quiz->preguntas()->create([
                        'pregunta' => $preguntaData['texto'],
                        'tipo' => 'quiz',
                    ]);
                } else {
                    continue; // ignorar tipos desconocidos
                }

                // Guardar opciones de la pregunta
                foreach ($preguntaData['opciones'] as $index => $opcionData) {
                    $pregunta->opciones()->create([
                        'texto' => $opcionData['texto'],
                        'correcta' => ($index == $preguntaData['correcta']),
                    ]);
                }
            }
        }

        if ($request->has('actividades')) {
            $this->guardarActividades($leccion, $request->actividades);
        }

        // 5️⃣ Redirigir con éxito
        return redirect()->route('profesor.ova.show', $ova->id)
            ->with('success', 'Lección creada correctamente.');
    }

    private function guardarActividades(Leccion $leccion, array $actividadesData)
    {
        $actividadIds = [];

        foreach ($actividadesData as $index => $actividadData) {

            // Ignorar si no hay título ni id
            if (empty($actividadData['titulo']) && empty($actividadData['id'])) {
                continue;
            }

            // Eliminar si se indica
            if (! empty($actividadData['eliminar']) && $actividadData['eliminar'] == 1) {
                if (! empty($actividadData['id'])) {
                    $actividad = ActividadRefuerzo::find($actividadData['id']);
                    if ($actividad) {
                        $actividad->dragdropItems()->delete();
                        $actividad->delete();
                    }
                }

                continue;
            }

            $subtipo = $actividadData['subtipo'] ?? 'dragdrop';

            // Crear o actualizar actividad base
            $actividad = ActividadRefuerzo::updateOrCreate(
                ['id' => $actividadData['id'] ?? null],
                [
                    'leccion_id' => $leccion->id,
                    'titulo' => $actividadData['titulo'] ?? 'Nueva Actividad',
                    'subtipo' => $subtipo,
                    'instrucciones' => $actividadData['instrucciones'] ?? null,
                    'zonas' => isset($actividadData['zonas']) ? array_values($actividadData['zonas']) : [],
                ]
            );

            $actividadIds[] = $actividad->id;

            // --- Drag & Drop ---
            if ($subtipo === 'dragdrop' && ! empty($actividadData['dragdropItems'])) {
                $itemIds = [];
                foreach ($actividadData['dragdropItems'] as $i => $itemData) {
                    $imagenPath = null;
                    if (isset($itemData['imagen']) && is_object($itemData['imagen'])) {
                        $imagenPath = $itemData['imagen']->store('actividades', 'public');
                    } elseif (! empty($itemData['id'])) {
                        $item = DragDropItem::find($itemData['id']);
                        $imagenPath = $item ? $item->imagen : null;
                    }

                    $item = DragDropItem::updateOrCreate(
                        ['id' => $itemData['id'] ?? null],
                        [
                            'actividad_refuerzo_id' => $actividad->id,
                            'texto' => $itemData['texto'] ?? '',
                            'zona' => $itemData['zona'] ?? '',
                            'imagen' => $imagenPath,
                            'orden' => $i,
                        ]
                    );
                    $itemIds[] = $item->id;
                }

                DragDropItem::where('actividad_refuerzo_id', $actividad->id)
                    ->whereNotIn('id', $itemIds)
                    ->delete();
            }

            // --- Crucigrama ---
            elseif ($subtipo === 'crucigrama' && ! empty($actividadData['crucigrama']['palabras'])) {
                $crucigrama = Crucigrama::updateOrCreate(
                    ['actividad_refuerzo_id' => $actividad->id],
                    [
                        'filas' => (int) ($actividadData['crucigrama']['filas'] ?? 5),
                        'columnas' => (int) ($actividadData['crucigrama']['columnas'] ?? 5),
                    ]
                );
                $crucigrama->palabras()->delete();

                foreach ($actividadData['crucigrama']['palabras'] as $palabra) {
                    $crucigrama->palabras()->create([
                        'palabra' => $palabra['palabra'] ?? '',
                        'pista' => $palabra['pista'] ?? null,
                        'fila_inicio' => (int) ($palabra['fila_inicio'] ?? 0),
                        'col_inicio' => (int) ($palabra['col_inicio'] ?? 0),
                        'direccion' => $palabra['direccion'] ?? 'horizontal',
                    ]);
                }
            }

            // --- Sopa de letras ---
            elseif ($subtipo === 'sopa' && ! empty($actividadData['sopa']['palabras'])) {
                $sopa = SopaDeLetras::firstOrNew(['actividad_id' => $actividad->id]);
                $sopa->filas = (int) ($actividadData['sopa']['filas'] ?? 10);
                $sopa->columnas = (int) ($actividadData['sopa']['columnas'] ?? 10);
                $sopa->mostrar_lista_palabras = $actividadData['sopa']['mostrar_lista_palabras'] ?? 1;
                $sopa->save();

                $sopa->palabras()->delete();
                $palabras = array_map(fn ($p) => ['palabra' => $p['palabra'] ?? ''], $actividadData['sopa']['palabras']);
                $sopa->palabras()->createMany($palabras);
            }

            // --- Memoria ---
            elseif ($subtipo === 'memoria' && ! empty($actividadData['memoria']['cartas'])) {
                $memoria = $actividad->memoria ?? new Memoria;
                $memoria->actividad_refuerzo_id = $actividad->id;
                $memoria->filas = (int) ($actividadData['memoria']['filas'] ?? 2);
                $memoria->columnas = (int) ($actividadData['memoria']['columnas'] ?? 2);
                $memoria->save();

                $cartaIds = [];
                foreach ($actividadData['memoria']['cartas'] as $cIndex => $cartaData) {
                    $carta = MemoriaCarta::updateOrCreate(
                        ['id' => $cartaData['id'] ?? null],
                        [
                            'memoria_id' => $memoria->id,
                            'contenido' => $cartaData['contenido'] ?? '',
                            'pair_id' => $cartaData['pair_id'] ?? null,
                        ]
                    );

                    $contenido2 = $cartaData['contenido_2_texto'] ?? null;
                    if (isset($cartaData['contenido_2_imagen']) && is_object($cartaData['contenido_2_imagen'])) {
                        $contenido2 = $cartaData['contenido_2_imagen']->store('memoria', 'public');
                    }

                    $carta->contenido_2 = $contenido2;
                    $carta->save();
                    $cartaIds[] = $carta->id;
                }

                MemoriaCarta::where('memoria_id', $memoria->id)
                    ->whereNotIn('id', $cartaIds)
                    ->delete();
            }

            // --- Quiz ---
            elseif ($subtipo === 'quiz' && ! empty($actividadData['preguntas'])) {
                // Eliminar preguntas antiguas si existen
                $actividad->preguntas()->delete();

                foreach ($actividadData['preguntas'] as $preguntaData) {
                    $pregunta = $actividad->preguntas()->create([
                        'pregunta' => $preguntaData['texto'],
                        'explicacion' => $preguntaData['explicacion'] ?? null,
                        'tipo' => 'quiz',
                    ]);

                    foreach ($preguntaData['opciones'] as $index => $opcionData) {
                        $pregunta->opciones()->create([
                            'texto' => $opcionData['texto'],
                            'correcta' => ($index == $preguntaData['correcta']),
                        ]);
                    }
                }
            }
        }

        // Eliminar actividades que ya no están
        ActividadRefuerzo::where('leccion_id', $leccion->id)
            ->whereNotIn('id', $actividadIds)
            ->delete();
    }

    public function show($ovaId, $leccionId)
    {
        $leccion = Leccion::with([
            'actividadesRefuerzo.dragdropItems',
            'actividadesRefuerzo.crucigrama.palabras',
            'actividadesRefuerzo.sopaDeLetras.palabras',
            'actividadesRefuerzo.memoria.cartas',
            'actividadesRefuerzo.preguntas.opciones',
        ])->where('ova_id', $ovaId)->findOrFail($leccionId);

        $ova = $leccion->ova;

        return view('profesor.lecciones.show', compact('ova', 'leccion'));
    }

    public function edit($ovaId, $leccionId)
    {
        $ova = Ova::findOrFail($ovaId);

        // Cargar la lección con relaciones necesarias
        $leccion = Leccion::with([
            'autoevaluacionRelacion.preguntas.opciones',
            'actividadesRefuerzo.dragdropItems',
            'actividadesRefuerzo.memoria.cartas',
        ])->findOrFail($leccionId);

        // Obtener las zonas únicas de los ítems de drag and drop
        $zonas = DragDropItem::whereIn(
            'actividad_refuerzo_id',
            $leccion->actividadesRefuerzo->pluck('id')
        )
            ->whereNotNull('zona')
            ->where('zona', '!=', '')
            ->pluck('zona')
            ->unique()
            ->values();

        return view('profesor.lecciones.edit', compact('leccion', 'zonas', 'ova'));
    }

    public function update(Request $request, $ovaId, $leccionId)
    {

        $leccion = Leccion::findOrFail($leccionId);

        $leccion->update([
            'titulo' => $request->titulo,
            'objetivo' => $request->objetivo,
            'introduccion' => $request->introduccion,
        ]);

        $bloques = collect($request->input('bloques', []))
            ->map(function ($b) {
                return is_string($b) ? json_decode($b, true) : $b;
            })
            ->filter(function ($b) {
                return empty($b['eliminar']) || $b['eliminar'] != 1;
            })
            ->toArray();

        $leccion->bloques = $bloques;
        $leccion->refuerzo = $request->input('refuerzo', $leccion->refuerzo); // si lo envías
        $leccion->save();

        // AUTOEVALUACIONN
        $autoeval = $leccion->autoevaluacionRelacion ?? \App\Models\Autoevaluacion\Autoevaluacion::where('leccion_id', $leccion->id)->first();

        if (! $autoeval) {
            $autoeval = \App\Models\Autoevaluacion\Autoevaluacion::create([
                'leccion_id' => $leccion->id,
            ]);
        }

        if ($request->has('eliminar_autoevaluacion') && $request->eliminar_autoevaluacion == 1) {
            if ($leccion->autoevaluacionRelacion) {
                $leccion->autoevaluacionRelacion->preguntas()->each(function ($pregunta) {
                    $pregunta->opciones()->delete();
                    $pregunta->delete();
                });
                $leccion->autoevaluacionRelacion->delete();
            }

            // Asegúrate de limpiar el campo de referencia
            $leccion->autoevaluacion = null;
            $leccion->save();

            return redirect()
                ->route('profesor.ova.lecciones.edit', [$ovaId, $leccion->id])
                ->with('success', 'Autoevaluación eliminada correctamente.');
        }

        // 4Actualizar o crear preguntas y opciones
        $preguntasIds = []; // guardará los IDs de preguntas que deben conservarse

        if ($request->has('preguntas')) {
            foreach ($request->preguntas as $preg) {
                $pregunta = \App\Models\Autoevaluacion\Pregunta::updateOrCreate(
                    ['id' => $preg['id'] ?? null],
                    [
                        'pregunta' => $preg['texto'],
                        'autoevaluacion_id' => $autoeval->id,
                        'tipo' => 'autoevaluacion',
                        'explicacion' => $preg['explicacion'] ?? null,
                    ]
                );

                $preguntasIds[] = $pregunta->id;

                $opcionesIds = [];
                foreach ($preg['opciones'] as $i => $op) {
                    $opcion = \App\Models\Autoevaluacion\Opcion::updateOrCreate(
                        ['id' => $op['id'] ?? null],
                        [
                            'pregunta_id' => $pregunta->id,
                            'texto' => $op['texto'],
                            'correcta' => (int) $i === (int) $preg['correcta'],
                        ]
                    );
                    $opcionesIds[] = $opcion->id;
                }

                // Eliminar opciones eliminadas manualmente
                \App\Models\Autoevaluacion\Opcion::where('pregunta_id', $pregunta->id)
                    ->whereNotIn('id', $opcionesIds)
                    ->delete();
            }
        }

        // Eliminar preguntas que fueron quitadas del formulario
        \App\Models\Autoevaluacion\Pregunta::where('autoevaluacion_id', $autoeval->id)
            ->whereNotIn('id', $preguntasIds)
            ->delete();

        // COMIENZAN LAS ACTIVIDADES DE REFUERZO

        $actividadIds = [];

        // Si el formulario no envía actividades, eliminamos todas las existentes
        if ($request->has('actividades')) {
            foreach ($request->actividades as $index => $actividadData) {

                // ✋ Si el título está vacío y no tiene ID, ignoramos
                if (empty($actividadData['titulo']) && empty($actividadData['id'])) {
                    continue; // saltamos esta actividad
                }

                // Si está marcado para eliminar, borramos la actividad y sus items y saltamos
                if (! empty($actividadData['eliminar']) && $actividadData['eliminar'] == 1) {
                    if (! empty($actividadData['id'])) {
                        $actividad = ActividadRefuerzo::find($actividadData['id']);
                        if ($actividad) {
                            $actividad->dragdropItems()->delete();
                            $actividad->delete();
                        }

                        continue;
                    }
                }

                // DRAG AND DROPPPPPPP

                $subtipo = $actividadData['subtipo'] ?? 'dragdrop';
                if ($subtipo === 'dragdrop') {
                    $actividad = ActividadRefuerzo::updateOrCreate(
                        ['id' => $actividadData['id'] ?? null],
                        [
                            'leccion_id' => $leccion->id,
                            'titulo' => $actividadData['titulo'] ?? 'Nueva Actividad',
                            'subtipo' => $actividadData['subtipo'] ?? 'dragdrop',
                            'instrucciones' => $actividadData['instrucciones'] ?? null,
                            'zonas' => isset($actividadData['zonas']) ? array_values($actividadData['zonas']) : [],
                        ]
                    );

                    // Guardar el id recién creado o actualizado
                    $actividadIds[] = $actividad->id;

                    // Procesar los ítems de dragdrop
                    if (! empty($actividadData['dragdropItems'])) {
                        $itemIds = [];
                        foreach ($actividadData['dragdropItems'] as $index => $itemData) {
                            $itemId = $itemData['id'] ?? null;

                            $imagenPath = null;
                            if (isset($itemData['imagen']) && is_object($itemData['imagen'])) {
                                $imagenPath = $itemData['imagen']->store('actividades', 'public');
                            } elseif ($itemId) {
                                $item = DragDropItem::find($itemId);
                                $imagenPath = $item ? $item->imagen : null;
                            }

                            if ($itemId) {
                                $item = DragDropItem::updateOrCreate(
                                    ['id' => $itemId],
                                    [
                                        'actividad_refuerzo_id' => $actividad->id,
                                        'texto' => $itemData['texto'] ?? '',
                                        'zona' => $itemData['zona'] ?? '',
                                        'imagen' => $imagenPath,
                                        'orden' => $index,
                                    ]
                                );
                            } else {
                                $item = DragDropItem::create([
                                    'actividad_refuerzo_id' => $actividad->id,
                                    'texto' => $itemData['texto'] ?? '',
                                    'zona' => $itemData['zona'] ?? '',
                                    'imagen' => $imagenPath,
                                    'orden' => $index,
                                ]);
                            }

                            $itemIds[] = $item->id;
                        }

                        // Eliminar items que ya no están
                        DragDropItem::where('actividad_refuerzo_id', $actividad->id)
                            ->whereNotIn('id', $itemIds)
                            ->delete();
                    }
                }

                // CRUCIGRAMA

                elseif ($subtipo === 'crucigrama') {

                    $actividad = ActividadRefuerzo::updateOrCreate(
                        ['id' => $actividadData['id'] ?? null],
                        [
                            'leccion_id' => $leccion->id,
                            'titulo' => $actividadData['titulo'] ?? 'Nuevo Crucigrama',
                            'subtipo' => 'crucigrama',
                            'instrucciones' => $actividadData['instrucciones'] ?? null,
                        ]
                    );

                    $actividadIds[] = $actividad->id;

                    if (($actividadData['subtipo'] ?? null) === 'crucigrama') {
                        $filas = (int) ($actividadData['crucigrama']['filas'] ?? 5);
                        $columnas = (int) ($actividadData['crucigrama']['columnas'] ?? 5);

                        $crucigrama = Crucigrama::updateOrCreate(
                            ['actividad_refuerzo_id' => $actividad->id],
                            ['filas' => $filas, 'columnas' => $columnas]
                        );

                        $crucigrama->palabras()->delete();

                        $directions = ['horizontal', 'vertical'];

                        $placedWords = [];

                        foreach ($actividadData['crucigrama']['palabras'] ?? [] as $palabra) {

                            $fila = $palabra['fila_inicio'] ?? null;
                            $col = $palabra['col_inicio'] ?? null;
                            $direccion = $palabra['direccion'] ?? 'horizontal';

                            $wordLength = strlen($palabra['palabra']);
                            $filas = $crucigrama->filas;
                            $columnas = $crucigrama->columnas;

                            if ($direccion === 'horizontal' && $col + $wordLength > $columnas) {
                                $col = max(0, $columnas - $wordLength);
                            }

                            if ($direccion === 'vertical' && $fila + $wordLength > $filas) {
                                $fila = max(0, $filas - $wordLength);
                            }

                            if ($fila === 'automatica' || $col === 'automatica' || $fila === null || $col === null || $direccion === 'automatica') {
                                $placed = false;
                                $tries = 0;

                                while (! $placed && $tries < 100) {
                                    $intersection = $this->findIntersection($palabra['palabra'], $placedWords, $direccion);

                                    if ($intersection) {
                                        $fila = $intersection['r'];
                                        $col = $intersection['c'];
                                    } else {
                                        $fila = rand(0, $filas - 1);
                                        $col = rand(0, $columnas - 1);
                                    }

                                    if ($crucigrama->canPlaceWord($palabra['palabra'], $direccion, $fila, $col, $filas, $columnas, $crucigrama->getGridState())) {
                                        if ($direccion === 'automatica') {
                                            $direccion = rand(0, 1) ? 'horizontal' : 'vertical';
                                        }

                                        $crucigrama->palabras()->create([
                                            'palabra' => $palabra['palabra'] ?? '',
                                            'pista' => $palabra['pista'] ?? null,
                                            'fila_inicio' => $fila,
                                            'col_inicio' => $col,
                                            'direccion' => $direccion,
                                        ]);

                                        $placedWords[] = [
                                            'palabra' => $palabra['palabra'],
                                            'r' => $fila,
                                            'c' => $col,
                                            'direccion' => $direccion,
                                        ];
                                        $placed = true;
                                    }
                                    $tries++;
                                }
                            } else {

                                $crucigrama->palabras()->create([
                                    'palabra' => $palabra['palabra'] ?? '',
                                    'pista' => $palabra['pista'] ?? null,
                                    'fila_inicio' => (int) $fila,
                                    'col_inicio' => (int) $col,
                                    'direccion' => in_array($direccion, $directions) ? $direccion : 'horizontal', // Validar
                                ]);
                            }
                        }
                    }
                }

                // SOPA DE LETRAS 🧩
                elseif ($subtipo === 'sopa') {

                    $actividad = ActividadRefuerzo::updateOrCreate(
                        ['id' => $actividadData['id'] ?? null],
                        [
                            'leccion_id' => $leccion->id,
                            'titulo' => $actividadData['titulo'] ?? 'Nueva Sopa de Letras',
                            'subtipo' => 'sopa',
                            'instrucciones' => $actividadData['instrucciones'] ?? null,
                        ]
                    );

                    $actividadIds[] = $actividad->id;

                    $sopa = \App\Models\Actividades\SopaDeLetras\SopaDeLetras::firstOrNew(['actividad_id' => $actividad->id]);
                    $sopa->filas = (int) ($actividadData['sopa']['filas'] ?? 10);
                    $sopa->columnas = (int) ($actividadData['sopa']['columnas'] ?? 10);
                    $sopa->mostrar_lista_palabras = $actividadData['sopa']['mostrar_lista_palabras'] ?? 1;
                    $sopa->save();

                    // 3️⃣ Eliminar palabras antiguas (para reemplazarlas por supuesto)
                    $sopa->palabras()->delete();

                    // 4️⃣ Crear las nuevas palabras (solo texto)
                    if (! empty($actividadData['sopa']['palabras'])) {
                        $palabras = array_map(function ($p) {
                            return [
                                'palabra' => $p['palabra'] ?? '',
                            ];
                        }, $actividadData['sopa']['palabras']);

                        $sopa->palabras()->createMany($palabras);
                    }
                }

                // MEMORIA 🧩

                elseif ($subtipo === 'memoria') {

                    $actividad = ActividadRefuerzo::updateOrCreate(
                        ['id' => $actividadData['id'] ?? null],
                        [
                            'leccion_id' => $leccion->id,
                            'titulo' => $actividadData['titulo'] ?? 'Nueva Memoria',
                            'subtipo' => 'memoria',
                            'instrucciones' => $actividadData['instrucciones'] ?? null,
                        ]
                    );

                    $actividadIds[] = $actividad->id;

                    $memoria = $actividad->memoria ?? new \App\Models\Actividades\Memoria\Memoria;
                    $memoria->actividad_refuerzo_id = $actividad->id;
                    $memoria->filas = (int) ($actividadData['memoria']['filas'] ?? 2);
                    $memoria->columnas = (int) ($actividadData['memoria']['columnas'] ?? 2);
                    $memoria->save();

                    //  Guardar cartas
                    $cartaIds = [];
                    if (! empty($actividadData['memoria']['cartas'])) {
                        foreach ($actividadData['memoria']['cartas'] as $cIndex => $cartaData) {

                            // Crear o actualizar la carta
                            $carta = \App\Models\Actividades\Memoria\MemoriaCarta::updateOrCreate(
                                ['id' => $cartaData['id'] ?? null],
                                [
                                    'memoria_id' => $memoria->id,
                                    'contenido' => $cartaData['contenido'] ?? '',
                                    'pair_id' => $cartaData['pair_id'] ?? null,
                                ]
                            );

                            // super importanteeeeee
                            // Manejar contenido_2 (texto o imagen)
                            $contenido2 = $cartaData['contenido_2_texto'] ?? null;

                            // Verificar si subieron una nueva imagen
                            if ($request->hasFile("actividades.$index.memoria.cartas.$cIndex.contenido_2_imagen")) {
                                $file = $request->file("actividades.$index.memoria.cartas.$cIndex.contenido_2_imagen");
                                $contenido2 = $file->store('memoria', 'public');
                            } else {
                                // Mantener la imagen existente si no se sube nueva
                                $contenido2 = $cartaData['contenido_2_actual'] ?? $contenido2;
                            }

                            $carta->contenido_2 = $contenido2;
                            $carta->save();
                            $cartaIds[] = $carta->id;
                        }
                    }

                    // 4️⃣ Eliminar cartas que ya no estén
                    \App\Models\Actividades\Memoria\MemoriaCarta::where('memoria_id', $memoria->id)
                        ->whereNotIn('id', $cartaIds)
                        ->delete();
                }

                // QUIZ / ACTIVIDAD DE REFUERZO
                elseif ($subtipo === 'quiz') {

                    // Crear o actualizar la actividad de refuerzo
                    $actividad = ActividadRefuerzo::updateOrCreate(
                        ['id' => $actividadData['id'] ?? null],
                        [
                            'leccion_id' => $leccion->id,
                            'titulo' => $actividadData['titulo'] ?? 'Nuevo Quiz',
                            'subtipo' => 'quiz',
                            'instrucciones' => $actividadData['instrucciones'] ?? null,
                        ]
                    );

                    // Guardar el ID para no eliminarla después
                    $actividadIds[] = $actividad->id;

                    // Eliminar preguntas anteriores de esta actividad y sus opciones
                    $actividad->preguntas()->each(function ($pregunta) {
                        $pregunta->opciones()->delete();
                        $pregunta->delete();
                    });

                    // Crear nuevas preguntas y opciones
                    $preguntas = $actividadData['quiz']['preguntas'] ?? $actividadData['preguntas'] ?? [];

                    if (! empty($preguntas) && is_array($preguntas)) {
                        foreach ($preguntas as $preguntaData) {

                            // Validar que tenga texto y opciones
                            if (empty($preguntaData['texto']) || empty($preguntaData['opciones']) || ! is_array($preguntaData['opciones'])) {
                                continue;
                            }

                            // Crear la pregunta asociada a la actividad de refuerzo
                            $pregunta = $actividad->preguntas()->create([
                                'pregunta' => $preguntaData['texto'],
                                'tipo' => 'quiz',
                                'explicacion' => $preguntaData['explicacion'] ?? null,
                            ]);

                            // Crear opciones
                            foreach ($preguntaData['opciones'] as $index => $opcionData) {
                                $texto = $opcionData['texto'] ?? null;
                                if (! $texto) {
                                    continue;
                                }

                                $pregunta->opciones()->create([
                                    'texto' => $texto,
                                    'correcta' => ($index == intval($preguntaData['correcta'] ?? 0)) ? 1 : 0,
                                ]);
                            }
                        }
                    }
                }

            }

            // Eliminar actividades que ya no están en el formulario
            ActividadRefuerzo::where('leccion_id', $leccion->id)
                ->whereNotIn('id', $actividadIds)
                ->delete();
        }

        return redirect()
            ->route('profesor.ova.show', $ovaId)
            ->with('success', 'Lección y autoevaluación actualizadas correctamente.');

    }

    public function uploadImagen(Request $request)
    {
        $request->validate([
            'imagen' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $path = $request->file('imagen')->store('lecciones', 'public');

        return response()->json(['url' => $path]);
    }

    public function destroy($ovaId, $leccionId)
    {
        $leccion = Leccion::with('autoevaluacionRelacion.preguntas.opciones')->findOrFail($leccionId);

        if ($leccion->autoevaluacionRelacion) {
            foreach ($leccion->autoevaluacionRelacion->preguntas as $pregunta) {
                $pregunta->opciones()->delete();
                $pregunta->delete();
            }
            $leccion->autoevaluacionRelacion->delete();
        }

        $leccion->delete();

        return redirect()->route('profesor.ova.show', $ovaId)
            ->with('success', 'Lección eliminada correctamente.');
    }

    public function preview($id)
    {
        $leccion = \App\Models\Leccion::with([
            'ova',
            'actividadesRefuerzo.dragdropItems',
            'actividadesRefuerzo.crucigrama.palabras',
            'actividadesRefuerzo.sopaDeLetras.palabras',
            'actividadesRefuerzo.memoria.cartas',
            'actividadesRefuerzo.preguntas.opciones',
            'autoevaluacionRelacion.preguntas.opciones',
        ])->findOrFail($id);

        // Validar acceso del estudiante al OVA
        if (! $this->validarAccesoEstudiante($leccion)) {
            abort(403, 'No tienes permiso para acceder a este juego.');
        }

        $ova = $leccion->ova;
        $progreso = $ova->progresoReal(auth()->id() ?? 1);
        $escenarios = $leccion->escenarios ?? [];
        $modo = 'profesor';

        return view('estudiante.lecciones.show-encapsulado', compact(
            'leccion', 'ova', 'progreso', 'escenarios', 'modo'
        ));

    }

    public function autoevaluacionPreview(Leccion $leccion)
    {
        // Optimizado: cargar relaciones necesarias para evitar N+1
        $leccion->load('ova', 'autoevaluacionRelacion.preguntas.opciones');

        // Validar acceso del estudiante al OVA
        if (! $this->validarAccesoEstudiante($leccion)) {
            abort(403, 'No tienes permiso para acceder a esta autoevaluación.');
        }

        $autoeval = $leccion->autoevaluacionRelacion;

        if (! $autoeval) {
            abort(404, 'Esta lección no tiene autoevaluación.');
        }

        $preguntas = $autoeval->preguntas;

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

        $leccion->load('autoevaluacionRelacion');

        return view('profesor.lecciones.autoevaluacion', compact('quizData', 'leccion'));
    }

    public function createAutoevaluacion(Leccion $leccion)
    {
        return view('profesor.lecciones.autoevaluacion', compact('leccion'));
    }

    public function storeAutoevaluacion(Request $request, Leccion $leccion)
    {
        $leccion = Leccion::findOrFail($leccion_id);
        $autoeval = $leccion->autoevaluacionRelacion;
        $preguntas = $request->input('preguntas');

        $request->validate([
            'preguntas' => 'required|array',
            'preguntas.*.texto' => 'required|string',
            'preguntas.*.opciones' => 'required|array|size:4',
            'preguntas.*.opciones.*.texto' => 'required|string',
            'preguntas.*.correcta' => 'required|integer|min:0|max:3',
        ]);

        // Filtrar preguntas vacías
        $preguntasValidas = array_filter($request->preguntas, function ($pregunta) {
            if (! isset($pregunta['texto']) || trim($pregunta['texto']) === '') {
                return false;
            }

            if (! isset($pregunta['opciones']) || count($pregunta['opciones']) !== 4) {
                return false;
            }

            foreach ($pregunta['opciones'] as $opcion) {
                if (! isset($opcion['texto']) || trim($opcion['texto']) === '') {
                    return false;
                }
            }

            return true;
        });

        if (empty($preguntasValidas)) {
            return redirect()->back()->with('error', 'Debes agregar al menos una pregunta completa con todas las opciones.');
        }

        $preguntas = $request->input('preguntas');

        // Para cada pregunta la agregas a la autoevaluación
        foreach ($preguntas as $preguntaData) {
            $autoeval->preguntas()->create([
                'pregunta' => $preguntaData['texto'],
                'tipo' => 'autoevaluacion',
                'explicacion' => $preguntaData['explicacion'] ?? null,
            ]);

            // Eliminar autoevaluación anterior si existe
            if ($leccion->autoevaluacionRelacion) {
                $leccion->autoevaluacionRelacion->preguntas()->each(function ($pregunta) {
                    $pregunta->opciones()->delete();
                    $pregunta->delete();
                });
                $leccion->autoevaluacionRelacion->delete();
            }

            $autoeval = $leccion->autoevaluacionRelacion()->create([
                'titulo' => $leccion->titulo.' - Autoevaluación',
            ]);

            foreach ($preguntasValidas as $preguntaData) {
                $pregunta = $autoeval->preguntas()->create([
                    'pregunta' => $preguntaData['texto'],
                    'tipo' => 'autoevaluacion',
                ]);

                foreach ($preguntaData['opciones'] as $index => $opcionData) {
                    $pregunta->opciones()->create([
                        'texto' => $opcionData['texto'],
                        'correcta' => ($index == $preguntaData['correcta']),
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Autoevaluación guardada correctamente.');
    }

    // ACTIVIDADES DE REFUERZO

    // DRAG AND DROP

    public function createActividad($ovaId, $leccionId)
    {
        $leccion = Leccion::where('ova_id', $ovaId)->findOrFail($leccionId);
        $actividad = null;

        return view('profesor.lecciones.dragdrop', compact('leccion', 'ovaId', 'actividad'));
    }

    public function storeActividad(Request $request, $ovaId, $leccionId)
    {
        $leccion = \App\Models\Leccion::findOrFail($leccionId);

        $request->validate([
            'actividades' => 'required|array',
            'actividades.*.tipo' => 'required|string',
            'actividades.*.titulo' => 'nullable|string',
            'actividades.*.descripcion' => 'nullable|string',
        ]);

        $leccion->actividadesRefuerzo()->each(function ($actividad) {
            $actividad->dragdropItems()->delete();
            $actividad->delete();
        });

        // Crear las nuevas actividades
        foreach ($request->actividades as $actividadData) {
            $actividad = $leccion->actividadesRefuerzo()->create([
                'tipo' => $actividadData['tipo'],
                'titulo' => $actividadData['titulo'] ?? null,
                'descripcion' => $actividadData['descripcion'] ?? null,
            ]);

            // Crear los ítems de Drag & Drop (si los hay claro)
            if (isset($actividadData['items']) && is_array($actividadData['items'])) {
                foreach ($actividadData['items'] as $index => $item) {
                    $actividad->dragdropItems()->create([
                        'texto' => $item['texto'] ?? null,
                        'posicion' => $item['posicion'] ?? null,
                        'grupo' => $item['grupo'] ?? null,
                        'orden' => $index + 1,
                    ]);
                }
            }
        }

        return redirect()
            ->route('ova.lecciones.edit', ['ova' => $ovaId, 'leccion' => $leccionId])
            ->with('success', 'Actividades actualizadas correctamente (sin duplicados).');
    }

    public function showPreview($ovaId, $leccionId, $actividadId)
    {
        $user = auth()->user();

        // Si es profesor o admin, permitir acceso directamente
        if ($user && in_array($user->role, ['profesor', 'admin'])) {
            // Cargar la lección con todas las relaciones de actividades necesarias
            $leccion = Leccion::with([
                'ova',
                'actividadesRefuerzo.dragdropItems',
                'actividadesRefuerzo.crucigrama.palabras',
                'actividadesRefuerzo.sopaDeLetras.palabras',
                'actividadesRefuerzo.memoria.cartas',
                'actividadesRefuerzo.preguntas.opciones',
            ])->findOrFail($leccionId);

            // Obtener la correcta actividad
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
                    return $this->quizShow($actividad);

                case 'dragdrop':
                default:
                    return view('profesor.lecciones.dragdrop', compact('leccion', 'actividad', 'ova'));
            }
        }

        // Para estudiantes, usar validación original
        $leccion = Leccion::with([
            'ova',
            'actividadesRefuerzo.dragdropItems',
            'actividadesRefuerzo.crucigrama.palabras',
            'actividadesRefuerzo.sopaDeLetras.palabras',
            'actividadesRefuerzo.memoria.cartas',
            'actividadesRefuerzo.preguntas.opciones',
        ])->findOrFail($leccionId);

        if (! $this->validarAccesoEstudiante($leccion)) {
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
                return $this->quizShow($actividad);
            case 'dragdrop':
            default:
                return view('profesor.lecciones.dragdrop', compact('leccion', 'actividad', 'ova'));
        }
    }

    // CRUCIGRAMAAAA

    public function storeCrucigrama(Request $request, $ovaId, $leccionId)
    {
        $request->validate([
            'actividades' => 'required|array',
            'actividades.*.id' => 'nullable|integer|exists:actividad_refuerzos,id',
            'actividades.*.titulo' => 'required|string|max:255',
            'actividades.*.subtipo' => 'required|string|in:crucigrama',
            'actividades.*.instrucciones' => 'nullable|string',
            'actividades.*.crucigrama.palabras' => 'required|array|min:1',
            'actividades.*.crucigrama.palabras.*.palabra' => 'required|string|max:50',
            'actividades.*.crucigrama.palabras.*.pista' => 'nullable|string|max:255',
            'actividades.*.crucigrama.palabras.*.fila_inicio' => 'nullable|integer|min:0',
            'actividades.*.crucigrama.palabras.*.col_inicio' => 'nullable|integer|min:0',
            'actividades.*.crucigrama.palabras.*.direccion' => 'required|string|in:horizontal,vertical',
        ]);

        foreach ($request->actividades as $actData) {
            $actividad = ActividadRefuerzo::find($actData['id'] ?? 0);

            if (! $actividad) {
                $actividad = ActividadRefuerzo::create([
                    'titulo' => $actData['titulo'],
                    'subtipo' => $actData['subtipo'],
                    'instrucciones' => $actData['instrucciones'],
                    'leccion_id' => $leccionId,
                ]);
            } else {
                $actividad->update([
                    'titulo' => $actData['titulo'],
                    'subtipo' => $actData['subtipo'],
                    'instrucciones' => $actData['instrucciones'],
                ]);
            }

            if ($actData['subtipo'] === 'crucigrama') {
                $crucigrama = $actividad->crucigrama ?? new Crucigrama(['actividad_refuerzo_id' => $actividad->id]);
                $crucigrama->save();

                $crucigrama->palabras()->delete();

                // Guardar las palabras peero con las intersecciones
                foreach ($actData['crucigrama']['palabras'] as $p) {

                    $crucigrama->palabras()->create([
                        'palabra' => $p['palabra'],
                        'pista' => $p['pista'] ?? null,
                        'fila_inicio' => $p['fila_inicio'] ?? 0,
                        'col_inicio' => $p['col_inicio'] ?? 0,
                        'direccion' => $p['direccion'],
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Crucigrama guardado correctamente.');
    }

    public function showCrucigrama($actividadId)
    {
        $actividad = ActividadRefuerzo::with('crucigrama.palabras')->findOrFail($actividadId);

        $crucigrama = $actividad->crucigrama;

        $palabras = $crucigrama->palabras->map(function ($p) {
            return [
                'word' => $p->palabra,
                'clue' => $p->pista,
                'r' => $p->fila_inicio,
                'c' => $p->col_inicio,
                'direction' => $p->direccion === 'horizontal' ? 'H' : 'V',
                'number' => 0, // se puede numerar despuésss
            ];
        });

        // Aquí puedes generar la cuadrícula y los números de inicio
        $gridSize = 10; // ejemplo
        $gridState = array_fill(0, $gridSize, array_fill(0, $gridSize, '#'));

        foreach ($palabras as $palabra) {
            for ($i = 0; $i < strlen($palabra['word']); $i++) {
                $r = $palabra['direction'] === 'H' ? $palabra['r'] : $palabra['r'] + $i;
                $c = $palabra['direction'] === 'H' ? $palabra['c'] + $i : $palabra['c'];
                $gridState[$r][$c] = $palabra['word'][$i];
            }
        }

        // Numerar palabras
        $startCellNumbers = [];
        $contador = 1;
        foreach ($palabras as $key => $palabra) {
            $palabra['number'] = $contador++;
            $startCellNumbers[] = ['r' => $palabra['r'], 'c' => $palabra['c'], 'number' => $palabra['number']];
            $palabras[$key] = $palabra;
        }

        $crosswordData = [
            'gridSize' => $gridSize,
            'gridState' => $gridState,
            'words' => $palabras,
            'startCellNumbers' => $startCellNumbers,
        ];

        return view('crucigrama.show', compact('crosswordData'));
    }

    // SOPA DE LETRASSSSS

    public function showSopa($id)
    {
        $actividad = ActividadRefuerzo::with('sopaDeLetras.palabras')->findOrFail($id);

        return view('actividades.sopa', compact('actividad'));
    }

    public function storeSopa(Request $request, $leccionId)
    {

        $leccion = Leccion::findOrFail($leccionId);

        $actividad = ActividadRefuerzo::create([
            'leccion_id' => $leccion->id,
            'titulo' => $request->titulo ?? 'Nueva Sopa de Letras',
            'subtipo' => 'sopa',
            'instrucciones' => $request->instrucciones ?? null,
        ]);

        $sopa = SopaDeLetras::create([
            'actividad_id' => $actividad->id,
            'filas' => (int) ($request->sopa['filas'] ?? 10),
            'columnas' => (int) ($request->sopa['columnas'] ?? 10),
            'mostrar_lista_palabras' => $request->sopa['mostrar_lista_palabras'] ?? 1,
        ]);

        // crear las palabrasssss ----- solo text
        foreach ($request->sopa['palabras'] ?? [] as $palabraData) {
            if (! empty($palabraData['palabra'])) {
                $sopa->palabras()->create([
                    'palabra' => $palabraData['palabra'],
                ]);
            }
        }

        return redirect()->back()->with('success', 'Sopa de letras creada correctamente.');
    }

    public function quizShow(\App\Models\Actividades\ActividadRefuerzo $actividad)
    {
        if ($actividad->subtipo !== 'quiz') {
            abort(404, 'La actividad no es un quiz.');
        }

        // todas las preguntas y opcionesss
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

        return view('profesor.lecciones.quiz', [
            'actividad' => $actividad,
            'leccion' => $actividad->leccion,
            'quizData' => $quizData,
        ]);
    }
}
