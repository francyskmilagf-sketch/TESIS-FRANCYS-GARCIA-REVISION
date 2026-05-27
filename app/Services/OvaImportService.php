<?php

namespace App\Services;

use App\Models\Actividades\ActividadRefuerzo;
use App\Models\Autoevaluacion\Autoevaluacion;
use App\Models\Autoevaluacion\Opcion as AutoevaluacionOpcion;
use App\Models\Autoevaluacion\Pregunta as AutoevaluacionPregunta;
use App\Models\Guia;
use App\Models\Leccion;
use App\Models\Ova;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class OvaImportService
{
    private ?OvaSchemaValidator $schemaValidator = null;

    public function import(array $data, bool $validate = true): Ova
    {
        if ($validate) {
            $this->getValidator()->validateOrFail($data);
        }

        $ovaData = $data['ova'] ?? [];
        $leccionesData = $data['lecciones'] ?? [];
        $metadataInput = $data['metadata'] ?? [];

        $ova = Ova::create([
            'numero_modulo' => $ovaData['numero_modulo'] ?? null,
            'titulo' => $ovaData['titulo'] ?? 'OVA importado',
            'descripcion' => $ovaData['descripcion'] ?? '',
            'profesor_id' => Auth::id(),
        ]);

        if (! empty($ovaData['guia'])) {
            $this->importGuia($ova, $ovaData['guia']);
        }

        foreach ($leccionesData as $leccionData) {
            $this->importLeccion($ova, $leccionData);
        }

        $this->saveMetadata($ova, $metadataInput);

        return $ova;
    }

    private function getValidator(): OvaSchemaValidator
    {
        if (! $this->schemaValidator) {
            $this->schemaValidator = new OvaSchemaValidator();
        }

        return $this->schemaValidator;
    }

    private function importGuia(Ova $ova, array $guiaData): Guia
    {
        return Guia::create([
            'ova_id' => $ova->id,
            'titulo' => $guiaData['titulo'] ?? 'Guía del módulo',
            'descripcion' => $guiaData['descripcion'] ?? '',
            'objetivos' => is_array($guiaData['objetivos'] ?? null) ? json_encode($guiaData['objetivos']) : ($guiaData['objetivos'] ?? null),
            'material_apoyo' => $guiaData['material_apoyo'] ?? null,
        ]);
    }

    private function importLeccion(Ova $ova, array $leccionData): Leccion
    {
        $leccion = Leccion::create([
            'ova_id' => $ova->id,
            'titulo' => $leccionData['titulo'] ?? 'Lección importada',
            'objetivo' => $leccionData['objetivo'] ?? '',
            'introduccion' => $leccionData['introduccion'] ?? '',
            'refuerzo' => $leccionData['refuerzo'] ?? null,
            'bloques' => $leccionData['bloques'] ?? null,
        ]);

        if (! empty($leccionData['actividades_refuerzo'])) {
            foreach ($leccionData['actividades_refuerzo'] as $actividadData) {
                $this->importActividad($leccion, $actividadData);
            }
        }

        if (! empty($leccionData['autoevaluacion']) && ! empty($leccionData['autoevaluacion']['preguntas'])) {
            $this->importAutoevaluacion($leccion, $leccionData['autoevaluacion']);
        }

        return $leccion;
    }

    private function importActividad(Leccion $leccion, array $actividadData): ActividadRefuerzo
    {
        $actividad = ActividadRefuerzo::create([
            'leccion_id' => $leccion->id,
            'titulo' => $actividadData['titulo'] ?? 'Actividad importada',
            'subtipo' => $actividadData['subtipo'] ?? 'quiz',
            'instrucciones' => $actividadData['instrucciones'] ?? null,
        ]);

        switch ($actividad->subtipo) {
            case 'dragdrop':
                $this->importDragDrop($actividad, $actividadData['dragdrop_items'] ?? []);
                break;
            case 'crucigrama':
                $this->importCrucigrama($actividad, $actividadData['crucigrama'] ?? null);
                break;
            case 'sopa':
                $this->importSopaDeLetras($actividad, $actividadData['sopa_de_letras'] ?? null);
                break;
            case 'memoria':
                $this->importMemoria($actividad, $actividadData['memoria'] ?? null);
                break;
            case 'quiz':
                $this->importPreguntasQuiz($actividad, $actividadData['preguntas'] ?? []);
                break;
        }

        return $actividad;
    }

    private function importDragDrop(ActividadRefuerzo $actividad, array $items): void
    {
        foreach ($items as $item) {
            \App\Models\Actividades\DragDrop\DragDropItem::create([
                'actividad_refuerzo_id' => $actividad->id,
                'texto' => $item['texto'] ?? '',
                'zona' => $item['zona'] ?? '',
                'imagen' => $item['imagen'] ?? null,
                'orden' => $item['orden'] ?? 0,
            ]);
        }
    }

    private function importCrucigrama(ActividadRefuerzo $actividad, ?array $crucigramaData): void
    {
        if (! $crucigramaData) {
            return;
        }

        $crucigrama = \App\Models\Actividades\Crucigrama\Crucigrama::create([
            'actividad_refuerzo_id' => $actividad->id,
            'filas' => $crucigramaData['filas'] ?? 10,
            'columnas' => $crucigramaData['columnas'] ?? 10,
        ]);

        foreach ($crucigramaData['palabras'] ?? [] as $palabraData) {
            \App\Models\Actividades\Crucigrama\CrucigramaPalabra::create([
                'crucigrama_id' => $crucigrama->id,
                'palabra' => $palabraData['palabra'] ?? '',
                'pista' => $palabraData['pista'] ?? '',
                'fila_inicio' => $palabraData['fila_inicio'] ?? 0,
                'col_inicio' => $palabraData['col_inicio'] ?? 0,
                'direccion' => $palabraData['direccion'] ?? 'horizontal',
            ]);
        }
    }

    private function importSopaDeLetras(ActividadRefuerzo $actividad, ?array $sopaData): void
    {
        if (! $sopaData) {
            return;
        }

        $sopa = \App\Models\Actividades\SopaDeLetras\SopaDeLetras::create([
            'actividad_id' => $actividad->id,
            'filas' => $sopaData['filas'] ?? 10,
            'columnas' => $sopaData['columnas'] ?? 10,
            'mostrar_lista_palabras' => $sopaData['mostrar_lista_palabras'] ?? 1,
        ]);

        foreach ($sopaData['palabras'] ?? [] as $palabraData) {
            \App\Models\Actividades\SopaDeLetras\SopaPalabra::create([
                'sopa_id' => $sopa->id,
                'palabra' => $palabraData['palabra'] ?? '',
                'encontrada' => $palabraData['encontrada'] ?? null,
            ]);
        }
    }

    private function importMemoria(ActividadRefuerzo $actividad, ?array $memoriaData): void
    {
        if (! $memoriaData) {
            return;
        }

        $memoria = \App\Models\Actividades\Memoria\Memoria::create([
            'actividad_refuerzo_id' => $actividad->id,
            'filas' => $memoriaData['filas'] ?? 2,
            'columnas' => $memoriaData['columnas'] ?? 2,
        ]);

        foreach ($memoriaData['cartas'] ?? [] as $cartaData) {
            \App\Models\Actividades\Memoria\MemoriaCarta::create([
                'memoria_id' => $memoria->id,
                'contenido' => $cartaData['contenido'] ?? null,
                'contenido_2' => $cartaData['contenido_2'] ?? null,
                'pair_id' => $cartaData['pair_id'] ?? null,
            ]);
        }
    }

    private function importPreguntasQuiz(ActividadRefuerzo $actividad, array $preguntas): void
    {
        foreach ($preguntas as $preguntaData) {
            $pregunta = \App\Models\Autoevaluacion\Pregunta::create([
                'actividad_refuerzo_id' => $actividad->id,
                'pregunta' => $preguntaData['pregunta'] ?? '',
                'tipo' => $preguntaData['tipo'] ?? 'quiz',
                'explicacion' => $preguntaData['explicacion'] ?? null,
            ]);

            foreach ($preguntaData['opciones'] ?? [] as $opcionData) {
                \App\Models\Autoevaluacion\Opcion::create([
                    'pregunta_id' => $pregunta->id,
                    'texto' => $opcionData['texto'] ?? '',
                    'correcta' => $opcionData['correcta'] ?? false,
                    'explicacion' => $opcionData['explicacion'] ?? null,
                ]);
            }
        }
    }

    private function importAutoevaluacion(Leccion $leccion, array $autoevalData): void
    {
        $autoevaluacion = Autoevaluacion::create([
            'leccion_id' => $leccion->id,
        ]);

        foreach ($autoevalData['preguntas'] ?? [] as $preguntaData) {
            $pregunta = AutoevaluacionPregunta::create([
                'autoevaluacion_id' => $autoevaluacion->id,
                'pregunta' => $preguntaData['pregunta'] ?? '',
                'tipo' => $preguntaData['tipo'] ?? 'autoevaluacion',
                'explicacion' => $preguntaData['explicacion'] ?? null,
            ]);

            foreach ($preguntaData['opciones'] ?? [] as $opcionData) {
                AutoevaluacionOpcion::create([
                    'pregunta_id' => $pregunta->id,
                    'texto' => $opcionData['texto'] ?? '',
                    'correcta' => $opcionData['correcta'] ?? false,
                ]);
            }
        }
    }

    private function saveMetadata(Ova $ova, array $metadata): void
    {
        $directory = resource_path('views/OVA'.$ova->id);

        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $metadataPath = $directory.'/metadata.json';

        $metadataToSave = [
            'version' => $metadata['version'] ?? '1.0.0',
            'autor' => $metadata['autor'] ?? 'Importado',
            'tags' => $metadata['tags'] ?? [],
            'licencia' => $metadata['licencia'] ?? 'Todos los derechos reservados',
            'descripcion' => $metadata['descripcion'] ?? $ova->descripcion,
            'fecha_actualizacion' => now()->toDateString(),
            'imported_from' => $metadata['version'] ?? null,
            'imported_at' => now()->toIso8601String(),
        ];

        File::put($metadataPath, json_encode($metadataToSave, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
