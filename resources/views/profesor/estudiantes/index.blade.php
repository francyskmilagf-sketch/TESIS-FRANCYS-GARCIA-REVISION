<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Gestión de Estudiantes
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">
            <x-dashboard.card>
                    <x-slot name="header">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 font-sans">Estudiantes con OVAs Asignadas</h3>
                        <span class="text-sm text-gray-500 font-sans">{{ $estudiantes->count() }} registros</span>
                    </div>
                </x-slot>

                <div class="overflow-x-auto">
                    <table id="estudiantesTable" class="w-full">
                        <thead>
                            <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progreso</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Última conexión</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($estudiantes as $estudiante)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <!-- ID -->
                                    <td class="px-4 py-4 text-sm text-gray-900">{{ $estudiante->id }}</td>
                                    
                                    <!-- Nombre -->
                                    <td class="px-4 py-4">
                                        <div class="font-medium text-gray-900">{{ $estudiante->name }}</div>
                                    </td>
                                    
                                    <!-- Email -->
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $estudiante->email }}</td>
                                    
                                    <!-- Estado: Badge de estado -->
                                    <td class="px-4 py-4">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            {{ ($estudiante->estado ?? 'activo') == 'activo' ? 'bg-green-100 text-green-800' : (($estudiante->estado ?? '') == 'pendiente' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst($estudiante->estado ?? 'Activo') }}
                                        </span>
                                    </td>
                                    
                                    <!-- Progreso: Barra de porcentaje -->
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-[100px]">
                                                <div class="bg-primary-500 h-2 rounded-full transition-all duration-500" style="width: {{ $estudiante->progreso_global }}%"></div>
                                            </div>
                                            <span class="text-xs text-gray-600 min-w-[40px]">{{ $estudiante->progreso_global }}%</span>
                                        </div>
                                    </td>
                                    
                                    <!-- Última conexión -->
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $estudiante->last_login_at ? $estudiante->last_login_at->format('d/m/Y H:i') : 'Nunca' }}</td>
                                    
                                    <!-- Acciones: Botones -->
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('profesor.estudiantes.show', $estudiante->id) }}"
                                               class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-primary-700 hover:bg-primary-200">
                                                Ver
                                            </a>
                                            <a href="{{ route('profesor.estudiantes.asignar', $estudiante->id) }}"
                                               class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-blue-700 hover:bg-blue-200">
                                                Asignar
                                            </a>
                                            <form action="{{ route('profesor.estudiantes.destroy', $estudiante->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-red-700 hover:bg-red-200"
                                                        onclick="return confirm('¿Seguro que deseas eliminar este estudiante?')">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-dashboard.card>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            $('#estudiantesTable').DataTable({
                pageLength: 10,
                language: {
                    processing: "Procesando...",
                    search: "Buscar:",
                    lengthMenu: "Mostrar _MENU_ registros",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                    infoFiltered: "(filtrado de _MAX_ registros totales)",
                    infoPostFix: "",
                    loadingRecords: "Cargando...",
                    zeroRecords: "No se encontraron resultados",
                    emptyTable: "No hay datos disponibles en la tabla",
                    paginate: {
                        first: "Primero",
                        previous: "Anterior",
                        next: "Siguiente",
                        last: "Último"
                    },
                    aria: {
                        sortAscending: ": activar para ordenar la columna ascendente",
                        sortDescending: ": activar para ordenar la columna descendente"
                    }
                },
                drawCallback: function() {
                    $('.dataTables_paginate > .pagination').addClass('flex gap-1 justify-center mt-4');
                    $('.dataTables_paginate .paginate_button').addClass('px-3 py-1.5 rounded-lg text-sm transition-colors');
                    $('.dataTables_paginate .paginate_button.current').addClass('bg-primary-600 text-white');
                    $('.dataTables_paginate .paginate_button:not(.current):not(.disabled)').addClass('bg-gray-100 text-gray-700 hover:bg-gray-200');
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
