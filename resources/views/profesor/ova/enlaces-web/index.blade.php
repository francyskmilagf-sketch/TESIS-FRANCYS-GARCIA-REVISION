<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Enlaces Web - {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">

                <div class="mb-4">
                    <a href="{{ route('profesor.ova.show', $ova->id) }}" class="btn-secondary">&larr; Volver al OVA</a>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold">Enlaces Web</h3>
                    <a href="{{ route('profesor.ova.enlaces-web.create', $ova->id) }}"
                       class="btn-primary">
                        + Agregar Enlace
                    </a>
                </div>

                @if($enlaces->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="p-3 text-left text-sm font-semibold text-gray-800">Título</th>
                                    <th class="p-3 text-left text-sm font-semibold text-gray-800">URL</th>
                                    <th class="p-3 text-left text-sm font-semibold text-gray-800">Descripción</th>
                                    <th class="p-3 text-left text-sm font-semibold text-gray-800">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enlaces as $enlace)
                                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                                        <td class="p-3 font-medium">{{ $enlace->titulo }}</td>
                                        <td class="p-3">
                                            <a href="{{ $enlace->url }}" target="_blank"
                                               class="text-blue-600 hover:underline text-sm break-all">
                                                {{ $enlace->url }}
                                            </a>
                                        </td>
                                        <td class="p-3 text-gray-600">{{ Str::limit($enlace->descripcion, 100) }}</td>
                                        <td class="p-3">
                                            <div class="flex items-center gap-1.5">
                                                <a href="{{ route('profesor.ova.enlaces-web.edit', [$ova->id, $enlace->id]) }}"
                                                   class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-gray-600 hover:bg-gray-200">Editar</a>
                                                <form action="{{ route('profesor.ova.enlaces-web.destroy', [$ova->id, $enlace->id]) }}"
                                                      method="POST" class="inline"
                                                      onsubmit="return confirm('¿Seguro que deseas eliminar este enlace?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-red-700 hover:bg-red-200">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center py-6 text-gray-500 text-base">Este OVA aún no tiene enlaces web.</p>
                @endif

            </div>
</x-app-layout>
