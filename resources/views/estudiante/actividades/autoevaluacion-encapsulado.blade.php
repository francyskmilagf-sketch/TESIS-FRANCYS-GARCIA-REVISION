<x-ova-actividad-layout :ova="$ova" :leccion="$leccion" :title="'Autoevaluación'">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Autoevaluación</h1>

            @if(isset($leccion) && $leccion)
            <p class="text-gray-600 mb-6">{{ $leccion->titulo }}</p>
            @endif

            @if(isset($quizData) && count($quizData) > 0)
                @include('components.actividades.quiz', ['quizData' => $quizData])
            @else
                <div class="text-center py-12 text-gray-500">
                    <p>No hay preguntas disponibles para esta autoevaluación.</p>
                </div>
            @endif
        </div>
    </div>
</x-ova-actividad-layout>