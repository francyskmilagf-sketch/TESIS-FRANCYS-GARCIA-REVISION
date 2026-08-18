<x-ova-layout :ova="$ova" :progreso="$progreso" title="Comparativa de Resultados">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="mb-6">
                <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                    <a href="{{ route('estudiante.ova.show', $ova->id) }}"
                       class="hover:text-primary-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        {{ $ova->titulo }}
                    </a>
                    <span class="text-gray-400">/</span>
                    <span class="text-gray-900 font-medium">Comparativa de Resultados</span>
                </nav>
            </div>

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">{{ session('error') }}</div>
            @endif

            <h1 class="text-3xl font-bold text-gray-900 tracking-wider mb-8">Comparativa de Resultados</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                {{-- Pre-test card --}}
                <div class="border-2 rounded-xl p-6 {{ $resultadoPre ? 'border-blue-200 bg-blue-50' : 'border-gray-200 bg-gray-50' }}">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-full {{ $resultadoPre ? 'bg-blue-100' : 'bg-gray-100' }} flex items-center justify-center">
                            <svg class="w-6 h-6 {{ $resultadoPre ? 'text-blue-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Pre-test</h3>
                            <p class="text-sm text-gray-500">Conocimientos previos</p>
                        </div>
                    </div>
                    @if($resultadoPre)
                        <div class="text-center py-4">
                            <div class="text-5xl font-bold {{ $pctPre >= 70 ? 'text-green-600' : ($pctPre >= 40 ? 'text-amber-600' : 'text-red-600') }}">
                                {{ $pctPre }}%
                            </div>
                            <p class="text-base text-gray-600 mt-2">
                                {{ $resultadoPre->puntaje }} / {{ $resultadoPre->total }} respuestas correctas
                            </p>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-gray-400 text-lg">No realizado</p>
                            <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'pre']) }}"
                               class="btn-primary mt-3 inline-block">Ir al Pre-test</a>
                        </div>
                    @endif
                </div>

                {{-- Post-test card --}}
                <div class="border-2 rounded-xl p-6 {{ $resultadoPost ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-gray-50' }}">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-full {{ $resultadoPost ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center">
                            <svg class="w-6 h-6 {{ $resultadoPost ? 'text-green-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Post-test</h3>
                            <p class="text-sm text-gray-500">Conocimientos adquiridos</p>
                        </div>
                    </div>
                    @if($resultadoPost)
                        <div class="text-center py-4">
                            <div class="text-5xl font-bold {{ $pctPost >= 70 ? 'text-green-600' : ($pctPost >= 40 ? 'text-amber-600' : 'text-red-600') }}">
                                {{ $pctPost }}%
                            </div>
                            <p class="text-base text-gray-600 mt-2">
                                {{ $resultadoPost->puntaje }} / {{ $resultadoPost->total }} respuestas correctas
                            </p>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-gray-400 text-lg">No realizado</p>
                            <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'post']) }}"
                               class="btn-primary mt-3 inline-block">Ir al Post-test</a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Diferencia / mejora --}}
            @if($diferencia !== null)
            <div class="bg-gradient-to-r from-primary-50 to-purple-50 rounded-xl border border-primary-200 p-8 text-center">
                <div class="text-6xl mb-4">{{ $diferencia > 0 ? '🎉' : ($diferencia < 0 ? '💪' : '👏') }}</div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">
                    @if($diferencia > 0)
                        ¡Mejoraste un {{ $diferencia }}%!
                    @elseif($diferencia < 0)
                        Tu puntaje bajó {{ abs($diferencia) }}%. ¡Sigue practicando!
                    @else
                        Mantuviste el mismo puntaje. ¡Consistente!
                    @endif
                </h2>
                <p class="text-black text-base mt-2">
                    Pre-test: <strong>{{ $pctPre }}%</strong> &rarr; Post-test: <strong>{{ $pctPost }}%</strong>
                </p>
                <div class="mt-6 flex justify-center gap-4">
                    <a href="{{ route('estudiante.ova.show', $ova->id) }}"
                       class="btn-primary">Volver al OVA</a>
                    @if($resultadoPre)
                    <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'pre']) }}"
                       class="btn-secondary">Ver Pre-test</a>
                    @endif
                    @if($resultadoPost)
                    <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'post']) }}"
                       class="btn-secondary">Ver Post-test</a>
                    @endif
                </div>
            </div>
            @else
            <div class="text-center py-8">
                <p class="text-gray-500 text-lg">Completa ambas evaluaciones para ver tu progreso.</p>
                <div class="mt-6 flex justify-center gap-4">
                    @if(!$resultadoPre)
                    <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'pre']) }}"
                       class="btn-primary">Comenzar Pre-test</a>
                    @endif
                    @if(!$resultadoPost)
                    <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'post']) }}"
                       class="btn-primary">Comenzar Post-test</a>
                    @endif
                    <a href="{{ route('estudiante.ova.show', $ova->id) }}"
                       class="btn-secondary">Volver</a>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-ova-layout>