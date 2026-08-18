<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            OVA: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6 space-y-6">
            {{-- Descripción --}}
            <p class="mb-4">{{ $ova->descripcion }}</p>

            {{-- Progreso --}}
            <div>
                <strong>Progreso:</strong>
                <div class="w-full bg-gray-200 rounded-full h-3 mt-1">
                    <div class="bg-green-500 h-3 rounded-full transition-all duration-1000" data-width="{{ $progreso }}" style="width:0%"></div>
                </div>
                <span class="text-base text-gray-600">{{ $progreso }}% completado</span>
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
                                   class="btn-primary text-sm px-3 py-1">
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
</x-app-layout>
