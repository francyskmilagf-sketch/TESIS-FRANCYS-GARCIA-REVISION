<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Guía del Módulo: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">
        

        <main class="flex-1 p-6">
            <div class="max-w-3xl mx-auto bg-white shadow rounded p-6 space-y-4">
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

                    <div class="mt-4">
                        <a href="{{ route('estudiante.ova.show', $ova->id) }}" 
                           class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded">
                           ← Volver al OVA
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
