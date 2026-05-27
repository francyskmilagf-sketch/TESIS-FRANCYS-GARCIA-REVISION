<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard del Estudiante
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">
        

        <main class="flex-1 p-6 space-y-6">
            <div class="max-w-5xl mx-auto bg-white rounded shadow p-6">
                <h3 class="text-xl font-semibold mb-4">Editar Actividad de Refuerzo</h3>

                <form action="{{ route('admin.actividades.update', $actividad->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-semibold">Lección ID</label>
                        <input type="number" name="leccion_id" value="{{ $actividad->leccion_id }}" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold">Tipo</label>
                        <input type="text" name="tipo" value="{{ $actividad->tipo }}" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold">Descripción</label>
                        <input type="text" name="descripcion" value="{{ $actividad->descripcion }}" class="w-full border rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold">Contenido (JSON)</label>
                        <textarea name="contenido" class="w-full border rounded p-2" rows="5">{{ json_encode($actividad->contenido, JSON_PRETTY_PRINT) }}</textarea>
                    </div>

                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                        Actualizar Actividad
                    </button>
                </form>
            </div>
        </main>
    </div>
</x-app-layout>
