<x-ova-layout :ova="$ova" :progreso="$progreso">
    <x-slot name="title">{{ $leccion->titulo }} - Vista previa</x-slot>

    <div class="space-y-6">
        <!-- Encabezado de la lección -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    @if($ova->numero_modulo)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-800 mb-2">
                        Módulo {{ $ova->numero_modulo }}
                    </span>
                    @endif
                    <h1 class="text-3xl font-bold text-gray-900">{{ $leccion->titulo }}</h1>
                </div>
                <span class="bg-purple-100 text-purple-700 px-4 py-2 rounded-full text-sm font-medium">
                    Vista previa - Profesor
                </span>
            </div>

            @if($leccion->objetivo)
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-2">Objetivo</h3>
                <p class="text-gray-600">{{ $leccion->objetivo }}</p>
            </div>
            @endif
        </div>

        <!-- Contenido de la lección -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <x-leccion-contenido :leccion="$leccion" modo="profesor"/>
        </div>

        <!-- Botón para volver -->
        <div class="flex gap-4">
            <a href="{{ route('profesor.ova.vistaEstudiante', $ova->id) }}"
               class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Volver al OVA
            </a>
        </div>
    </div>
</x-ova-layout>