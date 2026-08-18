<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Lista de OVAs
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-end mb-4">
                    <a href="{{ route('admin.ova.create') }}"
                       class="btn-primary">
                        + Crear Nuevo OVA
                    </a>
                </div>

                @if ($ovas->count() > 0)
                    <table class="w-full border border-gray-200">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-800">Módulo</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-800">Título</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-800">Descripción</th>
                                <th class="px-4 py-2 text-center text-xs font-semibold text-gray-800">Lecciones</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-800">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ovas as $ova)
                                <tr>
                                    <td class="border px-4 py-2">{{ $ova->numero_modulo }}</td>
                                    <td class="border px-4 py-2">{{ $ova->titulo }}</td>
                                    <td class="border px-4 py-2">{{ Str::limit($ova->descripcion, 50) }}</td>
                                    <td class="border px-4 py-2 text-center">{{ $ova->lecciones->count() }}</td>
                                    <td class="border px-4 py-2">
                                        <div class="flex items-center gap-1.5">
                                            <a href="{{ route('admin.ova.edit', $ova->id) }}"
                                               class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-primary-700 hover:bg-primary-200">Editar</a>
                                            <form action="{{ route('admin.ova.destroy', $ova->id) }}"
                                                  method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-red-700 hover:bg-red-200"
                                                        onclick="return confirm('¿Seguro que deseas eliminar este OVA?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $ovas->links() }}
                    </div>
                @else
                    <x-empty-state icon="book" title="No hay OVAs creados aún" />
                @endif
    </div>
</x-app-layout>
