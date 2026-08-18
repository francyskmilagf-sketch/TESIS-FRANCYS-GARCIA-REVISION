<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">{{ $foroTema->titulo }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('estudiante.foro') }}" class="btn-secondary">&larr; Volver al foro</a>
            </div>

            <div class="bg-white shadow rounded-xl p-6 mb-6">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-2xl font-bold font-sans">{{ $foroTema->titulo }}</h3>
                        <div class="mt-1 flex items-center gap-4 text-sm text-gray-900 font-sans">
                            <span>Por {{ $foroTema->user->name }}</span>
                            <span>{{ $foroTema->created_at->format('d/m/Y H:i') }}</span>
                            @if($foroTema->cerrado)
                                <span class="px-2 py-0.5 text-xs font-semibold bg-red-100 text-red-700 rounded-full">Cerrado</span>
                            @endif
                        </div>
                    </div>
                    @if($foroTema->user_id === auth()->id())
                        <div class="flex gap-2">
                            <a href="{{ route('estudiante.foro.edit', $foroTema) }}" class="btn-secondary text-sm px-3 py-1">Editar</a>
                            <form action="{{ route('estudiante.foro.destroy', $foroTema) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger text-sm px-3 py-1"
                                    onclick="return confirm('¿Eliminar este tema permanentemente?')">Eliminar</button>
                            </form>
                        </div>
                    @endif
                </div>
                <div class="mt-4 text-gray-900 font-sans whitespace-pre-line">{{ $foroTema->contenido }}</div>

                @if($foroTema->cerrado && $foroTema->conclusion)
                    <div class="mt-4 p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                        <h5 class="font-semibold text-yellow-800 font-sans">Conclusión</h5>
                        <p class="mt-1 text-gray-900 font-sans">{{ $foroTema->conclusion }}</p>
                    </div>
                @endif
            </div>

            <div class="space-y-4 mb-6">
                <h4 class="text-lg font-semibold font-sans">Respuestas ({{ $foroTema->respuestas->count() }})</h4>

                @forelse($foroTema->respuestas as $respuesta)
                    <div class="bg-white shadow rounded-xl p-5">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-2 text-sm text-gray-900 font-sans">
                                <strong>{{ $respuesta->user->name }}</strong>
                                <span>{{ $respuesta->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            @if($respuesta->user_id === auth()->id())
                                <form action="{{ route('estudiante.foro.respuestas.destroy', [$foroTema, $respuesta]) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-red-700 hover:bg-red-200"
                                        onclick="return confirm('¿Eliminar tu respuesta?')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                        <p class="mt-2 text-gray-900 font-sans whitespace-pre-line">{{ $respuesta->contenido }}</p>
                    </div>
                @empty
                    <p class="text-gray-900 font-sans">No hay respuestas aún. ¡Sé el primero en responder!</p>
                @endforelse
            </div>

            @if(!$foroTema->cerrado)
                <div class="bg-white shadow rounded-xl p-6">
                    <h5 class="text-lg font-semibold mb-4 font-sans">Escribir una respuesta</h5>
                    <form action="{{ route('estudiante.foro.respuestas.store', $foroTema) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <textarea name="contenido" id="contenido" rows="4"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary-500 focus:border-primary-500 font-sans"
                                placeholder="Escribe tu respuesta aquí..." required></textarea>
                            @error('contenido')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn-primary">Publicar respuesta</button>
                    </form>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
