<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Mis OVAs
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
                @if($ovas->count() > 0)
                    <ul class="space-y-4">
                        @foreach($ovas as $ova)
                            <li class="p-4 border rounded">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <h3 class="font-semibold text-lg">{{ $ova->titulo }} (Módulo {{ $ova->numero_modulo }})</h3>
                                        <p class="text-gray-600">{{ $ova->descripcion }}</p>
                                    </div>
                                    <span class="text-base text-gray-600">{{ $ova->progreso_estudiante ?? 0 }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3 mt-2">
                                    <div class="bg-blue-500 h-3 rounded-full" style="width: {{ $ova->progreso_estudiante ?? 0 }}%"></div>
                                </div>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <a href="{{ route('estudiante.ova.show', $ova->id) }}" 
                                       class="btn-primary text-sm px-3 py-1"
                                       target="_blank" rel="noopener noreferrer">
                                        Ver lecciones
                                    </a>
                                        @if($ova->guia)
                                    <a href="{{ route('estudiante.ova.guia.show', $ova->id) }}"
                                    class="btn-primary text-sm px-3 py-1">
                                        📘 Ver Guía
                                    </a>
                                @endif
                                    <a href="{{ route('estudiante.ova.export', $ova->id) }}" 
                                       class="btn-secondary text-sm px-3 py-1"
                                       target="_blank">
                                        📦 Exportar JSON
                                    </a>
                                    <a href="{{ route('estudiante.ova.exportHtml', $ova->id) }}" 
                                       class="btn-secondary text-sm px-3 py-1"
                                       target="_blank">
                                        🌐 Exportar HTML
                                    </a>
                                    <a href="{{ route('estudiante.ova.exportScorm', $ova->id) }}" 
                                       class="btn-secondary text-sm px-3 py-1"
                                       target="_blank">
                                        🎓 Exportar SCORM
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-empty-state icon="book" title="No estás inscrito en ningún OVA" />
                @endif
            </div>
    </div>
</x-app-layout>
