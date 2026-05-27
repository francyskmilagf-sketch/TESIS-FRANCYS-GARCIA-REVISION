<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Metadatos - OVA: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">
        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="max-w-2xl mx-auto bg-white shadow rounded p-6">
                <div class="mb-6">
                    <a href="{{ route('profesor.ova.edit', $ova->id) }}" class="text-primary-600 hover:text-primary-800 font-semibold">
                        &larr; Volver al OVA
                    </a>
                </div>

                <form action="{{ route('profesor.ova.metadata.update', $ova->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="version" class="block text-gray-700 font-semibold mb-2">Versión</label>
                        <input type="text" name="version" id="version" 
                               class="w-full border-gray-300 rounded p-2 focus:ring-primary-500 focus:border-primary-500"
                               value="{{ old('version', $metadata['version'] ?? '1.0.0') }}">
                        @error('version')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="autor" class="block text-gray-700 font-semibold mb-2">Autor</label>
                        <input type="text" name="autor" id="autor" 
                               class="w-full border-gray-300 rounded p-2 focus:ring-primary-500 focus:border-primary-500"
                               value="{{ old('autor', $metadata['autor'] ?? '') }}">
                        @error('autor')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="tags" class="block text-gray-700 font-semibold mb-2">Tags (separados por coma)</label>
                        <input type="text" name="tags" id="tags" 
                               class="w-full border-gray-300 rounded p-2 focus:ring-primary-500 focus:border-primary-500"
                               value="{{ old('tags', isset($metadata['tags']) ? implode(', ', $metadata['tags']) : '') }}"
                               placeholder="ejemplo: educacion, matematicas, algebra">
                        @error('tags')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="licencia" class="block text-gray-700 font-semibold mb-2">Licencia</label>
                        <input type="text" name="licencia" id="licencia" 
                               class="w-full border-gray-300 rounded p-2 focus:ring-primary-500 focus:border-primary-500"
                               value="{{ old('licencia', $metadata['licencia'] ?? 'Todos los derechos reservados') }}">
                        @error('licencia')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="block text-gray-700 font-semibold mb-2">Descripción</label>
                        <textarea name="descripcion" id="descripcion" rows="3" 
                                  class="w-full border-gray-300 rounded p-2 focus:ring-primary-500 focus:border-primary-500">{{ old('descripcion', $metadata['descripcion'] ?? '') }}</textarea>
                        @error('descripcion')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="fecha_actualizacion" class="block text-gray-700 font-semibold mb-2">Fecha de Actualización</label>
                        <input type="date" name="fecha_actualizacion" id="fecha_actualizacion" 
                               class="w-full border-gray-300 rounded p-2 focus:ring-primary-500 focus:border-primary-500"
                               value="{{ old('fecha_actualizacion', $metadata['fecha_actualizacion'] ?? date('Y-m-d')) }}">
                        @error('fecha_actualizacion')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('profesor.ova.edit', $ova->id) }}" class="mr-2 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                            Cancelar
                        </a>
                        <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded">
                            Guardar Metadatos (incrementa versión)
                        </button>
                    </div>
                </form>

                @if(isset($metadata['historial']) && count($metadata['historial']) > 0)
                <div class="mt-8 border-t pt-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Historial de Versiones</h3>
                    <div class="space-y-3">
                        @foreach($metadata['historial'] as $entry)
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <div class="flex justify-between items-start mb-2">
                                <span class="bg-primary-600 text-white px-2 py-1 rounded text-sm font-semibold">
                                    v{{ $entry['version'] }}
                                </span>
                                <span class="text-gray-500 text-sm">{{ $entry['fecha'] }}</span>
                            </div>
                            <div class="text-sm text-gray-600">
                                <p><strong>Versión anterior:</strong> {{ $entry['cambios']['version_anterior'] ?? 'N/A' }}</p>
                                <p><strong>Autor:</strong> {{ $entry['cambios']['autor'] ?? 'N/A' }}</p>
                                <p><strong>Tags:</strong> {{ implode(', ', $entry['cambios']['tags'] ?? []) }}</p>
                                <p><strong>Descripción:</strong> {{ $entry['cambios']['descripcion'] ?? 'N/A' }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </main>
    </div>
</x-app-layout>