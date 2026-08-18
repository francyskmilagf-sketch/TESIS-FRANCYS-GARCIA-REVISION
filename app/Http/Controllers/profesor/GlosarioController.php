<?php

namespace App\Http\Controllers\profesor;

use App\Http\Controllers\Controller;
use App\Models\GlosarioTermino;
use App\Models\Ova;
use Illuminate\Http\Request;

class GlosarioController extends Controller
{
    public function index(Ova $ova)
    {
        $terminos = $ova->glosarioTerminos()->orderBy('termino')->get();

        return view('profesor.ova.glosario.index', compact('ova', 'terminos'));
    }

    public function create(Ova $ova)
    {
        return view('profesor.ova.glosario.create', compact('ova'));
    }

    public function store(Request $request, Ova $ova)
    {
        $request->validate([
            'termino' => 'required|string|max:255',
            'definicion' => 'required|string',
        ]);

        $ova->glosarioTerminos()->create($request->only(['termino', 'definicion']));

        return redirect()->route('profesor.ova.glosario.index', $ova->id)
            ->with('success', 'Término agregado al glosario correctamente.');
    }

    public function edit(Ova $ova, GlosarioTermino $glosarioTermino)
    {
        return view('profesor.ova.glosario.edit', compact('ova', 'glosarioTermino'));
    }

    public function update(Request $request, Ova $ova, GlosarioTermino $glosarioTermino)
    {
        $request->validate([
            'termino' => 'required|string|max:255',
            'definicion' => 'required|string',
        ]);

        $glosarioTermino->update($request->only(['termino', 'definicion']));

        return redirect()->route('profesor.ova.glosario.index', $ova->id)
            ->with('success', 'Término actualizado correctamente.');
    }

    public function destroy(Ova $ova, GlosarioTermino $glosarioTermino)
    {
        $glosarioTermino->delete();

        return redirect()->route('profesor.ova.glosario.index', $ova->id)
            ->with('success', 'Término eliminado del glosario.');
    }
}
