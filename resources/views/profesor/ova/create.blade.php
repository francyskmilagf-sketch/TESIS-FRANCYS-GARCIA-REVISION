<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Nuevo OVA
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

        {{-- Menú lateral izquierdo --}}
        

        {{-- Contenido principal --}}
        <main class="flex-1 p-6">
            <div class="max-w-2xl mx-auto bg-white shadow rounded p-6">
                <form action="{{ route('profesor.ova.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="numero_modulo" class="block text-gray-700 font-semibold mb-2">Número de Módulo</label>
                        <input type="number" name="numero_modulo" id="numero_modulo" min="1"
                            class="w-full border-gray-300 rounded p-2"
                            placeholder="Ej: 1, 2, 3..." value="{{ old('numero_modulo') }}">
                        @error('numero_modulo')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="titulo" class="block text-gray-700 font-semibold mb-2">Título del OVA</label>
                        <input type="text" name="titulo" id="titulo" class="w-full border-gray-300 rounded p-2" placeholder="Ej: Comunicación de Datos">
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="block text-gray-700 font-semibold mb-2">Descripción</label>
                        <textarea name="descripcion" id="descripcion" rows="4" class="w-full border-gray-300 rounded p-2" placeholder="Breve descripción del módulo"></textarea>
                    </div>

                    <hr class="my-6 border-gray-300">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Metadatos del OVA</h3>
                    <p class="text-sm text-gray-500 mb-4">Estos datos se guardarán en el archivo metadata.json del OVA</p>

                    <div class="mb-4">
                        <label for="metadata_version" class="block text-gray-700 font-semibold mb-2">Versión</label>
                        <input type="text" name="metadata_version" id="metadata_version" 
                               class="w-full border-gray-300 rounded p-2" 
                               placeholder="Ej: 1.0.0" value="{{ old('metadata_version', '1.0.0') }}">
                    </div>

                    <div class="mb-4">
                        <label for="metadata_autor" class="block text-gray-700 font-semibold mb-2">Autor</label>
                        <input type="text" name="metadata_autor" id="metadata_autor" 
                               class="w-full border-gray-300 rounded p-2" 
                               placeholder="Nombre del autor"
                               value="{{ old('metadata_autor', auth()->user()->name ?? '') }}">
                    </div>

                    <div class="mb-4">
                        <label for="metadata_tags" class="block text-gray-700 font-semibold mb-2">Tags (separados por coma)</label>
                        <input type="text" name="metadata_tags" id="metadata_tags" 
                               class="w-full border-gray-300 rounded p-2" 
                               placeholder="Ej: redes, educación, коммуникации"
                               value="{{ old('metadata_tags') }}">
                    </div>

                    <div class="mb-4">
                        <label for="metadata_licencia" class="block text-gray-700 font-semibold mb-2">Licencia</label>
                        <input type="text" name="metadata_licencia" id="metadata_licencia" 
                               class="w-full border-gray-300 rounded p-2" 
                               value="{{ old('metadata_licencia', 'Todos los derechos reservados') }}">
                    </div>

                    <div class="mb-4">
                        <label for="metadata_fecha_actualizacion" class="block text-gray-700 font-semibold mb-2">Fecha de Actualización</label>
                        <input type="date" name="metadata_fecha_actualizacion" id="metadata_fecha_actualizacion" 
                               class="w-full border-gray-300 rounded p-2"
                               value="{{ old('metadata_fecha_actualizacion', date('Y-m-d')) }}">
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('profesor.ova.index') }}" class="mr-2 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                            Cancelar
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-black font-bold py-2 px-4 rounded">
                            Guardar OVA
                        </button>
                    </div>
                </form>
            </div>
        </main>

    </div>
</x-app-layout>
