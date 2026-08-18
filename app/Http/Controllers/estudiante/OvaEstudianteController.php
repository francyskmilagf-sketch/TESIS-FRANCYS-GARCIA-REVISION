<?php

namespace App\Http\Controllers\estudiante;

use App\Http\Controllers\Controller;
use App\Models\Ova;
use Illuminate\Support\Facades\Auth;

class OvaEstudianteController extends Controller
{
    public function index()
    {
        $estudiante = Auth::user();

        // OVAs asignados al estudiante
        $ovas = $estudiante->ovas()->with('lecciones')->get();

        return view('estudiante.ova.index', compact('ovas'));
    }

    public function show(Ova $ova)
    {
        $estudiante = Auth::user();

        return view('estudiante.ova.show', [
            'ova' => $ova->load('lecciones'),
            'progreso' => $ova->progresoReal($estudiante->id),
            'modo' => 'estudiante',
        ]);
    }

    // GUIA DEL OVA PARA ESTUDIANTES
    public function showGuia(Ova $ova)
    {
        $ova->load('guia');

        if (! $ova->guia) {
            return redirect()->route('estudiante.ova.show', $ova->id)
                ->with('warning', 'Esta guía aún no está disponible.');
        }

        return view('estudiante.ova.guia.show', compact('ova'));
    }

    // EXPORTAR OVA COMO JSON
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

    // EXPORTAR OVA COMO HTML+ZIP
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

    // EXPORTAR OVA COMO SCORM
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
}
