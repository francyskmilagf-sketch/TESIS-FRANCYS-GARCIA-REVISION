<?php

namespace App\Http\Controllers\profesor;

use App\Http\Controllers\Controller;
use App\Models\Ova;
use App\Models\OvaReferencia;
use Illuminate\Http\Request;

class ReferenciaController extends Controller
{
    public function index(Ova $ova)
    {
        $referencias = $ova->referencias()->orderBy('tipo_fuente')->orderBy('id')->get();

        return view('profesor.ova.referencias.index', compact('ova', 'referencias'));
    }

    public function create(Ova $ova)
    {
        return view('profesor.ova.referencias.create', compact('ova'));
    }

    public function store(Request $request, Ova $ova)
    {
        $request->validate([
            'tipo_fuente' => 'required|string|max:50',
            'referencia_apa' => 'required|string',
        ]);

        $ova->referencias()->create($request->only(['tipo_fuente', 'referencia_apa']));

        return redirect()->route('profesor.ova.referencias.index', $ova->id)
            ->with('success', 'Referencia agregada correctamente.');
    }

    public function edit(Ova $ova, OvaReferencia $referencium)
    {
        return view('profesor.ova.referencias.edit', compact('ova', 'referencium'));
    }

    public function update(Request $request, Ova $ova, OvaReferencia $referencium)
    {
        $request->validate([
            'tipo_fuente' => 'required|string|max:50',
            'referencia_apa' => 'required|string',
        ]);

        $referencium->update($request->only(['tipo_fuente', 'referencia_apa']));

        return redirect()->route('profesor.ova.referencias.index', $ova->id)
            ->with('success', 'Referencia actualizada correctamente.');
    }

    public function destroy(Ova $ova, OvaReferencia $referencium)
    {
        $referencium->delete();

        return redirect()->route('profesor.ova.referencias.index', $ova->id)
            ->with('success', 'Referencia eliminada correctamente.');
    }
}
