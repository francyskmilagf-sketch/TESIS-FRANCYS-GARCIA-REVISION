<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 font-display">Mis Calificaciones</h1>
            <p class="mt-2 text-gray-600 font-sans">Historial de calificaciones por OVA y lección</p>
        </div>

        @if($ovas->count() > 0)
            <div class="space-y-6">
                @foreach($ovas as $ova)
                    <x-dashboard.card>
                        <x-slot name="header">
                            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 font-display">{{ $ova->titulo }}</h3>
                                    <p class="text-sm text-gray-500">Módulo {{ $ova->numero_modulo }}</p>
                                </div>
                                <div class="text-right">
                                    @if($ova->promedio !== null)
                                        <span class="text-2xl font-bold text-primary-600 font-display">{{ $ova->promedio }}</span>
                                        <span class="text-sm text-gray-500">promedio</span>
                                    @else
                                        <span class="text-sm text-gray-500">Sin calificaciones</span>
                                    @endif
                                    <p class="text-xs text-gray-400">{{ $ova->completadas_count }}/{{ $ova->total_lecciones }} lecciones completadas</p>
                                </div>
                            </div>
                        </x-slot>

                        <div class="p-6">
                            @if($ova->lecciones_data->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead>
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lección</th>
                                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Nota</th>
                                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach($ova->lecciones_data as $leccion)
                                                <tr class="hover:bg-gray-50">
                                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $leccion['titulo'] }}</td>
                                                    <td class="px-4 py-3 text-center">
                                                        @if($leccion['completado'])
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                                Completado
                                                            </span>
                                                        @else
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                                Pendiente
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3 text-center">
                                                        @if($leccion['nota'] !== null)
                                                            <span class="inline-flex items-center justify-center w-10 h-8 rounded-lg text-sm font-bold 
                                                                @if($leccion['nota'] >= 7) text-green-600 bg-green-50
                                                                @elseif($leccion['nota'] >= 5) text-yellow-600 bg-yellow-50
                                                                @else text-red-600 bg-red-50 @endif">
                                                                {{ number_format($leccion['nota'], 1) }}
                                                            </span>
                                                        @else
                                                            <span class="text-gray-400">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3 text-center text-sm text-gray-500">
                                                        @if($leccion['completed_at'])
                                                            {{ \Carbon\Carbon::parse($leccion['completed_at'])->format('d/m/Y') }}
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-6">
                                    <p class="text-gray-500">No hay lecciones disponibles en este OVA</p>
                                </div>
                            @endif
                        </div>
                    </x-dashboard.card>
                @endforeach
            </div>
        @else
            <x-dashboard.card>
                <div class="p-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <p class="text-gray-500 font-sans text-lg">No tienes OVAs asignados aún</p>
                    <p class="text-gray-400 text-sm mt-2">Cuando te asignen OVAs, podrás ver tus calificaciones aquí</p>
                </div>
            </x-dashboard.card>
        @endif
    </div>
</x-app-layout>