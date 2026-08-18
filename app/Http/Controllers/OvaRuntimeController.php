<?php

namespace App\Http\Controllers;

use App\Models\Ova;
use App\Models\RepositorioArchivo;

class OvaRuntimeController extends Controller
{
    public function showOva(int $id)
    {
        $ova = Ova::with([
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
        ])->findOrFail($id);

        $archivosRepositorio = $ova->profesor_id
            ? RepositorioArchivo::where('user_id', $ova->profesor_id)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        $progreso = 0;

        return view('ova-runtime.show', compact('ova', 'progreso', 'archivosRepositorio'));
    }
}
