<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\ForoConfig;
use App\Models\ForoRespuesta;
use App\Models\ForoTema;
use App\Models\Notificacion;
use App\Models\Ova;
use Illuminate\Http\Request;

class ForoController extends Controller
{
    public function porOva(Ova $ova)
    {
        $temas = ForoTema::with('user')
            ->withCount('respuestas')
            ->where('ova_id', $ova->id)
            ->orderByDesc('updated_at')
            ->get();

        $reglas = ForoConfig::reglas();

        return view('estudiante.foro.index', compact('temas', 'reglas', 'ova'));
    }

    public function index()
    {
        $temas = ForoTema::with('user')
            ->withCount('respuestas')
            ->orderByDesc('updated_at')
            ->get();

        $reglas = ForoConfig::reglas();

        return view('estudiante.foro.index', compact('temas', 'reglas'));
    }

    public function show(ForoTema $foroTema)
    {
        $foroTema->load('user', 'respuestas.user');

        return view('estudiante.foro.show', compact('foroTema'));
    }

    public function create()
    {
        $ovas = Ova::orderBy('titulo')->get();

        return view('estudiante.foro.create', compact('ovas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
            'ova_id' => 'nullable|exists:ovas,id',
        ]);

        $validated['user_id'] = auth()->id();

        $tema = ForoTema::create($validated);

        if ($tema->ova_id) {
            $ova = Ova::find($tema->ova_id);
            if ($ova && $ova->profesor_id && $ova->profesor_id !== auth()->id()) {
                Notificacion::create([
                    'user_id' => $ova->profesor_id,
                    'tipo' => 'Nuevo tema en el foro',
                    'mensaje' => auth()->user()->name . ' creó un tema en ' . $ova->titulo . ': ' . $tema->titulo,
                ]);
            }
        }

        return redirect()->route('estudiante.foro')
            ->with('success', 'Tema creado correctamente.');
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

        if ($foroTema->user_id !== auth()->id()) {
            Notificacion::create([
                'user_id' => $foroTema->user_id,
                'tipo' => 'Nueva respuesta en el foro',
                'mensaje' => auth()->user()->name . ' respondió a tu tema: ' . $foroTema->titulo,
            ]);
        }

        return redirect()->route('estudiante.foro.show', $foroTema)
            ->with('success', 'Respuesta agregada correctamente.');
    }

    public function edit(ForoTema $foroTema)
    {
        if ($foroTema->user_id !== auth()->id()) {
            abort(403, 'No puedes editar un tema que no te pertenece.');
        }

        $ovas = Ova::orderBy('titulo')->get();

        return view('estudiante.foro.edit', compact('foroTema', 'ovas'));
    }

    public function update(Request $request, ForoTema $foroTema)
    {
        if ($foroTema->user_id !== auth()->id()) {
            abort(403, 'No puedes editar un tema que no te pertenece.');
        }

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
            'ova_id' => 'nullable|exists:ovas,id',
        ]);

        $foroTema->update($validated);

        return redirect()->route('estudiante.foro.show', $foroTema)
            ->with('success', 'Tema actualizado correctamente.');
    }

    public function destroy(ForoTema $foroTema)
    {
        if ($foroTema->user_id !== auth()->id()) {
            abort(403, 'No puedes eliminar un tema que no te pertenece.');
        }

        $foroTema->delete();

        return redirect()->route('estudiante.foro')
            ->with('success', 'Tema eliminado correctamente.');
    }

    public function destroyRespuesta(ForoTema $foroTema, ForoRespuesta $respuesta)
    {
        if ($respuesta->user_id !== auth()->id()) {
            abort(403, 'No puedes eliminar una respuesta que no te pertenece.');
        }

        $respuesta->delete();

        return redirect()->route('estudiante.foro.show', $foroTema)
            ->with('success', 'Respuesta eliminada correctamente.');
    }
}
