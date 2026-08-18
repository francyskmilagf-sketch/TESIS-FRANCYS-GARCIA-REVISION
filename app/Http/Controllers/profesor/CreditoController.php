<?php

namespace App\Http\Controllers\profesor;

use App\Http\Controllers\Controller;
use App\Models\Ova;
use App\Models\OvaCredito;
use Illuminate\Http\Request;

class CreditoController extends Controller
{
    public function create(Ova $ova)
    {
        if ($ova->creditos) {
            return redirect()->route('profesor.ova.creditos.edit', [$ova->id, $ova->creditos->id]);
        }

        return view('profesor.ova.creditos.create', compact('ova'));
    }

    public function store(Request $request, Ova $ova)
    {
        $request->validate([
            'tesista' => 'required|string|max:255',
            'asesor_academico' => 'required|string|max:255',
            'asesor_contenido' => 'required|string|max:255',
            'anio_produccion' => 'required|integer|min:1900|max:'.(now()->year + 5),
            'derechos_reservados' => 'required|string|max:255',
        ]);

        $ova->creditos()->create($request->all());

        return redirect()->route('profesor.ova.show', $ova->id)
            ->with('success', 'Créditos agregados correctamente.');
    }

    public function edit(Ova $ova, OvaCredito $credito)
    {
        return view('profesor.ova.creditos.edit', compact('ova', 'credito'));
    }

    public function update(Request $request, Ova $ova, OvaCredito $credito)
    {
        $request->validate([
            'tesista' => 'required|string|max:255',
            'asesor_academico' => 'required|string|max:255',
            'asesor_contenido' => 'required|string|max:255',
            'anio_produccion' => 'required|integer|min:1900|max:'.(now()->year + 5),
            'derechos_reservados' => 'required|string|max:255',
        ]);

        $credito->update($request->all());

        return redirect()->route('profesor.ova.show', $ova->id)
            ->with('success', 'Créditos actualizados correctamente.');
    }
}
