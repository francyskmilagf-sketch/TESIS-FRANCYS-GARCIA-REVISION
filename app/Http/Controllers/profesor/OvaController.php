<?php

namespace App\Http\Controllers\profesor;

use App\Http\Controllers\Controller;
use App\Models\Guia;
use App\Models\Ova;
use App\Models\RepositorioArchivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ovaController extends Controller
{
    public function index(Request $request)
    {
        $searchTag = $request->input('tag', '');

        $ovas = \App\Models\Ova::all()->map(function ($ova) {
            $metadataPath = resource_path('views/OVA'.$ova->id.'/metadata.json');
            $ova->tags = [];
            $ova->metadataExists = false;

            if (File::exists($metadataPath)) {
                $metadata = json_decode(File::get($metadataPath), true);
                $ova->tags = $metadata['tags'] ?? [];
                $ova->metadataExists = true;
            }

            return $ova;
        });

        // Filtrar por tag si se proporciona búsqueda
        if ($searchTag) {
            $ovas = $ovas->filter(function ($ova) use ($searchTag) {
                return ! empty($ova->tags) && in_array($searchTag, $ova->tags);
            });
        }

        // Obtener todos los tags únicos para el dropdown
        $allTags = $ovas->pluck('tags')->flatten()->unique()->sort()->values()->toArray();

        return view('profesor.ova.index', compact('ovas', 'allTags', 'searchTag'));
    }

    public function create()
    {
        return view('profesor.ova.create');
    }

    public function store(Request $request)
    {
        // Validación
        $request->validate([
            'numero_modulo' => 'required|integer|min:1',
            'titulo' => 'required|string|max:255',
            'proposito' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'nombre_asignatura' => 'nullable|string|max:255',
            'codigo_asignatura' => 'nullable|string|max:50',
            'carrera' => 'nullable|string|max:255',
            'programa_academico' => 'nullable|string|max:255',
            'semestre' => 'nullable|integer|min:1|max:12',
            'metadata_version' => 'required|string|max:20',
            'metadata_autor' => 'required|string|max:255',
            'metadata_tags' => 'required|string',
            'metadata_licencia' => 'required|string|max:255',
            'metadata_fecha_actualizacion' => 'required|date',
        ]);

        // Crear OVA
        $ova = Ova::create([
            'numero_modulo' => $request->numero_modulo,
            'titulo' => $request->titulo,
            'proposito' => $request->proposito,
            'descripcion' => $request->descripcion,
            'nombre_asignatura' => $request->nombre_asignatura,
            'codigo_asignatura' => $request->codigo_asignatura,
            'carrera' => $request->carrera,
            'programa_academico' => $request->programa_academico,
            'semestre' => $request->semestre,
        ]);

        // Crear archivo metadata.json
        $tags = array_map('trim', explode(',', $request->metadata_tags));

        $metadata = [
            'version' => $request->metadata_version,
            'autor' => $request->metadata_autor,
            'tags' => $tags,
            'licencia' => $request->metadata_licencia,
            'descripcion' => $request->metadata_descripcion ?? $request->descripcion,
            'fecha_actualizacion' => $request->metadata_fecha_actualizacion,
        ];

        $directory = resource_path('views/OVA'.$ova->id);
        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $metadataPath = $directory.'/metadata.json';
        File::put($metadataPath, json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Redirigir al índice con mensaje
        return redirect()->route('profesor.ova.index')->with('success', 'OVA creado correctamente con metadatos.');
    }

    public function show(string $id)
    {
        $ova = \App\Models\Ova::with(['lecciones', 'glosarioTerminos', 'enlacesWeb', 'referencias', 'creditos', 'evaluaciones.preguntas'])->findOrFail($id);

        return view('profesor.ova.show', compact('ova'));
    }

    public function edit(string $id)
    {
        $ova = \App\Models\Ova::findOrFail($id); // busca el OVA o lanza 404

        return view('profesor.ova.edit', compact('ova'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $ova = \App\Models\Ova::findOrFail($id);

        // Validación
        $request->validate([
            'numero_modulo' => 'nullable|integer|min:1',
            'titulo' => 'required|string|max:255',
            'proposito' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'nombre_asignatura' => 'nullable|string|max:255',
            'codigo_asignatura' => 'nullable|string|max:50',
            'carrera' => 'nullable|string|max:255',
            'programa_academico' => 'nullable|string|max:255',
            'semestre' => 'nullable|integer|min:1|max:12',
        ]);

        // Guardar cambios
        $ova->update([
            'numero_modulo' => $request->numero_modulo,
            'titulo' => $request->titulo,
            'proposito' => $request->proposito,
            'descripcion' => $request->descripcion,
            'nombre_asignatura' => $request->nombre_asignatura,
            'codigo_asignatura' => $request->codigo_asignatura,
            'carrera' => $request->carrera,
            'programa_academico' => $request->programa_academico,
            'semestre' => $request->semestre,
        ]);

        return redirect()->route('profesor.ova.index')->with('success', 'OVA actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $ova = \App\Models\Ova::findOrFail($id); // busca el OVA por id o lanza error 404
        $ova->delete(); // elimina el registro

        return redirect()->route('profesor.ova.index')->with('success', 'OVA eliminado correctamente');
    }

    public function completarOva(Request $request, $id)
    {
        $ova = Ova::findOrFail($id);
        $estudiante = auth()->user(); // estudiante que completó el OVA

        // Aquí marcas como completado en la tabla pivote estudiante_ova
        $estudiante->ovas()->updateExistingPivot($ova->id, [
            'completed_at' => now(),
            'nota' => $request->nota ?? null,
        ]);

        // Crear notificación para el profesor
        \App\Models\Notificacion::create([
            'user_id' => $estudiante->id,
            'tipo' => 'OVA completado',
            'mensaje' => "{$estudiante->name} completó el OVA {$ova->titulo}",
        ]);

        return redirect()->route('alumno.dashboard')->with('success', 'OVA completado!');
    }

    public function vistaEstudiante($id)
    {
        $ova = \App\Models\Ova::with([
            'lecciones.actividadesRefuerzo.dragdropItems',
            'lecciones.actividadesRefuerzo.crucigrama.palabras',
            'lecciones.actividadesRefuerzo.sopaDeLetras.palabras',
            'lecciones.actividadesRefuerzo.memoria.cartas',
            'lecciones.actividadesRefuerzo.preguntas.opciones',
            'lecciones.autoevaluacionRelacion.preguntas.opciones',
            'guia',
        ])->findOrFail($id);

        $archivosRepositorio = $ova->profesor_id
            ? RepositorioArchivo::where('user_id', $ova->profesor_id)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        return view('estudiante.ova.show-encapsulado', [
            'ova' => $ova,
            'progreso' => $ova->progresoReal(1),
            'modo' => 'profesor',
            'archivosRepositorio' => $archivosRepositorio,
        ]);
    }

    // Guia del OVA en profesor

    public function createGuia($id)
    {
        $ova = Ova::findOrFail($id);

        return view('profesor.ova.guia.create', compact('ova'));
    }

    public function storeGuia(Request $request, $id)
    {
        $ova = Ova::findOrFail($id);

        $validated = $request->validate([
            'titulo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'objetivos' => 'nullable|string',
            'material_apoyo' => 'nullable|file|mimes:pdf,doc,docx,mp4,png,jpg,jpeg,webp|max:20480',
        ]);

        if ($request->hasFile('material_apoyo')) {
            $validated['material_apoyo'] = $request->file('material_apoyo')->store('guias', 'public');
        }

        $validated['ova_id'] = $ova->id;

        Guia::create($validated);

        return redirect()->route('ova.show', $ova->id)->with('success', 'Guía creada correctamente.');
    }

    public function showGuia($id)
    {
        $ova = Ova::with('guia')->findOrFail($id);
        $guia = $ova->guia;

        if (! $guia) {
            return redirect()->route('ova.show', $ova->id)
                ->with('warning', 'Este OVA aún no tiene guía.');
        }

        return view('profesor.ova.guia.show', compact('ova', 'guia'));
    }

    public function editGuia($id)
    {
        $ova = Ova::with('guia')->findOrFail($id);
        $guia = $ova->guia;

        return view('profesor.ova.guia.edit', compact('ova', 'guia'));
    }

    public function updateGuia(Request $request, $id)
    {
        $ova = Ova::with('guia')->findOrFail($id);
        $guia = $ova->guia;

        $validated = $request->validate([
            'titulo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'objetivos' => 'nullable|string',
            'material_apoyo' => 'nullable|file|mimes:pdf,doc,docx,mp4,png,jpg,jpeg,webp|max:20480',
        ]);

        if ($request->hasFile('material_apoyo')) {
            $validated['material_apoyo'] = $request->file('material_apoyo')->store('guias', 'public');
        }

        $guia->update($validated);

        return redirect()->route('profesor.ova.show', $ova->id)->with('success', 'Guía actualizada correctamente.');
    }

    public function destroyGuia($id)
    {
        $ova = Ova::with('guia')->findOrFail($id);

        if ($ova->guia) {
            $ova->guia->delete();
        }

        return redirect()->route('profesor.ova.show', $ova->id)->with('success', 'Guía eliminada correctamente.');
    }

    public function editMetadata($id)
    {
        $ova = Ova::findOrFail($id);
        $metadataPath = resource_path('views/OVA'.$ova->id.'/metadata.json');

        $metadata = [];
        if (File::exists($metadataPath)) {
            $metadata = json_decode(File::get($metadataPath), true);
        }

        return view('profesor.ova.metadata.edit', compact('ova', 'metadata'));
    }

    public function updateMetadata(Request $request, $id)
    {
        $ova = Ova::findOrFail($id);

        $validated = $request->validate([
            'version' => 'required|string|max:20',
            'autor' => 'required|string|max:255',
            'tags' => 'required|string',
            'licencia' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_actualizacion' => 'required|date',
        ]);

        $tags = array_map('trim', explode(',', $validated['tags']));

        $metadata = [
            'version' => $validated['version'],
            'autor' => $validated['autor'],
            'tags' => $tags,
            'licencia' => $validated['licencia'],
            'descripcion' => $validated['descripcion'],
            'fecha_actualizacion' => $validated['fecha_actualizacion'],
        ];

        $directory = resource_path('views/OVA'.$ova->id);

        if (! File::exists($directory)) {
            try {
                File::makeDirectory($directory, 0755, true);
            } catch (\Exception $e) {
                return redirect()->route('profesor.ova.edit', $ova->id)
                    ->with('error', 'Error al crear directorio: '.$e->getMessage());
            }
        }

        $metadataPath = $directory.'/metadata.json';

        // Cargar metadata existente para mantener historial
        $existingMetadata = [];
        if (File::exists($metadataPath)) {
            $existingMetadata = json_decode(File::get($metadataPath), true) ?? [];
        }

        // Generar nueva versión
        $currentVersion = $metadata['version'];
        $versionParts = explode('.', $currentVersion);
        $versionParts[count($versionParts) - 1] = (int) $versionParts[count($versionParts) - 1] + 1;
        $newVersion = implode('.', $versionParts);

        // Crear entrada de historial
        $historyEntry = [
            'version' => $newVersion,
            'fecha' => date('Y-m-d H:i:s'),
            'cambios' => [
                'version_anterior' => $currentVersion,
                'autor' => $validated['autor'],
                'tags' => $tags,
                'licencia' => $validated['licencia'],
                'descripcion' => $validated['descripcion'],
                'fecha_actualizacion' => $validated['fecha_actualizacion'],
            ],
        ];

        // Obtener historial existente
        $historial = $existingMetadata['historial'] ?? [];
        array_unshift($historial, $historyEntry);

        // Mantener solo los últimos 10 registros de historial
        if (count($historial) > 10) {
            $historial = array_slice($historial, 0, 10);
        }

        // Actualizar metadata con historial
        $metadata['version'] = $newVersion;
        $metadata['historial'] = $historial;

        try {
            $jsonContent = json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            $result = file_put_contents($metadataPath, $jsonContent);

            if ($result === false) {
                return redirect()->route('profesor.ova.edit', $ova->id)
                    ->with('error', 'Error al escribir el archivo metadata.json');
            }
        } catch (\Exception $e) {
            return redirect()->route('profesor.ova.edit', $ova->id)
                ->with('error', 'Error al guardar: '.$e->getMessage());
        }

        return redirect('/profesor/ova/'.$ova->id.'/edit')
            ->with('success', 'Metadatos guardados. Nueva versión: v'.$newVersion.' - resources/views/OVA'.$ova->id.'/metadata.json');
    }

    public function exportJson(Ova $ova)
    {
        $ova->load([
            'lecciones.actividadesRefuerzo.dragdropItems',
            'lecciones.actividadesRefuerzo.crucigrama.palabras',
            'lecciones.actividadesRefuerzo.sopaDeLetras.palabras',
            'lecciones.actividadesRefuerzo.memoria.cartas',
            'lecciones.actividadesRefuerzo.preguntas.opciones',
            'lecciones.autoevaluacionRelacion.preguntas.opciones',
            'guia',
            'glosarioTerminos',
            'enlacesWeb',
            'referencias',
            'creditos',
        ]);

        $exportService = new \App\Services\OvaExportService;
        $json = $exportService->exportToJson($ova);

        $filename = 'ova_'.$ova->id.'_'.$ova->titulo.'_'.now()->format('Y-m-d').'.json';
        $filename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $filename);

        return response($json, 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"; filename*=UTF-8''".rawurlencode($filename),
        ]);
    }

    public function exportHtml(Ova $ova)
    {
        $ova->load([
            'lecciones.actividadesRefuerzo.dragdropItems',
            'lecciones.actividadesRefuerzo.crucigrama.palabras',
            'lecciones.actividadesRefuerzo.sopaDeLetras.palabras',
            'lecciones.actividadesRefuerzo.memoria.cartas',
            'lecciones.actividadesRefuerzo.preguntas.opciones',
            'lecciones.autoevaluacionRelacion.preguntas.opciones',
            'guia',
            'glosarioTerminos',
            'enlacesWeb',
            'referencias',
            'creditos',
        ]);

        $exportService = new \App\Services\OvaHtmlExportService;
        $zipPath = $exportService->exportToZip($ova);

        $filename = 'ova_'.$ova->id.'_'.$ova->titulo.'_'.now()->format('Y-m-d').'.ova.zip';
        $filename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $filename);

        return response()->download($zipPath, $filename)->deleteFileAfterSend(true);
    }

    public function exportScorm(Ova $ova)
    {
        $ova->load([
            'lecciones.actividadesRefuerzo.dragdropItems',
            'lecciones.actividadesRefuerzo.crucigrama.palabras',
            'lecciones.actividadesRefuerzo.sopaDeLetras.palabras',
            'lecciones.actividadesRefuerzo.memoria.cartas',
            'lecciones.actividadesRefuerzo.preguntas.opciones',
            'lecciones.autoevaluacionRelacion.preguntas.opciones',
            'guia',
            'glosarioTerminos',
            'enlacesWeb',
            'referencias',
            'creditos',
        ]);

        $exportService = new \App\Services\OvaScormExportService;
        $zipPath = $exportService->exportToScorm($ova);

        $filename = 'ova_'.$ova->id.'_'.$ova->titulo.'_'.now()->format('Y-m-d').'.scorm.zip';
        $filename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $filename);

        return response()->download($zipPath, $filename)->deleteFileAfterSend(true);
    }

    public function importJson()
    {
        return view('profesor.ova.import');
    }

    public function storeImport(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'json_file' => 'required|file|mimes:json',
        ]);

        try {
            $jsonContent = file_get_contents($request->file('json_file')->getRealPath());
            $data = json_decode($jsonContent, true);

            if (! $data) {
                return redirect()->route('profesor.ova.import')
                    ->with('error', 'El archivo JSON no tiene un formato válido.');
            }

            if (! isset($data['ova']) || ! isset($data['lecciones'])) {
                return redirect()->route('profesor.ova.import')
                    ->with('error', 'El archivo JSON no contiene un OVA válido (falta estructura ova/lecciones).');
            }

            $importService = new \App\Services\OvaImportService;
            $ova = $importService->import($data);

            return redirect()->route('profesor.ova.show', $ova->id)
                ->with('success', 'OVA importado correctamente: '.$ova->titulo);

        } catch (\Exception $e) {
            return redirect()->route('profesor.ova.import')
                ->with('error', 'Error al importar: '.$e->getMessage());
        }
    }
}
