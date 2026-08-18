<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar recurso</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">

            <div class="bg-white shadow rounded p-6">
                <form action="{{ route('profesor.repositorio.update', $archivo) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="titulo" class="block text-sm font-medium text-gray-700">Título *</label>
                        <input type="text" name="titulo" id="titulo"
                               value="{{ old('titulo', $archivo->titulo) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
                               required>
                        @error('titulo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción</label>
                        <textarea name="descripcion" id="descripcion" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('descripcion', $archivo->descripcion) }}</textarea>
                        @error('descripcion')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="categoria" class="block text-sm font-medium text-gray-700">Categoría</label>
                        <select name="categoria" id="categoria"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                            <option value="">Sin categoría</option>
                            @foreach ($categorias as $cat)
                                <option value="{{ $cat }}" @selected(old('categoria', $archivo->categoria) === $cat)>{{ ucfirst($cat) }}</option>
                            @endforeach
                        </select>
                        @error('categoria')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm font-medium text-gray-700">Archivo actual:</p>
                        <p class="text-sm text-gray-600 mt-1">{{ basename($archivo->archivo_path) }} ({{ $archivo->peso_formateado }})</p>
                    </div>

                    <div class="mb-4">
                        <label for="archivo" class="block text-sm font-medium text-gray-700">Reemplazar archivo <span class="text-gray-400 font-normal">(opcional)</span></label>
                        <input type="file" name="archivo" id="archivo"
                               accept=".pdf,.doc,.docx,.ppt,.pptx"
                               class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                        <p class="mt-1 text-xs text-gray-500">Formatos permitidos: PDF, DOC, DOCX, PPT, PPTX. Máx. 50MB. Si no seleccionas archivo, se mantiene el actual.</p>
                        @error('archivo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="btn-primary">Guardar cambios</button>
                        <a href="{{ route('profesor.repositorio.index') }}" class="btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
    </div>
</x-app-layout>
