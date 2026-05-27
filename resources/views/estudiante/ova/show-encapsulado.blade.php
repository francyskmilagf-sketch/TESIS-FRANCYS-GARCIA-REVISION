<x-ova-layout :ova="$ova" :progreso="$progreso">
    <x-slot name="title">OVA: {{ $ova->titulo }}</x-slot>

    <div class="space-y-8">
        <!-- Información del OVA -->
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
                    <div class="text-3xl font-bold text-primary-600">{{ $progreso }}%</div>
                </div>
            </div>

            @if($ova->descripcion)
            <p class="text-gray-600 text-lg mb-6">{{ $ova->descripcion }}</p>
            @endif

            <!-- Barra de progreso -->
            <div class="mb-6">
                <div class="w-full bg-gray-200 rounded-full h-4">
                    <div class="bg-gradient-to-r from-primary-500 to-primary-700 h-4 rounded-full transition-all duration-500" style="width: {{ $progreso }}%"></div>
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
                <a href="#" class="text-blue-600 hover:text-blue-800 text-sm underline">
                    Ver guía: {{ $ova->guia->titulo ?? 'Descargar' }}
                </a>
            </div>
            @endif
        </div>

        <!-- Lecciones -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Lecciones
            </h2>

            @if($ova->lecciones->count() > 0)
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
                                <p class="text-sm text-gray-500 mt-1">{{ Str::limit($leccion->objetivo, 100) }}</p>
                                @endif
                            </div>
                        </div>
                        <a href="{{ ($modo ?? 'estudiante') === 'profesor' ? route('profesor.lecciones.preview', $leccion->id) : route('estudiante.leccion.show', $leccion->id) }}"
                           class="flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-medium transition-colors duration-200">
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
</x-ova-layout>