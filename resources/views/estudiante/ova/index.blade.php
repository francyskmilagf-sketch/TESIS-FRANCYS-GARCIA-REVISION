<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis OVAs
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">
        {{-- Menú lateral --}}
        

        <main class="flex-1 p-6">
            <div class="max-w-4xl mx-auto bg-white shadow rounded p-6 space-y-4">
                @if($ovas->count() > 0)
                    <ul class="space-y-4">
                        @foreach($ovas as $ova)
                            <li class="p-4 border rounded">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <h3 class="font-semibold text-lg">{{ $ova->titulo }} (Módulo {{ $ova->numero_modulo }})</h3>
                                        <p class="text-gray-600">{{ $ova->descripcion }}</p>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ $ova->progreso_estudiante ?? 0 }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3 mt-2">
                                    <div class="bg-blue-500 h-3 rounded-full" style="width: {{ $ova->progreso_estudiante ?? 0 }}%"></div>
                                </div>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <a href="{{ route('estudiante.ova.show', $ova->id) }}" 
                                       class="bg-green-500 hover:bg-green-600 text-black px-3 py-1 rounded"
                                       target="_blank" rel="noopener noreferrer">
                                        Ver lecciones
                                    </a>
                                        @if($ova->guia)
                                    <a href="{{ route('estudiante.ova.guia.show', $ova->id) }}"
                                    class="bg-blue-500 hover:bg-blue-600 text-black px-3 py-1 rounded">
                                        📘 Ver Guía
                                    </a>
                                @endif
                                    <a href="{{ route('estudiante.ova.export', $ova->id) }}" 
                                       class="bg-orange-500 hover:bg-orange-600 text-black px-3 py-1 rounded"
                                       target="_blank">
                                        📦 Exportar JSON
                                    </a>
                                    <a href="{{ route('estudiante.ova.exportHtml', $ova->id) }}" 
                                       class="bg-indigo-500 hover:bg-indigo-600 text-black px-3 py-1 rounded"
                                       target="_blank">
                                        🌐 Exportar HTML
                                    </a>
                                    <a href="{{ route('estudiante.ova.exportScorm', $ova->id) }}" 
                                       class="bg-purple-500 hover:bg-purple-600 text-black px-3 py-1 rounded"
                                       target="_blank">
                                        🎓 Exportar SCORM
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-600">No estás inscrito en ningún OVA.</p>
                @endif
            </div>
        </main>
    </div>
</x-app-layout>
