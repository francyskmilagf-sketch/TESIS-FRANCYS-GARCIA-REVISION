<?php

namespace App\Http\Controllers\estudiante;

use App\Http\Controllers\Controller;
use App\Models\RepositorioArchivo;
use Illuminate\Support\Facades\Storage;

class RepositorioController extends Controller
{
    public function index()
    {
        $archivos = RepositorioArchivo::with('user')
            ->orderByDesc('created_at')
            ->get();

        return view('estudiante.repositorio.index', compact('archivos'));
    }

    public function preview(RepositorioArchivo $repositorioArchivo)
    {
        if (!Storage::disk('public')->exists($repositorioArchivo->archivo_path)) {
            return redirect()->route('estudiante.repositorio')
                ->with('error', 'El archivo no se encuentra en el servidor.');
        }

        if ($repositorioArchivo->tipo_archivo !== 'pdf') {
            return redirect()->route('estudiante.repositorio')
                ->with('error', 'Solo los archivos PDF tienen vista previa.');
        }

        return view('estudiante.repositorio.preview', ['archivo' => $repositorioArchivo]);
    }

    public function download(RepositorioArchivo $repositorioArchivo)
    {
        if (!Storage::disk('public')->exists($repositorioArchivo->archivo_path)) {
            return redirect()->route('estudiante.repositorio')
                ->with('error', 'El archivo no se encuentra en el servidor.');
        }

        $repositorioArchivo->increment('descargas');

        return Storage::disk('public')->download(
            $repositorioArchivo->archivo_path,
            $repositorioArchivo->titulo . '.' . $repositorioArchivo->tipo_archivo
        );
    }
}
