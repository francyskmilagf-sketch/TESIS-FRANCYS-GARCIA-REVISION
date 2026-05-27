<?php

namespace App\Http\Controllers\administrador;

use App\Http\Controllers\Controller;
use App\Models\ActividadRefuerzo;
use Illuminate\Http\Request;

class ActividadController extends Controller
{
    // Mostrar todas las actividades
    public function index()
    {
        $actividades = ActividadRefuerzo::all();

        return view('admin.actividades.index', compact('actividades'));
    }

    // Mostrar formulario para crear una nueva actividad
    public function create()
    {
        // Aquí definimos los componentes disponibles
        $componentes = [
            'actividades.dragdrop' => 'Drag & Drop',
            'actividades.flashcards' => 'Flashcards',
            'actividades.quiz' => 'Quiz',
            // Agrega más componentes según tu necesidad
        ];

        return view('admin.actividades.create', compact('componentes'));
    }

    // Guardar nueva actividad en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'leccion_id' => 'required|integer',
            'tipo' => 'required|string',
            'descripcion' => 'nullable|string',
            'contenido' => 'required|string|in:actividades.dragdrop,actividades.flashcards,actividades.quiz',
        ]);

        $actividad = ActividadRefuerzo::create([
            'leccion_id' => $request->leccion_id,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'contenido' => json_encode($request->input('bloques')),
        ]);

        return redirect()->route('admin.actividades.index')
            ->with('success', 'Actividad creada correctamente');
    }

    // Mostrar formulario para editar una actividad existente
    public function edit($id)
    {
        $actividad = ActividadRefuerzo::findOrFail($id);

        $componentes = [
            'actividades.dragdrop' => 'Drag & Drop',
            'actividades.flashcards' => 'Flashcards',
            'actividades.quiz' => 'Quiz',
        ];

        return view('admin.actividades.edit', compact('actividad', 'componentes'));
    }

    // Actualizar actividad en la base de datos
    public function update(Request $request, $id)
    {
        $actividad = ActividadRefuerzo::findOrFail($id);

        $request->validate([
            'leccion_id' => 'required|integer',
            'tipo' => 'required|string',
            'descripcion' => 'nullable|string',
            'contenido' => 'required|string|in:actividades.dragdrop,actividades.flashcards,actividades.quiz',
        ]);

        $actividad->update([
            'leccion_id' => $request->leccion_id,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'contenido' => $request->contenido,
        ]);

        return redirect()->route('admin.actividades.index')
            ->with('success', 'Actividad actualizada correctamente');
    }

    // Eliminar actividad
    public function destroy($id)
    {
        $actividad = ActividadRefuerzo::findOrFail($id);
        $actividad->delete();

        return redirect()->route('admin.actividades.index')
            ->with('success', 'Actividad eliminada correctamente');
    }
}
