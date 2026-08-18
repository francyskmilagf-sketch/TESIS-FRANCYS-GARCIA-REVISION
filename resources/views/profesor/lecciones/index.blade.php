<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Lecciones del Módulo: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">

                <div class="mb-4">
                    <a href="{{ route('profesor.ova.index') }}" class="btn-secondary">&larr; Volver a la lista de OVA</a>
                </div>

                <!-- Información general del OVA -->
                <h3 class="text-lg font-semibold">Módulo {{ $ova->numero_modulo }}</h3>
                <p class="mt-2 text-gray-600">{{ $ova->descripcion }}</p>

                <div class="h-px bg-gradient-to-r from-transparent via-primary-200 to-transparent my-4"></div>

                <!-- Listado de Lecciones -->
                <h3 class="text-lg font-semibold mt-6 mb-2">Lecciones</h3>
                <div class="bg-gray-50 border border-gray-200 rounded p-4 space-y-3">
                    @forelse ($lecciones as $leccion)
                        <div class="bg-white border border-gray-200 rounded-lg p-4 flex items-center justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <strong class="text-gray-900">{{ $leccion->titulo }}</strong>
                                <p class="text-gray-500 text-sm mt-0.5">{{ Str::limit($leccion->resumen, 120) }}</p>
                            </div>
                            <div class="flex items-center gap-1.5 flex-shrink-0">
                                <a href="{{ route('profesor.ova.lecciones.show', [$ova->id, $leccion->id]) }}"
                                   class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-primary-700 hover:bg-primary-200">Ver</a>
                                <a href="{{ route('profesor.ova.lecciones.edit', [$ova->id, $leccion->id]) }}"
                                   class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-gray-600 hover:bg-gray-200">Editar</a>
                                <form action="{{ route('profesor.ova.lecciones.destroy', [$ova->id, $leccion->id]) }}"
                                      method="POST" class="inline"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar esta lección?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-red-700 hover:bg-red-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <x-empty-state icon="book" title="Este OVA aún no tiene lecciones" class="py-8" />
                    @endforelse

                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('profesor.ova.lecciones.create', $ova->id) }}"
                            class="btn-primary text-sm px-3 py-1">
                            + Agregar Lección
                        </a>
                    </div>
                </div>

    </div>
</x-app-layout>
