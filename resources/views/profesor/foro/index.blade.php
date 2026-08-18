<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">Foro</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded p-6 mb-6">
                <h3 class="text-xl font-bold font-sans">Foro de Discusión</h3>
                <p class="mt-2 text-gray-900 font-sans">
                    Espacio para la comunicación asincrónica entre profesores y estudiantes.
                </p>
            </div>

            @if($reglas)
                <div class="bg-primary-50 border-l-4 border-primary-600 rounded-lg p-4 mb-6">
                    <div class="flex items-center justify-between">
                        <h4 class="font-semibold text-primary-800 font-sans">Reglas del Foro</h4>
                        <a href="{{ route('profesor.foro.config') }}" class="text-sm text-primary-600 hover:underline font-sans">Editar reglas</a>
                    </div>
                    <div class="mt-2 text-sm text-gray-900 font-sans whitespace-pre-line">{{ $reglas }}</div>
                </div>
            @endif

            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold font-sans">Temas de Discusión</h3>
                <a href="{{ route('profesor.foro.create') }}" class="btn-primary">
                    + Nuevo Tema
                </a>
            </div>

            @if($temas->count() > 0)
                <div class="space-y-4">
                    @foreach($temas as $tema)
                        <div class="bg-white shadow rounded p-5">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3">
                                        <h4 class="font-semibold text-lg font-sans">{{ $tema->titulo }}</h4>
                                        @if($tema->cerrado)
                                            <span class="px-2 py-0.5 text-xs font-semibold bg-red-100 text-red-700 rounded-full">Cerrado</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 flex items-center gap-4 text-sm text-gray-900 font-sans">
                                        <span>Por {{ $tema->user->name }}</span>
                                        <span>{{ $tema->created_at->diffForHumans() }}</span>
                                        <span>{{ $tema->respuestas_count }} respuesta(s)</span>
                                        @if($tema->updated_at)
                                            <span>Última actividad {{ $tema->updated_at->diffForHumans() }}</span>
                                        @endif
                                    </div>
                                    <p class="mt-2 text-gray-900 font-sans">{{ Str::limit($tema->contenido, 200) }}</p>
                                </div>
                            </div>
                            <div class="mt-3 flex gap-2">
                                <a href="{{ route('profesor.foro.show', $tema) }}" class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-primary-700 hover:bg-primary-200">Ver tema</a>
                                <a href="{{ route('profesor.foro.edit', $tema) }}" class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-gray-600 hover:bg-gray-200">Editar</a>
                                @if(!$tema->cerrado)
                                    <form action="{{ route('profesor.foro.cerrar', $tema) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-amber-600 hover:bg-amber-200"
                                            onclick="return confirm('¿Cerrar este tema? Se solicitará una conclusión.')">
                                            Cerrar
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('profesor.foro.destroy', $tema) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-red-700 hover:bg-red-200"
                                        onclick="return confirm('¿Eliminar este tema? Todas sus respuestas se borrarán.')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white shadow rounded p-6 text-center">
                    <p class="text-gray-900 font-sans">No hay temas de discusión aún. ¡Sé el primero en crear uno!</p>
                </div>
            @endif

    </div>
</x-app-layout>
