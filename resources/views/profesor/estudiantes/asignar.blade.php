<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Asignar OVAs a {{ $estudiante->name }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
        <div class="mb-4">
            <a href="{{ route('profesor.estudiantes.index') }}" class="btn-secondary">&larr; Volver a Gestión de Estudiantes</a>
        </div>
            <div>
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
                            class="mt-4 btn-info">
                        Asignar OVAs
                    </button>
                </form>

                <div class="mt-4">
                    <a href="{{ route('profesor.estudiantes.show', $estudiante->id) }}" 
                       class="btn-secondary">
                       Ir al perfil
                    </a>
                </div>
            </div>
</x-app-layout>
