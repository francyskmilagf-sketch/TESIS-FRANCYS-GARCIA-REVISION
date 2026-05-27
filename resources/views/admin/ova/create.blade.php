<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Nuevo OVA
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">
                <form action="{{ route('admin.ova.store') }}" method="POST">
                    @csrf

                    <!-- Módulo -->
                    <div class="mb-4">
                        <label for="numero_modulo" class="block font-semibold">Número de Módulo</label>
                        <input type="number" name="numero_modulo" id="numero_modulo"
                               class="w-full border-gray-300 rounded p-2" required
                               min="1" value="{{ old('numero_modulo') }}">
                        @error('numero_modulo')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Título -->
                    <div class="mb-4">
                        <label for="titulo" class="block font-semibold">Título del OVA</label>
                        <input type="text" name="titulo" id="titulo"
                               class="w-full border-gray-300 rounded p-2" required
                               value="{{ old('titulo') }}">
                        @error('titulo')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Descripción -->
                    <div class="mb-4">
                        <label for="descripcion" class="block font-semibold">Descripción</label>
                        <textarea name="descripcion" id="descripcion"
                                  class="w-full border-gray-300 rounded p-2" rows="3">{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Botones -->
                    <div class="flex space-x-4">
                        <button type="submit"
                                class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg">
                            Crear OVA
                        </button>
                        <a href="{{ route('admin.ova.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
