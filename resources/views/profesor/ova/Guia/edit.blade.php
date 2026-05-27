<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Guía del Módulo: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

        {{-- Menú lateral izquierdo --}}
        

        {{-- Contenido principal --}}
        <main class="flex-1 p-6">
            <div class="max-w-2xl mx-auto bg-white shadow rounded p-6">
                <form action="{{ route('profesor.guia.update', $ova->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Título --}}
                    <div class="mb-4">
                        <label for="titulo" class="block text-gray-700 font-semibold mb-2">Título de la Guía</label>
                        <input type="text" name="titulo" id="titulo" class="w-full border-gray-300 rounded p-2"
                               value="{{ old('titulo', $guia->titulo) }}">
                        @error('titulo')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Descripción --}}
                    <div class="mb-4">
                        <label for="descripcion" class="block text-gray-700 font-semibold mb-2">Descripción</label>
                        <textarea name="descripcion" id="descripcion" rows="4"
                                  class="w-full border-gray-300 rounded p-2">{{ old('descripcion', $guia->descripcion) }}</textarea>
                        @error('descripcion')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Objetivos --}}
                    <div class="mb-4">
                        <label for="objetivos" class="block text-gray-700 font-semibold mb-2">Objetivos</label>
                        <textarea name="objetivos" id="objetivos" rows="4"
                                  class="w-full border-gray-300 rounded p-2">{{ old('objetivos', $guia->objetivos) }}</textarea>
                        @error('objetivos')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Material de apoyo --}}
                    <div class="mb-4">
                        <label for="material_apoyo" class="block text-gray-700 font-semibold mb-2">Material de Apoyo (opcional)</label>
                        <input type="file" name="material_apoyo" id="material_apoyo" class="w-full border-gray-300 rounded p-2">
                        @if($guia->material_apoyo)
                            <p class="text-gray-600 mt-1">Archivo actual: <a href="{{ asset('storage/' . $guia->material_apoyo) }}" target="_blank" class="text-blue-600 underline">Ver/Descargar</a></p>
                        @endif
                        @error('material_apoyo')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Botones --}}
                    <div class="flex justify-end">
                        <a href="{{ route('profesor.ova.show', $ova->id) }}" class="mr-2 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                            Cancelar
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-black font-bold py-2 px-4 rounded">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </main>

    </div>
</x-app-layout>
