<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Lista de OVAs
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">

        {{-- Mensaje de éxito --}}
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Botones superiores --}}
        <div class="flex space-x-4 mb-4">
            <a href="{{ route('profesor.ova.create') }}"
               class="btn-primary">
               + Crear nuevo OVA
            </a>
            <a href="{{ route('profesor.ova.import') }}"
               class="btn-secondary">
               📥 Importar JSON
            </a>
        </div>

        {{-- Buscador de Tags --}}
        <div class="mb-4 p-4 bg-gray-50 rounded border">
            <h3 class="font-semibold text-gray-700 mb-2">Buscar por Tags</h3>
            <form method="GET" action="{{ route('profesor.ova.index') }}" class="flex gap-4 items-center">
                <select name="tag" class="border-gray-300 rounded p-2 flex-1">
                    <option value="">-- Todos los tags --</option>
                    @foreach($allTags as $tag)
                        <option value="{{ $tag }}" {{ $searchTag === $tag ? 'selected' : '' }}>
                            {{ $tag }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary">
                    Buscar
                </button>
                @if($searchTag)
                    <a href="{{ route('profesor.ova.index') }}" class="btn-secondary text-sm px-3 py-1">
                        Limpiar
                    </a>
                @endif
            </form>
            @if($allTags)
                <div class="mt-2 text-base text-gray-600">
                    Tags disponibles: 
                    @foreach($allTags as $tag)
                        <span class="inline-block bg-gray-200 rounded px-2 py-1 mx-1 text-xs">
                            {{ $tag }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Tabla con los OVAs --}}
        @if ($ovas->count() > 0)
            <div class="overflow-x-auto">
            <table class="w-full mt-4">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800">Módulo</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800">Título</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800">Tags</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ovas as $ova)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $ova->numero_modulo }}</td>
                            <td class="px-4 py-3 text-sm font-medium">{{ $ova->titulo }}</td>
                            <td class="px-4 py-3">
                                @if(!empty($ova->tags))
                                    @foreach($ova->tags as $tag)
                                        <span class="inline-block bg-primary-100 text-primary-800 rounded px-2 py-1 text-xs mr-1 mb-1">
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-gray-400 text-sm">Sin tags</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('profesor.ova.show', $ova->id) }}"
                                       class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-primary-700 hover:bg-primary-200">Ver</a>
                                    <a href="{{ route('profesor.ova.edit', $ova->id) }}"
                                       class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-gray-600 hover:bg-gray-200">Editar</a>
                                    <form action="{{ route('profesor.ova.destroy', $ova->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-red-700 hover:bg-red-200"
                                                onclick="return confirm('¿Seguro que deseas eliminar este OVA?')">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                    <a href="{{ route('profesor.ova.vistaEstudiante', $ova->id) }}" 
                                       class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 mx-1 text-center text-purple-700 hover:bg-purple-200"
                                       target="_blank" rel="noopener noreferrer">Vista Estudiante</a>
                                    <div class="relative inline-block group">
                                        <button class="btn-secondary text-sm px-3 py-1">
                                            Exportar ▾
                                        </button>
                                        <div class="absolute right-0 mt-1 w-44 bg-white border border-gray-200 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10">
                                            <a href="{{ route('profesor.ova.export', $ova->id) }}" 
                                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-t-lg">Exportar JSON</a>
                                            <a href="{{ route('profesor.ova.exportHtml', $ova->id) }}" 
                                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Exportar HTML</a>
                                            <a href="{{ route('profesor.ova.exportScorm', $ova->id) }}" 
                                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-b-lg">Exportar SCORM</a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        @else
            <x-empty-state icon="book" title="No hay OVAs creados aún" class="mt-6" />
        @endif

    </div>
</x-app-layout>
