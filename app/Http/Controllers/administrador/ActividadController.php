<?php

namespace App\Http\Controllers\administrador;

use App\Http\Controllers\Controller;
use App\Models\Actividades\ActividadRefuerzo;
use App\Models\EstudianteActividad;
use App\Models\Ova;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActividadController extends Controller
{
    public function index(Request $request)
    {
        $query = ActividadRefuerzo::with([
            'leccion.ova.profesor',
            'preguntas',
            'dragdropItems',
            'crucigrama',
            'sopaDeLetras',
            'memoria.cartas',
        ]);

        if ($request->filled('ova_id')) {
            $query->whereHas('leccion', fn($q) => $q->where('ova_id', $request->ova_id));
        }

        if ($request->filled('subtipo')) {
            $query->where('subtipo', $request->subtipo);
        }

        if ($request->filled('profesor_id')) {
            $query->whereHas('leccion.ova', fn($q) => $q->where('profesor_id', $request->profesor_id));
        }

        $query->withCount(['estudiantes as intentos_count' => function ($q) {
            $q->whereNotNull('completed_at');
        }]);

        $actividades = $query->orderBy('created_at', 'desc')->get();

        $total = ActividadRefuerzo::count();
        $tiposDistribucion = ActividadRefuerzo::selectRaw('subtipo, COUNT(*) as total')
            ->groupBy('subtipo')
            ->pluck('total', 'subtipo');

        $ovasConActividades = Ova::whereHas('lecciones.actividadesRefuerzo')
            ->with('profesor')
            ->orderBy('titulo')
            ->get();

        $profesoresIds = ActividadRefuerzo::whereHas('leccion.ova')
            ->with('leccion.ova.profesor')
            ->get()
            ->pluck('leccion.ova.profesor_id')
            ->unique()
            ->filter();

        $profesores = \App\Models\User::whereIn('id', $profesoresIds)
            ->orderBy('name')
            ->get();

        // Scores promedio por actividad
        $actividadIds = $actividades->pluck('id');
        $scoresPromedio = EstudianteActividad::whereIn('actividad_refuerzo_id', $actividadIds)
            ->whereNotNull('completed_at')
            ->selectRaw('actividad_refuerzo_id, ROUND(AVG(puntaje), 1) as avg_score')
            ->groupBy('actividad_refuerzo_id')
            ->pluck('avg_score', 'actividad_refuerzo_id');

        // Estudiantes asignados por OVA
        $ovaIds = $actividades->map(fn($a) => $a->leccion?->ova_id)->unique()->filter();
        $estudiantesPorOva = DB::table('estudiante_ova')
            ->whereIn('ova_id', $ovaIds)
            ->selectRaw('ova_id, COUNT(*) as total')
            ->groupBy('ova_id')
            ->pluck('total', 'ova_id');

        return view('admin.actividades.index', compact(
            'actividades', 'total', 'tiposDistribucion', 'ovasConActividades', 'profesores',
            'scoresPromedio', 'estudiantesPorOva'
        ));
    }
}
