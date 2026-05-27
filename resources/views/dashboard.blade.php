<x-app-layout> 
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6 px-6">

        {{-- Panel Alumno --}}
        <div class="mb-6 bg-white shadow rounded p-6">
            <h3 class="text-xl font-bold text-green-600">Panel del Alumno</h3>
            <p class="mt-2 text-gray-700">
                Aquí puedes ver tus OVAs asignados y tu progreso.
            </p>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('estudiante.dashboard') }}" 
                   class="bg-green-500 hover:bg-green-700 text-black font-bold py-2 px-4 rounded transition-colors duration-200">
                   Ir al Dashboard de Alumno
                </a>
            </div>
        </div>

        {{-- Panel Administrador --}}
        <div class="mb-6 bg-white shadow rounded p-6">
            <h3 class="text-xl font-bold text-red-600">Panel del Administrador</h3>
            <p class="mt-2 text-gray-700">
                Controla usuarios y revisa estadísticas generales.
            </p>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('admin.dashboard') }}" 
                   class="bg-red-500 hover:bg-red-700 text-black font-bold py-2 px-4 rounded transition-colors duration-200">
                   Ir al Dashboard de Administrador
                </a>
            </div>
        </div>

        {{-- Panel Profesor --}}
        <div class="mb-6 bg-white shadow rounded p-6">
            <h3 class="text-xl font-bold text-blue-600">Panel del Profesor</h3>
            <p class="mt-2 text-gray-700">
                Gestiona tus OVAs, agrega lecciones y supervisa el contenido de tu asignatura.
            </p>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('profesor.dashboard') }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-black font-bold py-2 px-4 rounded transition-colors duration-200">
                   Ir al Panel de Profesor
                </a>
            </div>
        </div>

    </div>
</x-app-layout>
