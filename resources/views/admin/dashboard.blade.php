<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Dashboard del Administrador
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">
            <!-- Bienvenida -->
            <div class="bg-white shadow rounded p-6 mb-6">
                <h3 class="text-xl font-bold font-sans">¡Bienvenido, {{ $user->name }}!</h3>
                <p class="mt-2 text-gray-900 font-sans">
                    Desde este panel puedes gestionar todas las actividades de refuerzo, OVAs, lecciones y supervisar la plataforma.
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                <x-dashboard.stat
                    title="Total OVAs"
                    value="{{ $totalOvas }}"
                    change="Total registrados"
                    :positive="true"
                >
                    <x-slot name="icon">
                            <div class="w-12 h-12 bg-primary-50 rounded-lg flex items-center justify-center shadow-md shadow-primary-200">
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
                    sparklinePoints="{{ $leccionesSparklinePoints }}"
                    sparklineArea="{{ $leccionesSparklineArea }}"
                    sparklineColor="#059669"
                    :sparklineTotal="$totalLeccionesPeriodo"
                >
                    <x-slot name="icon">
                            <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center shadow-md shadow-green-200">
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
                            <div class="w-12 h-12 bg-yellow-50 rounded-lg flex items-center justify-center shadow-md shadow-yellow-200">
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
                        <div class="px-6 py-4 bg-primary-50">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Usuarios</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-900 font-sans">Estudiantes</span>
                                <span class="text-2xl font-bold text-primary-600 font-sans">{{ $totalEstudiantes }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-900 font-sans">Profesores</span>
                                <span class="text-2xl font-bold text-green-600 font-sans">{{ $totalProfesores }}</span>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <div class="flex items-center justify-between mb-1">
                                <p class="text-xs text-gray-500 font-sans">Actividad últimos 14 días</p>
                                @if($totalUsuariosPeriodo > 0)
                                    <span class="text-xs font-semibold text-gray-900 font-sans">{{ $totalUsuariosPeriodo }} interacciones</span>
                                @endif
                            </div>
                            @if($totalUsuariosPeriodo > 0)
                                <svg viewBox="0 0 140 30" class="w-full h-20" preserveAspectRatio="none">
                                    <defs>
                                        <linearGradient id="areaGrad-usuarios" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#6600FF" stop-opacity="0.35"/>
                                            <stop offset="100%" stop-color="#6600FF" stop-opacity="0.02"/>
                                        </linearGradient>
                                    </defs>
                                    <path fill="url(#areaGrad-usuarios)" d="{{ $usuariosSparklineArea }}" />
                                    <polyline fill="none" stroke="#6600FF" stroke-width="2" points="{{ $usuariosSparklinePoints }}" />
                                </svg>
                                <div class="flex justify-between text-[9px] text-gray-400 mt-0.5">
                                    <span>{{ now()->subDays(13)->format('d/m') }}</span>
                                    <span>{{ now()->subDays(6)->format('d/m') }}</span>
                                    <span>{{ now()->format('d/m') }}</span>
                                </div>
                            @else
                                <p class="text-xs text-gray-400 italic font-sans">Sin actividad en los últimos 14 días</p>
                            @endif
                        </div>
                    </div>
                </x-dashboard.card>

                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 bg-primary-50">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Últimos Registros</h3>
                        </div>
                    </x-slot>
                    <div class="p-6 space-y-5">
                        @if($ultimosOvas->count() > 0)
                            <div>
                                <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 font-sans">OVAs</h4>
                                <ul class="divide-y divide-gray-100">
                                    @foreach($ultimosOvas as $ova)
                                        <li class="py-2 flex justify-between items-center">
                                            <span class="text-sm text-gray-900 font-sans">
                                                <span class="font-medium">Mód. {{ $ova->numero_modulo }}</span> - {{ $ova->titulo }}
                                            </span>
                                            <span class="text-xs text-gray-400 font-sans">{{ $ova->created_at->diffForHumans() }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if($ultimasLecciones->count() > 0)
                            <div>
                                <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 font-sans">Lecciones</h4>
                                <ul class="divide-y divide-gray-100">
                                    @foreach($ultimasLecciones as $leccion)
                                        <li class="py-2 flex justify-between items-center">
                                            <span class="text-sm text-gray-900 font-sans">
                                                {{ $leccion->titulo }}
                                                <span class="text-gray-400">en {{ $leccion->ova->titulo ?? 'OVA #'.$leccion->ova_id }}</span>
                                            </span>
                                            <span class="text-xs text-gray-400 font-sans">{{ $leccion->created_at->diffForHumans() }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if($ultimosOvas->isEmpty() && $ultimasLecciones->isEmpty())
                            <x-empty-state icon="inbox" title="No hay registros aún" class="py-8" />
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
</x-app-layout>
