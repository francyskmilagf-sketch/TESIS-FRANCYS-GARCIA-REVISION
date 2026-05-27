<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Guía del Módulo: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">
        

        <main class="flex-1 p-6">
            <div class="max-w-3xl mx-auto bg-white shadow rounded p-6">

                <h3 class="text-lg font-semibold">Descripción</h3>
                <p class="text-gray-700 mt-2">{{ $guia->descripcion }}</p>

                <h3 class="text-lg font-semibold mt-4">🎯 Objetivos de aprendizaje</h3>
                <p class="text-gray-700 mt-2">{!! nl2br(e($guia->objetivos)) !!}</p>

                @if($guia->material_apoyo)
                    <h3 class="text-lg font-semibold mt-4">📎 Material de apoyo</h3>
                    <a href="{{ asset('storage/' . $guia->material_apoyo) }}" 
                       target="_blank" 
                       class="text-blue-600 underline">
                        Ver archivo adjunto
                    </a>
                @endif

                <div class="mt-6 flex gap-2">
                    <a href="{{ route('profesor.ova.show', $ova->id) }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                        ← Volver al Módulo
                    </a>
                    <a href="{{ route('profesor.guia.edit', $ova->id) }}" 
                       class="bg-yellow-400 hover:bg-yellow-500 text-black px-4 py-2 rounded">
                        Editar
                    </a>
                        <form action="{{ route('profesor.guia.destroy', $ova->id) }}" 
                            method="POST" 
                            class="inline"
                            onsubmit="return confirm('¿Seguro que deseas eliminar esta guía?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-yellow-400 hover:bg-red-500 text-black px-4 py-2 rounded">
                                Eliminar
                            </button>
                        </form>
                </div>

            </div>
        </main>
    </div>
</x-app-layout>
