<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Dashboard del Profesor
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">
            <!-- Bienvenida -->
            <div class="bg-white shadow rounded-xl p-6 mb-6">
                <h3 class="text-xl font-bold font-sans">¡Bienvenido, {{ auth()->user()->name }}</h3>
                <p class="mt-2 text-gray-900 font-sans">
                    Desde este panel puedes gestionar tus OVAs, agregar lecciones y supervisar el contenido de tu asignatura.
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                <x-dashboard.stat
                    title="Mis OVAs"
                    value="{{ $totalOvas }}"
                    change="Total creados"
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
                    title="Último OVA"
                    value="{{ $ultimoOva ? Str::limit($ultimoOva->titulo, 20) : 'Sin OVAs' }}"
                    change="{{ $ultimoOva ? 'Módulo ' . $ultimoOva->numero_modulo : 'Crea tu primer OVA' }}"
                    :positive="true"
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
                    title="Total Lecciones"
                    value="{{ $totalLecciones }}"
                    change="En todos tus OVAs"
                    :positive="true"
                >
                    <x-slot name="icon">
                        <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center shadow-md shadow-blue-200">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                    </x-slot>
                </x-dashboard.stat>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <a href="{{ route('profesor.ova.create') }}" 
                   class="btn-primary text-center">
                    Crear nuevo OVA
                </a>
                <a href="{{ route('profesor.ova.index') }}" 
                   class="btn-secondary text-center">
                    Ver todos los OVAs
                </a>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Notificaciones -->
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 bg-primary-50">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Últimas Notificaciones</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        <ul class="divide-y divide-gray-100">
                            @forelse($notificaciones as $notif)
                                <li class="py-3 {{ $notif->leida ? 'text-gray-500' : 'text-gray-900 font-medium' }}">
                                    {{ $notif->mensaje }} 
                                    <span class="text-sm text-gray-400">({{ $notif->created_at->diffForHumans() }})</span>
                                </li>
                            @empty
                                <li class="text-center py-6 text-gray-400 font-sans text-base">No hay notificaciones aún.</li>
                            @endforelse
                        </ul>
                    </div>
                </x-dashboard.card>

                <!-- Estudiantes -->
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 bg-primary-50">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Estudiantes</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-900 font-sans">Total con OVAs asignados</span>
                                <span class="text-2xl font-bold text-primary-600 font-sans">{{ $totalEstudiantes }}</span>
                            </div>
                        </div>
                    </div>
                </x-dashboard.card>
            </div>

            <!-- More Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Promedio -->
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 bg-primary-50">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Promedio General</h3>
                        </div>
                    </x-slot>
                    <div class="p-6 text-center">
                        <div class="text-4xl font-bold text-primary-600 font-sans">{{ number_format($promedioNotas, 2) }}</div>
                        <p class="text-base text-black mt-2">Calificaciones globales</p>
                    </div>
                </x-dashboard.card>

                <!-- Top Estudiantes -->
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 bg-primary-50">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Top 5 Estudiantes</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        @if($rankingEstudiantes->count() > 0)
                            <ul class="space-y-2">
                                @foreach($rankingEstudiantes as $est)
                                    <li class="text-base text-gray-900 font-sans">
                                        {{ $est->name }} - 
                                        <span class="font-bold text-primary-600">{{ number_format($est->progreso_total, 2) }}%</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <x-empty-state icon="users" title="No hay datos aún" class="py-6" />
                        @endif
                    </div>
                </x-dashboard.card>
            </div>

            <!-- Lecciones por OVA (full-width) -->
            <x-dashboard.card class="mt-6">
                <x-slot name="header">
                    <div class="px-6 py-4 bg-primary-50">
                        <h3 class="text-lg font-semibold text-gray-900 font-sans">Lecciones por OVA</h3>
                    </div>
                </x-slot>
                <div class="p-6">
                    @if(count($bars) > 0)
                        <svg viewBox="0 0 {{ $chartW }} 180" class="w-full h-auto max-h-64" xmlns="http://www.w3.org/2000/svg">
                            @foreach($bars as $bar)
                                <rect x="{{ $bar['x'] }}" y="{{ $bar['y'] }}" width="{{ $bar['w'] }}" height="{{ $bar['h'] }}"
                                      rx="4" fill="#6600FF" fill-opacity="0.8" />
                                <text x="{{ $bar['x'] + $bar['w'] / 2 }}" y="{{ $bar['y'] - 8 }}"
                                      text-anchor="middle" fill="#6600FF" font-size="14" font-weight="bold">
                                    {{ $bar['count'] }}
                                </text>
                                @if(count($bar['label']) === 1)
                                    <text x="{{ $bar['x'] + $bar['w'] / 2 }}" y="170"
                                          text-anchor="middle" fill="#374151" font-size="11" title="{{ $bar['title'] }}">
                                        {{ $bar['label'][0] }}
                                    </text>
                                @else
                                    <text x="{{ $bar['x'] + $bar['w'] / 2 }}" y="164"
                                          text-anchor="middle" fill="#374151" font-size="10" title="{{ $bar['title'] }}">
                                        {{ $bar['label'][0] }}
                                    </text>
                                    <text x="{{ $bar['x'] + $bar['w'] / 2 }}" y="176"
                                          text-anchor="middle" fill="#374151" font-size="10" title="{{ $bar['title'] }}">
                                        {{ $bar['label'][1] }}
                                    </text>
                                @endif
                            @endforeach
                        </svg>
                    @else
                        <x-empty-state icon="chart" title="Crea tu primer OVA" description="Las estadísticas aparecerán cuando tengas OVAs con lecciones." class="py-8" />
                    @endif
                </div>
            </x-dashboard.card>
    </div>
</x-app-layout>
