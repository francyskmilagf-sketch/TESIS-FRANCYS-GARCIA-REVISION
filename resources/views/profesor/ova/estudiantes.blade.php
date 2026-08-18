<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Estudiantes asignados a {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">

            {{-- Botones superiores --}}
            <div class="mb-4 flex flex-wrap gap-2">
                <a href="{{ route('profesor.dashboard') }}" 
                   class="btn-secondary">
                    &larr; Volver al Dashboard
                </a>

                <a href="{{ route('profesor.ova.index') }}" 
                   class="btn-primary">
                    Ver todos los OVAs
                </a>

                <a href="{{ route('profesor.ova.estudiantes.descargar', $ova->id) }}" 
                   class="btn-success">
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
                                       class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-primary-700 hover:bg-primary-200">
                                       Ver perfil
                                    </a>
                                    <a href="{{ route('profesor.estudiantes.asignar', $estudiante->id) }}" 
                                       class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-blue-700 hover:bg-blue-200">
                                       Asignar OVA
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-empty-state icon="users" title="No hay estudiantes asignados a este OVA" />
                @endif
            </div>
    </div>
</x-app-layout>

