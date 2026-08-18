<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">Vista previa: {{ $archivo->titulo }}</h2>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">{{ $archivo->descargas }} descargas</span>
                <a href="{{ route('profesor.repositorio.download', $archivo) }}" class="btn-success text-sm">Descargar</a>
                <a href="{{ route('profesor.repositorio.index') }}" class="btn-secondary text-sm">Volver al repositorio</a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto">
            <div class="bg-white shadow rounded overflow-hidden" style="height: 80vh;">
                <embed src="{{ asset('storage/' . $archivo->archivo_path) }}"
                       type="application/pdf"
                       class="w-full h-full">
            </div>
        </div>
</x-app-layout>
