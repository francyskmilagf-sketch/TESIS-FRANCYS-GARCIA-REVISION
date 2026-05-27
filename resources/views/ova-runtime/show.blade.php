@extends('ova-runtime.layout')
@section('title', $ova->titulo . ' - OVA Runtime')
@section('content')

@php
    $totalLecciones = $ova->lecciones->count();
@endphp

<style>
.lesson-section { display: none; }
.sidebar-link.active { background-color: #ede5ff; color: #5a00e6; border-color: #6600FF; }
</style>

{{-- ===================== OVA OVERVIEW ===================== --}}
<div id="ova-overview" class="space-y-8">

    {{-- OVA Info Header --}}
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <div class="flex items-start justify-between mb-6">
            <div>
                @if($ova->numero_modulo)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-800 mb-2">
                    Módulo {{ $ova->numero_modulo }}
                </span>
                @endif
                <h1 class="text-3xl font-bold text-gray-900">{{ $ova->titulo }}</h1>
            </div>
            <div class="text-right">
                <span class="text-sm text-gray-500">Progreso</span>
                <div class="text-3xl font-bold text-primary-600">0%</div>
            </div>
        </div>

        @if($ova->descripcion)
        <p class="text-gray-600 text-lg mb-6">{{ $ova->descripcion }}</p>
        @endif

        {{-- Progress bar --}}
        <div class="mb-6">
            <div class="w-full bg-gray-200 rounded-full h-4">
                <div class="bg-gradient-to-r from-primary-500 to-primary-700 h-4 rounded-full transition-all duration-500" style="width: 0%"></div>
            </div>
        </div>

        {{-- Guía --}}
        @if($ova->guia)
        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <div class="flex items-center gap-2 mb-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span class="font-semibold text-blue-800">Guía del Módulo</span>
            </div>
            <p class="text-blue-600 text-sm">Ver guía: {{ $ova->guia->titulo ?? 'Descargar' }}</p>
            @if(!empty($ova->guia->objetivos) && is_array($ova->guia->objetivos))
            <ul class="mt-2 text-sm text-blue-700 list-disc list-inside">
                @foreach($ova->guia->objetivos as $obj)
                <li>{{ $obj }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        @endif
    </div>

    {{-- Lessons List --}}
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3">
            <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            Lecciones
        </h2>

        @if($totalLecciones > 0)
        <div class="space-y-4">
            @foreach($ova->lecciones as $index => $leccion)
            <div class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
                            <span class="text-primary-700 font-bold">{{ $index + 1 }}</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 text-lg">{{ $leccion->titulo }}</h3>
                            @if($leccion->objetivo)
                            <p class="text-sm text-gray-500 mt-1">{{ Illuminate\Support\Str::limit($leccion->objetivo, 100) }}</p>
                            @endif
                        </div>
                    </div>
                    <a onclick="showLesson({{ $leccion->id }})"
                       class="flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-medium transition-colors duration-200 cursor-pointer">
                        <span>Comenzar</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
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
</div>

{{-- ===================== LESSONS ===================== --}}
@if($totalLecciones > 0)

{{-- Sidebar Toggle (mobile) --}}
<div class="lg:hidden mb-4">
    <button onclick="document.getElementById('lesson-sidebar').classList.toggle('hidden')"
            class="flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        Ir a lección
    </button>
</div>

<div class="flex gap-8">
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
                    <h2 class="text-2xl font-bold text-gray-900">{{ $leccion->titulo }}</h2>
                </div>
            </div>

            {{-- Objective --}}
            @if($leccion->objetivo)
            <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-lg p-6 mb-6">
                <div class="flex items-center space-x-2 mb-3">
                    <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                    <h3 class="text-xl font-semibold text-yellow-800">Objetivo de la Lección</h3>
                </div>
                <div class="text-gray-700 leading-relaxed">{{ $leccion->objetivo }}</div>
            </div>
            @endif

            {{-- Introduction --}}
            @if($leccion->introduccion)
            <div class="bg-blue-50 border-l-4 border-blue-400 rounded-lg p-6 mb-6">
                <div class="flex items-center space-x-2 mb-3">
                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <h3 class="text-xl font-semibold text-blue-800">Introducción</h3>
                </div>
                <div class="text-gray-700 leading-relaxed">{{ $leccion->introduccion }}</div>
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
                            <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <h3 class="text-xl font-semibold text-purple-800">Contenido</h3>
                        </div>
                        <div class="text-gray-800 leading-relaxed mt-2">{{ $contenido }}</div>
                    </div>
                    @elseif($tipo === 'actividad')
                    <div class="bg-green-50 rounded-2xl shadow-md p-6 mb-6">
                        <div class="flex items-center space-x-2 mb-3">
                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.993 1.993 0 01-1.743-1.354l-.647-.647A2.001 2.001 0 005.999 8H5"/>
                            </svg>
                            <h3 class="text-xl font-semibold text-green-800">Actividad de Refuerzo</h3>
                        </div>
                        <div class="text-gray-700 leading-relaxed mb-4">{{ $contenido }}</div>
                    </div>
                    @endif
                @endforeach
            @endif

            {{-- Activities --}}
            @if($leccion->actividadesRefuerzo && $leccion->actividadesRefuerzo->count() > 0)
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl shadow-lg p-8 mb-6">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                                @elseif($actividad->subtipo === 'sopa')
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                                @elseif($actividad->subtipo === 'memoria')
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                                </svg>
                                @elseif($actividad->subtipo === 'crucigrama')
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 4v16m0-16h6m-6 16h6m-6-16h6m-6 16h6"/>
                                </svg>
                                @elseif($actividad->subtipo === 'dragdrop')
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                </svg>
                                @else
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                </svg>
                                @endif
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $actividad->titulo }}</h4>
                                <p class="text-sm text-gray-500 capitalize">{{ $actividad->subtipo }}</p>
                            </div>
                        </div>

                        @if($actividad->instrucciones)
                        <p class="text-gray-600 text-sm mb-4">{{ $actividad->instrucciones }}</p>
                        @endif

                        {{-- ========== QUIZ ========== --}}
                        @if($actividad->subtipo === 'quiz')
                        @php
                            $preguntas = $actividad->preguntas->map(function($p) {
                                return [
                                    'question' => $p->pregunta,
                                    'options' => $p->opciones->map(function($o) {
                                        return [
                                            'text' => $o->texto,
                                            'correct' => (bool) $o->correcta,
                                            'rationale' => $o->explicacion ?? '',
                                        ];
                                    })->toArray(),
                                ];
                            });
                        @endphp
                        <div id="quiz-{{ $actividad->id }}-start" class="text-center">
                            <p class="text-gray-700 mb-4">Selecciona la respuesta correcta para cada una de las {{ count($preguntas) }} preguntas.</p>
                            <button onclick="startQuiz({{ $actividad->id }})" class="px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors">Comenzar</button>
                        </div>
                        <div id="quiz-{{ $actividad->id }}-questions" class="hidden">
                            <div class="mb-4">
                                <span class="text-sm font-semibold text-primary-600" id="quiz-{{ $actividad->id }}-counter"></span>
                                <h4 class="text-lg font-semibold text-gray-900 mt-1" id="quiz-{{ $actividad->id }}-question"></h4>
                            </div>
                            <div id="quiz-{{ $actividad->id }}-options" class="space-y-3 mb-4"></div>
                            <div id="quiz-{{ $actividad->id }}-feedback" class="hidden p-4 rounded-lg text-sm"></div>
                            <button id="quiz-{{ $actividad->id }}-next" class="hidden w-full mt-4 px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors" onclick="nextQuestion({{ $actividad->id }})">Siguiente</button>
                        </div>
                        <div id="quiz-{{ $actividad->id }}-results" class="hidden text-center">
                            <h4 class="text-2xl font-bold text-gray-900 mb-2">¡Completado!</h4>
                            <p class="text-gray-600 mb-4">Puntuación:</p>
                            <div class="text-5xl font-bold text-primary-600 mb-4" id="quiz-{{ $actividad->id }}-score"></div>
                            <button onclick="resetQuiz({{ $actividad->id }})" class="px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors">Reintentar</button>
                        </div>
                        <script>
                        (function(){
                            window._quizData = window._quizData || {};
                            window._quizData[{{ $actividad->id }}] = @json($preguntas);
                            window._quizState = window._quizState || {};
                        })();
                        function startQuiz(id) {
                            document.getElementById('quiz-'+id+'-start').classList.add('hidden');
                            document.getElementById('quiz-'+id+'-results').classList.add('hidden');
                            document.getElementById('quiz-'+id+'-questions').classList.remove('hidden');
                            window._quizState[id] = { current: 0, score: 0 };
                            loadQuestion(id);
                        }
                        function loadQuestion(id) {
                            var state = window._quizState[id];
                            var data = window._quizData[id];
                            var q = data[state.current];
                            document.getElementById('quiz-'+id+'-feedback').classList.add('hidden');
                            document.getElementById('quiz-'+id+'-next').classList.add('hidden');
                            document.getElementById('quiz-'+id+'-counter').textContent = 'Pregunta '+(state.current+1)+' de '+data.length;
                            document.getElementById('quiz-'+id+'-question').textContent = q.question;
                            var container = document.getElementById('quiz-'+id+'-options');
                            container.innerHTML = '';
                            q.options.forEach(function(opt, i) {
                                var btn = document.createElement('button');
                                btn.textContent = opt.text;
                                btn.className = 'w-full p-4 border-2 border-gray-200 rounded-lg text-left hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-400';
                                btn.onclick = function(){ selectAnswer(id, i); };
                                container.appendChild(btn);
                            });
                        }
                        function selectAnswer(id, selected) {
                            var state = window._quizState[id];
                            var data = window._quizData[id];
                            var q = data[state.current];
                            var btns = document.getElementById('quiz-'+id+'-options').querySelectorAll('button');
                            btns.forEach(function(b){ b.disabled = true; });
                            var fb = document.getElementById('quiz-'+id+'-feedback');
                            fb.classList.remove('hidden');
                            if (q.options[selected].correct) {
                                state.score += 15;
                                btns[selected].classList.add('bg-green-100', 'border-green-500');
                                fb.className = 'p-4 rounded-lg text-sm bg-green-100 text-green-800';
                                fb.innerHTML = '<strong>¡Correcto!</strong> '+q.options[selected].rationale;
                            } else {
                                btns[selected].classList.add('bg-red-100', 'border-red-500');
                                fb.className = 'p-4 rounded-lg text-sm bg-red-100 text-red-800';
                                var correct = q.options.find(function(o){ return o.correct; });
                                fb.innerHTML = '<strong>Incorrecto.</strong> La respuesta correcta es: "'+correct.text+'". '+correct.rationale;
                                q.options.forEach(function(o, i){ if (o.correct) btns[i].classList.add('bg-green-100', 'border-green-500'); });
                            }
                            var nextBtn = document.getElementById('quiz-'+id+'-next');
                            nextBtn.classList.remove('hidden');
                            nextBtn.textContent = state.current === data.length-1 ? 'Ver Resultados' : 'Siguiente Pregunta';
                        }
                        function nextQuestion(id) {
                            var state = window._quizState[id];
                            var data = window._quizData[id];
                            state.current++;
                            if (state.current < data.length) { loadQuestion(id); }
                            else { showResults(id); }
                        }
                        function showResults(id) {
                            var state = window._quizState[id];
                            var data = window._quizData[id];
                            document.getElementById('quiz-'+id+'-questions').classList.add('hidden');
                            document.getElementById('quiz-'+id+'-results').classList.remove('hidden');
                            document.getElementById('quiz-'+id+'-score').textContent = state.score+'/'+(data.length*15);
                            SCORM_API.setScore(state.score, data.length * 15);
                            SCORM_API.commit();
                        }
                        function resetQuiz(id) {
                            document.getElementById('quiz-'+id+'-results').classList.add('hidden');
                            document.getElementById('quiz-'+id+'-start').classList.remove('hidden');
                        }
                        </script>

                        {{-- ========== MEMORIA ========== --}}
                        @elseif($actividad->subtipo === 'memoria')
                        @php
                            $cartas = [];
                            if ($actividad->memoria && $actividad->memoria->cartas) {
                                foreach ($actividad->memoria->cartas as $carta) {
                                    if ($carta->contenido && $carta->contenido_2) {
                                        $cartas[] = ['id' => $carta->id, 'content' => $carta->contenido, 'pairId' => $carta->pair_id];
                                        $cartas[] = ['id' => $carta->id.'_2', 'content' => $carta->contenido_2, 'pairId' => $carta->pair_id];
                                    } elseif ($carta->contenido) {
                                        $cartas[] = ['id' => $carta->id, 'content' => $carta->contenido, 'pairId' => $carta->pair_id];
                                        $cartas[] = ['id' => $carta->id.'_2', 'content' => $carta->contenido, 'pairId' => $carta->pair_id];
                                    } elseif ($carta->contenido_2) {
                                        $cartas[] = ['id' => $carta->id, 'content' => $carta->contenido_2, 'pairId' => $carta->pair_id];
                                        $cartas[] = ['id' => $carta->id.'_2', 'content' => $carta->contenido_2, 'pairId' => $carta->pair_id];
                                    }
                                }
                            }
                            $filas = $actividad->memoria->filas ?? 2;
                            $columnas = $actividad->memoria->columnas ?? 2;
                        @endphp
                        <div class="flex flex-col items-center">
                            <div id="memoria-{{ $actividad->id }}-board" class="grid gap-3" style="grid-template-columns: repeat({{ $columnas }}, 100px); perspective: 1000px;"></div>
                            <div class="flex justify-center gap-4 mt-4">
                                <button onclick="resetMemoria({{ $actividad->id }})" class="px-4 py-2 bg-gray-600 text-white rounded-lg text-sm hover:bg-gray-700 transition-colors">Reiniciar</button>
                                <button onclick="checkMemoria({{ $actividad->id }})" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition-colors">Comprobar</button>
                            </div>
                            <p class="text-sm text-gray-600 mt-2">Intentos: <span id="memoria-{{ $actividad->id }}-attempts">0</span> | Pares: <span id="memoria-{{ $actividad->id }}-pairs">0</span></p>
                        </div>
                        <script>
                        (function(){
                            window._memoriaData = window._memoriaData || {};
                            window._memoriaData[{{ $actividad->id }}] = @json($cartas);
                            window._memoriaState = window._memoriaState || {};
                        })();
                        function initMemoria(id) {
                            var cards = window._memoriaData[id].slice();
                            shuffle(cards);
                            var board = document.getElementById('memoria-'+id+'-board');
                            board.innerHTML = '';
                            var state = window._memoriaState[id] = { flipped: [], matched: 0, attempts: 0, locked: false };
                            cards.forEach(function(cardData) {
                                var el = document.createElement('div');
                                el.className = 'relative w-24 h-24 cursor-pointer rounded-lg';
                                el.style.transformStyle = 'preserve-3d';
                                el.style.transition = 'transform 0.6s';
                                el.dataset.pairId = cardData.pairId;
                                var front = document.createElement('div');
                                front.className = 'absolute inset-0 rounded-lg bg-primary-500 flex items-center justify-center text-white font-bold text-2xl';
                                front.textContent = '?';
                                var back = document.createElement('div');
                                back.className = 'absolute inset-0 rounded-lg bg-green-500 flex items-center justify-center text-white font-bold text-sm p-1 text-center';
                                back.style.transform = 'rotateY(180deg)';
                                back.style.backfaceVisibility = 'hidden';
                                if (typeof cardData.content === 'string' && cardData.content.match(/\.(jpeg|jpg|gif|png)$/i)) {
                                    var img = document.createElement('img');
                                    img.src = '/storage/' + cardData.content;
                                    img.className = 'w-full h-full object-cover rounded-lg';
                                    back.appendChild(img);
                                } else {
                                    back.textContent = cardData.content;
                                }
                                front.style.backfaceVisibility = 'hidden';
                                el.appendChild(front);
                                el.appendChild(back);
                                el.addEventListener('click', function(){ flipMemoria(id, el); });
                                board.appendChild(el);
                            });
                            updateMemoriaStats(id);
                        }
                        function shuffle(arr) { for (var i = arr.length - 1; i > 0; i--) { var j = Math.floor(Math.random() * (i + 1)); var t = arr[i]; arr[i] = arr[j]; arr[j] = t; } }
                        function flipMemoria(id, el) {
                            var state = window._memoriaState[id];
                            if (state.locked || el.classList.contains('flipped') || el.classList.contains('matched') || state.flipped.length >= 2) return;
                            el.classList.add('flipped'); el.style.transform = 'rotateY(180deg)';
                            state.flipped.push(el);
                            if (state.flipped.length === 2) {
                                state.attempts++; state.locked = true; updateMemoriaStats(id);
                                if (state.flipped[0].dataset.pairId === state.flipped[1].dataset.pairId) {
                                    state.matched++; state.flipped.forEach(function(f){ f.classList.add('matched'); f.style.pointerEvents = 'none'; var b = f.querySelector('div:last-child'); if (b) b.style.backgroundColor = '#9e9e9e'; });
                                    state.flipped = []; state.locked = false; updateMemoriaStats(id);
                                } else { setTimeout(function(){ state.flipped.forEach(function(f){ f.classList.remove('flipped'); f.style.transform = ''; }); state.flipped = []; state.locked = false; }, 1000); }
                            }
                        }
                        function updateMemoriaStats(id) {
                            var state = window._memoriaState[id]; if (!state) return;
                            document.getElementById('memoria-'+id+'-attempts').textContent = state.attempts;
                            document.getElementById('memoria-'+id+'-pairs').textContent = state.matched;
                        }
                        function resetMemoria(id) { initMemoria(id); }
                        function checkMemoria(id) {
                            var state = window._memoriaState[id];
                            var total = window._memoriaData[id].length / 2;
                            alert('Pares encontrados: '+state.matched+' / '+total+'\nIntentos: '+state.attempts+'\nPuntaje: '+(state.matched*10)+' / '+(total*10));
                            SCORM_API.setScore(state.matched * 10, total * 10);
                            SCORM_API.commit();
                        }
                        document.addEventListener('DOMContentLoaded', function(){ initMemoria({{ $actividad->id }}); });
                        </script>

                        {{-- ========== DRAGDROP ========== --}}
                        @elseif($actividad->subtipo === 'dragdrop')
                        @php
                            $items = $actividad->dragdropItems->map(function($item) {
                                return ['texto' => $item->texto, 'zona' => $item->zona, 'imagen' => $item->imagen, 'orden' => $item->orden];
                            })->toArray();
                            $zonas = collect($items)->pluck('zona')->unique()->filter()->values();
                            $totalItems = count($items);
                        @endphp
                        <div class="dd-container" data-activity-id="{{ $actividad->id }}" data-total-items="{{ $totalItems }}">
                            <div class="flex flex-wrap justify-center gap-4 mb-6 dd-items" id="dd-items-{{ $actividad->id }}">
                                @foreach($items as $i => $item)
                                <div draggable="true" data-zone="{{ $item['zona'] }}" data-idx="{{ $i }}"
                                     class="w-36 border-2 border-gray-300 rounded-lg p-2 bg-white shadow cursor-grab hover:shadow-md transition-shadow text-center text-sm"
                                     ondragstart="ddDragStart(event)" ondragend="ddDragEnd(event)">
                                    @if(!empty($item['imagen']))
                                    <img src="/storage/{{ $item['imagen'] }}" class="w-full h-20 object-cover rounded mb-1">
                                    @endif
                                    <p class="text-gray-700">{{ $item['texto'] }}</p>
                                </div>
                                @endforeach
                            </div>
                            <div class="flex flex-wrap justify-around gap-6 dd-zones">
                                @foreach($zonas as $zona)
                                <div class="w-2/5 min-h-[200px] border-3 border-dashed border-gray-400 rounded-lg p-4 dd-zone"
                                     data-zone-label="{{ $zona }}"
                                     ondragover="ddDragOver(event)" ondragleave="ddDragLeave(event)" ondrop="ddDrop(event)">
                                    <h5 class="font-semibold text-gray-800 mb-2 text-center">{{ strtoupper($zona) }}</h5>
                                </div>
                                @endforeach
                            </div>
                            <button onclick="ddFinish({{ $actividad->id }})" class="mt-6 px-6 py-3 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition-colors">Finalizar</button>
                        </div>
                        <script>
                        (function(){
                            var ddId = {{ $actividad->id }};
                            var ddTotal = {{ $totalItems }};
                            window.ddDragStart = window.ddDragStart || function(e) {
                                var el = e.target.closest('[draggable]') || e.target;
                                e.dataTransfer.setData('type', el.dataset.zone);
                                e.dataTransfer.setData('id', el.dataset.idx);
                                el.style.opacity = '0.3';
                            };
                            window.ddDragEnd = window.ddDragEnd || function(e) {
                                var el = e.target.closest('[draggable]') || e.target;
                                el.style.opacity = '1';
                            };
                            window.ddDragOver = window.ddDragOver || function(e) {
                                e.preventDefault(); e.currentTarget.classList.add('bg-green-50');
                            };
                            window.ddDragLeave = window.ddDragLeave || function(e) {
                                e.currentTarget.classList.remove('bg-green-50');
                            };
                            window.ddDrop = window.ddDrop || function(e) {
                                e.preventDefault(); e.currentTarget.classList.remove('bg-green-50');
                                var type = e.dataTransfer.getData('type');
                                var idx = e.dataTransfer.getData('id');
                                var container = e.currentTarget.closest('.dd-container');
                                if (!container) return;
                                var itemsContainer = container.querySelector('.dd-items');
                                if (!itemsContainer) return;
                                var dragged = itemsContainer.querySelector('[data-idx="'+idx+'"]');
                                if (!dragged) return;
                                var clone = dragged.cloneNode(true);
                                clone.draggable = false;
                                clone.style.cursor = 'default';
                                clone.classList.remove('border-green-500', 'bg-green-50', 'border-red-500', 'bg-red-50');
                                if (type === e.currentTarget.dataset.zoneLabel) clone.classList.add('border-green-500', 'bg-green-50');
                                else clone.classList.add('border-red-500', 'bg-red-50');
                                e.currentTarget.appendChild(clone);
                                dragged.remove();
                            };
                            window.ddFinish = window.ddFinish || function(id) {
                                var ctr = document.querySelector('.dd-container[data-activity-id="'+id+'"]');
                                if (!ctr) return;
                                var total = parseInt(ctr.dataset.totalItems, 10);
                                var correct = 0;
                                ctr.querySelectorAll('.dd-zone').forEach(function(z){
                                    correct += z.querySelectorAll('.border-green-500').length;
                                });
                                alert('Actividad finalizada\nPuntaje: '+(correct*10)+' / '+(total*10));
                                if (window.SCORM_API) { SCORM_API.setScore(correct * 10, total * 10); SCORM_API.commit(); }
                            };
                        })();
                        </script>

                        {{-- ========== SOPA DE LETRAS ========== --}}
                        @elseif($actividad->subtipo === 'sopa')
                        @php
                            $sopa = $actividad->sopaDeLetras;
                            $sopaPalabrasList = $sopa ? $sopa->palabras->map(fn($p) => strtoupper($p->palabra))->values()->toArray() : [];
                        @endphp
                        @if($sopa)
                        <div class="flex flex-col items-center">
                            <div id="sopa-{{ $actividad->id }}-grid" class="inline-grid gap-0 border-2 border-gray-300 rounded-lg overflow-hidden mb-4 select-none" style="grid-template-columns: repeat({{ $sopa->columnas }}, 36px);"></div>
                            <div class="flex gap-2 mb-4 justify-center">
                                <button id="sopa-{{ $actividad->id }}-check" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition-colors">Comprobar</button>
                                <button id="sopa-{{ $actividad->id }}-reset" class="px-4 py-2 bg-gray-600 text-white rounded-lg text-sm hover:bg-gray-700 transition-colors">Reiniciar</button>
                            </div>
                            <div class="text-center">
                                <h5 class="font-semibold text-gray-800 mb-2">Palabras a encontrar:</h5>
                                <ul class="flex flex-wrap justify-center gap-2" id="sopa-{{ $actividad->id }}-words-list"></ul>
                            </div>
                        </div>
                        <script>
                        (function(){
                            var sid = {{ $actividad->id }};
                            var words = @json($sopaPalabrasList);
                            var cols = {{ $sopa->columnas }};
                            var rows = {{ $sopa->filas }};
                            var totalWords = words.length;
                            var letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                            var grid = [];
                            var foundWords = [];
                            var selectedCells = [];
                            var isSelecting = false;
                            var startCell = null;
                            function init() {
                                foundWords = [];
                                selectedCells = [];
                                isSelecting = false;
                                startCell = null;
                                grid = Array(rows).fill(null).map(function(){ return Array(cols).fill(''); });
                                placeWords();
                                fillRest();
                                renderGrid();
                                renderWordsList();
                            }
                            function placeWords() {
                                words.forEach(function(w) {
                                    var placed = false;
                                    var attempts = 0;
                                    while (!placed && attempts < 100) {
                                        var dir = Math.floor(Math.random() * 3);
                                        var r = Math.floor(Math.random() * rows);
                                        var c = Math.floor(Math.random() * cols);
                                        if (tryPlace(w, r, c, dir)) placed = true;
                                        attempts++;
                                    }
                                });
                            }
                            function tryPlace(word, sr, sc, dir) {
                                var dr = [0, 1, 1][dir];
                                var dc = [1, 0, 1][dir];
                                var cells = [];
                                for (var k = 0; k < word.length; k++) {
                                    var nr = sr + k * dr, nc = sc + k * dc;
                                    if (nr < 0 || nr >= rows || nc < 0 || nc >= cols) return false;
                                    if (grid[nr][nc] !== '' && grid[nr][nc] !== word[k]) return false;
                                    cells.push({ r: nr, c: nc });
                                }
                                for (var k = 0; k < word.length; k++) {
                                    grid[sr + k * dr][sc + k * dc] = word[k];
                                }
                                return true;
                            }
                            function fillRest() {
                                for (var r = 0; r < rows; r++) {
                                    for (var c = 0; c < cols; c++) {
                                        if (grid[r][c] === '') grid[r][c] = letters[Math.floor(Math.random() * letters.length)];
                                    }
                                }
                            }
                            function renderGrid() {
                                var container = document.getElementById('sopa-'+sid+'-grid');
                                if (!container) return;
                                container.innerHTML = '';
                                container.style.gridTemplateColumns = 'repeat('+cols+', 36px)';
                                for (var r = 0; r < rows; r++) {
                                    for (var c = 0; c < cols; c++) {
                                        var cell = document.createElement('div');
                                        cell.className = 'sopa-cell w-9 h-9 flex items-center justify-center text-sm font-bold border border-gray-300 bg-white';
                                        cell.style.cursor = 'pointer';
                                        cell.style.userSelect = 'none';
                                        cell.textContent = grid[r][c];
                                        cell.dataset.row = r;
                                        cell.dataset.col = c;
                                        cell.addEventListener('mousedown', function(e) { if (e.button !== 0) return; e.preventDefault(); startSel(this); });
                                        cell.addEventListener('mouseover', function() { duringSel(this); });
                                        container.appendChild(cell);
                                    }
                                }
                                document.removeEventListener('mouseup', endSel);
                                document.addEventListener('mouseup', endSel);
                                document.getElementById('sopa-'+sid+'-check').addEventListener('click', showScore);
                                document.getElementById('sopa-'+sid+'-reset').addEventListener('click', init);
                            }
                            function renderWordsList() {
                                var list = document.getElementById('sopa-'+sid+'-words-list');
                                if (!list) return;
                                list.innerHTML = '';
                                words.forEach(function(w) {
                                    var li = document.createElement('li');
                                    li.id = 'swl-'+sid+'-'+w;
                                    li.className = 'px-3 py-1 bg-gray-100 rounded-full text-sm text-gray-700 font-medium';
                                    li.textContent = w;
                                    list.appendChild(li);
                                });
                            }
                            function startSel(cell) {
                                isSelecting = true;
                                startCell = cell;
                                clearSel();
                                cell.classList.add('selected');
                                cell.classList.add('bg-yellow-300');
                                selectedCells = [cell];
                            }
                            function duringSel(cell) {
                                if (!isSelecting) return;
                                if (!selectedCells.includes(cell)) {
                                    cell.classList.add('selected');
                                    cell.classList.add('bg-yellow-300');
                                    selectedCells.push(cell);
                                }
                            }
                            function endSel() {
                                if (!isSelecting) return;
                                isSelecting = false;
                                if (!startCell) return;
                                var lastCell = selectedCells[selectedCells.length - 1];
                                if (!lastCell) { clearSel(); return; }
                                var sr = parseInt(startCell.dataset.row);
                                var sc = parseInt(startCell.dataset.col);
                                var er = parseInt(lastCell.dataset.row);
                                var ec = parseInt(lastCell.dataset.col);
                                var path = getLine(sr, sc, er, ec);
                                clearSel();
                                selectedCells = [];
                                path.forEach(function(cell) {
                                    cell.classList.add('bg-yellow-300');
                                    selectedCells.push(cell);
                                });
                                checkWord();
                            }
                            function getLine(sr, sc, er, ec) {
                                var cells = [];
                                var rs = er === sr ? 0 : (er > sr ? 1 : -1);
                                var cs = ec === sc ? 0 : (ec > sc ? 1 : -1);
                                if (rs !== 0 && cs !== 0 && Math.abs(er - sr) !== Math.abs(ec - sc)) {
                                    clearSel(); selectedCells = []; return [];
                                }
                                var r = sr, c = sc;
                                while (true) {
                                    var cell = document.querySelector('#sopa-'+sid+'-grid .sopa-cell[data-row="'+r+'"][data-col="'+c+'"]');
                                    if (cell) cells.push(cell);
                                    if (r === er && c === ec) break;
                                    r += rs; c += cs;
                                }
                                return cells;
                            }
                            function checkWord() {
                                var word = selectedCells.map(function(cell) { return cell.textContent; }).join('');
                                var rev = word.split('').reverse().join('');
                                var found = null;
                                if (words.indexOf(word) !== -1) found = word;
                                else if (words.indexOf(rev) !== -1) found = rev;
                                if (found) {
                                    selectedCells.forEach(function(cell) {
                                        cell.classList.remove('bg-yellow-300', 'bg-white');
                                        cell.classList.add('bg-green-300', 'text-green-800');
                                    });
                                    if (foundWords.indexOf(found) === -1) foundWords.push(found);
                                    var li = document.getElementById('swl-'+sid+'-'+found);
                                    if (li) li.className = 'px-3 py-1 bg-green-500 text-white rounded-full text-sm font-medium line-through';
                                } else {
                                    selectedCells.forEach(function(cell) {
                                        cell.classList.remove('bg-yellow-300');
                                    });
                                }
                                selectedCells = [];
                            }
                            function clearSel() {
                                document.querySelectorAll('#sopa-'+sid+'-grid .sopa-cell.bg-yellow-300').forEach(function(c) {
                                    c.classList.remove('bg-yellow-300');
                                });
                            }
                            function showScore() {
                                var pts = foundWords.length * 10;
                                var total = totalWords * 10;
                                alert('Palabras encontradas: '+foundWords.length+' / '+totalWords+'\nPuntaje: '+pts+' / '+total);
                                if (window.SCORM_API) { SCORM_API.setScore(pts, total); SCORM_API.commit(); }
                            }
                            init();
                        })();
                        </script>
                        @endif

                        {{-- ========== CRUCIGRAMA ========== --}}
                        @elseif($actividad->subtipo === 'crucigrama')
                        @php
                            $crucigrama = $actividad->crucigrama;
                            $cruciPalabrasDataP = $crucigrama && $crucigrama->palabras ? $crucigrama->palabras->map(function($p) {
                                return ['palabra' => $p->palabra, 'fila' => $p->fila_inicio, 'col' => $p->col_inicio, 'dir' => $p->direccion, 'pista' => $p->pista];
                            })->values() : [];
                            $numero = 1;
                            $celdasNumeradas = [];
                            foreach (($crucigrama->palabras ?? []) as $pw) {
                                $key = $pw->fila_inicio . '-' . $pw->col_inicio;
                                if (!isset($celdasNumeradas[$key])) {
                                    $celdasNumeradas[$key] = $numero++;
                                }
                            }
                        @endphp
                        @if($crucigrama)
                        <style>
                        .cruci-highlight { background-color: #fff3cd !important; }
                        .cruci-cell.bg-green-100 input { background-color: #d4edda; }
                        .cruci-cell.bg-red-100 input { background-color: #f8d7da; }
                        .cruci-cell.bg-blue-100 input { background-color: #cce5ff; }
                        .cruci-cell input { font-family: Arial, Helvetica, sans-serif !important; }
                        </style>
                        <div class="flex flex-col items-center">
                            <div id="cruci-{{ $actividad->id }}-grid" class="inline-grid gap-px bg-gray-300 rounded-lg overflow-hidden" style="grid-template-columns: repeat({{ $crucigrama->columnas }}, 50px);"></div>
                            <div class="flex flex-wrap gap-2 mt-4 justify-center">
                                <button id="cruci-{{ $actividad->id }}-check" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition-colors">Verificar</button>
                                <button id="cruci-{{ $actividad->id }}-reveal" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition-colors">Revelar Todo</button>
                                <button id="cruci-{{ $actividad->id }}-clear" class="px-4 py-2 bg-gray-600 text-white rounded-lg text-sm hover:bg-gray-700 transition-colors">Limpiar</button>
                            </div>
                            <div class="mt-4 w-full">
                                <h5 class="font-semibold text-gray-800 mb-2">Pistas:</h5>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <p class="font-medium text-gray-600 mb-1">Horizontales:</p>
                                        <ul class="space-y-1">
                                            @foreach($crucigrama->palabras->where('direccion', 'horizontal') as $pw)
                                            <li><strong>{{ $celdasNumeradas[$pw->fila_inicio . '-' . $pw->col_inicio] }}</strong>. {{ $pw->pista }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-600 mb-1">Verticales:</p>
                                        <ul class="space-y-1">
                                            @foreach($crucigrama->palabras->where('direccion', 'vertical') as $pw)
                                            <li><strong>{{ $celdasNumeradas[$pw->fila_inicio . '-' . $pw->col_inicio] }}</strong>. {{ $pw->pista }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                        (function(){
                            var cid = {{ $actividad->id }};
                            var palabras = @json($cruciPalabrasDataP);
                            var cols = {{ $crucigrama->columnas }};
                            var rows = {{ $crucigrama->filas }};
                            var dirs = { horizontal: [0,1], vertical: [1,0] };
                            var grid = [];
                            for (var r = 0; r < rows; r++) { grid[r] = []; for (var c = 0; c < cols; c++) grid[r][c] = { blocked: true, char: '', num: '' }; }
                            palabras.forEach(function(pw) {
                                var d = dirs[pw.dir] || [0,1];
                                for (var k = 0; k < pw.palabra.length; k++) {
                                    var nr = pw.fila + k*d[0], nc = pw.col + k*d[1];
                                    if (nr >= 0 && nr < rows && nc >= 0 && nc < cols) {
                                        grid[nr][nc].blocked = false;
                                        grid[nr][nc].char = pw.palabra[k].toUpperCase();
                                    }
                                }
                            });
                            window._cruciGrid = window._cruciGrid || {};
                            window._cruciGrid[cid] = grid;
                            var num = 1;
                            var used = {};
                            palabras.forEach(function(pw) {
                                var key = pw.fila+'-'+pw.col;
                                if (!used[key]) { used[key] = true; grid[pw.fila][pw.col].num = num++; }
                            });
                            function getWordByCell(r, c) {
                                for (var i = 0; i < palabras.length; i++) {
                                    var pw = palabras[i];
                                    var d = dirs[pw.dir] || [0,1];
                                    var endR = pw.fila + (pw.palabra.length - 1) * d[0];
                                    var endC = pw.col + (pw.palabra.length - 1) * d[1];
                                    if (d[0] === 0) {
                                        if (r === pw.fila && c >= pw.col && c <= endC) return pw;
                                    } else {
                                        if (c === pw.col && r >= pw.fila && r <= endR) return pw;
                                    }
                                }
                                return null;
                            }
                            function getNextCell(r, c, word) {
                                var d = dirs[word.dir] || [0,1];
                                var nr = r + d[0], nc = c + d[1];
                                if (nr >= 0 && nr < rows && nc >= 0 && nc < cols) {
                                    var inp = container.querySelector('input[data-row="'+nr+'"][data-col="'+nc+'"]');
                                    if (inp) return inp;
                                }
                                return null;
                            }
                            function getPrevCell(r, c, word) {
                                var d = dirs[word.dir] || [0,1];
                                var nr = r - d[0], nc = c - d[1];
                                if (nr >= 0 && nr < rows && nc >= 0 && nc < cols) {
                                    var inp = container.querySelector('input[data-row="'+nr+'"][data-col="'+nc+'"]');
                                    if (inp) return inp;
                                }
                                return null;
                            }
                            function highlightWord(word) {
                                var d = dirs[word.dir] || [0,1];
                                container.querySelectorAll('.cruci-cell').forEach(function(cel) { cel.classList.remove('cruci-highlight'); });
                                for (var k = 0; k < word.palabra.length; k++) {
                                    var nr = word.fila + k*d[0], nc = word.col + k*d[1];
                                    var cel = container.querySelector('.cruci-cell[data-row="'+nr+'"][data-col="'+nc+'"]');
                                    if (cel) cel.classList.add('cruci-highlight');
                                }
                            }
                            var container = document.getElementById('cruci-'+cid+'-grid');
                            if (!container) return;
                            container.innerHTML = '';
                            for (var r = 0; r < rows; r++) {
                                for (var c = 0; c < cols; c++) {
                                    var cel = grid[r][c];
                                    if (cel.blocked) {
                                        var el = document.createElement('div');
                                        el.className = 'w-[50px] h-[50px] bg-gray-900';
                                        container.appendChild(el);
                                    } else {
                                        var wrap = document.createElement('div');
                                        wrap.className = 'relative w-[50px] h-[50px] cruci-cell overflow-visible';
                                        wrap.dataset.row = r;
                                        wrap.dataset.col = c;
                                        var input = document.createElement('input');
                                        input.type = 'text';
                                        input.maxLength = 1;
                                        input.className = 'w-full h-full text-center font-bold uppercase outline-none focus:ring-2 focus:ring-primary-400 bg-white';
                                        input.style.fontSize = '20px';
                                        input.style.padding = '0';
                                        input.style.border = 'none';
                                        input.style.lineHeight = '1';
                                        input.style.fontFamily = 'Arial, Helvetica, sans-serif';
                                        input.inputMode = 'text';
                                        input.autocomplete = 'off';
                                        input.dataset.row = r;
                                        input.dataset.col = c;
                                        if (cel.num) {
                                            var numLabel = document.createElement('span');
                                            numLabel.className = 'absolute text-[10px] font-semibold text-gray-500 leading-none pointer-events-none';
                                            numLabel.style.top = '1px';
                                            numLabel.style.left = '3px';
                                            numLabel.textContent = cel.num;
                                            wrap.appendChild(numLabel);
                                        }
                                        wrap.appendChild(input);
                                        container.appendChild(wrap);
                                    }
                                }
                            }
                            container.addEventListener('input', function(e) {
                                if (e.target.tagName !== 'INPUT') return;
                                var inp = e.target;
                                inp.value = inp.value.toUpperCase().replace(/[^A-ZÑ]/g, '');
                                if (inp.value === '') return;
                                var r = parseInt(inp.dataset.row), c = parseInt(inp.dataset.col);
                                var word = getWordByCell(r, c);
                                if (!word) return;
                                var next = getNextCell(r, c, word);
                                if (next) next.focus();
                            });
                            container.addEventListener('keydown', function(e) {
                                if (e.target.tagName !== 'INPUT') return;
                                var inp = e.target;
                                var r = parseInt(inp.dataset.row), c = parseInt(inp.dataset.col);
                                if (e.key === 'Backspace') {
                                    if (inp.value === '') {
                                        var word = getWordByCell(r, c);
                                        if (word) {
                                            var prev = getPrevCell(r, c, word);
                                            if (prev) { prev.value = ''; prev.focus(); }
                                        }
                                    }
                                    return;
                                }
                                if (e.key.startsWith('Arrow')) {
                                    e.preventDefault();
                                    var nr = r, nc = c;
                                    if (e.key === 'ArrowUp') nr = Math.max(0, nr - 1);
                                    else if (e.key === 'ArrowDown') nr = Math.min(rows - 1, nr + 1);
                                    else if (e.key === 'ArrowLeft') nc = Math.max(0, nc - 1);
                                    else if (e.key === 'ArrowRight') nc = Math.min(cols - 1, nc + 1);
                                    var target = container.querySelector('input[data-row="'+nr+'"][data-col="'+nc+'"]');
                                    if (target) target.focus();
                                    return;
                                }
                            });
                            container.addEventListener('focusin', function(e) {
                                if (e.target.tagName !== 'INPUT') return;
                                var r = parseInt(e.target.dataset.row), c = parseInt(e.target.dataset.col);
                                var word = getWordByCell(r, c);
                                if (word) highlightWord(word);
                            });
                            document.getElementById('cruci-'+cid+'-check').addEventListener('click', function() {
                                var correctWords = 0;
                                var totalWords = 0;
                                palabras.forEach(function(pw) {
                                    totalWords++;
                                    var d = dirs[pw.dir] || [0,1];
                                    var allOk = true;
                                    for (var k = 0; k < pw.palabra.length; k++) {
                                        var nr = pw.fila + k*d[0], nc = pw.col + k*d[1];
                                        var inp = container.querySelector('input[data-row="'+nr+'"][data-col="'+nc+'"]');
                                        if (!inp) { allOk = false; continue; }
                                        var val = inp.value.toUpperCase();
                                        if (val === pw.palabra[k].toUpperCase()) {
                                            inp.parentElement.classList.add('bg-green-100');
                                            inp.parentElement.classList.remove('bg-red-100');
                                        } else if (val) {
                                            inp.parentElement.classList.add('bg-red-100');
                                            inp.parentElement.classList.remove('bg-green-100');
                                            allOk = false;
                                        } else {
                                            inp.parentElement.classList.remove('bg-green-100', 'bg-red-100');
                                            allOk = false;
                                        }
                                    }
                                    if (allOk) correctWords++;
                                });
                                var pts = correctWords * 10;
                                var max = totalWords * 10;
                                alert('Palabras correctas: '+correctWords+' / '+totalWords+'\nPuntaje: '+pts+' / '+max);
                                if (window.SCORM_API) { SCORM_API.setScore(pts, max); SCORM_API.commit(); }
                            });
                            document.getElementById('cruci-'+cid+'-reveal').addEventListener('click', function() {
                                palabras.forEach(function(pw) {
                                    var d = dirs[pw.dir] || [0,1];
                                    for (var k = 0; k < pw.palabra.length; k++) {
                                        var nr = pw.fila + k*d[0], nc = pw.col + k*d[1];
                                        var inp = container.querySelector('input[data-row="'+nr+'"][data-col="'+nc+'"]');
                                        if (inp) {
                                            inp.value = pw.palabra[k].toUpperCase();
                                            inp.parentElement.classList.add('bg-blue-100');
                                            inp.parentElement.classList.remove('bg-green-100', 'bg-red-100');
                                        }
                                    }
                                });
                            });
                            document.getElementById('cruci-'+cid+'-clear').addEventListener('click', function() {
                                container.querySelectorAll('input').forEach(function(inp) {
                                    inp.value = '';
                                    inp.parentElement.className = 'relative w-[50px] h-[50px] cruci-cell';
                                    inp.parentElement.classList.remove('bg-green-100', 'bg-red-100', 'bg-blue-100');
                                });
                                container.querySelectorAll('.cruci-cell').forEach(function(cel) {
                                    cel.classList.remove('cruci-highlight');
                                });
                            });
                        })();
                        </script>
                        @endif
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Autoevaluacion --}}
            @php $autoeval = $leccion->autoevaluacionRelacion; @endphp
            @if($autoeval && $autoeval->preguntas && $autoeval->preguntas->count() > 0)
            @php
                $autoPreguntas = $autoeval->preguntas->map(function($p) {
                    return [
                        'pregunta' => $p->pregunta,
                        'options' => $p->opciones->map(function($o) {
                            return ['text' => $o->texto, 'correct' => (bool) $o->correcta];
                        })->toArray(),
                    ];
                });
            @endphp
            <div class="bg-gradient-to-r from-yellow-50 to-amber-50 rounded-2xl shadow-lg p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Autoevaluación
                </h3>
                <div class="bg-white rounded-xl border-2 border-yellow-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-gray-900 text-lg">{{ $autoeval->titulo ?? 'Evaluación de la Lección' }}</h4>
                            <p class="text-gray-500 mt-1">{{ $autoeval->preguntas->count() }} preguntas</p>
                        </div>
                        <button onclick="startAutoEval({{ $leccion->id }})"
                                class="flex items-center gap-2 px-6 py-3 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg font-medium transition-colors duration-200">
                            <span>Realizar Evaluación</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div id="autoeval-{{ $leccion->id }}-container" class="hidden mt-4"></div>
            </div>
            <script>
            (function(){
                window._autoEvalData = window._autoEvalData || {};
                window._autoEvalData[{{ $leccion->id }}] = @json($autoPreguntas);
            })();
            function startAutoEval(id) {
                var data = window._autoEvalData[id];
                var container = document.getElementById('autoeval-'+id+'-container');
                container.classList.remove('hidden');
                container.innerHTML = '<div class="space-y-6" id="autoeval-'+id+'-content"></div>';
                window['_autoState_'+id] = { current: 0, score: 0 };
                renderAutoEvalQ(id);
            }
            function renderAutoEvalQ(id) {
                var state = window['_autoState_'+id];
                var data = window._autoEvalData[id];
                if (!state || !data || state.current >= data.length) return;
                var q = data[state.current];
                var html = '<div class="bg-white rounded-xl border-2 border-yellow-200 p-6">';
                html += '<p class="text-sm font-semibold text-yellow-600 mb-2">Pregunta '+(state.current+1)+' de '+data.length+'</p>';
                html += '<h4 class="text-lg font-semibold text-gray-900 mb-4">'+q.pregunta+'</h4>';
                html += '<div class="space-y-3" id="autoeval-'+id+'-opts">';
                q.options.forEach(function(opt, i) {
                    html += '<button class="w-full p-4 border-2 border-gray-200 rounded-lg text-left hover:bg-gray-50 transition-colors" onclick="selectAutoEval('+id+','+i+')">'+opt.text+'</button>';
                });
                html += '</div></div>';
                document.getElementById('autoeval-'+id+'-content').innerHTML = html;
            }
            function selectAutoEval(id, idx) {
                var state = window['_autoState_'+id];
                var data = window._autoEvalData[id];
                var q = data[state.current];
                var btns = document.querySelectorAll('#autoeval-'+id+'-opts button');
                btns.forEach(function(b){ b.disabled = true; });
                if (q.options[idx].correct) {
                    btns[idx].classList.add('bg-green-100','border-green-500');
                    state.score++;
                } else {
                    btns[idx].classList.add('bg-red-100','border-red-500');
                    q.options.forEach(function(o,j){ if(o.correct) btns[j].classList.add('bg-green-100','border-green-500'); });
                }
                var next = document.createElement('div');
                next.className = 'mt-4 text-center';
                var label = state.current < data.length-1 ? 'Siguiente' : 'Ver Resultados';
                next.innerHTML = '<button onclick="nextAutoEval('+id+')" class="px-6 py-3 bg-yellow-500 text-white rounded-lg font-medium hover:bg-yellow-600 transition-colors">'+label+'</button>';
                document.getElementById('autoeval-'+id+'-content').appendChild(next);
            }
            function nextAutoEval(id) {
                var state = window['_autoState_'+id];
                var data = window._autoEvalData[id];
                state.current++;
                if (state.current < data.length) { renderAutoEvalQ(id); return; }
                var container = document.getElementById('autoeval-'+id+'-container');
                container.innerHTML = '<div class="bg-white rounded-xl border-2 border-yellow-200 p-6 text-center"><h4 class="text-2xl font-bold text-gray-900 mb-2">Evaluaci\u00f3n Completada</h4><p class="text-gray-600">Puntaje: <strong>'+state.score+'</strong> / '+data.length+' correctas</p><button onclick="document.getElementById(\'autoeval-'+id+'-container\').classList.add(\'hidden\')" class="mt-4 px-6 py-3 bg-yellow-500 text-white rounded-lg font-medium hover:bg-yellow-600 transition-colors">Cerrar</button></div>';
                if (window.SCORM_API) { SCORM_API.setScore(state.score, data.length); SCORM_API.commit(); }
            }
            </script>
            @endif

            {{-- Navigation between lessons --}}
            <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                <div>
                    @if($index > 0)
                    @php $prevLeccion = $ova->lecciones[$index - 1]; @endphp
                    <a onclick="showLesson({{ $prevLeccion->id }})"
                       class="flex items-center gap-2 px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors duration-200 cursor-pointer">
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
                    <a onclick="showLesson({{ $nextLeccion->id }})"
                       class="flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-medium transition-colors duration-200 cursor-pointer">
                        Siguiente Lección
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    @else
                    <a onclick="showOverview()"
                       class="flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-medium transition-colors duration-200 cursor-pointer">
                        Volver al inicio
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7 7 7"/>
                        </svg>
                    </a>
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
window._totalLessons = {{ $totalLecciones }};

function showLesson(id) {
    var sections = document.querySelectorAll('.lesson-section');
    sections.forEach(function(s) { s.style.display = 'none'; });
    document.getElementById('ova-overview').style.display = 'none';
    document.getElementById('lesson-sidebar').classList.remove('hidden');
    var el = document.getElementById('leccion-' + id);
    if (el) {
        el.style.display = 'block';
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    SCORM_API.setLocation('leccion-' + id);
    if (typeof window._visitedLessons === 'undefined') window._visitedLessons = {};
    window._visitedLessons['l'+id] = true;
    if (window._totalLessons > 0 && Object.keys(window._visitedLessons).length >= window._totalLessons) {
        SCORM_API.setStatus('completed');
    }
    SCORM_API.commit();
}

function showOverview() {
    var sections = document.querySelectorAll('.lesson-section');
    sections.forEach(function(s) { s.style.display = 'none'; });
    document.getElementById('ova-overview').style.display = 'block';
    document.getElementById('lesson-sidebar').classList.add('hidden');
    document.getElementById('ova-overview').scrollIntoView({ behavior: 'smooth', block: 'start' });
    if (window._totalLessons > 0 && window._visitedLessons && Object.keys(window._visitedLessons).length >= window._totalLessons) {
        SCORM_API.setStatus('completed');
    }
    SCORM_API.commit();
}
</script>
@endsection
