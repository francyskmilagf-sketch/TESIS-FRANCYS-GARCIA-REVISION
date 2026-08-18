<?php

namespace App\Http\Controllers\profesor;

use App\Http\Controllers\Controller;
use App\Models\ForoConfig;
use App\Models\ForoRespuesta;
use App\Models\ForoTema;
use App\Models\Ova;
use Illuminate\Http\Request;

class ForoController extends Controller
{
    public function index()
    {
        $temas = ForoTema::with('user')
            ->withCount('respuestas')
            ->orderByDesc('updated_at')
            ->get();

        $reglas = ForoConfig::reglas();

        return view('profesor.foro.index', compact('temas', 'reglas'));
    }

    public function create()
    {
        $ovas = Ova::orderBy('titulo')->get();

        return view('profesor.foro.create', compact('ovas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
            'ova_id' => 'nullable|exists:ovas,id',
        ]);

        $validated['user_id'] = auth()->id();

        ForoTema::create($validated);

        return redirect()->route('profesor.foro.index')
            ->with('success', 'Tema creado correctamente.');
    }

    public function show(ForoTema $foroTema)
    {
        $foroTema->load('user', 'respuestas.user');

        return view('profesor.foro.show', compact('foroTema'));
    }

    public function edit(ForoTema $foroTema)
    {
        $ovas = Ova::orderBy('titulo')->get();

        return view('profesor.foro.edit', compact('foroTema', 'ovas'));
    }

    public function update(Request $request, ForoTema $foroTema)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
            'ova_id' => 'nullable|exists:ovas,id',
        ]);

        $foroTema->update($validated);

        return redirect()->route('profesor.foro.index')
            ->with('success', 'Tema actualizado correctamente.');
    }

    public function destroy(ForoTema $foroTema)
    {
        $foroTema->delete();

        return redirect()->route('profesor.foro.index')
            ->with('success', 'Tema eliminado correctamente.');
    }

    public function storeRespuesta(Request $request, ForoTema $foroTema)
    {
        $validated = $request->validate([
            'contenido' => 'required|string',
        ]);

        $foroTema->respuestas()->create([
            'user_id' => auth()->id(),
            'contenido' => $validated['contenido'],
        ]);

        return redirect()->route('profesor.foro.show', $foroTema)
            ->with('success', 'Respuesta agregada correctamente.');
    }

    public function cerrar(Request $request, ForoTema $foroTema)
    {
        $validated = $request->validate([
            'conclusion' => 'required|string',
        ]);

        $foroTema->update([
            'cerrado' => true,
            'conclusion' => $validated['conclusion'],
        ]);

        return redirect()->route('profesor.foro.show', $foroTema)
            ->with('success', 'Tema cerrado correctamente.');
    }

    public function destroyRespuesta(ForoTema $foroTema, ForoRespuesta $respuesta)
    {
        $respuesta->delete();

        return redirect()->route('profesor.foro.show', $foroTema)
            ->with('success', 'Respuesta eliminada correctamente.');
    }

    public function config()
    {
        $reglas = ForoConfig::reglas();

        return view('profesor.foro.config', compact('reglas'));
    }

    public function updateConfig(Request $request)
    {
        $validated = $request->validate([
            'reglas' => 'required|string',
        ]);

        $config = ForoConfig::first();

        if ($config) {
            $config->update($validated);
        } else {
            ForoConfig::create($validated);
        }

        return redirect()->route('profesor.foro.config')
            ->with('success', 'Reglas del foro actualizadas correctamente.');
    }
}
