<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Foro</h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

        {{-- Menú lateral --}}
        

        {{-- Contenido principal --}}
        <main class="flex-1 p-6">

            <!-- Bienvenida / descripción -->
            <div class="mb-6 bg-white shadow rounded p-6">
                <h3 class="text-xl font-bold">Foro de OVAs</h3>
                <p class="mt-2 text-gray-700">
                    Aquí los estudiantes podrán interactuar, hacer preguntas y compartir dudas sobre los OVAs.
                </p>
                <button class="mt-4 bg-blue-500 hover:bg-blue-600 text-black font-bold py-2 px-4 rounded">
                    Crear nuevo tema
                </button>
            </div>

            <!-- Lista de temas (placeholders) -->
            <div class="grid grid-cols-1 gap-4">

                @for ($i = 1; $i <= 5; $i++)
                <div class="bg-white shadow rounded p-4">
                    <h4 class="font-semibold text-lg">Tema de ejemplo {{ $i }}</h4>
                    <p class="text-gray-600 mt-1">Este es un resumen del tema o la última actividad del foro.</p>
                    <div class="mt-2 flex gap-2">
                        <a href="#"
                           class="bg-green-500 hover:bg-green-600 text-black font-bold py-1 px-3 rounded">
                            Ver tema
                        </a>
                        <a href="#"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-1 px-3 rounded">
                            Responder
                        </a>
                    </div>
                </div>
                @endfor

            </div>

            <!-- Opcional: futuras estadísticas -->
            <div class="mt-6">
                <h3 class="text-lg font-semibold mb-2">Estadísticas del foro</h3>
                <p class="text-gray-600">
                    Número de temas, mensajes recientes y actividad de estudiantes (en futuras versiones).
                </p>
            </div>

        </main>
    </div>
</x-app-layout>
