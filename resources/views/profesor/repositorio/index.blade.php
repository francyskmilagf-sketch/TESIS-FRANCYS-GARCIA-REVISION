<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Repositorio de Materiales</h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

        {{-- Menú lateral --}}
        

        {{-- Contenido principal --}}
        <main class="flex-1 p-6">

            <!-- Bienvenida / descripción -->
            <div class="mb-6 bg-white shadow rounded p-6">
                <h3 class="text-xl font-bold">Repositorio de libros y materiales</h3>
                <p class="mt-2 text-gray-700">
                    Aquí podrás subir o consultar libros y recursos relacionados con tus OVAs. 
                    Esta sección es para referencia de los estudiantes.
                </p>
                <button class="mt-4 bg-blue-500 hover:bg-blue-600 text-black font-bold py-2 px-4 rounded">
                    Agregar nuevo recurso
                </button>
            </div>

            <!-- Lista de recursos (placeholders) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                
                @for ($i = 1; $i <= 6; $i++)
                <div class="bg-white shadow rounded p-4 flex flex-col justify-between">
                    <h4 class="font-semibold text-lg">Libro de ejemplo {{ $i }}</h4>
                    <p class="text-gray-600 mt-1">Descripción breve del libro o material de apoyo.</p>
                    <div class="mt-2 flex gap-2">
                        <a href="#"
                           class="bg-green-500 hover:bg-green-600 text-black font-bold py-1 px-3 rounded">
                           Ver
                        </a>
                        <a href="#"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-1 px-3 rounded">
                           Descargar
                        </a>
                    </div>
                </div>
                @endfor

            </div>

            <!-- Opcional: futuras estadísticas -->
            <div class="mt-6">
                <h3 class="text-lg font-semibold mb-2">Estadísticas del repositorio</h3>
                <p class="text-gray-600">
                    Total de libros, materiales más descargados y recursos recientes (en futuras versiones).
                </p>
            </div>

        </main>
    </div>
</x-app-layout>
