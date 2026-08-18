<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Créditos - {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
                <form action="{{ route('profesor.ova.creditos.update', [$ova->id, $credito->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="tesista" class="block text-gray-700 font-semibold mb-2">Tesista</label>
                        <input type="text" name="tesista" id="tesista"
                               class="w-full border-gray-300 rounded p-2"
                               placeholder="Nombre del tesista"
                               value="{{ old('tesista', $credito->tesista) }}">
                        @error('tesista')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="asesor_academico" class="block text-gray-700 font-semibold mb-2">Asesor Académico</label>
                        <input type="text" name="asesor_academico" id="asesor_academico"
                               class="w-full border-gray-300 rounded p-2"
                               placeholder="Nombre del asesor académico"
                               value="{{ old('asesor_academico', $credito->asesor_academico) }}">
                        @error('asesor_academico')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="asesor_contenido" class="block text-gray-700 font-semibold mb-2">Asesor de Contenido</label>
                        <input type="text" name="asesor_contenido" id="asesor_contenido"
                               class="w-full border-gray-300 rounded p-2"
                               placeholder="Nombre del asesor de contenido"
                               value="{{ old('asesor_contenido', $credito->asesor_contenido) }}">
                        @error('asesor_contenido')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="anio_produccion" class="block text-gray-700 font-semibold mb-2">Año de Producción</label>
                        <input type="number" name="anio_produccion" id="anio_produccion"
                               class="w-full border-gray-300 rounded p-2"
                               value="{{ old('anio_produccion', $credito->anio_produccion) }}">
                        @error('anio_produccion')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="derechos_reservados" class="block text-gray-700 font-semibold mb-2">Derechos Reservados</label>
                        <input type="text" name="derechos_reservados" id="derechos_reservados"
                               class="w-full border-gray-300 rounded p-2"
                               value="{{ old('derechos_reservados', $credito->derechos_reservados) }}">
                        @error('derechos_reservados')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('profesor.ova.show', $ova->id) }}"
                           class="mr-2 btn-secondary">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="btn-primary">
                            Actualizar Créditos
                        </button>
                    </div>
                </form>
            </div>
</x-app-layout>
