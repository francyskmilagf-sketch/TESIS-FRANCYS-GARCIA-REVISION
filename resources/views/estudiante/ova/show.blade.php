<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            OVA: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

        {{-- Menú lateral del estudiante --}}
        

        {{-- Contenido principal --}}
        <main class="flex-1 p-6 space-y-6">
            <div class="bg-white shadow rounded p-6 space-y-6">
                {{-- Descripción --}}
                <p class="mb-4">{{ $ova->descripcion }}</p>

                {{-- Progreso --}}
                <div>
                    <strong>Progreso:</strong>
                    <div class="w-full bg-gray-200 rounded-full h-3 mt-1">
                        <div class="bg-green-500 h-3 rounded-full" style="width: {{ $progreso }}%"></div>
                    </div>
                    <span class="text-sm text-gray-600">{{ $progreso }}% completado</span>
                </div>

                {{-- Lecciones --}}
                <h3 class="font-semibold text-lg mt-4">Lecciones</h3>
                @if($ova->lecciones->count() > 0)
                    <ul class="space-y-2">
                        @foreach($ova->lecciones as $leccion)
                            <li class="p-2 border rounded flex justify-between items-center">
                                <span>{{ $leccion->titulo }}</span>

                                @if($modo === 'estudiante')
                                    {{-- Botón real para estudiante --}}
                                    <a href="{{ route('estudiante.leccion.show', $leccion->id) }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-black px-3 py-1 rounded text-sm">
                                       Ver
                                    </a>
                                @else
                                    {{-- Simulación para profesor --}}
                                    <span class="text-gray-500 text-sm italic">[Vista previa]</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-600">Este OVA no tiene lecciones.</p>
                @endif
            </div>
        </main>
    </div>
</x-app-layout>
