<?php

namespace App\Http\Controllers\profesor;

use App\Http\Controllers\Controller;
use App\Models\RepositorioArchivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RepositorioController extends Controller
{
    public static function categorias(): array
    {
        return ['libro', 'guía', 'presentación', 'artículo', 'otro'];
    }

    public function index(Request $request)
    {
        $query = RepositorioArchivo::with('user');

        if ($busqueda = $request->get('busqueda')) {
            $query->where(function ($q) use ($busqueda) {
                $q->where('titulo', 'like', "%{$busqueda}%")
                  ->orWhere('descripcion', 'like', "%{$busqueda}%");
            });
        }

        if ($categoriaFiltro = $request->get('categoria')) {
            $query->where('categoria', $categoriaFiltro);
        }

        $archivos = $query->orderByDesc('created_at')->get();
        $totalArchivos = RepositorioArchivo::count();
        $totalPdf = RepositorioArchivo::where('tipo_archivo', 'pdf')->count();
        $totalWord = RepositorioArchivo::whereIn('tipo_archivo', ['doc', 'docx'])->count();
        $totalPpt = RepositorioArchivo::whereIn('tipo_archivo', ['ppt', 'pptx'])->count();
        $categorias = self::categorias();

        return view('profesor.repositorio.index', compact(
            'archivos', 'busqueda', 'categoriaFiltro', 'categorias',
            'totalArchivos', 'totalPdf', 'totalWord', 'totalPpt'
        ));
    }

    public function create()
    {
        return view('profesor.repositorio.create', ['categorias' => self::categorias()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'categoria' => 'nullable|string|in:' . implode(',', self::categorias()),
            'archivo' => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:51200',
        ]);

        $archivo = $request->file('archivo');
        $path = $archivo->store('repositorio/' . auth()->id(), 'public');

        RepositorioArchivo::create([
            'user_id' => auth()->id(),
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'categoria' => $request->categoria,
            'archivo_path' => $path,
            'tipo_archivo' => $archivo->getClientOriginalExtension(),
            'peso_bytes' => $archivo->getSize(),
        ]);

        return redirect()->route('profesor.repositorio.index')
            ->with('success', 'Archivo subido correctamente.');
    }

    public function edit(RepositorioArchivo $repositorioArchivo)
    {
        return view('profesor.repositorio.edit', [
            'archivo' => $repositorioArchivo,
            'categorias' => self::categorias(),
        ]);
    }

    public function update(Request $request, RepositorioArchivo $repositorioArchivo)
    {
        $rules = [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'categoria' => 'nullable|string|in:' . implode(',', self::categorias()),
        ];

        if ($request->hasFile('archivo')) {
            $rules['archivo'] = 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:51200';
        }

        $request->validate($rules);

        $data = $request->only(['titulo', 'descripcion', 'categoria']);

        if ($request->hasFile('archivo')) {
            Storage::disk('public')->delete($repositorioArchivo->archivo_path);

            $archivo = $request->file('archivo');
            $path = $archivo->store('repositorio/' . auth()->id(), 'public');

            $data['archivo_path'] = $path;
            $data['tipo_archivo'] = $archivo->getClientOriginalExtension();
            $data['peso_bytes'] = $archivo->getSize();
        }

        $repositorioArchivo->update($data);

        return redirect()->route('profesor.repositorio.index')
            ->with('success', 'Archivo actualizado correctamente.');
    }

    public function destroy(RepositorioArchivo $repositorioArchivo)
    {
        Storage::disk('public')->delete($repositorioArchivo->archivo_path);
        $repositorioArchivo->delete();

        return redirect()->route('profesor.repositorio.index')
            ->with('success', 'Archivo eliminado correctamente.');
    }

    public function preview(RepositorioArchivo $repositorioArchivo)
    {
        if (!Storage::disk('public')->exists($repositorioArchivo->archivo_path)) {
            return redirect()->route('profesor.repositorio.index')
                ->with('error', 'El archivo no se encuentra en el servidor.');
        }

        if ($repositorioArchivo->tipo_archivo !== 'pdf') {
            return redirect()->route('profesor.repositorio.index')
                ->with('error', 'Solo los archivos PDF tienen vista previa.');
        }

        return view('profesor.repositorio.preview', ['archivo' => $repositorioArchivo]);
    }

    public function download(RepositorioArchivo $repositorioArchivo)
    {
        if (!Storage::disk('public')->exists($repositorioArchivo->archivo_path)) {
            return redirect()->route('profesor.repositorio.index')
                ->with('error', 'El archivo no se encuentra en el servidor.');
        }

        $repositorioArchivo->increment('descargas');

        return Storage::disk('public')->download(
            $repositorioArchivo->archivo_path,
            $repositorioArchivo->titulo . '.' . $repositorioArchivo->tipo_archivo
        );
    }
}
