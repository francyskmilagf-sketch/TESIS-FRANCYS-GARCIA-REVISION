<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">Repositorio de Materiales</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold">Repositorio de libros y materiales</h3>
                    <p class="mt-1 text-gray-600">Sube y gestiona documentos (PDF, Word, PPT) para tus estudiantes.</p>
                </div>
                <a href="{{ route('profesor.repositorio.create') }}" class="btn-primary">
                    + Agregar nuevo recurso
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                <div class="bg-primary-50 rounded-lg p-3 text-center">
                    <p class="text-2xl font-bold text-primary-600">{{ $totalArchivos }}</p>
                    <p class="text-sm text-gray-600">Total</p>
                </div>
                <div class="bg-red-50 rounded-lg p-3 text-center">
                    <p class="text-2xl font-bold text-red-600">{{ $totalPdf }}</p>
                    <p class="text-sm text-gray-600">PDF</p>
                </div>
                <div class="bg-blue-50 rounded-lg p-3 text-center">
                    <p class="text-2xl font-bold text-blue-600">{{ $totalWord }}</p>
                    <p class="text-sm text-gray-600">Word</p>
                </div>
                <div class="bg-orange-50 rounded-lg p-3 text-center">
                    <p class="text-2xl font-bold text-orange-600">{{ $totalPpt }}</p>
                    <p class="text-sm text-gray-600">PPT</p>
                </div>
            </div>

            <div class="h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent my-6"></div>

            <form method="GET" action="{{ route('profesor.repositorio.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="busqueda" placeholder="Buscar por título o descripción..."
                       value="{{ $busqueda ?? '' }}"
                       class="w-full md:w-60 rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">

                <select name="categoria"
                        class="rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                    <option value="">Todas las categorías</option>
                    @foreach ($categorias as $cat)
                        <option value="{{ $cat }}" @selected(($categoriaFiltro ?? '') === $cat)>{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn-secondary text-sm px-3 py-1">Filtrar</button>

                @if ($busqueda || $categoriaFiltro)
                    <a href="{{ route('profesor.repositorio.index') }}" class="btn-secondary text-sm px-3 py-1">Limpiar</a>
                @endif
            </form>

            @if ($archivos->isEmpty())
                <div class="mt-6">
                    <x-empty-state icon="book" title="No hay archivos en el repositorio." />
                </div>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table id="repositorioTable" class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-800">Archivo</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-800">Categoría</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-800">Tipo</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-800">Peso</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-800">Subido por</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-800">Fecha</th>
                                <th class="px-3 py-3 text-center text-xs font-semibold text-gray-800">Descargas</th>
                                <th class="px-3 py-3 text-left text-xs font-semibold text-gray-800">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($archivos as $archivo)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-3">
                                        <div class="flex items-center gap-3">
                                            {!! $archivo->icono !!}
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $archivo->titulo }}</p>
                                                @if ($archivo->descripcion)
                                                    <p class="text-sm text-gray-500 truncate max-w-xs">{{ $archivo->descripcion }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3">
                                        @if ($archivo->categoria)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @switch($archivo->categoria)
                                                    @case('libro') bg-yellow-100 text-yellow-800 @break
                                                    @case('guía') bg-green-100 text-green-800 @break
                                                    @case('presentación') bg-purple-100 text-purple-800 @break
                                                    @case('artículo') bg-blue-100 text-blue-800 @break
                                                    @default bg-gray-100 text-gray-800
                                                @endswitch">
                                                {{ ucfirst($archivo->categoria) }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium uppercase
                                            @if(in_array($archivo->tipo_archivo, ['pdf'])) bg-red-100 text-red-800
                                            @elseif(in_array($archivo->tipo_archivo, ['doc', 'docx'])) bg-blue-100 text-blue-800
                                            @else bg-orange-100 text-orange-800
                                            @endif">
                                            {{ $archivo->tipo_archivo }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-sm text-gray-600">{{ $archivo->peso_formateado }}</td>
                                    <td class="px-3 py-3 text-sm text-gray-600">{{ $archivo->user->name }}</td>
                                    <td class="px-3 py-3 text-sm text-gray-600">{{ $archivo->created_at->format('d/m/Y') }}</td>
                                    <td class="px-3 py-3 text-center text-sm text-gray-600">{{ $archivo->descargas }}</td>
                                    <td class="px-3 py-3">
                                        <div class="flex gap-2">
                                            @if ($archivo->tipo_archivo === 'pdf')
                                                <a href="{{ route('profesor.repositorio.preview', $archivo) }}"
                                                   class="inline-flex items-center justify-center rounded font-semibold text-xs px-2 py-1 text-primary-700 hover:bg-primary-200">Ver</a>
                                            @endif
                                            <a href="{{ route('profesor.repositorio.download', $archivo) }}"
                                               class="inline-flex items-center justify-center rounded font-semibold text-xs px-2 py-1 text-green-700 hover:bg-green-200">Descargar</a>
                                            <a href="{{ route('profesor.repositorio.edit', $archivo) }}"
                                               class="inline-flex items-center justify-center rounded font-semibold text-xs px-2 py-1 text-gray-600 hover:bg-gray-200">Editar</a>
                                            <form action="{{ route('profesor.repositorio.destroy', $archivo) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Eliminar este archivo? Se borrará permanentemente.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center rounded font-semibold text-xs px-2 py-1 text-red-700 hover:bg-red-200">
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
            @endif

    </div>
</x-app-layout>
