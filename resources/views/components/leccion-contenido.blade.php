@props(['leccion', 'modo' => 'estudiante'])

<div class="max-w-7xl mx-auto">

{{-- Objetivo de la lección (solo para estudiantes) --}}
@if($leccion->objetivo) 
<div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-lg p-6 mb-6">
    <div class="flex items-center space-x-2 mb-3">
        <x-heroicon-o-chevron-left class="h-6 w-6 text-yellow-600"/>
        <h3 class="text-xl font-semibold text-yellow-800">Objetivo de la Lección</h3>
    </div>
    <div class="text-gray-700 leading-relaxed">
        {!! nl2br(e($leccion->objetivo)) !!}
    </div>
</div>
@endif

    {{-- Introducción --}}
    @if($leccion->introduccion)
    <div class="bg-blue-50 border-l-4 border-blue-400 rounded-lg p-6 mb-6">
        <div class="flex items-center space-x-2 mb-3">
            <x-heroicon-o-academic-cap class="h-6 w-6 text-blue-600"/>
            <h3 class="text-xl font-semibold text-blue-800">Introducción</h3>
        </div>
        <div class="text-gray-700 leading-relaxed">
            {!! nl2br(e($leccion->introduccion)) !!}
        </div>

        @if($leccion->objetivos)
        <ul class="list-disc list-inside text-gray-700 mt-4">
            @foreach($leccion->objetivos as $obj)
            <li>{{ $obj }}</li>
            @endforeach
        </ul>
        @endif

        <p class="text-sm text-gray-500 italic mt-3">
            💡 Tip: presta atención a los conceptos clave para la actividad de refuerzo.
        </p>
    </div>
    @endif

{{-- Bloques --}}
@if(!empty($leccion->bloques) && is_array($leccion->bloques))
    @foreach($leccion->bloques as $index => $bloque)
        @php
            $tipo = $bloque['tipo'] ?? 'contenido';
            $contenido = $bloque['contenido'] ?? '';
        @endphp

        @if($tipo === 'contenido')
            <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
                <div class="flex items-center space-x-2 mb-3">
                    <x-heroicon-o-book-open class="h-6 w-6 text-purple-600"/>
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
            <div class="bg-blue-50 rounded-2xl shadow-md p-6 mb-6 space-y-4">
                <div class="flex items-center space-x-2 mb-3">
                    <x-heroicon-o-light-bulb class="h-6 w-6 text-blue-600"/>
                    <h3 class="text-xl font-semibold text-blue-800">Actividad de Refuerzo</h3>
                </div>

                @if(!empty($contenido))
                    <div class="text-gray-700 leading-relaxed mb-4">
                        {!! nl2br(e($contenido)) !!}
                    </div>
                @endif
            </div>
        @endif
    @endforeach
@endif

{{-- Actividades de Refuerzo reales --}}
@if($leccion->actividadesRefuerzo->count())
    @foreach($leccion->actividadesRefuerzo as $actividad)
    
        <div class="bg-blue-50 rounded-2xl shadow-md p-6 mb-6 space-y-4">
            <div class="flex items-center space-x-2 mb-3">
                <x-heroicon-o-light-bulb class="h-6 w-6 text-blue-600"/>
                <h3 class="text-xl font-semibold text-blue-800">Actividad de Refuerzo</h3>
            </div>

            <div class="text-gray-700 leading-relaxed mb-4">
                <strong>{{ $actividad->titulo }}</strong>

                @if($actividad->subtipo === 'dragdrop' && $actividad->dragDropItems->count())
                <p>🧩 Drag and drop: {{ $actividad->instrucciones ?? 'Sin instrucciones' }}</p>
                    <ul class="list-disc list-inside mt-2">
                      
                    </ul>
                @elseif($actividad->subtipo === 'quiz')
                    <p>📋 Quiz: {{ $actividad->instrucciones ?? 'Sin instrucciones' }}</p>
                @elseif($actividad->subtipo === 'sopa')
                    <p>🧩 Sopa de Letras: {{ $actividad->instrucciones ?? 'Sin instrucciones' }}</p>
                @elseif($actividad->subtipo === 'crucigrama')
                <p>🧩 Crucigrama: {{ $actividad->instrucciones ?? 'Sin instrucciones' }}</p>
                @elseif($actividad->subtipo === 'memoria')
                <p>🧩 Juego de Memoria: {{ $actividad->instrucciones ?? 'Sin instrucciones' }}</p>
                @endif
            </div>

            {{-- Botón de vista previa --}}
            @if($modo === 'estudiante')
                <a href="{{ route('estudiante.lecciones.actividad', [
                        'leccion' => $leccion->id,
                        'actividad' => $actividad->id
                    ]) }}" 
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg inline-block">
                    📝 Comenzar Actividad
                </a>
            @else
                <a href="{{ route('profesor.ova.lecciones.actividad.preview', [
                        'ova' => $leccion->ova_id,
                        'leccion' => $leccion->id,
                        'actividad' => $actividad->id
                    ]) }}" target="_blank"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg inline-block">
                    👀 Ver Actividad
                </a>
            @endif
        </div>
    @endforeach
@endif





    {{-- Mini-juego --}}
    @if($leccion->juego)
    <div class="bg-green-50 rounded-2xl shadow-md p-6 mb-6">
        <h3 class="text-xl font-semibold text-green-800 mb-3">🎮 Mini-juego</h3>
        <div class="text-gray-700 leading-relaxed mb-4">
            {!! nl2br(e($leccion->juego)) !!}
        </div>

        @if($modo === 'estudiante')
        <a href="{{ route('estudiante.lecciones.juego', $leccion->id) }}"
           class="bg-green-600 hover:bg-green-700 text-black px-5 py-2 rounded-lg inline-block">
            ▶️ Jugar ahora
        </a>
        @else
        <a href="{{ route('profesor.juego.preview', $leccion->id) }}" target="_blank"
           class="bg-green-600 hover:bg-green-700 text-black px-5 py-2 rounded-lg inline-block">
            ▶️ Vista previa Juego
        </a>
        @endif
    </div>
    @endif

{{-- Autoevaluación --}}
@php
$autoeval = $leccion->autoevaluacionRelacion;
@endphp

<div class="bg-yellow-50 rounded-2xl shadow-md p-6 space-y-4">
    <div class="flex items-center space-x-2 mb-3">
        <x-heroicon-o-clipboard-document-list class="h-6 w-6 text-yellow-600"/>
        <h3 class="text-xl font-semibold text-yellow-800">Autoevaluación</h3>
    </div>

    @if($autoeval && $autoeval->preguntas->count())
        {{-- Mostrar botón solo si existen preguntas --}}
        @if($modo === 'estudiante')
            <a href="{{ route('estudiante.lecciones.autoevaluacion', $leccion->id) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg inline-block">
               📝 Comenzar Quiz
            </a>
        @else
            <a href="{{ route('profesor.leccion.autoevaluacion', $leccion->id) }}" target="_blank"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg inline-block">
               👀 Ver Evaluación
            </a>
        @endif
    @else
        <p class="text-gray-500 italic">Esta lección no tiene autoevaluación disponible.</p>
    @endif
</div>
