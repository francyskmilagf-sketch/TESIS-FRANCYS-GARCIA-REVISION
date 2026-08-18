<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">Configuración del Foro</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">

            <div class="mb-4">
                <a href="{{ route('profesor.foro.index') }}" class="btn-secondary">&larr; Volver al foro</a>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded p-6">
                <h3 class="text-lg font-semibold mb-2 font-sans">Reglas de participación del foro</h3>
                <p class="text-sm text-gray-900 mb-6 font-sans">
                    Estas reglas se mostrarán al inicio del foro para todos los usuarios. Siga los lineamientos UDO 2014, sección 5.3.9.
                </p>

                <form action="{{ route('profesor.foro.config.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="reglas" class="block text-sm font-medium text-gray-700 font-sans">Reglas</label>
                        <textarea name="reglas" id="reglas" rows="12"
                            class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary-500 focus:border-primary-500 font-sans"
                            placeholder="Escribe las reglas de participación del foro...">{{ old('reglas', $reglas) }}</textarea>
                        @error('reglas')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">Guardar reglas</button>
                    </div>
                </form>
            </div>
</x-app-layout>
