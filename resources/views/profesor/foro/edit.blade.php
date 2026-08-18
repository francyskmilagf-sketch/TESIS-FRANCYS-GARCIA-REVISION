<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">Editar Tema</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">

            <div class="mb-4">
                <a href="{{ route('profesor.foro.show', $foroTema) }}" class="btn-secondary">&larr; Volver al tema</a>
            </div>

            <div class="bg-white shadow rounded p-6">
                <h3 class="text-lg font-semibold mb-6 font-sans">Editar tema</h3>

                <form action="{{ route('profesor.foro.update', $foroTema) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="titulo" class="block text-sm font-medium text-gray-700 font-sans">Título</label>
                        <input type="text" name="titulo" id="titulo" value="{{ old('titulo', $foroTema->titulo) }}"
                            class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary-500 focus:border-primary-500 font-sans"
                            required>
                        @error('titulo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="contenido" class="block text-sm font-medium text-gray-700 font-sans">Contenido</label>
                        <textarea name="contenido" id="contenido" rows="6"
                            class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary-500 focus:border-primary-500 font-sans"
                            required>{{ old('contenido', $foroTema->contenido) }}</textarea>
                        @error('contenido')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="ova_id" class="block text-sm font-medium text-gray-700 font-sans">OVA relacionado (opcional)</label>
                        <select name="ova_id" id="ova_id"
                            class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary-500 focus:border-primary-500 font-sans">
                            <option value="">-- Ninguno --</option>
                            @foreach($ovas as $ova)
                                <option value="{{ $ova->id }}" {{ old('ova_id', $foroTema->ova_id) == $ova->id ? 'selected' : '' }}>
                                    {{ $ova->titulo }}
                                </option>
                            @endforeach
                        </select>
                        @error('ova_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('profesor.foro.show', $foroTema) }}" class="btn-secondary">Cancelar</a>
                        <button type="submit" class="btn-primary">Guardar cambios</button>
                    </div>
                </form>
            </div>
</x-app-layout>
