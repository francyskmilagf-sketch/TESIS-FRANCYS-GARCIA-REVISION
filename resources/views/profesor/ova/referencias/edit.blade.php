<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Referencia - {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
                <form action="{{ route('profesor.ova.referencias.update', [$ova->id, $referencium->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="tipo_fuente" class="block text-gray-700 font-semibold mb-2">Tipo de Fuente</label>
                        <select name="tipo_fuente" id="tipo_fuente"
                                class="w-full border-gray-300 rounded p-2">
                            <option value="">Selecciona un tipo...</option>
                            <option value="libro" {{ old('tipo_fuente', $referencium->tipo_fuente) === 'libro' ? 'selected' : '' }}>Libro</option>
                            <option value="articulo" {{ old('tipo_fuente', $referencium->tipo_fuente) === 'articulo' ? 'selected' : '' }}>Artículo</option>
                            <option value="web" {{ old('tipo_fuente', $referencium->tipo_fuente) === 'web' ? 'selected' : '' }}>Sitio Web</option>
                            <option value="tesis" {{ old('tipo_fuente', $referencium->tipo_fuente) === 'tesis' ? 'selected' : '' }}>Tesis</option>
                            <option value="otro" {{ old('tipo_fuente', $referencium->tipo_fuente) === 'otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                        @error('tipo_fuente')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="referencia_apa" class="block text-gray-700 font-semibold mb-2">Referencia (formato APA)</label>
                        <textarea name="referencia_apa" id="referencia_apa" rows="5"
                                  class="w-full border-gray-300 rounded p-2"
                                  placeholder="Ej: Apellido, A. (Año). Título del libro. Editorial.">{{ old('referencia_apa', $referencium->referencia_apa) }}</textarea>
                        @error('referencia_apa')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('profesor.ova.referencias.index', $ova->id) }}"
                           class="mr-2 btn-secondary">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="btn-primary">
                            Actualizar Referencia
                        </button>
                    </div>
                </form>
            </div>
</x-app-layout>
