<x-ova-actividad-layout :ova="$ova" :leccion="$leccion" :actividad="$actividad" :title="'Memoria: ' . ($actividad->titulo ?? 'Actividad')">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            @if(isset($actividad) && $actividad && $actividad->titulo)
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $actividad->titulo }}</h1>
            @endif

            @if(isset($actividad) && $actividad && $actividad->instrucciones)
            <p class="text-gray-600 mb-6">{{ $actividad->instrucciones }}</p>
            @endif

            @if(isset($actividad) && $actividad && $actividad->memoria && $actividad->memoria->cartas && $actividad->memoria->cartas->count() > 0)
                @include('components.actividades.memoria', ['actividad' => $actividad])
            @else
                <x-empty-state icon="inbox" title="No hay cartas disponibles para esta actividad" />
            @endif
        </div>
    </div>
</x-ova-actividad-layout>