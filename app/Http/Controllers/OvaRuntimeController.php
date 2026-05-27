<?php

namespace App\Http\Controllers;

use App\Models\Ova;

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
        ])->findOrFail($id);

        return view('ova-runtime.show', compact('ova'));
    }
}
