<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard del Administrador
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">
        

        <main class="flex-1 p-6 space-y-6">
            <div class="max-w-5xl mx-auto bg-white rounded shadow p-6">
                <h3 class="text-xl font-semibold mb-4">Actividades de Refuerzo</h3>

                <a href="{{ route('admin.actividades.create') }}" 
                   class="bg-green-500 hover:bg-green-600 text-black px-4 py-2 rounded mb-4 inline-block">
                   + Nueva Actividad
                </a>

                <table class="w-full border-collapse border">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border px-4 py-2">ID</th>
                            <th class="border px-4 py-2">Lección</th>
                            <th class="border px-4 py-2">Tipo</th>
                            <th class="border px-4 py-2">Descripción</th>
                            <th class="border px-4 py-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($actividades as $actividad)
                        <tr>
                            <td class="border px-4 py-2">{{ $actividad->id }}</td>
                            <td class="border px-4 py-2">{{ $actividad->leccion_id }}</td>
                            <td class="border px-4 py-2">{{ $actividad->tipo }}</td>
                            <td class="border px-4 py-2">{{ $actividad->descripcion }}</td>
                            <td class="border px-4 py-2 space-x-2">
                                <a href="{{ route('admin.actividades.edit', $actividad->id) }}" 
                                   class="bg-blue-500 hover:bg-blue-600 text-black px-2 py-1 rounded">Editar</a>
                                <form action="{{ route('admin.actividades.destroy', $actividad->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-500 hover:bg-red-600 text-black px-2 py-1 rounded">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</x-app-layout>
