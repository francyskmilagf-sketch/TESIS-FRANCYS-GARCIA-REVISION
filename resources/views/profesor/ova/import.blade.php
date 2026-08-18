<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Importar OVA desde JSON
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
                <div class="mb-4">
                    <a href="{{ route('profesor.ova.index') }}" class="btn-secondary">
                        &larr; Volver a la lista de OVAs
                    </a>
                </div>

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <h3 class="font-semibold text-blue-800 mb-2">¿Qué hace esta función?</h3>
                    <p class="text-base text-blue-700">
                        Permite crear un nuevo OVA a partir de un archivo JSON previamente exportado. 
                        Se importarán: título, descripción, guía, lecciones, actividades de refuerzo 
                        (dragdrop, crucigrama, sopa de letras, memoria, quiz) y autoevaluaciones.
                    </p>
                </div>

                <form method="POST" action="{{ route('profesor.ova.import.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">
                            Seleccionar archivo JSON
                        </label>
                        <input type="file" name="json_file" accept="application/json,.json" 
                               class="w-full border-gray-300 rounded p-2 border @error('json_file') border-red-500 @enderror"
                               required>
                        <p class="text-base text-gray-500 mt-1">
                            Archivo .json generado por la función "Exportar JSON"
                        </p>
                        @error('json_file')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" 
                                class="btn-primary">
                            Importar OVA
                        </button>
                        <a href="{{ route('profesor.ova.index') }}" 
                           class="btn-secondary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
</x-app-layout>