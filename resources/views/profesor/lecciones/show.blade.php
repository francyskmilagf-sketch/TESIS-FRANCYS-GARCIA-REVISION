<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
           Lección: {{ $leccion->titulo }} (Módulo: {{ $ova->titulo }})
        </h2>
    </x-slot>

<div class="flex min-h-screen bg-gray-100">


    <div class="py-6 px-6">
        <div class="max-w-4xl mx-auto bg-white shadow rounded p-6">

            <!-- Objetivo -->
            @if($leccion->objetivo)
                <h3 class="text-lg font-semibold mb-2">Objetivo de la lección</h3>
                <div class="prose mb-4">{!! nl2br(e($leccion->objetivo)) !!}</div>
            @endif

            <!-- Introducción -->
            @if($leccion->introduccion)
                <h3 class="text-lg font-semibold mb-2">Introducción</h3>
                <div class="prose mb-4">{!! nl2br(e($leccion->introduccion)) !!}</div>
            @endif

            <!-- Bloques de contenido -->
            @if(!empty($leccion->bloques))
                @foreach($leccion->bloques as $bloque)
                    @php
                        $data = is_string($bloque) ? json_decode($bloque, true) : $bloque;
                        $tipo = $data['tipo'] ?? 'contenido';
                        $contenido = $data['contenido'] ?? '';
                    @endphp

                    @if($tipo === 'contenido' && !empty($contenido))
                        <h3 class="text-lg font-semibold mb-2">Contenido</h3>
                        <div class="prose mb-4">
                            {!! nl2br(e(is_array($contenido) ? json_encode($contenido, JSON_PRETTY_PRINT) : $contenido)) !!}
                        </div>
                    @endif
                @endforeach
            @endif

            <!-- Actividades de refuerzo -->
            @if($leccion->actividadesRefuerzo && $leccion->actividadesRefuerzo->count())
                <h3 class="text-lg font-semibold mt-6 mb-2">Actividades de Refuerzo</h3>
                @foreach($leccion->actividadesRefuerzo as $act)
                    <div class="border rounded p-4 mb-4">
                        <h4 class="text-md font-semibold mb-1">Actividad: {{ ucfirst($act->subtipo) }}</h4>
                        @if($act->instrucciones)
                            <p><strong>Instrucciones:</strong> {{ $act->instrucciones }}</p>
                        @endif

                        @if($act->subtipo === 'dragdrop' && $act->dragdropItems->count())
                            <ul>
                                @foreach($act->dragdropItems as $item)
                                    <li>{{ $item->texto }} (Zona: {{ $item->zona }})</li>
                                @endforeach
                            </ul>
                        @elseif($act->subtipo === 'crucigrama' && $act->crucigrama)
                            <ul>
                                @foreach($act->crucigrama->palabras as $p)
                                    <li>{{ $p->palabra }} - {{ $p->pista }}</li>
                                @endforeach
                            </ul>
                        @elseif($act->subtipo === 'sopa' && $act->sopaDeLetras)
                            <ul>
                                @foreach($act->sopaDeLetras->palabras as $p)
                                    <li>{{ $p->palabra }}</li>
                                @endforeach
                            </ul>
                        @elseif($act->subtipo === 'memoria' && $act->memoria)
                            <ul>
                                @foreach($act->memoria->cartas as $c)
                                    <li>{{ $c->contenido }} (Par ID: {{ $c->pair_id }})</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            @endif

            <!-- Autoevaluación -->
            @if($leccion->autoevaluacion)
                <h3 class="text-lg font-semibold mb-2">Autoevaluación</h3>
                <div class="prose mb-4">{!! nl2br(e($leccion->autoevaluacion)) !!}</div>
            @endif

            <div class="flex space-x-4 mt-4">
                <a href="{{ route('profesor.ova.lecciones.edit', [$ova->id, $leccion->id]) }}" 
                   class="text-blue-600 hover:underline">Editar</a>
                <a href="{{ route('profesor.ova.show', $ova->id) }}" 
                   class="text-gray-600 hover:underline">Volver al Módulo</a>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
