<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Monitorear Actividades de Refuerzo
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <x-dashboard.stat title="Total Actividades" :value="$total" change="En todo el sistema" :positive="true">
                <x-slot name="icon">
                    <div class="w-12 h-12 bg-primary-50 rounded-lg flex items-center justify-center shadow-md shadow-primary-200">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                </x-slot>
            </x-dashboard.stat>

            <x-dashboard.stat title="OVAs con Actividades" :value="$ovasConActividades->count()" change="De {{ $ovasConActividades->count() }} OVAs" :positive="true">
                <x-slot name="icon">
                    <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center shadow-md shadow-green-200">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2h-4a2 2 0 00-2 2z"/>
                        </svg>
                    </div>
                </x-slot>
            </x-dashboard.stat>

            <x-dashboard.stat title="Tipos distintos" :value="$tiposDistribucion->count()" change="Subtipo de actividad" :positive="true">
                <x-slot name="icon">
                    <div class="w-12 h-12 bg-yellow-50 rounded-lg flex items-center justify-center shadow-md shadow-yellow-200">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                    </div>
                </x-slot>
            </x-dashboard.stat>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Distribución por tipo</p>
                <div class="space-y-2">
                    @forelse($tiposDistribucion as $subtipo => $count)
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5">
                                @php
                                    $badge = match($subtipo) {
                                        'dragdrop' => ['bg-blue-100 text-blue-800', 'Drag & Drop'],
                                        'quiz' => ['bg-purple-100 text-purple-800', 'Quiz'],
                                        'sopa', 'sopa_letras' => ['bg-emerald-100 text-emerald-800', 'Sopa de Letras'],
                                        'crucigrama' => ['bg-orange-100 text-orange-800', 'Crucigrama'],
                                        'memoria' => ['bg-pink-100 text-pink-800', 'Memoria'],
                                        'vf' => ['bg-teal-100 text-teal-800', 'Verdadero/Falso'],
                                        'relacionar' => ['bg-indigo-100 text-indigo-800', 'Relacionar'],
                                        'ordenar' => ['bg-cyan-100 text-cyan-800', 'Ordenar'],
                                        'completar' => ['bg-rose-100 text-rose-800', 'Completar'],
                                        default => ['bg-gray-100 text-gray-800', $subtipo],
                                    };
                                @endphp
                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $badge[0] }}">{{ $badge[1] }}</span>
                            </span>
                            <span class="text-sm font-bold text-gray-900">{{ $count }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Sin actividades</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="bg-white shadow rounded-lg p-4 mb-6">
            <form method="GET" action="{{ route('admin.actividades.index') }}" class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">OVA</label>
                    <select name="ova_id" class="border-gray-300 rounded-lg text-sm">
                        <option value="">Todas las OVAs</option>
                        @foreach($ovasConActividades as $ova)
                            <option value="{{ $ova->id }}" {{ request('ova_id') == $ova->id ? 'selected' : '' }}>
                                Mód. {{ $ova->numero_modulo }} — {{ $ova->titulo }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tipo</label>
                    <select name="subtipo" class="border-gray-300 rounded-lg text-sm">
                        <option value="">Todos los tipos</option>
                        @foreach($tiposDistribucion->keys() as $tipo)
                            <option value="{{ $tipo }}" {{ request('subtipo') == $tipo ? 'selected' : '' }}>
                                {{ ucfirst($tipo) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Profesor</label>
                    <select name="profesor_id" class="border-gray-300 rounded-lg text-sm">
                        <option value="">Todos los profesores</option>
                        @foreach($profesores as $profesor)
                            <option value="{{ $profesor->id }}" {{ request('profesor_id') == $profesor->id ? 'selected' : '' }}>
                                {{ $profesor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn-primary text-sm px-4 py-2">Filtrar</button>
                    @if(request()->anyFilled(['ova_id', 'subtipo', 'profesor_id']))
                        <a href="{{ route('admin.actividades.index') }}" class="btn-secondary text-sm px-4 py-2">Limpiar</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Listado de Actividades
                    @if($actividades->count() > 0)
                        <span class="text-sm font-normal text-gray-500">({{ $actividades->count() }} registros)</span>
                    @endif
                </h3>
            </div>

            @if($actividades->count() > 0)
                <div class="overflow-x-auto">
                    <table id="monitoreo-actividades" class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">OVA</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Lección</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actividad</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipo</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Completaron</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tasa</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Score Prom</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Profesor</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Creada</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($actividades as $actividad)
                                @php
                                    $ova = $actividad->leccion?->ova;
                                    $profesor = $ova?->profesor;
                                    $badge = match($actividad->subtipo) {
                                        'dragdrop' => ['bg-blue-100 text-blue-800', 'Drag & Drop'],
                                        'quiz' => ['bg-purple-100 text-purple-800', 'Quiz'],
                                        'sopa', 'sopa_letras' => ['bg-emerald-100 text-emerald-800', 'Sopa de Letras'],
                                        'crucigrama' => ['bg-orange-100 text-orange-800', 'Crucigrama'],
                                        'memoria' => ['bg-pink-100 text-pink-800', 'Memoria'],
                                        'vf' => ['bg-teal-100 text-teal-800', 'V/F'],
                                        'relacionar' => ['bg-indigo-100 text-indigo-800', 'Relacionar'],
                                        'ordenar' => ['bg-cyan-100 text-cyan-800', 'Ordenar'],
                                        'completar' => ['bg-rose-100 text-rose-800', 'Completar'],
                                        default => ['bg-gray-100 text-gray-800', $actividad->subtipo ?? '—'],
                                    };

                                    $detalle = match($actividad->subtipo) {
                                        'quiz' => $actividad->preguntas->count() . ' preguntas',
                                        'dragdrop' => $actividad->dragdropItems->count() . ' items',
                                        'crucigrama' => $actividad->crucigrama?->palabras?->count() . ' palabras',
                                        'sopa', 'sopa_letras' => $actividad->sopaDeLetras?->palabras?->count() . ' palabras',
                                        'memoria' => $actividad->memoria?->cartas?->count() . ' cartas',
                                        default => null,
                                    };

                                    $intentos = $actividad->intentos_count ?? 0;
                                    $ovaId = $actividad->leccion?->ova_id;
                                    $asignados = $ovaId ? ($estudiantesPorOva[$ovaId] ?? 0) : 0;
                                    $tasa = $asignados > 0 ? round(($intentos / $asignados) * 100) : 0;
                                    $promedio = $scoresPromedio[$actividad->id] ?? null;
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-3">
                                        <div class="text-sm font-medium text-gray-900">
                                            @if($ova)
                                                Mód. {{ $ova->numero_modulo }} — {{ Str::limit($ova->titulo, 30) }}
                                            @else
                                                <span class="text-gray-400 italic">Sin OVA</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm text-gray-900">
                                            {{ $actividad->leccion?->titulo ?? '—' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $actividad->titulo ?? '—' }}</div>
                                        @if($detalle)
                                            <div class="text-xs text-gray-500 mt-0.5">{{ $detalle }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex text-xs font-semibold px-2 py-0.5 rounded-full {{ $badge[0] }}">
                                            {{ $badge[1] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        @if($intentos > 0)
                                            <span class="font-semibold text-primary-600">{{ $intentos }}</span>
                                        @else
                                            <span class="text-gray-400">0</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @if($asignados > 0)
                                            <div class="flex items-center gap-2">
                                                <span class="{{ $tasa >= 70 ? 'text-green-600' : ($tasa >= 30 ? 'text-amber-600' : 'text-red-500') }} font-semibold">{{ $tasa }}%</span>
                                                <div class="w-16 bg-gray-200 rounded-full h-1.5">
                                                    <div class="h-1.5 rounded-full {{ $tasa >= 70 ? 'bg-green-500' : ($tasa >= 30 ? 'bg-amber-500' : 'bg-red-500') }}" style="width:{{ $tasa }}%"></div>
                                                </div>
                                            </div>
                                            <div class="text-xs text-gray-400 mt-0.5">{{ $intentos }}/{{ $asignados }} estudiantes</div>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @if($promedio !== null)
                                            <span class="font-semibold {{ $promedio >= 70 ? 'text-green-600' : ($promedio >= 40 ? 'text-amber-600' : 'text-red-500') }}">{{ number_format($promedio, 1) }}</span>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        {{ $profesor?->name ?? '—' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-500">
                                        {{ $actividad->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($ova)
                                            <a href="{{ route('profesor.ova.show', $ova->id) }}"
                                               class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-primary-700 hover:bg-primary-200"
                                               target="_blank">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                Ver en OVA
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8">
                    <x-empty-state icon="book" title="No hay actividades de refuerzo registradas" />
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('monitoreo-actividades')) {
                try {
                    $('#monitoreo-actividades').DataTable({
                        language: {
                            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
                        },
                        pageLength: 25,
                        order: [[5, 'desc']],
                        columnDefs: [
                            { orderable: false, targets: [6] }
                        ],
                        autoWidth: false,
                    });
                } catch(e) {
                    // DataTable fallback — plain table is fine
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
