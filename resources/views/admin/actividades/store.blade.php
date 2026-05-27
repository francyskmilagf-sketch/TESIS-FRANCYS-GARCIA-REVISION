<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard del Administrador
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">
        

        <main class="flex-1 p-6 space-y-6">
            <div class="max-w-5xl mx-auto bg-white rounded shadow p-6">
                <h3 class="text-xl font-semibold mb-4">Crear Nueva Actividad de Refuerzo</h3>

                <form action="{{ route('admin.actividades.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-semibold">Lección ID</label>
                        <input type="number" name="leccion_id" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold">Tipo</label>
                        <input type="text" name="tipo" class="w-full border rounded p-2" placeholder="dragdrop, crucigrama, quiz..." required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold">Descripción</label>
                        <input type="text" name="descripcion" class="w-full border rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold">Contenido (JSON)</label>
                        <textarea name="contenido" class="w-full border rounded p-2" rows="5" placeholder='{"tarjetas":[{"texto":"Item 1","zona":"LAN"}]}'>
                        </textarea>
                    </div>

                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                        Guardar Actividad
                    </button>
                </form>
            </div>
        </main>
    </div>
</x-app-layout>
