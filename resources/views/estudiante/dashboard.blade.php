<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 font-display">Dashboard Estudiante</h1>
            <p class="mt-2 text-gray-600 font-sans">Bienvenido de vuelta, {{ $user->name }}</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <x-dashboard.stat
                title="OVAs Asignados"
                value="{{ $totalOvasAsignados }}"
                change="{{ $totalOvasAsignados > 0 ? 'Tienes OVAs disponibles' : 'Sin datos aún' }}"
                :positive="$totalOvasAsignados > 0"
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
                title="Progreso General"
                value="{{ number_format($progresoGeneral, 1) }}%"
                change="{{ $progresoGeneral > 0 ? 'En progreso' : 'Sin iniciar' }}"
                :positive="$progresoGeneral > 0"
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
                title="Total Lecciones"
                value="{{ $totalLecciones }}"
                change="{{ $totalLecciones > 0 ? 'Lecciones disponibles' : 'Sin lecciones' }}"
                :positive="$totalLecciones > 0"
            >
                <x-slot name="icon">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                </x-slot>
            </x-dashboard.stat>
        </div>

        <!-- Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- OVAs Card -->
            <x-dashboard.card>
                <x-slot name="header">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900 font-display">Mis OVAs</h3>
                    </div>
                </x-slot>

                <div class="p-6">
                    @if($ovas->count() > 0)
                        <div class="space-y-4">
                            @foreach($ovas as $ova)
                                <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-medium text-gray-900">{{ $ova->titulo }}</h4>
                                            <p class="text-sm text-gray-500">Módulo {{ $ova->numero_modulo }}</p>
                                        </div>
                                        <span class="text-sm font-bold text-primary-600">{{ number_format($ova->progreso_estudiante, 1) }}%</span>
                                    </div>
                                    <div class="mt-2 flex items-center gap-2">
                                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                                            <div class="bg-primary-500 h-2 rounded-full transition-all duration-500" style="width: {{ $ova->progreso_estudiante }}%"></div>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <a href="{{ route('estudiante.ova.show', $ova->id) }}" class="text-sm text-primary-600 hover:text-primary-700">
                                            Ver detalles →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <p class="text-gray-500 font-sans">No tienes OVAs asignados aún</p>
                            <a href="{{ route('estudiante.ova.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-200 font-sans">
                                Ver catálogo de OVAs
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    @endif
                </div>
            </x-dashboard.card>

            <!-- Progreso Card -->
            <x-dashboard.card>
                <x-slot name="header">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900 font-display">Mi Progreso</h3>
                    </div>
                </x-slot>

                <div class="p-6 text-center">
                    <div class="relative w-32 h-32 mx-auto mb-4">
                        <svg class="w-32 h-32 transform -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="54" fill="none" stroke="#e5e7eb" stroke-width="8"/>
                            <circle cx="60" cy="60" r="54" fill="none" stroke="#6600FF" stroke-width="8"
                                    stroke-dasharray="339.292"
                                    stroke-dashoffset="{{ 339.292 - (339.292 * $progresoGeneral / 100) }}"
                                    stroke-linecap="round"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-2xl font-bold text-gray-900 font-display">{{ number_format($progresoGeneral, 1) }}%</span>
                        </div>
                    </div>
                    <p class="text-gray-500 font-sans">
                        @if($progresoGeneral > 0)
                            Llevas un {{ number_format($progresoGeneral, 1) }}% de tu formación completada
                        @else
                            Completa tus OVAs para ver tu progreso
                        @endif
                    </p>
                </div>
            </x-dashboard.card>
        </div>

        <!-- Notificaciones -->
        @if(isset($notificaciones) && $notificaciones->count() > 0)
            <div class="mt-6">
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900 font-display">Notificaciones</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        <ul class="divide-y divide-gray-100">
                            @foreach($notificaciones as $notif)
                                <li class="py-3 {{ $notif->leida ? 'text-gray-500' : 'text-gray-900 font-medium' }}">
                                    {{ $notif->mensaje }}
                                    <span class="text-sm text-gray-400">({{ $notif->created_at->diffForHumans() }})</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </x-dashboard.card>
            </div>
        @endif
    </div>
</x-app-layout>
