<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">Mis Calificaciones</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">
        <p class="mb-8 text-gray-900 font-sans">Historial de calificaciones por OVA y lección</p>

        @if($ovas->count() > 0)
            <div class="space-y-6">
                @foreach($ovas as $ova)
                    <x-dashboard.card>
                        <x-slot name="header">
                            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 font-sans">{{ $ova->titulo }}</h3>
                                    <p class="text-base text-gray-500">Módulo {{ $ova->numero_modulo }}</p>
                                </div>
                                <div class="text-right">
                                    @if($ova->promedio !== null)
                                        <span class="text-2xl font-bold text-primary-600 font-sans">{{ $ova->promedio }}</span>
                                        <span class="text-sm text-gray-500">promedio</span>
                                    @else
                                        <span class="text-base text-gray-500">Sin calificaciones</span>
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
                                <x-empty-state icon="book" title="No hay lecciones disponibles en este OVA" class="py-6" />
                            @endif
                        </div>
                    </x-dashboard.card>
                @endforeach
            </div>
        @else
            <x-dashboard.card>
                <x-empty-state icon="book" title="No tienes OVAs asignados aún"
                    description="Cuando te asignen OVAs, podrás ver tus calificaciones aquí" />
            </x-dashboard.card>
        @endif
    </div>
</x-app-layout>