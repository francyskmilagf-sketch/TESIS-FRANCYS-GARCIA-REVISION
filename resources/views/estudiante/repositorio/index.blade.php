<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Repositorio de Materiales</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-6 bg-white shadow rounded p-6">
                <h3 class="text-xl font-bold">Repositorio de libros y materiales</h3>
                <p class="mt-2 text-gray-700">
                    Aquí podrás consultar libros y recursos relacionados con los OVA.
                    Esta sección es para referencia de los estudiantes.
                </p>
            </div>

            @if ($archivos->isEmpty())
                <div class="bg-white shadow rounded p-6 text-center text-gray-500">
                    No hay materiales disponibles en el repositorio.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($archivos as $archivo)
                        <div class="bg-white shadow rounded p-4 flex flex-col justify-between">
                            <div>
                                <div class="flex items-start gap-3">
                                    {!! $archivo->icono !!}
                                    <div class="min-w-0 flex-1">
                                        <h4 class="font-semibold text-lg truncate">{{ $archivo->titulo }}</h4>
                                        @if ($archivo->descripcion)
                                            <p class="text-gray-600 text-sm mt-1 line-clamp-2">{{ $archivo->descripcion }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="mt-3 flex items-center gap-3 text-xs text-gray-500">
                                    @if ($archivo->categoria)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                            @switch($archivo->categoria)
                                                @case('libro') bg-yellow-100 text-yellow-800 @break
                                                @case('guía') bg-green-100 text-green-800 @break
                                                @case('presentación') bg-purple-100 text-purple-800 @break
                                                @case('artículo') bg-blue-100 text-blue-800 @break
                                                @default bg-gray-100 text-gray-800
                                            @endswitch">
                                            {{ ucfirst($archivo->categoria) }}
                                        </span>
                                    @endif
                                    <span>{{ $archivo->tipo_archivo }}, {{ $archivo->peso_formateado }}</span>
                                    <span>{{ $archivo->created_at->format('d/m/Y') }}</span>
                                    <span class="text-gray-400">·</span>
                                    <span>{{ $archivo->descargas }} descargas</span>
                                </div>
                            </div>
                            <div class="mt-4 flex gap-2">
                                @if ($archivo->tipo_archivo === 'pdf')
                                    <a href="{{ route('estudiante.repositorio.preview', $archivo) }}"
                                       class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-primary-700 hover:bg-primary-200">
                                        Ver
                                    </a>
                                @endif
                                <a href="{{ route('estudiante.repositorio.download', $archivo) }}"
                                   class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-green-700 hover:bg-green-200">
                                    Descargar
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

    </div>
</x-app-layout>
