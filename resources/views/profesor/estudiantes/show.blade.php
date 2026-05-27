<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ficha Académica: {{ $estudiante->name }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">

        {{-- Menú lateral del profesor --}}
        

        {{-- Contenido principal --}}
        <main class="flex-1 p-6">

            {{-- Ficha académica --}}
            <div class="bg-white shadow rounded p-6 space-y-6">

                {{-- Información básica --}}
                <div class="grid grid-cols-2 gap-4">
                    <div><strong>Nombre:</strong> {{ $estudiante->name }}</div>
                    <div><strong>Email:</strong> {{ $estudiante->email }}</div>
                    <div><strong>Matrícula:</strong> {{ $estudiante->matricula ?? 'N/A' }}</div>
                    <div><strong>Grupo:</strong> {{ $estudiante->grupo ?? 'N/A' }}</div>
                </div>

                {{-- OVAs asignados --}}
                <div>
                    <h3 class="font-semibold text-lg mb-2">OVAs Inscritos</h3>
                    @if($estudiante->ovas->count() > 0)
                        <ul class="space-y-2">
                            @foreach($estudiante->ovas as $ova)
                                <li class="p-2 border rounded">
                                    <div class="flex justify-between items-center">
                                        <span class="font-semibold">{{ $ova->titulo }}</span>
                                        <span class="text-sm text-gray-600">{{ $ova->progreso_estudiante ?? 0 }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3 mt-1">
                                        <div class="bg-blue-500 h-3 rounded-full" style="width: {{ $ova->progreso_estudiante ?? 0 }}%"></div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-600">El estudiante no está inscrito en ningún OVA.</p>
                    @endif
                </div>

                {{-- Últimas lecciones completadas --}}
                <div>
                    <h3 class="font-semibold text-lg mb-2">Últimas Lecciones Completadas</h3>
                    @if($ultimasLecciones->count() > 0)
                        <ul class="list-disc pl-6">
                            @foreach($ultimasLecciones as $leccion)
                                <li>{{ $leccion->titulo }} (OVA: {{ $leccion->ova->titulo }})</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-600">No hay lecciones completadas recientemente.</p>
                    @endif
                </div>

                {{-- Notas / calificaciones --}}
                <div>
                    <h3 class="font-semibold text-lg mb-2">Notas / Calificaciones</h3>
                    @if($estudiante->ovas->count() > 0)
                        <ul class="space-y-1">
                            @foreach($estudiante->ovas as $ova)
                                <li>
                                    <strong>{{ $ova->titulo }}:</strong> 
                                    {{ $estudiante->nota($ova->id) ?? 'Sin calificación' }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-600">No hay calificaciones disponibles.</p>
                    @endif
                </div>

                {{-- Comentarios / retroalimentación --}}
                <div>
                    <h3 class="font-semibold text-lg mb-2">Comentarios del Profesor</h3>

                    @if($estudiante->comentarios->count() > 0)
                        <ul class="space-y-1 mb-2">
                            @foreach($estudiante->comentarios as $comentario)
                                <li class="p-2 border rounded bg-gray-50">
                                    <strong>{{ $comentario->profesor->name }}:</strong> {{ $comentario->contenido }}
                                    <span class="text-sm text-gray-500">({{ $comentario->created_at->format('d/m/Y') }})</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-600">No hay comentarios registrados.</p>
                    @endif
                </div>

                {{-- Botones de acción --}}
                <div class="mt-4 space-x-2">
                    <a href="{{ route('profesor.estudiantes.asignar', $estudiante->id) }}" 
                       class="inline-block bg-green-500 hover:bg-green-600 text-black px-4 py-2 rounded">
                       Asignar OVA
                    </a>
                    <a href="{{ route('profesor.estudiantes.index') }}" 
                       class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                       Volver a Gestión de Estudiantes
                    </a>
                </div>
            </div>

            {{-- Formulario para nuevo comentario --}}
            <div class="bg-white shadow rounded p-6 mt-6">
                <h3 class="font-semibold text-lg mb-2">Agregar Comentario</h3>
                <form action="{{ route('profesor.estudiantes.comentarios.store', $estudiante->id) }}" method="POST">
                    @csrf
                    <textarea name="contenido" rows="3" class="w-full border rounded p-2" placeholder="Escribe tu comentario..." required></textarea>
                    <button type="submit" class="mt-2 bg-blue-500 hover:bg-blue-600 text-black px-4 py-2 rounded">
                        Guardar
                    </button>
                </form>
            </div>

        </main>
    </div>
</x-app-layout>
