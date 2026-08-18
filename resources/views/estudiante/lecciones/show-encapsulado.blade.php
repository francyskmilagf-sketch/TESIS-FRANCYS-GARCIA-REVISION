<x-ova-layout :ova="$ova" :progreso="$progreso" :title="'Lección: ' . $leccion->titulo">
    <div class="max-w-7xl mx-auto">
        <!-- Breadcrumb -->
        <div class="mb-6">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ ($modo ?? 'estudiante') === 'profesor' ? route('profesor.ova.vistaEstudiante', $ova->id) : route('estudiante.ova.show', $ova->id) }}" class="hover:text-primary-600 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    {{ $ova->titulo }}
                </a>
                <span class="text-gray-400">/</span>
                <span class="text-gray-900 font-medium">{{ $leccion->titulo }}</span>
            </nav>
        </div>

        <!-- Objetivo de la lección -->
        @if($leccion->objetivo)
        <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-lg p-6 mb-6">
            <div class="flex items-center space-x-2 mb-3">
                <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                <h3 class="text-xl font-semibold text-yellow-800">Objetivo de la Lección</h3>
            </div>
            <div class="text-gray-700 leading-relaxed">
                {!! nl2br(e($leccion->objetivo)) !!}
            </div>
        </div>
        @endif

        <!-- Introducción -->
        @if($leccion->introduccion)
        <div class="bg-blue-50 border-l-4 border-blue-400 rounded-lg p-6 mb-6">
            <div class="flex items-center space-x-2 mb-3">
                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <h3 class="text-xl font-semibold text-blue-800">Introducción</h3>
            </div>
            <div class="text-gray-700 leading-relaxed">
                {!! nl2br(e($leccion->introduccion)) !!}
            </div>
        </div>
        @endif

        <!-- Bloques de contenido -->
        @if(!empty($leccion->bloques) && is_array($leccion->bloques))
            @foreach($leccion->bloques as $index => $bloque)
                @php
                    $tipo = $bloque['tipo'] ?? 'contenido';
                    $contenido = $bloque['contenido'] ?? '';
                @endphp

                @if($tipo === 'contenido')
                <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
                    <div class="flex items-center space-x-2 mb-3">
                        <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h3 class="text-xl font-semibold text-purple-800">Contenido</h3>
                    </div>
                    <div class="text-gray-800 leading-relaxed mt-2">
                        @if(str_contains($contenido, '<'))
                            <div class="prose prose-lg max-w-none">{!! $contenido !!}</div>
                        @else
                            {!! nl2br(e($contenido)) !!}
                        @endif
                    </div>
                </div>
                @elseif($tipo === 'imagen')
                <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
                    <img src="{{ asset('storage/' . $bloque['url']) }}"
                         alt="{{ $bloque['alt'] ?? '' }}"
                         class="rounded-lg max-w-full mx-auto shadow-md">
                    @if(!empty($bloque['alt']))
                    <p class="text-sm text-gray-500 text-center mt-2">{{ $bloque['alt'] }}</p>
                    @endif
                </div>
                @elseif($tipo === 'video')
                <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
                    <div class="aspect-video relative">
                        {!! App\Helpers\VideoHelper::fixEmbed($bloque['embed'] ?? '') !!}
                    </div>
                    @if(!empty($bloque['descripcion']))
                    <p class="text-sm text-gray-500 text-center mt-2">{{ $bloque['descripcion'] }}</p>
                    @endif
                    @if(!empty($bloque['url']))
                    <p class="text-sm text-gray-500 mt-2 text-center">
                        <a href="{{ $bloque['url'] }}" target="_blank" rel="noopener" class="text-primary-600 hover:underline">
                            Ver en {{ str_contains($bloque['url'] ?? '', 'youtube') ? 'YouTube' : 'Vimeo' }}
                        </a>
                    </p>
                    @endif
                </div>
                @elseif($tipo === 'actividad')
                <div class="bg-green-50 rounded-2xl shadow-md p-6 mb-6">
                    <div class="flex items-center space-x-2 mb-3">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.993 1.993 0 01-1.743-1.354l-.647-.647A2.001 2.001 0 005.999 8H5"/>
                        </svg>
                        <h3 class="text-xl font-semibold text-green-800">Actividad de Refuerzo</h3>
                    </div>
                    <div class="text-gray-700 leading-relaxed mb-4">
                        {!! nl2br(e($contenido)) !!}
                    </div>
                </div>
                @endif
            @endforeach
        @endif

        <!-- Actividades de Refuerzo -->
        @if($leccion->actividadesRefuerzo && $leccion->actividadesRefuerzo->count())
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl shadow-lg p-8 mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Actividades de Refuerzo
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($leccion->actividadesRefuerzo as $actividad)
                <a href="{{ ($modo ?? 'estudiante') === 'profesor' ? route('profesor.ova.lecciones.actividad.preview', ['ova' => $ova->id, 'leccion' => $leccion->id, 'actividad' => $actividad->id]) : route('estudiante.lecciones.actividad', ['leccion' => $leccion->id, 'actividad' => $actividad->id]) }}"
                   class="block p-5 bg-white rounded-xl border-2 border-green-200 hover:border-green-500 hover:shadow-lg transition-all duration-200 group">
                    <div class="flex items-center gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                            @switch($actividad->subtipo)
                                @case('quiz')
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                    @break
                                @case('sopa')
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                    </svg>
                                    @break
                                @case('memoria')
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                                    </svg>
                                    @break
                                @case('crucigrama')
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 4v16m0-16h6m-6 16h6m-6-16h6m-6 16h6"/>
                                    </svg>
                                    @break
                                @case('dragdrop')
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                    </svg>
                                    @break
                                @default
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    </svg>
                            @endswitch
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 group-hover:text-green-700">{{ $actividad->titulo }}</h3>
                            <p class="text-base text-gray-500 capitalize">{{ $actividad->subtipo }}</p>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Autoevaluación -->
        @php
        $autoeval = $leccion->autoevaluacionRelacion;
        @endphp

        @if($autoeval && $autoeval->preguntas && $autoeval->preguntas->count())
        <div class="bg-gradient-to-r from-yellow-50 to-amber-50 rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Autoevaluación
            </h2>

            <div class="bg-white rounded-xl border-2 border-yellow-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-900 text-lg">{{ $autoeval->titulo ?? 'Evaluación de la Lección' }}</h3>
                        <p class="text-gray-500 mt-1">{{ $autoeval->preguntas->count() }} preguntas</p>
                    </div>
                    <a href="{{ ($modo ?? 'estudiante') === 'profesor' ? route('profesor.leccion.autoevaluacion', $leccion->id) : route('estudiante.lecciones.autoevaluacion', $leccion->id) }}"
                       class="btn-primary">
                        <span>Realizar Evaluación</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</x-ova-layout>