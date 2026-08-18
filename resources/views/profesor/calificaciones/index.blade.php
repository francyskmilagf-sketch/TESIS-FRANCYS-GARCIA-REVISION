<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Calificaciones
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">
        <p class="mt-2 mb-6 text-gray-900 font-sans">Desglose de notas de todos los estudiantes por OVA y lección</p>

        @if($estudiantes->count() > 0)
            <div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-primary-600">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider w-64">
                                    Estudiante
                                </th>
                                @foreach($estudiantes->first()->ovas as $ova)
                                    <th class="px-4 py-4 text-center text-xs font-semibold text-white uppercase tracking-wider min-w-[100px]">
                                        {{ $ova->titulo }}
                                        <span class="block text-primary-200 text-[10px] font-normal">{{ $ova->completadas }}/{{ $ova->total_lecciones }} lecc.</span>
                                    </th>
                                @endforeach
                                <th class="px-4 py-4 text-center text-xs font-semibold text-white uppercase tracking-wider min-w-[100px] bg-primary-700">
                                    Promedio
                                    <span class="block text-primary-200 text-[10px] font-normal">Global</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($estudiantes as $estudiante)
                                <tr x-data="{ open: false }"
                                    class="hover:bg-gray-50 cursor-pointer transition-colors duration-150"
                                    @click="open = !open">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-primary-100 flex items-center justify-center font-bold text-primary-700 text-sm">
                                                {{ substr($estudiante->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $estudiante->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $estudiante->email }}</p>
                                            </div>
                                            <svg class="w-4 h-4 text-gray-400 ml-auto transition-transform duration-200"
                                                 :class="{ 'rotate-180': open }"
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </td>
                                    @foreach($estudiante->ovas as $ova)
                                        <td class="px-4 py-4 text-center">
                                            @if($ova->promedio !== null)
                                                <span class="inline-flex items-center justify-center w-12 h-8 rounded-lg text-sm font-bold
                                                    @if($ova->promedio >= 7) text-green-600 bg-green-50
                                                    @elseif($ova->promedio >= 5) text-yellow-600 bg-yellow-50
                                                    @else text-red-600 bg-red-50 @endif">
                                                    {{ number_format($ova->promedio, 1) }}
                                                </span>
                                            @else
                                                <span class="text-gray-400 text-sm">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td class="px-4 py-4 text-center bg-gray-50">
                                        @if($estudiante->promedio_global !== null)
                                            <span class="inline-flex items-center justify-center w-14 h-9 rounded-lg text-base font-bold
                                                @if($estudiante->promedio_global >= 7) text-green-700 bg-green-100
                                                @elseif($estudiante->promedio_global >= 5) text-yellow-700 bg-yellow-100
                                                @else text-red-700 bg-red-100 @endif">
                                                {{ number_format($estudiante->promedio_global, 1) }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-sm">—</span>
                                        @endif
                                    </td>
                                </tr>

                                {{-- Fila expandida: detalle por lección --}}
                                <tr x-show="open" x-collapse.duration.200ms>
                                    <td colspan="{{ $estudiante->ovas->count() + 2 }}" class="px-0 py-0 bg-gray-50">
                                        <div class="px-6 py-4 border-t border-gray-200">
                                            @foreach($estudiante->ovas as $ova)
                                                <div class="mb-4 last:mb-0">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <h4 class="text-base font-semibold text-gray-900">{{ $ova->titulo }}</h4>
                                                        @if($ova->promedio !== null)
                                                            <span class="text-xs font-medium text-gray-500">Promedio:
                                                                <span class="font-bold
                                                                    @if($ova->promedio >= 7) text-green-600
                                                                    @elseif($ova->promedio >= 5) text-yellow-600
                                                                    @else text-red-600 @endif">
                                                                    {{ number_format($ova->promedio, 1) }}
                                                                </span>
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="overflow-hidden rounded-lg border border-gray-200">
                                                        <table class="min-w-full divide-y divide-gray-200">
                                                            <thead class="bg-gray-100">
                                                                <tr>
                                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Lección</th>
                                                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Estado</th>
                                                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Nota</th>
                                                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="divide-y divide-gray-100 bg-white">
                                                                @foreach($ova->lecciones as $leccion)
                                                                    <tr class="hover:bg-gray-50">
                                                                        <td class="px-4 py-2.5 text-sm text-gray-900">{{ $leccion->titulo }}</td>
                                                                        <td class="px-4 py-2.5 text-center">
                                                                            @if($leccion->completado)
                                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                                                                    Completado
                                                                                </span>
                                                                            @else
                                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                                                                    Pendiente
                                                                                </span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="px-4 py-2.5 text-center">
                                                                            @if($leccion->nota !== null)
                                                                                <span class="inline-flex items-center justify-center w-9 h-7 rounded text-sm font-bold
                                                                                    @if($leccion->nota >= 7) text-green-600 bg-green-50
                                                                                    @elseif($leccion->nota >= 5) text-yellow-600 bg-yellow-50
                                                                                    @else text-red-600 bg-red-50 @endif">
                                                                                    {{ number_format($leccion->nota, 1) }}
                                                                                </span>
                                                                            @else
                                                                                <span class="text-gray-400">—</span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="px-4 py-2.5 text-center text-sm text-gray-500">
                                                                            @if($leccion->completed_at)
                                                                                {{ \Carbon\Carbon::parse($leccion->completed_at)->format('d/m/Y') }}
                                                                            @else
                                                                                —
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Resumen estadístico al final --}}
            @php
                $promedioGeneral = collect($estudiantes)->pluck('promedio_global')->filter()->avg();
            @endphp
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-dashboard.stat
                    title="Total Estudiantes"
                    :value="$estudiantes->count()"
                />
                <x-dashboard.stat
                    title="Promedio General"
                    :value="$promedioGeneral ? number_format($promedioGeneral, 1) : '—'"
                />
                <x-dashboard.stat
                    title="Total OVAs"
                    :value="$estudiantes->first()?->ovas->count() ?? 0"
                />
            </div>
        @else
            <x-dashboard.card>
                <x-empty-state icon="chart" title="No hay estudiantes con OVAs asignados"
                    description="Cuando asignes OVAs a estudiantes, podrás ver sus calificaciones aquí" />
            </x-dashboard.card>
        @endif
    </div>

</x-app-layout>