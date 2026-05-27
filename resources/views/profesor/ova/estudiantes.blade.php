<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Estudiantes asignados a {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

        {{-- Menú lateral del estudiante --}}
        

        {{-- Contenido principal --}}
        <main class="flex-1 p-6">

            {{-- Botones superiores --}}
            <div class="mb-4 flex flex-wrap gap-2">
                <a href="{{ route('profesor.dashboard') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                    ← Volver al Dashboard
                </a>

                <a href="{{ route('profesor.ova.index') }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-black font-bold py-2 px-4 rounded">
                    Ver todos los OVAs
                </a>

                <a href="#" 
                   class="bg-green-500 hover:bg-green-600 text-black font-bold py-2 px-4 rounded">
                    Descargar lista
                </a>
            </div>

            {{-- Lista de estudiantes --}}
            <div class="bg-white shadow rounded p-6">
                @if($estudiantes->count())
                    <ul class="space-y-2">
                        @foreach($estudiantes as $estudiante)
                            <li class="p-2 border rounded flex justify-between items-center">
                                <span>{{ $estudiante->name }} ({{ $estudiante->email }})</span>
                                
                                {{-- Botones por estudiante --}}
                                <div class="flex gap-2">
                                    <a href="{{ route('profesor.estudiantes.show', $estudiante->id) }}" 
                                       class="bg-purple-500 hover:bg-purple-600 text-black px-3 py-1 rounded text-sm">
                                       Ver perfil
                                    </a>
                                    <a href="{{ route('profesor.estudiantes.asignar', $estudiante->id) }}" 
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                       Asignar OVA
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500">No hay estudiantes asignados a este OVA.</p>
                @endif
            </div>

        </main>
    </div>
</x-app-layout>

