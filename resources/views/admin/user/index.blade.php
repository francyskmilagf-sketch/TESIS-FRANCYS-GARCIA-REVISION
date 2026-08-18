<x-app-layout>

    <x-slot name="header">
        <h2 class="font-sans text-2xl font-bold text-primary-600">Gestionar Usuarios</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-sans text-xl font-semibold text-gray-800">Lista de Usuarios</h3>
                        <a href="{{ route('admin.user.create') }}" class="btn-primary px-4 py-2 rounded-lg">
                            Crear Usuario
                        </a>
                    </div>

                    @if($users->count() > 0)
                    <div class="overflow-x-auto">
                        <table id="datatable" class="w-full">
                            <thead>
                                <tr class="bg-primary-600 text-white">
                                    <th class="px-4 py-3 text-left">ID</th>
                                    <th class="px-4 py-3 text-left">Nombre</th>
                                    <th class="px-4 py-3 text-left">Email</th>
                                    <th class="px-4 py-3 text-left">Rol</th>
                                    <th class="px-4 py-3 text-left">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-3">{{ $user->id }}</td>
                                        <td class="px-4 py-3">{{ $user->name }}</td>
                                        <td class="px-4 py-3">{{ $user->email }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded-full
                                                @if($user->role == 'administrador') bg-purple-100 text-purple-800
                                                @elseif($user->role == 'profesor') bg-blue-100 text-blue-800
                                                @else bg-green-100 text-green-800
                                                @endif">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex gap-2">
                                                <a href="{{ route('admin.user.edit', $user) }}" 
                                                   class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-primary-700 hover:bg-primary-200">
                                                    Editar
                                                </a>
                                                <form action="{{ route('admin.user.destroy', $user) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1 text-red-700 hover:bg-red-200" onclick="return confirm('¿Está seguro?')">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                    @else
                    <x-empty-state icon="users" title="No hay usuarios registrados" />
                    @endif
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#datatable').DataTable({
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
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>
