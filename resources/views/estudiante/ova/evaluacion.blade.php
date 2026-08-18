<x-ova-layout :ova="$ova" :progreso="$progreso" :title="$evaluacion->titulo">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="mb-6">
                <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                    <a href="{{ ($modo ?? 'estudiante') === 'profesor' ? route('profesor.ova.vistaEstudiante', $ova->id) : route('estudiante.ova.show', $ova->id) }}"
                       class="hover:text-primary-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        {{ $ova->titulo }}
                    </a>
                    <span class="text-gray-400">/</span>
                    <span class="text-gray-900 font-medium">{{ $evaluacion->titulo }}</span>
                </nav>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">{{ session('error') }}</div>
            @endif

            @if($respondido)
                <div class="text-center py-8">
                    <div class="text-6xl mb-4">✅</div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Evaluación completada</h2>
                    <p class="text-lg text-gray-600 mb-2">Tu puntuación: <strong class="text-primary-600">{{ $puntaje }} / {{ $total }}</strong></p>
                    <p class="text-base text-gray-500">{{ round(($puntaje / max($total, 1)) * 100) }}% de respuestas correctas</p>
                    <a href="{{ ($modo ?? 'estudiante') === 'profesor' ? route('profesor.ova.vistaEstudiante', $ova->id) : route('estudiante.ova.show', $ova->id) }}"
                       class="btn-primary mt-6 inline-block">Volver al OVA</a>
                </div>
            @elseif($evaluacion->preguntas->isEmpty())
                <div class="text-center py-8">
                    <p class="text-gray-500 text-lg">Esta evaluación no tiene preguntas aún.</p>
                    <a href="{{ ($modo ?? 'estudiante') === 'profesor' ? route('profesor.ova.vistaEstudiante', $ova->id) : route('estudiante.ova.show', $ova->id) }}"
                       class="btn-secondary mt-4 inline-block">Volver</a>
                </div>
            @else
                <form id="evaluacion-form" method="POST" action="{{ route('estudiante.ova.evaluacion.responder', [$ova->id, $tipo]) }}">
                    @csrf
                    <input type="hidden" name="evaluacion_id" value="{{ $evaluacion->id }}">

                    <div id="preguntas-evaluacion" class="space-y-6">
                        @foreach($evaluacion->preguntas as $pIndex => $pregunta)
                            <div class="pregunta-block border border-gray-200 rounded-lg p-5">
                                <p class="font-semibold text-gray-900 mb-3">
                                    {{ $pIndex + 1 }}. {{ $pregunta->pregunta }}
                                </p>
                                <div class="space-y-2">
                                    @foreach($pregunta->opciones as $oIndex => $opcion)
                                        <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                                            <input type="radio"
                                                   name="respuestas[{{ $pregunta->id }}]"
                                                   value="{{ $oIndex }}"
                                                   class="w-4 h-4 text-primary-600"
                                                   required>
                                            <span class="text-gray-700">{{ $opcion->texto }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        <button type="submit" class="btn-primary w-full text-lg py-3">
                            Enviar respuestas
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-ova-layout>
