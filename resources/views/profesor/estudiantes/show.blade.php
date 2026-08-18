<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Perfil del Estudiante
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
        <div class="mb-4">
            <a href="{{ route('profesor.estudiantes.index') }}" class="btn-secondary">&larr; Volver a Gestión de Estudiantes</a>
        </div>
        <p class="mt-2 mb-6 text-gray-900 font-sans">{{ $estudiante->name }} — Vista del Profesor</p>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Columna izquierda: Foto + datos básicos --}}
            <div class="lg:col-span-1 space-y-6">

                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Foto de Perfil</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        <div class="flex flex-col items-center">
                            @if($estudiante->profile_photo_path)
                                <img src="{{ Storage::url($estudiante->profile_photo_path) }}"
                                     alt="{{ $estudiante->name }}"
                                     class="w-32 h-32 rounded-full object-cover mb-4 border-4 border-primary-100">
                            @else
                                <div class="w-32 h-32 rounded-full bg-primary-100 flex items-center justify-center mb-4 border-4 border-primary-200">
                                    <span class="text-4xl font-bold text-primary-600">{{ substr($estudiante->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                                {{ ($estudiante->estado ?? 'activo') == 'activo' ? 'bg-green-100 text-green-800' : (($estudiante->estado ?? '') == 'pendiente' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($estudiante->estado ?? 'Activo') }}
                            </span>
                        </div>
                    </div>
                </x-dashboard.card>

                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Información General</h3>
                        </div>
                    </x-slot>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Nombre Completo</label>
                            <p class="mt-1 text-gray-900 font-sans">{{ $estudiante->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Correo Electrónico</label>
                            <p class="mt-1 text-gray-900 font-sans">{{ $estudiante->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Matrícula</label>
                            <p class="mt-1 text-gray-900 font-sans">{{ $estudiante->matricula ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Grupo</label>
                            <p class="mt-1 text-gray-900 font-sans">{{ $estudiante->grupo ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Última Conexión</label>
                            <p class="mt-1 text-gray-900 font-sans">{{ $estudiante->last_login_at ? $estudiante->last_login_at->format('d/m/Y H:i') : 'Nunca' }}</p>
                        </div>
                    </div>
                </x-dashboard.card>

            </div>

            {{-- Columna derecha: Estadísticas, OVAs, Calificaciones, Comentarios --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Resumen / Estadísticas --}}
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Resumen Académico</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="bg-primary-50 rounded-lg p-4 text-center">
                                <p class="text-2xl font-bold text-primary-600">{{ $progresoGlobal }}%</p>
                                <p class="text-sm text-gray-600 font-sans">Progreso Global</p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-4 text-center">
                                <p class="text-2xl font-bold text-green-600">{{ $ovasCompletadas }}/{{ $totalOvas }}</p>
                                <p class="text-sm text-gray-600 font-sans">OVAs Completados</p>
                            </div>
                            <div class="bg-blue-50 rounded-lg p-4 text-center">
                                <p class="text-2xl font-bold text-blue-600">{{ $totalLeccionesCompletadas }}/{{ $totalLecciones }}</p>
                                <p class="text-sm text-gray-600 font-sans">Lecciones Completadas</p>
                            </div>
                            <div class="bg-amber-50 rounded-lg p-4 text-center">
                                <p class="text-2xl font-bold text-amber-600">{{ $promedioGlobal ?? '—' }}</p>
                                <p class="text-sm text-gray-600 font-sans">Promedio General</p>
                            </div>
                        </div>
                    </div>
                </x-dashboard.card>

                {{-- OVAs Asignados --}}
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">OVAs Asignados</h3>
                            <a href="{{ route('profesor.estudiantes.asignar', $estudiante->id) }}"
                               class="btn-info text-xs px-2 py-1">
                                 + Asignar OVA
                            </a>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        @if($estudiante->ovas->count() > 0)
                            <div class="space-y-4">
                                @foreach($estudiante->ovas as $ova)
                                    <div class="border rounded-lg p-4">
                                        <div class="flex justify-between items-center mb-2">
                                            <div>
                                                <span class="font-semibold text-gray-900">{{ $ova->titulo }}</span>
                                                <span class="text-sm text-gray-500 ml-2">{{ $ova->completadas }}/{{ $ova->total_lecciones }} lecciones</span>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                @if($ova->promedio !== null)
                                                    <span class="text-sm font-semibold px-2 py-1 rounded
                                                        {{ $ova->promedio >= 7 ? 'bg-green-100 text-green-800' : ($ova->promedio >= 5 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                        Nota: {{ number_format($ova->promedio, 1) }}
                                                    </span>
                                                @endif
                                                <span class="text-sm font-semibold text-primary-600">{{ $ova->progreso_estudiante }}%</span>
                                            </div>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="bg-primary-500 h-2.5 rounded-full transition-all" style="width: {{ $ova->progreso_estudiante }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-600 font-sans">El estudiante no está inscrito en ningún OVA.</p>
                        @endif
                    </div>
                </x-dashboard.card>

                {{-- Últimas Lecciones Completadas --}}
                @if($ultimasLecciones->count() > 0)
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Últimas Actividades</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        <ul class="divide-y divide-gray-100">
                            @foreach($ultimasLecciones as $leccion)
                                <li class="py-3 flex items-center justify-between">
                                    <div>
                                        <p class="text-gray-900 font-medium">{{ $leccion->titulo }}</p>
                                        <p class="text-sm text-gray-500">OVA: {{ $leccion->ova->titulo }}</p>
                                    </div>
                                    <div class="text-right">
                                        @if($leccion->pivot->nota)
                                            <span class="text-sm font-semibold
                                                {{ $leccion->pivot->nota >= 7 ? 'text-green-600' : ($leccion->pivot->nota >= 5 ? 'text-yellow-600' : 'text-red-600') }}">
                                                Nota: {{ number_format($leccion->pivot->nota, 1) }}
                                            </span>
                                        @endif
                                        <p class="text-xs text-gray-400">{{ $leccion->pivot->completed_at ? \Carbon\Carbon::parse($leccion->pivot->completed_at)->format('d/m/Y H:i') : '' }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </x-dashboard.card>
                @endif

                {{-- Comentarios --}}
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Comentarios del Profesor</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        @if($estudiante->comentarios->count() > 0)
                            <div class="space-y-3 mb-4">
                                @foreach($estudiante->comentarios as $comentario)
                                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="flex items-start justify-between">
                                            <div>
                                                <span class="font-semibold text-sm text-gray-900">{{ $comentario->profesor->name }}</span>
                                                <p class="mt-1 text-gray-700">{{ $comentario->contenido }}</p>
                                            </div>
                                            <span class="text-xs text-gray-400 whitespace-nowrap ml-2">{{ $comentario->created_at->format('d/m/Y') }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <x-empty-state icon="users" title="No hay comentarios registrados" class="mb-4" />
                        @endif

                        <form action="{{ route('profesor.estudiantes.comentarios.store', $estudiante->id) }}" method="POST">
                            @csrf
                            <div class="space-y-3">
                                <textarea name="contenido" rows="3"
                                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                          placeholder="Escribe un comentario sobre el estudiante..." required></textarea>
                                <button type="submit"
                                        class="btn-primary">
                                    Agregar Comentario
                                </button>
                            </div>
                        </form>
                    </div>
                </x-dashboard.card>

            </div>
        </div>
    </div>
</x-app-layout>