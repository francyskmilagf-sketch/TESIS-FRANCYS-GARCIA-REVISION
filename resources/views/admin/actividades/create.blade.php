<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Nueva Actividad de Refuerzo
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

        {{-- Menú lateral izquierdo --}}
        

        {{-- Contenido principal --}}
        <main class="flex-1 p-6 space-y-6">
            <div class="max-w-4xl mx-auto bg-white shadow rounded p-6">

                {{-- Mensajes de error --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.actividades.store') }}" method="POST">
                    @csrf

                    {{-- Lección asociada --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">ID de la Lección</label>
                        <input type="number" name="leccion_id" value="{{ old('leccion_id') }}" 
                               class="w-full border-gray-300 rounded p-2" placeholder="Ejemplo: 1" required>
                    </div>

                    {{-- Tipo de actividad --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Tipo de Actividad</label>
                        <select name="tipo" class="w-full border-gray-300 rounded p-2" required>
                            <option value="">-- Selecciona el tipo --</option>
                            <option value="juego" {{ old('tipo')=='juego' ? 'selected' : '' }}>Juego</option>
                            <option value="evaluacion" {{ old('tipo')=='evaluacion' ? 'selected' : '' }}>Evaluación</option>
                            <option value="autoestudio" {{ old('tipo')=='autoestudio' ? 'selected' : '' }}>Autoestudio</option>
                        </select>
                    </div>

                    {{-- Descripción --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Descripción</label>
                        <textarea name="descripcion" class="w-full border-gray-300 rounded p-2" rows="3">{{ old('descripcion') }}</textarea>
                    </div>

                    {{-- Componente asociado --}}
                    <div class="mb-4">
                        <label for="contenido" class="block font-semibold mb-1">Componente de la actividad</label>
                        <select name="contenido" id="contenido" required
                                class="w-full border-gray-300 rounded p-2">
                            @foreach($componentes as $valor => $label)
                                <option value="{{ $valor }}" {{ old('contenido') == $valor ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-sm text-gray-500 mt-1">
                            Selecciona el componente que se usará para la actividad.
                        </p>
                    </div>

                    {{-- Botones --}}
                    <div class="flex space-x-4">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                            Guardar Actividad
                        </button>
                        <a href="{{ route('admin.actividades.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            Cancelar
                        </a>
                    </div>

                </form>
            </div>
        </main>
    </div>
</x-app-layout>
