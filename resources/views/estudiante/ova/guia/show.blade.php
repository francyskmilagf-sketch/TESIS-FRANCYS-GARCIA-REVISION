<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Guía del Módulo: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
            <div class="mb-4">
                <a href="{{ route('estudiante.ova.show', $ova->id) }}" class="btn-secondary">&larr; Volver al OVA</a>
            </div>
            <h3 class="text-lg font-semibold mb-2">📘 Guía del Módulo</h3>

            <div class="bg-gray-50 border border-gray-200 rounded p-4">
                <h4 class="text-md font-bold text-blue-700">{{ $ova->guia->titulo }}</h4>
                <p class="text-gray-700 mt-1">{{ $ova->guia->descripcion }}</p>

                @if($ova->guia->objetivos)
                    <h5 class="mt-3 font-semibold text-gray-800">🎯 Objetivos de aprendizaje</h5>
                    <ul class="list-disc ml-5 text-gray-700">
                        @foreach(explode("\n", $ova->guia->objetivos) as $objetivo)
                            <li>{{ $objetivo }}</li>
                        @endforeach
                    </ul>
                @endif

                @if($ova->guia->material_apoyo)
                    <div class="mt-3">
                        <h5 class="font-semibold text-gray-800">📎 Material de apoyo</h5>
                        <a href="{{ asset('storage/' . $ova->guia->material_apoyo) }}" target="_blank"
                           class="text-blue-600 hover:underline">Ver archivo adjunto</a>
                    </div>
                @endif
            </div>
    </div>
</x-app-layout>
