<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-display">
            Dashboard del Administrador
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Bienvenida -->
            <div class="bg-white shadow rounded-xl p-6 mb-6">
                <h3 class="text-xl font-bold font-display">¡Bienvenido, {{ $user->name }}!</h3>
                <p class="mt-2 text-gray-600 font-sans">
                    Desde este panel puedes gestionar todas las actividades de refuerzo, OVAs, lecciones y supervisar la plataforma.
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <x-dashboard.stat
                    title="Total OVAs"
                    value="{{ $totalOvas }}"
                    change="Total registrados"
                    :positive="true"
                >
                    <x-slot name="icon">
                        <div class="w-12 h-12 bg-primary-50 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                    </x-slot>
                </x-dashboard.stat>

                <x-dashboard.stat
                    title="Total Lecciones"
                    value="{{ $totalLecciones }}"
                    change="Total registradas"
                    :positive="true"
                >
                    <x-slot name="icon">
                        <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                    </x-slot>
                </x-dashboard.stat>

                <x-dashboard.stat
                    title="Actividades Refuerzo"
                    value="{{ $totalActividades }}"
                    change="Total creadas"
                    :positive="true"
                >
                    <x-slot name="icon">
                        <div class="w-12 h-12 bg-yellow-50 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.006 3.006 0 0013.5 18.5V20a1 1 0 01-1 1h-2a1 1 0 01-1-1v-1.5c0-.538-.214-1.055-.595-1.436l-.548-.547z"/>
                            </svg>
                        </div>
                    </x-slot>
                </x-dashboard.stat>
            </div>

            <!-- User Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900 font-display">Usuarios</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-sans">Estudiantes</span>
                                <span class="text-2xl font-bold text-primary-600 font-display">{{ $totalEstudiantes }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-sans">Profesores</span>
                                <span class="text-2xl font-bold text-green-600 font-display">{{ $totalProfesores }}</span>
                            </div>
                        </div>
                    </div>
                </x-dashboard.card>

                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900 font-display">Últimas Actividades</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        @if(count($ultimasActividades) > 0)
                            <ul class="divide-y divide-gray-100">
                                @foreach($ultimasActividades as $act)
                                    <li class="py-3 flex justify-between items-center">
                                        <span class="text-sm text-gray-700 font-sans">{{ $act->tipo }} - {{ Str::limit($act->descripcion, 50) }}</span>
                                        <span class="text-gray-400 text-sm font-sans">
                                            Sin acción
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-500 italic font-sans">No se han creado actividades aún.</p>
                        @endif
                    </div>
                </x-dashboard.card>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('admin.ova.create') }}"
                   class="btn-primary text-center">
                    Crear Nueva OVA
                </a>
                <a href="{{ route('admin.ova.index') }}"
                   class="btn-secondary text-center">
                    Gestionar OVAs
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
