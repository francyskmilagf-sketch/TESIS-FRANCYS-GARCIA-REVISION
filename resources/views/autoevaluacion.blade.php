<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold text-primary-600">Autoevaluación</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(isset($quizData) && count($quizData) > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div id="quiz-container">
                            @foreach($quizData as $index => $pregunta)
                                <div class="mb-6 p-4 border rounded-lg">
                                    <h3 class="font-semibold mb-3">{{ $index + 1 }}. {{ $pregunta['question'] }}</h3>
                                    <div class="space-y-2">
                                        @foreach($pregunta['options'] as $option)
                                            <label class="flex items-center p-3 border rounded hover:bg-gray-50 cursor-pointer">
                                                <input type="radio" name="pregunta_{{ $index }}" value="{{ $loop->index }}" class="mr-3">
                                                <span>{{ $option['text'] }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                            
                            <button type="submit" class="btn-primary px-6 py-2 rounded-lg">
                                Enviar Respuestas
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                No hay preguntas disponibles para esta autoevaluación.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
