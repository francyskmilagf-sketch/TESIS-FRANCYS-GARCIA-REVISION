<x-ova-layout :ova="$ova" :progreso="$progreso">
    <x-slot name="title">OVA: {{ $ova->titulo }}</x-slot>

    <style>
    [id^="seccion-"] { scroll-margin-top: 96px; }
    .lesson-section { display: none; }
    .sidebar-link.active { background-color: #ede5ff; color: #5a00e6; border-color: #6600FF; }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    {{-- ===================== OVA OVERVIEW ===================== --}}
    <div id="ova-overview">
    @component('components.ova-runtime.sidebar-global', ['ova' => $ova, 'archivosRepositorio' => $archivosRepositorio ?? collect()])
        <div class="flex-1 space-y-8">
        <!-- Información del OVA -->
        <div id="seccion-inicio" class="bg-white rounded-2xl shadow-lg p-8">
            <div class="flex items-start justify-between mb-6">
                <div>
                    @if($ova->numero_modulo)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-800 mb-2">
                        Módulo {{ $ova->numero_modulo }}
                    </span>
                    @endif
                    <h1 class="text-3xl font-bold text-gray-900 tracking-wider">{{ $ova->titulo }}</h1>
                </div>
                <div class="text-right">
                    <span class="text-sm text-gray-500">Progreso</span>
                    <div class="text-3xl font-bold text-primary-600">{{ $progreso }}%</div>
                </div>
            </div>

            @if($ova->descripcion)
            <p class="text-black text-lg mb-6">{{ $ova->descripcion }}</p>
            @endif

            <!-- Barra de progreso -->
            <div class="mb-6">
                <div class="w-full bg-gray-200 rounded-full h-4">
                    <div class="h-4 rounded-full transition-all duration-1000" data-width="{{ $progreso }}" style="width:0%;background:linear-gradient(to right,var(--sc-clr,#6600FF),var(--sc-drk,#5200CC))"></div>
                </div>
                @php $d = $ova->desgloseProgreso(auth()->id()); @endphp
                <div class="flex flex-wrap gap-x-4 gap-y-1 mt-2 text-xs text-gray-600">
                    <span>Pre-test: {{ $d['pre_test'] ? '✓' : '⬜' }} {{ $d['pre_test'] }}%</span>
                    <span>Lecciones: {{ $d['lecciones_completas'] }}/{{ $d['total_lecciones'] }} {{ $d['lecciones_pct'] }}%</span>
                    <span>Post-test: {{ $d['post_test'] ? '✓' : '⬜' }} {{ $d['post_test'] }}%</span>
                    <span class="font-semibold text-gray-900">Total: {{ $progreso }}%</span>
                </div>
            </div>

            <!-- Guía del OVA -->
            @if($ova->guia)
            <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span class="font-semibold text-blue-800">Guía del Módulo</span>
                </div>
                <a href="{{ route('estudiante.ova.guia.show', $ova->id) }}" class="text-blue-600 hover:text-blue-800 text-sm underline">
                    Ver guía: {{ $ova->guia->titulo ?? 'Descargar' }}
                </a>
            </div>
            @endif

        </div>

        <!-- Propósito de Formación -->
        @if($ova->proposito)
        <div id="seccion-proposito" class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-3 tracking-wider">
                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Propósito de Formación
            </h2>
            <div class="text-black leading-relaxed whitespace-pre-line">
                {{ $ova->proposito }}
            </div>
        </div>
        @endif

        {{-- Pre-test CTA --}}
        @php
            $preEvaluacion = $ova->evaluaciones->where('tipo', 'pre')->first();
            $postEvaluacion = $ova->evaluaciones->where('tipo', 'post')->first();
            $todasLeccionesCompletas = $d['total_lecciones'] > 0 && $d['lecciones_completas'] >= $d['total_lecciones'];
        @endphp

        @if($preEvaluacion)
        <div id="seccion-pretest" class="bg-white rounded-2xl shadow-lg p-8 border-l-4 {{ $d['pre_test_completado'] ? 'border-green-500' : 'border-amber-500' }}">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full {{ $d['pre_test_completado'] ? 'bg-green-100' : 'bg-amber-100' }} flex items-center justify-center">
                        @if($d['pre_test_completado'])
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        @else
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $preEvaluacion->titulo ?? 'Pre-test' }}</h3>
                        <p class="text-black text-base mt-1">
                            @if($d['pre_test_completado'])
                                Completado — <strong>{{ round(($puntajePre ?? 0) / max($totalPre ?? 1, 1) * 100) }}%</strong> de aciertos.
                            @else
                                Evalúa tus conocimientos antes de comenzar las lecciones.
                                @if(!$todasLeccionesCompletas) Es recomendable realizarlo primero. @endif
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    @if($d['pre_test_completado'])
                    <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'pre']) }}"
                       class="btn-success text-sm px-3 py-1.5">Ver resultados</a>
                    @else
                    <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'pre']) }}"
                       class="btn-primary">Comenzar Pre-test</a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Lecciones -->
        <div id="seccion-lecciones" class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3 tracking-wider">
                <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Lecciones
            </h2>

            @if($ova->lecciones->count() > 0)
            <div id="leccion-list" class="space-y-4">
                @foreach($ova->lecciones as $index => $leccion)
                <div class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition-shadow duration-200 {{ $preEvaluacion && !$d['pre_test_completado'] ? 'opacity-60' : '' }}">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
                                <span class="text-primary-700 font-bold">{{ $index + 1 }}</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 text-lg">{{ $leccion->titulo }}</h3>
                                @if($leccion->objetivo)
                                <p class="text-base text-gray-500 mt-1">{{ Str::limit($leccion->objetivo, 100) }}</p>
                                @endif
                            </div>
                        </div>
                        @if($preEvaluacion && !$d['pre_test_completado'])
                        <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'pre']) }}"
                           class="btn-secondary text-sm px-3 py-1.5 whitespace-nowrap">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <span>Completar Pre-test primero</span>
                        </a>
                        @else
                        <a onclick="showLesson({{ $leccion->id }})" href="javascript:void(0)"
                           class="btn-primary">
                            <span>Comenzar</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <p class="text-gray-500 text-lg">Este OVA aún no tiene lecciones</p>
            </div>
            @endif
        </div>

        {{-- Post-test CTA --}}
        @if($postEvaluacion)
        <div id="seccion-postest" class="bg-white rounded-2xl shadow-lg p-8 border-l-4 {{ $d['post_test_completado'] ? 'border-green-500' : ($todasLeccionesCompletas ? 'border-amber-500' : 'border-gray-200') }}">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full {{ $d['post_test_completado'] ? 'bg-green-100' : ($todasLeccionesCompletas ? 'bg-amber-100' : 'bg-gray-100') }} flex items-center justify-center">
                        @if($d['post_test_completado'])
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        @else
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $postEvaluacion->titulo ?? 'Post-test' }}</h3>
                        <p class="text-black text-base mt-1">
                            @if($d['post_test_completado'])
                                Completado — <strong>{{ round(($puntajePost ?? 0) / max($totalPost ?? 1, 1) * 100) }}%</strong> de aciertos.
                                @if($d['pre_test_completado'])
                                <br><a href="{{ route('estudiante.ova.resultados', $ova->id) }}" class="text-primary-600 hover:underline font-medium">Ver comparativa Pre vs Post</a>
                                @endif
                            @elseif($todasLeccionesCompletas)
                                ¡Has completado todas las lecciones! Evalúa lo aprendido.
                            @else
                                Completa todas las lecciones para acceder al post-test.
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    @if($d['post_test_completado'])
                    <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'post']) }}"
                       class="btn-success text-sm px-3 py-1.5">Ver resultados</a>
                    @elseif($todasLeccionesCompletas)
                    <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'post']) }}"
                       class="btn-primary">Comenzar Post-test</a>
                    @else
                    <span class="text-sm text-gray-400 px-3 py-1.5">Bloqueado</span>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Glosario de Términos -->
        @if($ova->glosarioTerminos && $ova->glosarioTerminos->count() > 0)
        @php
            $terminos = $ova->glosarioTerminos->sortBy('termino')->values();
        @endphp
        <div id="seccion-glosario" class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-3 tracking-wider">
                <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Glosario de Términos
            </h2>

            <input type="text" id="glosario-search" placeholder="Buscar término..."
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg mb-4 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">

            <div id="glosario-list" class="space-y-1.5">
                @foreach($terminos as $termino)
                <div class="glosario-item border border-gray-200 rounded-lg overflow-hidden">
                    <button onclick="toggleGlosario(this)"
                            class="glosario-toggle w-full flex items-center justify-between px-4 py-3 text-left font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                        <span>{{ $termino->termino }}</span>
                        <svg class="glosario-chevron w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="glosario-definicion hidden px-4 pb-3 text-black leading-relaxed">
                        {{ $termino->definicion }}
                    </div>
                </div>
                @endforeach
            </div>

            <p id="glosario-empty" class="hidden text-center py-8 text-gray-500">
                No se encontraron términos que coincidan con tu búsqueda.
            </p>
        </div>
        @endif

        <!-- Enlaces Web -->
        @if($ova->enlacesWeb && $ova->enlacesWeb->count() > 0)
        <div id="seccion-enlaces" class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-3 tracking-wider">
                <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                </svg>
                Enlaces Web
            </h2>

            <div class="space-y-4">
                @foreach($ova->enlacesWeb->sortBy('titulo') as $enlace)
                <div class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 text-lg">{{ $enlace->titulo }}</h3>
                            @if($enlace->descripcion)
                            <p class="text-black text-base mt-1">{{ $enlace->descripcion }}</p>
                            @endif
                            <a href="{{ $enlace->url }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 mt-2 text-primary-600 hover:text-primary-700 text-sm font-medium break-all">
                                {{ $enlace->url }}
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Materiales Complementarios -->
        @if(isset($archivosRepositorio) && $archivosRepositorio->count() > 0)
        <div id="seccion-materiales" class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zM6 20V4h7v5h5v11H6z"/>
                </svg>
                Materiales Complementarios
            </h2>
            <p class="text-black text-base mb-6">Documentos y recursos de apoyo para el estudio de este OVA.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($archivosRepositorio as $archivo)
                <div class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition-shadow duration-200 flex flex-col">
                    <div class="flex items-start gap-3 mb-3">
                        {!! $archivo->icono !!}
                        <div class="min-w-0 flex-1">
                            <h4 class="font-semibold text-gray-900 truncate">{{ $archivo->titulo }}</h4>
                            @if($archivo->descripcion)
                            <p class="text-sm text-gray-500 mt-0.5 line-clamp-2">{{ $archivo->descripcion }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-gray-500 mb-3">
                        @if($archivo->categoria)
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
                        <span>{{ strtoupper($archivo->tipo_archivo) }}, {{ $archivo->peso_formateado }}</span>
                        <span>{{ $archivo->descargas }} descargas</span>
                    </div>
                    <div class="mt-auto flex gap-2">
                        @if($archivo->tipo_archivo === 'pdf')
                        <a href="{{ asset('storage/' . $archivo->archivo_path) }}" target="_blank"
                           class="btn-primary text-xs px-3 py-1.5">Ver PDF</a>
                        @endif
                        <a href="{{ asset('storage/' . $archivo->archivo_path) }}" download
                           class="btn-success text-xs px-3 py-1.5">Descargar</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Referencias Bibliográficas -->
        @if($ova->referencias && $ova->referencias->count() > 0)
        @php
            $tipos = [
                'libro' => ['label' => 'Libros', 'badge' => 'bg-blue-100 text-blue-800'],
                'articulo' => ['label' => 'Artículos', 'badge' => 'bg-green-100 text-green-800'],
                'web' => ['label' => 'Sitios Web', 'badge' => 'bg-orange-100 text-orange-800'],
                'tesis' => ['label' => 'Tesis', 'badge' => 'bg-purple-100 text-purple-800'],
            ];
            $grupos = $ova->referencias->groupBy('tipo_fuente')->sortKeys();
        @endphp
        <div id="seccion-referencias" class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-3 tracking-wider">
                <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Referencias Bibliográficas
            </h2>

            @foreach($grupos as $tipo => $items)
                @php $info = $tipos[$tipo] ?? ['label' => ucfirst($tipo), 'badge' => 'bg-gray-100 text-gray-800']; @endphp
                <div class="mb-6 last:mb-0">
                    <h3 class="text-lg font-bold text-gray-800 mb-3 pb-2 border-b border-gray-200 flex items-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $info['badge'] }}">
                            {{ $info['label'] }}
                        </span>
                        <span class="text-sm text-gray-400 font-normal">({{ $items->count() }})</span>
                    </h3>
                    <div class="space-y-3">
                        @foreach($items as $i => $ref)
                        <div class="flex items-start gap-3">
                            <span class="text-base text-gray-400 font-mono mt-0.5 w-5 flex-shrink-0 text-right">{{ $i + 1 }}.</span>
                            <p class="text-black leading-relaxed">{{ $ref->referencia_apa }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        @endif

        <!-- Modal Créditos (abierto desde el footer) -->
        @if($ova->creditos)
        <div id="creditos-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50" onclick="if(event.target===this)this.classList.add('hidden')">
            <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 p-8 relative">
                <button onclick="document.getElementById('creditos-modal').classList.add('hidden')"
                        class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2 tracking-wider">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Créditos
                </h3>
                <div class="space-y-4">
                    <div>
                        <span class="text-base font-semibold text-gray-500 block">Tesista</span>
                        <span class="text-gray-900">{{ $ova->creditos->tesista }}</span>
                    </div>
                    <div>
                        <span class="text-base font-semibold text-gray-500 block">Asesor Académico</span>
                        <span class="text-gray-900">{{ $ova->creditos->asesor_academico }}</span>
                    </div>
                    <div>
                        <span class="text-base font-semibold text-gray-500 block">Asesor de Contenido</span>
                        <span class="text-gray-900">{{ $ova->creditos->asesor_contenido }}</span>
                    </div>
                    <div>
                        <span class="text-base font-semibold text-gray-500 block">Año de Producción</span>
                        <span class="text-gray-900">{{ $ova->creditos->anio_produccion }}</span>
                    </div>
                    <div>
                        <span class="text-base font-semibold text-gray-500 block">Derechos Reservados</span>
                        <span class="text-gray-900">{{ $ova->creditos->derechos_reservados }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endif
        </div>
    @endcomponent
</div>

    {{-- ===================== LESSONS (inline, hidden by default) ===================== --}}
    @if($ova->lecciones->count() > 0)
    @php $totalLecciones = $ova->lecciones->count(); @endphp

    {{-- Sidebar Toggle (mobile) --}}
    <div id="lesson-controls" class="lg:hidden mb-4" style="display:none">
        <button onclick="document.getElementById('lesson-sidebar').classList.toggle('hidden')"
                class="btn-primary text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            Ir a lección
        </button>
    </div>

    <div id="lesson-content" class="flex gap-8" style="display:none">
        {{-- Sidebar --}}
        <div id="lesson-sidebar" class="hidden w-64 flex-shrink-0">
            <div class="sticky top-24 bg-white rounded-xl shadow-lg p-4">
                <h4 class="font-semibold text-gray-900 text-sm mb-3 uppercase tracking-wider">Lecciones</h4>
                <nav class="space-y-1">
                    @foreach($ova->lecciones as $index => $leccion)
                    <a onclick="showLesson({{ $leccion->id }})"
                       class="sidebar-link block px-3 py-2 rounded-lg text-sm border border-transparent hover:bg-primary-50 hover:text-primary-700 hover:border-primary-200 transition-all cursor-pointer">
                        <span class="font-medium">{{ $index + 1 }}.</span>
                        <span>{{ $leccion->titulo }}</span>
                    </a>
                    @endforeach
                    <a onclick="showOverview()"
                       class="sidebar-link block px-3 py-2 rounded-lg text-sm border border-transparent hover:bg-gray-100 transition-all mt-3 text-gray-500 cursor-pointer">
                        ↑ Volver al inicio
                    </a>
                </nav>
            </div>
        </div>

        {{-- Lessons Content --}}
        <div class="flex-1 space-y-10">
            @foreach($ova->lecciones as $index => $leccion)
            <section id="leccion-{{ $leccion->id }}" class="lesson-section bg-white rounded-2xl shadow-lg p-8">

                {{-- Breadcrumb / Header --}}
                <div class="mb-6">
                    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                        <a onclick="showOverview()" class="hover:text-primary-600 flex items-center gap-1 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            {{ $ova->titulo }}
                        </a>
                        <span class="text-gray-400">/</span>
                        <span class="text-gray-900 font-medium">{{ $leccion->titulo }}</span>
                    </nav>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-primary-700 font-bold text-lg">{{ $index + 1 }}</span>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 tracking-wider">{{ $leccion->titulo }}</h2>
                    </div>
                </div>

                {{-- Objective --}}
                @if($leccion->objetivo)
                <div class="bg-yellow-50 border-l-4 border-[var(--sc-clr)] rounded-lg p-6 mb-6">
                    <div class="flex items-center space-x-2 mb-3">
                        <svg class="h-6 w-6 text-[var(--sc-clr)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                        <h3 class="text-xl font-semibold text-yellow-800">Objetivo de la Lección</h3>
                    </div>
<div class="text-black leading-relaxed">{{ $leccion->objetivo }}</div>
                        </div>
                        @endif

                        {{-- Introduction --}}
                        @if($leccion->introduccion)
                        <div class="bg-blue-50 border-l-4 border-[var(--sc-clr)] rounded-lg p-6 mb-6">
                            <div class="flex items-center space-x-2 mb-3">
                                <svg class="h-6 w-6 text-[var(--sc-clr)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <h3 class="text-xl font-semibold text-blue-800">Introducción</h3>
                            </div>
                            <div class="text-black leading-relaxed">{{ $leccion->introduccion }}</div>
                </div>
                @endif

                {{-- Content blocks --}}
                @if(!empty($leccion->bloques) && is_array($leccion->bloques))
                    @foreach($leccion->bloques as $bloque)
                        @php
                            $tipo = $bloque['tipo'] ?? 'contenido';
                            $contenido = $bloque['contenido'] ?? '';
                        @endphp
                        @if($tipo === 'contenido')
                        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
                            <div class="flex items-center space-x-2 mb-3">
                                <svg class="h-6 w-6 text-[var(--sc-clr)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                        <div class="bg-green-50 border-l-4 border-[var(--sc-clr)] rounded-2xl shadow-md p-6 mb-6">
                            <div class="flex items-center space-x-2 mb-3">
                                <svg class="h-6 w-6 text-[var(--sc-clr)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.993 1.993 0 01-1.743-1.354l-.647-.647A2.001 2.001 0 005.999 8H5"/>
                                </svg>
                                <h3 class="text-xl font-semibold text-green-800">Actividad de Refuerzo</h3>
                            </div>
                            <div class="text-black leading-relaxed mb-4">
                                @if(str_contains($contenido, '<'))
                                    <div class="prose prose-lg max-w-none">{!! $contenido !!}</div>
                                @else
                                    {!! nl2br(e($contenido)) !!}
                                @endif
                            </div>
                        </div>
                        @endif
                    @endforeach
                @endif

                {{-- Activities --}}
                @if($leccion->actividadesRefuerzo && $leccion->actividadesRefuerzo->count() > 0)
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl shadow-lg p-8 mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3 tracking-wider">
                        <svg class="w-7 h-7 text-[var(--sc-clr)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Actividades de Refuerzo
                    </h3>

                    <div class="space-y-6">
                        @foreach($leccion->actividadesRefuerzo as $actividad)
                        <div class="bg-white rounded-xl border-2 border-green-200 p-5">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                                    @if($actividad->subtipo === 'quiz')
                                    <svg class="w-6 h-6 text-[var(--sc-clr)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                    @elseif($actividad->subtipo === 'sopa')
                                    <svg class="w-6 h-6 text-[var(--sc-clr)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                    </svg>
                                    @elseif($actividad->subtipo === 'memoria')
                                    <svg class="w-6 h-6 text-[var(--sc-clr)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                                    </svg>
                                    @elseif($actividad->subtipo === 'crucigrama')
                                    <svg class="w-6 h-6 text-[var(--sc-clr)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 4v16m0-16h6m-6 16h6m-6-16h6m-6 16h6"/>
                                    </svg>
                                    @elseif($actividad->subtipo === 'dragdrop')
                                    <svg class="w-6 h-6 text-[var(--sc-clr)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                    </svg>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $actividad->titulo }}</h4>
                                    <p class="text-base text-gray-500 capitalize">{{ $actividad->subtipo }}</p>
                                </div>
                            </div>

                            @if($actividad->instrucciones)
                            <p class="text-black text-base mb-4">{{ $actividad->instrucciones }}</p>
                            @endif

                            @if($actividad->subtipo === 'quiz')
                                @include('components.ova-runtime.quiz')
                            @elseif($actividad->subtipo === 'memoria')
                                @include('components.ova-runtime.memoria')
                            @elseif($actividad->subtipo === 'dragdrop')
                                @include('components.ova-runtime.dragdrop')
                            @elseif($actividad->subtipo === 'sopa')
                                @include('components.ova-runtime.sopa-de-letras')
                            @elseif($actividad->subtipo === 'crucigrama')
                                @include('components.ova-runtime.crucigrama')
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @include('components.ova-runtime.autoevaluacion')

                {{-- Navigation between lessons --}}
                <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                    <div>
                        @if($index > 0)
                        @php $prevLeccion = $ova->lecciones[$index - 1]; @endphp
                        <a onclick="showLesson({{ $prevLeccion->id }})" href="javascript:void(0)"
                           class="btn-secondary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Lección Anterior
                        </a>
                        @endif
                    </div>
                    <div>
                        @if($index < $totalLecciones - 1)
                        @php $nextLeccion = $ova->lecciones[$index + 1]; @endphp
                        <a onclick="showLesson({{ $nextLeccion->id }})" href="javascript:void(0)"
                           class="btn-primary">
                            Siguiente Lección
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        @else
                            @if($postEvaluacion && !$d['post_test_completado'] && $todasLeccionesCompletas)
                            <a href="{{ route('estudiante.ova.evaluacion', [$ova->id, 'post']) }}"
                               class="btn-primary">
                                Tomar Post-test
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                            @else
                            <a onclick="showOverview()"
                               class="btn-secondary">
                                Volver al inicio
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7 7 7"/>
                                </svg>
                            </a>
                            @endif
                        @endif
                    </div>
                </div>
            </section>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Show/hide lesson JS --}}
    <script>
    function showLesson(id) {
        var sections = document.querySelectorAll('.lesson-section');
        sections.forEach(function(s) { s.style.display = 'none'; });
        document.getElementById('ova-overview').style.display = 'none';
        document.getElementById('lesson-content').style.display = 'flex';
        document.getElementById('lesson-controls').style.display = '';
        document.getElementById('lesson-sidebar').classList.remove('hidden');
        var el = document.getElementById('leccion-' + id);
        if (el) {
            el.style.display = 'block';
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function showOverview() {
        var sections = document.querySelectorAll('.lesson-section');
        sections.forEach(function(s) { s.style.display = 'none'; });
        document.getElementById('ova-overview').style.display = '';
        document.getElementById('lesson-content').style.display = 'none';
        document.getElementById('lesson-controls').style.display = 'none';
        document.getElementById('lesson-sidebar').classList.add('hidden');
        document.getElementById('ova-overview').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function scrollToSection(id) {
        document.querySelectorAll('#global-sidebar a, #mobile-section-nav a').forEach(function(a) {
            a.classList.remove('active');
        });
        document.querySelectorAll('[data-section="' + id + '"]').forEach(function(a) {
            a.classList.add('active');
        });
        var overview = document.getElementById('ova-overview');
        if (overview && overview.style.display === 'none') {
            showOverview();
        }
        setTimeout(function() {
            var el = document.getElementById(id);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 150);
    }

    function toggleGlosario(btn) {
        var parent = btn.closest('.glosario-item');
        var definicion = parent.querySelector('.glosario-definicion');
        var chevron = parent.querySelector('.glosario-chevron');
        var isOpen = !definicion.classList.contains('hidden');

        document.querySelectorAll('.glosario-definicion').forEach(function(d) { d.classList.add('hidden'); });
        document.querySelectorAll('.glosario-chevron').forEach(function(c) { c.classList.remove('rotate-180'); });

        if (!isOpen) {
            definicion.classList.remove('hidden');
            chevron.classList.add('rotate-180');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var searchInput = document.getElementById('glosario-search');
        if (!searchInput) return;
        searchInput.addEventListener('input', function() {
            var filter = this.value.toLowerCase();
            var items = document.querySelectorAll('.glosario-item');
            var anyVisible = false;
            items.forEach(function(item) {
                var termino = item.querySelector('.glosario-toggle span').textContent.toLowerCase();
                var definicion = item.querySelector('.glosario-definicion').textContent.toLowerCase();
                var matches = termino.includes(filter) || definicion.includes(filter);
                item.style.display = matches ? '' : 'none';
                if (matches) anyVisible = true;
            });
            document.getElementById('glosario-empty').classList.toggle('hidden', anyVisible);
        });
    });
    </script>
</x-ova-layout>