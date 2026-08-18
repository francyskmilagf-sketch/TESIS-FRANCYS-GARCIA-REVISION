<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Enlace Web - {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
                <form action="{{ route('profesor.ova.enlaces-web.update', [$ova->id, $enlaceWeb->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="titulo" class="block text-gray-700 font-semibold mb-2">Título</label>
                        <input type="text" name="titulo" id="titulo"
                               class="w-full border-gray-300 rounded p-2"
                               placeholder="Ej: Tutorial de redes"
                               value="{{ old('titulo', $enlaceWeb->titulo) }}">
                        @error('titulo')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="url" class="block text-gray-700 font-semibold mb-2">URL</label>
                        <input type="text" name="url" id="url"
                               class="w-full border-gray-300 rounded p-2"
                               placeholder="https://ejemplo.com"
                               value="{{ old('url', $enlaceWeb->url) }}">
                        @error('url')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="block text-gray-700 font-semibold mb-2">Descripción</label>
                        <textarea name="descripcion" id="descripcion" rows="3"
                                  class="w-full border-gray-300 rounded p-2"
                                  placeholder="Breve descripción del enlace...">{{ old('descripcion', $enlaceWeb->descripcion) }}</textarea>
                        @error('descripcion')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('profesor.ova.enlaces-web.index', $ova->id) }}"
                           class="mr-2 btn-secondary">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="btn-primary">
                            Actualizar Enlace
                        </button>
                    </div>
                </form>
            </div>
</x-app-layout>
