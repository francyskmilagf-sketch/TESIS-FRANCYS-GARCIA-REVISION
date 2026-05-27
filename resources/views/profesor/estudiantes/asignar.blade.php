<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Asignar OVAs a {{ $estudiante->name }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

        {{-- Menú lateral del profesor --}}
        

        {{-- Contenido principal --}}
        <main class="flex-1 p-6">

            <div class="bg-white shadow rounded p-6">
                <form action="{{ route('profesor.estudiantes.storeAsignacion', $estudiante->id) }}" method="POST">
                    @csrf
                    <h4 class="font-semibold mb-2">Selecciona OVAs</h4>
                    <select name="ovas[]" multiple class="w-full border rounded p-2">
                        @foreach($ovas as $ova)
                            <option value="{{ $ova->id }}" 
                                {{ $estudiante->ovas->contains($ova->id) ? 'selected' : '' }}>
                                {{ $ova->titulo }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" 
                            class="mt-4 bg-blue-500 hover:bg-blue-600 text-black px-4 py-2 rounded">
                        Asignar OVAs
                    </button>
                </form>

                <div class="mt-4 space-x-2">
                    {{-- Botón para volver al perfil --}}
                    <a href="{{ route('profesor.estudiantes.show', $estudiante->id) }}" 
                       class="inline-block text-blue-500 hover:underline px-4 py-2">
                       Ir al perfil
                    </a>

                    {{-- Botón para volver a la gestión de estudiantes --}}
                    <a href="{{ route('profesor.estudiantes.index') }}" 
                       class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                       Volver a Gestión de Estudiantes
                    </a>
                </div>
            </div>

        </main>
    </div>
</x-app-layout>
