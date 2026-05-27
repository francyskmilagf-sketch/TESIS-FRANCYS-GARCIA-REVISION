<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lecciones del Módulo: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

        {{-- Menú lateral izquierdo --}}
        

        {{-- Contenido principal --}}
        <main class="flex-1 p-6">
            <div class="max-w-4xl mx-auto bg-white shadow rounded p-6">

                <!-- Información general del OVA -->
                <h3 class="text-lg font-semibold">Módulo {{ $ova->numero_modulo }}</h3>
                <p class="mt-2 text-gray-600">{{ $ova->descripcion }}</p>

                <hr class="my-4">

                <!-- Listado de Lecciones -->
                <h3 class="text-lg font-semibold mt-6 mb-2">Lecciones</h3>
                <ul class="list-disc pl-5">
                    @forelse ($lecciones as $leccion)
                        <li class="mb-4">
                            <strong>{{ $leccion->titulo }}</strong><br>
                            <span class="text-gray-500">{{ Str::limit($leccion->resumen, 100) }}</span>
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
                                       method="POST" class="inline" 
                                       onsubmit="return confirm('¿Seguro que deseas eliminar esta lección?')">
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
                    class="ml-2 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                    Volver a la lista de OVA
                </a>

            </div>
        </main>
    </div>
</x-app-layout>
