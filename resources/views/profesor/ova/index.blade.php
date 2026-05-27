<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lista de OVAs
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

        {{-- Menú lateral izquierdo --}}
        

        {{-- Contenido principal --}}
        <main class="flex-1 p-6">
            <div class="max-w-4xl mx-auto bg-white shadow rounded p-6">

                {{-- Mensaje de éxito --}}
                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Botones superiores --}}
                <div class="flex space-x-4 mb-4">
                    <a href="{{ route('profesor.ova.create') }}"
                       class="bg-blue-500 hover:bg-blue-600 text-black px-4 py-2 rounded">
                       + Crear nuevo OVA
                    </a>
                    <a href="{{ route('profesor.ova.import') }}"
                       class="bg-orange-500 hover:bg-orange-600 text-black px-4 py-2 rounded">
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
                        <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded">
                            Buscar
                        </button>
                        @if($searchTag)
                            <a href="{{ route('profesor.ova.index') }}" class="text-gray-600 hover:text-gray-800 underline">
                                Limpiar
                            </a>
                        @endif
                    </form>
                    @if($allTags)
                        <div class="mt-2 text-sm text-gray-600">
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
                    <table class="w-full border border-gray-200 mt-4">
                        <thead class="bg-primary-600 text-white">
                            <tr>
                                <th class="border px-4 py-2">Módulo</th>
                                <th class="border px-4 py-2">Título</th>
                                <th class="border px-4 py-2">Tags</th>
                                <th class="border px-4 py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ovas as $ova)
                                <tr>
                                    <td class="border px-4 py-2">{{ $ova->numero_modulo }}</td>
                                    <td class="border px-4 py-2">{{ $ova->titulo }}</td>
                                    <td class="border px-4 py-2">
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
                                    <td class="border px-4 py-2 space-x-2">
                                        {{-- Ver --}}
                                        <a href="{{ route('profesor.ova.show', $ova->id) }}"
                                           class="text-green-600 hover:underline"
                                           target="_blank" rel="noopener noreferrer">Ver</a>
                                        |
                                        {{-- Vista de Estudiante --}}
                                        <a href="{{ route('profesor.ova.vistaEstudiante', $ova->id) }}" 
                                           class="text-purple-600 hover:underline"
                                           target="_blank" rel="noopener noreferrer">Vista de Estudiante</a>
                                        |
                                        {{-- Exportar JSON --}}
                                        <a href="{{ route('profesor.ova.export', $ova->id) }}" 
                                           class="text-orange-600 hover:underline">Exportar JSON</a>
                                        |
                                        {{-- Exportar HTML+ZIP --}}
                                        <a href="{{ route('profesor.ova.exportHtml', $ova->id) }}" 
                                           class="text-indigo-600 hover:underline">Exportar HTML</a>
                                        |
                                        {{-- Exportar SCORM --}}
                                        <a href="{{ route('profesor.ova.exportScorm', $ova->id) }}" 
                                           class="text-purple-600 hover:underline">Exportar SCORM</a>
                                        |
                                        {{-- Editar --}}
                                        <a href="{{ route('profesor.ova.edit', $ova->id) }}"
                                           class="text-blue-600 hover:underline">Editar</a>
                                        |
                                        {{-- Eliminar --}}
                                        <form action="{{ route('profesor.ova.destroy', $ova->id) }}" method="POST" class="inline">
                                             @csrf
                                             @method('DELETE')
                                             <button type="submit" class="text-red-600 hover:underline">
                                                 Eliminar
                                             </button>
                                         </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-600 mt-4">No hay OVAs creados aún.</p>
                @endif

            </div>
        </main>
    </div>
</x-app-layout>
