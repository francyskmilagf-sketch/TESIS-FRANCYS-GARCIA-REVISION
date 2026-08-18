<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Término - {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
                <form action="{{ route('profesor.ova.glosario.update', [$ova->id, $glosarioTermino->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="termino" class="block text-gray-700 font-semibold mb-2">Término</label>
                        <input type="text" name="termino" id="termino"
                               class="w-full border-gray-300 rounded p-2"
                               placeholder="Ej: Protocolo"
                               value="{{ old('termino', $glosarioTermino->termino) }}">
                        @error('termino')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="definicion" class="block text-gray-700 font-semibold mb-2">Definición</label>
                        <textarea name="definicion" id="definicion" rows="4"
                                  class="w-full border-gray-300 rounded p-2"
                                  placeholder="Explicación del término...">{{ old('definicion', $glosarioTermino->definicion) }}</textarea>
                        @error('definicion')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('profesor.ova.glosario.index', $ova->id) }}"
                           class="mr-2 btn-secondary">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="btn-primary">
                            Actualizar Término
                        </button>
                    </div>
                </form>
            </div>
</x-app-layout>
