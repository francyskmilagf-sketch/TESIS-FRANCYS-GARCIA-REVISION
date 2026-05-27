<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalles del OVA: {{ $ova->titulo }}
        </h2>
    </x-slot>

<div class="flex min-h-screen bg-gray-100">

    {{-- Menú lateral izquierdo --}}
    

    {{-- Contenido principal --}}
    <main class="flex-1 p-6">
        <div class="max-w-4xl mx-auto bg-white shadow rounded p-6">
            <!-- Información del OVA -->
            <h3 class="text-lg font-semibold">Módulo {{ $ova->numero_modulo }}</h3>
            <p class="mt-2 text-gray-600">{{ $ova->descripcion }}</p>

            <hr class="my-4">

<!-- Guía del Módulo -->
<hr class="my-6">
<h3 class="text-lg font-semibold mb-2">📘 Guía del Módulo</h3>

@if($ova->guia)
    <div class="bg-gray-50 border border-gray-200 rounded p-4">
        {{-- Título resumido --}}
        <h4 class="text-md font-bold text-blue-700">{{ $ova->guia->titulo ?? 'Guía del Módulo' }}</h4>

        {{-- Descripción resumida --}}
        <p class="text-gray-700 mt-1">
            {{ Str::limit($ova->guia->descripcion, 150) }}
        </p>

        {{-- Botón para ir a la página completa --}}
        <div class="flex gap-2 mt-4">
            <a href="{{ route('profesor.guia.show', $ova->id) }}"
                class="bg-green-500 hover:bg-green-600 text-black px-3 py-1 rounded text-sm">
                👁 Ver Guía Completa
            </a>
        </div>
    </div>
@else
    <p class="text-gray-600">Este módulo aún no tiene una guía.</p>

    <a href="{{ route('profesor.guia.create', $ova->id) }}"
        class="inline-block bg-green-500 hover:bg-green-600 text-black font-bold py-2 px-4 rounded mt-2">
        + Crear Guía del Módulo
    </a>
@endif

            <!-- Listado de Lecciones -->
            <h3 class="text-lg font-semibold mt-6 mb-2">Lecciones</h3>
            <ul class="list-disc pl-5">
                @forelse ($ova->lecciones as $leccion)
                    <li class="mb-2">
                        <strong>{{ $leccion->titulo }}</strong><br>
                        <span class="text-gray-500">{{ Str::limit($leccion->objetivo, 100) }}</span>
                        <br>
                        <span class="mt-1">
                            {{-- Ver --}}
                        <a href="{{ route('profesor.ova.lecciones.show', [$ova->id, $leccion->id]) }}" 
                                class="text-green-600 hover:underline">Ver</a>
                            |
                            {{-- Editar --}}
                                <a href="{{ route('profesor.ova.lecciones.edit', [$ova->id, $leccion->id]) }}" 
                                class="text-blue-600 hover:underline">Editar</a>
                            |
                            {{-- Eliminar --}}
                                <form action="{{ route('profesor.ova.lecciones.destroy', [$ova->id, $leccion->id]) }}" 
                                   method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta lección?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">
                                    Eliminar
                                </button>
                            </form>
                        </span>
                    </li>
                @empty
                    <li class="text-gray-500">Este OVA aún no tiene lecciones.</li>
                @endforelse
            </ul>

            <!-- Botón agregar nueva lección -->
            <a href="{{ route('profesor.ova.lecciones.create', $ova->id) }}" 
                class="mt-4 inline-block bg-green-500 hover:bg-green-600 text-black font-bold py-2 px-4 rounded">
                + Agregar Lección
            </a>

            <!-- Botón volver a lista de OVA -->
            <a href="{{ route('profesor.ova.index') }}" 
                 class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                  Volver a la lista de OVA
             </a>
        </div>
    </main>
    </div>
</x-app-layout>
