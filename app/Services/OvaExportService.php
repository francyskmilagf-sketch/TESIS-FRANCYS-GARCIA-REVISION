<?php

namespace App\Services;

use App\Models\Actividades\ActividadRefuerzo;
use App\Models\Autoevaluacion\Autoevaluacion;
use App\Models\Autoevaluacion\Opcion as AutoevaluacionOpcion;
use App\Models\Autoevaluacion\Pregunta as AutoevaluacionPregunta;
use App\Models\GlosarioTermino;
use App\Models\Guia;
use App\Models\Leccion;
use App\Models\Ova;
use App\Models\OvaEnlaceWeb;
use App\Models\OvaReferencia;
use Illuminate\Support\Facades\File;

class OvaExportService
{
    private ?OvaSchemaValidator $schemaValidator = null;

    public function export(Ova $ova, bool $validate = true): array
    {
        $data = [
            'export_info' => $this->getExportInfo(),
            'metadata' => $this->getMetadata($ova),
            'ova' => $this->serializeOva($ova),
            'lecciones' => $this->serializeLecciones($ova->lecciones),
            'glosario' => $this->serializeGlosario($ova),
            'enlaces_web' => $this->serializeEnlacesWeb($ova),
            'referencias' => $this->serializeReferencias($ova),
            'creditos' => $this->serializeCreditos($ova),
        ];

        if ($validate) {
            $this->getValidator()->validateOrFail($data);
        }

        return $data;
    }

    public function exportToJson(Ova $ova, bool $validate = true): string
    {
        return json_encode($this->export($ova, $validate), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    private function getValidator(): OvaSchemaValidator
    {
        if (! $this->schemaValidator) {
            $this->schemaValidator = new OvaSchemaValidator;
        }

        return $this->schemaValidator;
    }

    private function getExportInfo(): array
    {
        return [
            'exported_at' => now()->toIso8601String(),
            'app_version' => config('app.version', '1.0.0'),
            'export_type' => 'ova_full',
        ];
    }

    private function getMetadata(Ova $ova): array
    {
        $metadataPath = resource_path('views/OVA'.$ova->id.'/metadata.json');

        if (File::exists($metadataPath)) {
            return json_decode(File::get($metadataPath), true) ?? [];
        }

        return [
            'version' => '1.0.0',
            'autor' => 'No especificado',
            'tags' => [],
            'licencia' => 'Todos los derechos reservados',
            'descripcion' => $ova->descripcion ?? '',
            'fecha_actualizacion' => now()->toDateString(),
        ];
    }

    private function serializeOva(Ova $ova): array
    {
        return [
            'numero_modulo' => $ova->numero_modulo !== null ? (string) $ova->numero_modulo : null,
            'titulo' => $ova->titulo,
            'descripcion' => $ova->descripcion,
            'guia' => $this->serializeGuia($ova->guia),
        ];
    }

    private function serializeGuia(?Guia $guia): ?array
    {
        if (! $guia) {
            return null;
        }

        return [
            'titulo' => $guia->titulo,
            'descripcion' => $guia->descripcion,
            'objetivos' => is_array($guia->objetivos) ? $guia->objetivos : (json_decode($guia->objetivos ?? '[]', true) ?? []),
            'material_apoyo' => $guia->material_apoyo,
        ];
    }

    private function serializeLecciones($lecciones): array
    {
        return $lecciones->map(function (Leccion $leccion) {
            return [
                'titulo' => $leccion->titulo,
                'objetivo' => $leccion->objetivo,
                'introduccion' => $leccion->introduccion,
                'refuerzo' => $leccion->refuerzo,
                'bloques' => $leccion->bloques,
                'actividades_refuerzo' => $this->serializeActividadesRefuerzo($leccion->actividadesRefuerzo),
                'autoevaluacion' => $this->serializeAutoevaluacion($leccion->autoevaluacionRelacion),
            ];
        })->toArray();
    }

    private function serializeActividadesRefuerzo($actividades): array
    {
        if (! $actividades) {
            return [];
        }

        return $actividades->map(function (ActividadRefuerzo $actividad) {
            $data = [
                'id' => $actividad->id,
                'titulo' => $actividad->titulo,
                'subtipo' => $actividad->subtipo,
                'instrucciones' => $actividad->instrucciones,
            ];

            switch ($actividad->subtipo) {
                case 'dragdrop':
                    $data['dragdrop_items'] = $this->serializeDragDrop($actividad);
                    break;
                case 'crucigrama':
                    $data['crucigrama'] = $this->serializeCrucigrama($actividad);
                    break;
                case 'sopa':
                    $data['sopa_de_letras'] = $this->serializeSopaDeLetras($actividad);
                    break;
                case 'memoria':
                    $data['memoria'] = $this->serializeMemoria($actividad);
                    break;
                case 'quiz':
                    $data['preguntas'] = $this->serializePreguntasQuiz($actividad);
                    break;
            }

            return $data;
        })->toArray();
    }

    private function serializeDragDrop(ActividadRefuerzo $actividad): array
    {
        $items = $actividad->dragdropItems;

        return $items->map(function ($item) {
            return [
                'texto' => $item->texto,
                'zona' => $item->zona,
                'imagen' => $item->imagen,
                'orden' => $item->orden,
            ];
        })->toArray();
    }

    private function serializeCrucigrama(ActividadRefuerzo $actividad): ?array
    {
        $crucigrama = $actividad->crucigrama;

        if (! $crucigrama) {
            return null;
        }

        return [
            'filas' => $crucigrama->filas,
            'columnas' => $crucigrama->columnas,
            'palabras' => $crucigrama->palabras->map(function ($palabra) {
                return [
                    'palabra' => $palabra->palabra,
                    'pista' => $palabra->pista,
                    'fila_inicio' => $palabra->fila_inicio,
                    'col_inicio' => $palabra->col_inicio,
                    'direccion' => $palabra->direccion,
                ];
            })->toArray(),
        ];
    }

    private function serializeSopaDeLetras(ActividadRefuerzo $actividad): ?array
    {
        $sopa = $actividad->sopaDeLetras;

        if (! $sopa) {
            return null;
        }

        return [
            'filas' => $sopa->filas,
            'columnas' => $sopa->columnas,
            'mostrar_lista_palabras' => $sopa->mostrar_lista_palabras,
            'palabras' => $sopa->palabras->map(function ($palabra) {
                return [
                    'palabra' => $palabra->palabra,
                    'encontrada' => $palabra->encontrada,
                ];
            })->toArray(),
        ];
    }

    private function serializeMemoria(ActividadRefuerzo $actividad): ?array
    {
        $memoria = $actividad->memoria;

        if (! $memoria) {
            return null;
        }

        return [
            'filas' => $memoria->filas,
            'columnas' => $memoria->columnas,
            'cartas' => $memoria->cartas->map(function ($carta) {
                return [
                    'contenido' => $carta->contenido,
                    'contenido_2' => $carta->contenido_2,
                    'pair_id' => $carta->pair_id,
                ];
            })->toArray(),
        ];
    }

    private function serializePreguntasQuiz(ActividadRefuerzo $actividad): array
    {
        $preguntas = $actividad->preguntas;

        return $preguntas->map(function ($pregunta) {
            return [
                'pregunta' => $pregunta->pregunta,
                'tipo' => $pregunta->tipo,
                'explicacion' => $pregunta->explicacion,
                'opciones' => $pregunta->opciones->map(function ($opcion) {
                    return [
                        'texto' => $opcion->texto,
                        'correcta' => (bool) $opcion->correcta,
                        'explicacion' => $opcion->explicacion,
                    ];
                })->toArray(),
            ];
        })->toArray();
    }

    private function serializeReferencias(Ova $ova): array
    {
        return $ova->referencias->map(function (OvaReferencia $ref) {
            return [
                'tipo_fuente' => $ref->tipo_fuente,
                'referencia_apa' => $ref->referencia_apa,
            ];
        })->toArray();
    }

    private function serializeEnlacesWeb(Ova $ova): array
    {
        return $ova->enlacesWeb->map(function (OvaEnlaceWeb $enlace) {
            return [
                'titulo' => $enlace->titulo,
                'url' => $enlace->url,
                'descripcion' => $enlace->descripcion,
            ];
        })->toArray();
    }

    private function serializeGlosario(Ova $ova): array
    {
        return $ova->glosarioTerminos->map(function (GlosarioTermino $termino) {
            return [
                'termino' => $termino->termino,
                'definicion' => $termino->definicion,
            ];
        })->toArray();
    }

    private function serializeCreditos(Ova $ova): ?array
    {
        $credito = $ova->creditos;

        if (! $credito) {
            return null;
        }

        return [
            'tesista' => $credito->tesista,
            'asesor_academico' => $credito->asesor_academico,
            'asesor_contenido' => $credito->asesor_contenido,
            'anio_produccion' => $credito->anio_produccion,
            'derechos_reservados' => $credito->derechos_reservados,
        ];
    }

    private function serializeAutoevaluacion(?Autoevaluacion $autoevaluacion): ?array
    {
        if (! $autoevaluacion) {
            return null;
        }

        $preguntas = $autoevaluacion->preguntas()
            ->with('opciones')
            ->get();

        return [
            'id' => $autoevaluacion->id,
            'preguntas' => $preguntas->map(function (AutoevaluacionPregunta $pregunta) {
                return [
                    'pregunta' => $pregunta->pregunta,
                    'tipo' => $pregunta->tipo,
                    'explicacion' => $pregunta->explicacion,
                    'opciones' => $pregunta->opciones->map(function (AutoevaluacionOpcion $opcion) {
                        return [
                            'texto' => $opcion->texto,
                            'correcta' => (bool) $opcion->correcta,
                        ];
                    })->toArray(),
                ];
            })->toArray(),
        ];
    }
}
