<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar OVA: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

    {{-- Menú lateral izquierdo --}}
    

    {{-- Contenido principal --}}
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
            <form action="{{ route('profesor.ova.update', $ova->id) }}" method="POST">
                @csrf
                @method('PUT') <!-- importante para que Laravel sepa que es UPDATE -->

                <div class="mb-4">
                    <label for="numero_modulo" class="block text-gray-700 font-semibold mb-2">Número de Módulo</label>
                    <input type="number" name="numero_modulo" id="numero_modulo" min="1"
                           class="w-full border-gray-300 rounded p-2"
                           value="{{ old('numero_modulo', $ova->numero_modulo) }}">
                    @error('numero_modulo')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="titulo" class="block text-gray-700 font-semibold mb-2">Título</label>
                    <input type="text" name="titulo" id="titulo" 
                           class="w-full border-gray-300 rounded p-2" 
                           value="{{ old('titulo', $ova->titulo) }}">
                    @error('titulo')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="descripcion" class="block text-gray-700 font-semibold mb-2">Descripción</label>
                    <textarea name="descripcion" id="descripcion" rows="4" 
                              class="w-full border-gray-300 rounded p-2">{{ old('descripcion', $ova->descripcion) }}</textarea>
                    @error('descripcion')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4 p-4 bg-gray-50 rounded border border-gray-200">
                    <h3 class="font-semibold text-gray-700 mb-2">Metadatos JSON</h3>
                    <p class="text-sm text-gray-600 mb-3">Administra la información del archivo metadata.json del OVA</p>
                    <a href="{{ route('profesor.ova.metadata.edit', $ova->id) }}" 
                       class="inline-block bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Editar Metadatos
                    </a>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('profesor.ova.index') }}" class="mr-2 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                        Cancelar
                    </a>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-black font-bold py-2 px-4 rounded">
                        Actualizar OVA
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>

</x-app-layout>
