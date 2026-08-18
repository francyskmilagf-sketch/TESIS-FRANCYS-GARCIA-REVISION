<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Detalles del OVA: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
            <div class="mb-4">
                <a href="{{ route('profesor.ova.index') }}" class="btn-secondary">&larr; Volver a la lista de OVA</a>
            </div>
            <!-- Información del OVA -->
            <h3 class="text-lg font-semibold">Módulo {{ $ova->numero_modulo }}</h3>
            <p class="mt-2 text-gray-600">{{ $ova->descripcion }}</p>

            <div class="h-px bg-gradient-to-r from-transparent via-primary-200 to-transparent my-4"></div>

<!-- Guía del Módulo -->
<div class="h-px bg-gradient-to-r from-transparent via-primary-200 to-transparent my-6"></div>
<h3 class="text-lg font-semibold mb-2">📘 Guía del Módulo</h3>

@if($ova->guia)
    <div class="bg-gray-50 border border-gray-200 rounded p-4">
        {{-- Título resumido --}}
        <h4 class="text-md font-bold text-blue-700">{{ $ova->guia->titulo ?? 'Guía del Módulo' }}</h4>

        {{-- Descripción resumida --}}
        <p class="text-gray-700 mt-1">
            {{ Str::limit($ova->guia->descripcion, 150) }}
        </p>

        {{-- Botón para ir a la página completa --}}
        <div class="flex gap-2 mt-4">
            <a href="{{ route('profesor.guia.show', $ova->id) }}"
                class="btn-success text-sm px-3 py-1">
                👁 Ver Guía Completa
            </a>
        </div>
    </div>
@else
    <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <p class="text-gray-600 text-base mb-3">Este módulo aún no tiene una guía.</p>
        <a href="{{ route('profesor.guia.create', $ova->id) }}" class="btn-primary text-sm">+ Crear Guía del Módulo</a>
    </div>
@endif

<!-- Glosario -->
<div class="h-px bg-gradient-to-r from-transparent via-primary-200 to-transparent my-6"></div>
<h3 class="text-lg font-semibold mb-2">📖 Glosario</h3>

@if($ova->glosarioTerminos && $ova->glosarioTerminos->count())
    <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <p class="text-gray-700">{{ $ova->glosarioTerminos->count() }} términos registrados</p>
        <div class="flex gap-2 mt-4">
            <a href="{{ route('profesor.ova.glosario.index', $ova->id) }}"
                class="btn-primary text-sm px-3 py-1">
                Gestionar Glosario
            </a>
        </div>
    </div>
@else
    <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <p class="text-gray-600 text-base mb-3">Este módulo aún no tiene términos en el glosario.</p>
        <a href="{{ route('profesor.ova.glosario.create', $ova->id) }}" class="btn-primary text-sm">+ Agregar Término</a>
    </div>
@endif

            <!-- Enlaces Web -->
            <div class="h-px bg-gradient-to-r from-transparent via-primary-200 to-transparent my-6"></div>
            <h3 class="text-lg font-semibold mb-2">🌐 Enlaces Web</h3>

            @if($ova->enlacesWeb && $ova->enlacesWeb->count())
                <div class="bg-gray-50 border border-gray-200 rounded p-4">
                    <p class="text-gray-700">{{ $ova->enlacesWeb->count() }} enlaces registrados</p>
                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('profesor.ova.enlaces-web.index', $ova->id) }}"
                            class="btn-primary text-sm px-3 py-1">
                            Gestionar Enlaces Web
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <p class="text-gray-600 text-base mb-3">Este módulo aún no tiene enlaces web.</p>
        <a href="{{ route('profesor.ova.enlaces-web.create', $ova->id) }}" class="btn-primary text-sm">+ Agregar Enlace</a>
    </div>
            @endif

            <!-- Referencias Bibliográficas -->
            <div class="h-px bg-gradient-to-r from-transparent via-primary-200 to-transparent my-6"></div>
            <h3 class="text-lg font-semibold mb-2">📚 Referencias Bibliográficas</h3>

            @if($ova->referencias && $ova->referencias->count())
                <div class="bg-gray-50 border border-gray-200 rounded p-4">
                    <p class="text-gray-700">{{ $ova->referencias->count() }} referencias registradas</p>
                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('profesor.ova.referencias.index', $ova->id) }}"
                            class="btn-primary text-sm px-3 py-1">
                            Gestionar Referencias
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <p class="text-gray-600 text-base mb-3">Este módulo aún no tiene referencias bibliográficas.</p>
        <a href="{{ route('profesor.ova.referencias.create', $ova->id) }}" class="btn-primary text-sm">+ Agregar Referencia</a>
    </div>
            @endif

            <!-- Evaluaciones (Pre-test / Post-test) -->
            <div class="h-px bg-gradient-to-r from-transparent via-primary-200 to-transparent my-6"></div>
            <h3 class="text-lg font-semibold mb-2">📝 Evaluaciones</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="bg-gray-50 border border-gray-200 rounded p-4">
                    <h4 class="font-semibold text-gray-800 mb-1">Pre-test</h4>
                    <p class="text-base text-gray-600 mb-3">
                        @php $preTest = $ova->evaluaciones->where('tipo', 'pre')->first(); @endphp
                        @if($preTest)
                            {{ $preTest->preguntas->count() }} preguntas
                        @else
                            No creado aún
                        @endif
                    </p>
                    <a href="{{ route('profesor.ova.evaluacion.edit', [$ova->id, 'pre']) }}"
                       class="btn-primary text-sm px-3 py-1">
                        {{ $preTest ? 'Editar Pre-test' : '+ Crear Pre-test' }}
                    </a>
                </div>

                <div class="bg-gray-50 border border-gray-200 rounded p-4">
                    <h4 class="font-semibold text-gray-800 mb-1">Post-test</h4>
                    <p class="text-base text-gray-600 mb-3">
                        @php $postTest = $ova->evaluaciones->where('tipo', 'post')->first(); @endphp
                        @if($postTest)
                            {{ $postTest->preguntas->count() }} preguntas
                        @else
                            No creado aún
                        @endif
                    </p>
                    <a href="{{ route('profesor.ova.evaluacion.edit', [$ova->id, 'post']) }}"
                       class="btn-primary text-sm px-3 py-1">
                        {{ $postTest ? 'Editar Post-test' : '+ Crear Post-test' }}
                    </a>
                </div>
            </div>

            <!-- Créditos -->
            <div class="h-px bg-gradient-to-r from-transparent via-primary-200 to-transparent my-6"></div>
            <h3 class="text-lg font-semibold mb-2">©️ Créditos</h3>

            @if($ova->creditos)
                <div class="bg-gray-50 border border-gray-200 rounded p-4">
                    <p class="text-gray-700">{{ $ova->creditos->tesista }} — {{ $ova->creditos->anio_produccion }}</p>
                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('profesor.ova.creditos.edit', [$ova->id, $ova->creditos->id]) }}"
                            class="btn-primary text-sm px-3 py-1">
                            Editar Créditos
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <p class="text-gray-600 text-base mb-3">Este módulo aún no tiene créditos.</p>
        <a href="{{ route('profesor.ova.creditos.create', $ova->id) }}" class="btn-primary text-sm">+ Agregar Créditos</a>
    </div>
            @endif

            <!-- Listado de Lecciones -->
            <h3 class="text-lg font-semibold mt-6 mb-2">Lecciones</h3>
            <div class="bg-gray-50 border border-gray-200 rounded p-4 space-y-3">
                @forelse ($ova->lecciones as $leccion)
                    <div class="bg-white border border-gray-200 rounded-lg p-4 flex items-center justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <strong class="text-gray-900">{{ $leccion->titulo }}</strong>
                            <p class="text-gray-500 text-sm mt-0.5">{{ Str::limit($leccion->objetivo, 120) }}</p>
                        </div>
                        <div class="flex items-center gap-1.5 flex-shrink-0">
                            <a href="{{ route('profesor.ova.lecciones.show', [$ova->id, $leccion->id]) }}"
                               class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-primary-700 hover:bg-primary-200">Ver</a>
                            <a href="{{ route('profesor.ova.lecciones.edit', [$ova->id, $leccion->id]) }}"
                               class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-gray-600 hover:bg-gray-200">Editar</a>
                            <form action="{{ route('profesor.ova.lecciones.destroy', [$ova->id, $leccion->id]) }}"
                                  method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta lección?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-red-700 hover:bg-red-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="book" title="Este OVA aún no tiene lecciones" class="py-8" />
                @endforelse

                <div class="flex gap-2 mt-4">
                    <a href="{{ route('profesor.ova.lecciones.create', $ova->id) }}"
                        class="btn-primary text-sm px-3 py-1">
                        + Agregar Lección
                    </a>
                </div>
            </div>

         </div>
</x-app-layout>
