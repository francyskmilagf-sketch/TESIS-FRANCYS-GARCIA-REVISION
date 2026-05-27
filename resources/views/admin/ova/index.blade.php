<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lista de OVAs
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">
                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-end mb-4">
                    <a href="{{ route('admin.ova.create') }}"
                       class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg">
                        + Crear Nuevo OVA
                    </a>
                </div>

                @if ($ovas->count() > 0)
                    <table class="w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2">Módulo</th>
                                <th class="border px-4 py-2">Título</th>
                                <th class="border px-4 py-2">Descripción</th>
                                <th class="border px-4 py-2">Lecciones</th>
                                <th class="border px-4 py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ovas as $ova)
                                <tr>
                                    <td class="border px-4 py-2">{{ $ova->numero_modulo }}</td>
                                    <td class="border px-4 py-2">{{ $ova->titulo }}</td>
                                    <td class="border px-4 py-2">{{ Str::limit($ova->descripcion, 50) }}</td>
                                    <td class="border px-4 py-2 text-center">{{ $ova->lecciones->count() }}</td>
                                    <td class="border px-4 py-2 space-x-2">
                                        <a href="{{ route('admin.ova.edit', $ova->id) }}"
                                           class="text-blue-600 hover:underline">Editar</a>
                                        <form action="{{ route('admin.ova.destroy', $ova->id) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline"
                                                    onclick="return confirm('¿Seguro que deseas eliminar este OVA?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $ovas->links() }}
                    </div>
                @else
                    <p class="text-gray-600">No hay OVAs creados aún.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
