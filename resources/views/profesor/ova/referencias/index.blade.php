<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Referencias - {{ $ova->titulo }}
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
                    <h3 class="text-lg font-semibold">Referencias Bibliográficas</h3>
                    <a href="{{ route('profesor.ova.referencias.create', $ova->id) }}"
                       class="btn-primary">
                        + Agregar Referencia
                    </a>
                </div>

                @if($referencias->count() > 0)
                    @php
                        $tipos = [
                            'libro' => ['label' => 'Libros', 'badge' => 'bg-blue-100 text-blue-800'],
                            'articulo' => ['label' => 'Artículos', 'badge' => 'bg-green-100 text-green-800'],
                            'web' => ['label' => 'Sitios Web', 'badge' => 'bg-orange-100 text-orange-800'],
                            'tesis' => ['label' => 'Tesis', 'badge' => 'bg-purple-100 text-purple-800'],
                        ];
                        $grupos = $referencias->groupBy('tipo_fuente')->sortKeys();
                    @endphp

                    @foreach($grupos as $tipo => $items)
                        @php $info = $tipos[$tipo] ?? ['label' => ucfirst($tipo), 'badge' => 'bg-gray-100 text-gray-800']; @endphp
                        <div class="mb-6">
                            <h4 class="text-md font-bold text-gray-800 mb-3 flex items-center gap-2">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium {{ $info['badge'] }}">
                                    {{ $info['label'] }}
                                </span>
                                <span class="text-sm text-gray-400">({{ $items->count() }})</span>
                            </h4>
                            <div class="overflow-x-auto">
                                <table class="w-full border-collapse">
                                    <thead>
                                        <tr class="bg-gray-50 border-b border-gray-200">
                                            <th class="p-3 text-left text-sm font-semibold text-gray-800">#</th>
                                            <th class="p-3 text-left text-sm font-semibold text-gray-800">Referencia (APA)</th>
                                            <th class="p-3 text-left text-sm font-semibold text-gray-800">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($items as $i => $ref)
                                            <tr class="border-t border-gray-200 hover:bg-gray-50">
                                                <td class="p-3 text-gray-500 text-sm w-10">{{ $i + 1 }}</td>
                                                <td class="p-3 text-gray-700 text-sm align-top">{{ Str::limit($ref->referencia_apa, 250) }}</td>
                                                <td class="p-3 whitespace-nowrap w-28 align-top">
                                                    <div class="flex items-center gap-1.5">
                                                        <a href="{{ route('profesor.ova.referencias.edit', [$ova->id, $ref->id]) }}"
                                                           class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-gray-600 hover:bg-gray-200">Editar</a>
                                                        <form action="{{ route('profesor.ova.referencias.destroy', [$ova->id, $ref->id]) }}"
                                                              method="POST" class="inline"
                                                              onsubmit="return confirm('¿Seguro que deseas eliminar esta referencia?')">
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
                        </div>
                    @endforeach
                @else
                    <p class="text-center py-6 text-gray-500 text-base">Este OVA aún no tiene referencias bibliográficas.</p>
                @endif

            </div>
</x-app-layout>
