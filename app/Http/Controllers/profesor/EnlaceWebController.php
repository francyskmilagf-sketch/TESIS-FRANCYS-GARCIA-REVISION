<?php

namespace App\Http\Controllers\profesor;

use App\Http\Controllers\Controller;
use App\Models\Ova;
use App\Models\OvaEnlaceWeb;
use Illuminate\Http\Request;

class EnlaceWebController extends Controller
{
    public function index(Ova $ova)
    {
        $enlaces = $ova->enlacesWeb()->orderBy('titulo')->get();

        return view('profesor.ova.enlaces-web.index', compact('ova', 'enlaces'));
    }

    public function create(Ova $ova)
    {
        return view('profesor.ova.enlaces-web.create', compact('ova'));
    }

    public function store(Request $request, Ova $ova)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'url' => 'required|url|max:2048',
            'descripcion' => 'nullable|string',
        ]);

        $ova->enlacesWeb()->create($request->only(['titulo', 'url', 'descripcion']));

        return redirect()->route('profesor.ova.enlaces-web.index', $ova->id)
            ->with('success', 'Enlace web agregado correctamente.');
    }

    public function edit(Ova $ova, OvaEnlaceWeb $enlaceWeb)
    {
        return view('profesor.ova.enlaces-web.edit', compact('ova', 'enlaceWeb'));
    }

    public function update(Request $request, Ova $ova, OvaEnlaceWeb $enlaceWeb)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'url' => 'required|url|max:2048',
            'descripcion' => 'nullable|string',
        ]);

        $enlaceWeb->update($request->only(['titulo', 'url', 'descripcion']));

        return redirect()->route('profesor.ova.enlaces-web.index', $ova->id)
            ->with('success', 'Enlace web actualizado correctamente.');
    }

    public function destroy(Ova $ova, OvaEnlaceWeb $enlaceWeb)
    {
        $enlaceWeb->delete();

        return redirect()->route('profesor.ova.enlaces-web.index', $ova->id)
            ->with('success', 'Enlace web eliminado correctamente.');
    }
}
