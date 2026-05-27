<x-ova-layout :ova="$ova" :progreso="$progreso">
    <x-slot name="title">Vista de Estudiante: {{ $ova->titulo }}</x-slot>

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
                <p class="text-sm text-gray-500 mt-2 text-right">{{ $progreso }}% completado</p>
            </div>

            <!-- Lecciones -->
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Lecciones</h3>
            @if($ova->lecciones->count() > 0)
                <div class="grid gap-4">
                    @foreach($ova->lecciones as $leccion)
                        <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h4 class="font-semibold text-lg text-gray-800">{{ $leccion->titulo }}</h4>
                                    @if($leccion->objetivo)
                                    <p class="text-sm text-gray-500 mt-1">{{ Str::limit($leccion->objetivo, 100) }}</p>
                                    @endif
                                </div>
                                <a href="{{ route('profesor.lecciones.preview', $leccion->id) }}"
                                   class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                    Vista previa
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600">Este OVA no tiene lecciones.</p>
            @endif
        </div>

        <!-- Botones de navegación -->
        <div class="flex gap-4">
            <a href="{{ route('profesor.ova.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Volver a Mis OVAs
            </a>
        </div>
    </div>
</x-ova-layout>