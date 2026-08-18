<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' - ' . config('app.name', 'OVA Platform') : config('app.name', 'OVA Platform') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-100">
    <x-banner />

    <!-- OVA Activity Header (sticky) -->
    <div class="sticky top-0 z-50">
        {{-- UDO Identification Banner --}}
        @php $ovaData = $ova ?? ($leccion->ova ?? null); @endphp
        @if(isset($ovaData) && $ovaData)
        <div class="bg-primary-600 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-7 sm:h-8">
                    <div class="flex items-center gap-1.5 sm:gap-3 text-[11px] sm:text-xs leading-none min-w-0">
                        <span class="font-sans font-bold text-sm sm:text-base tracking-wider shrink-0">UDO</span>
                        @if($ovaData->nombre_asignatura)
                            <span class="text-primary-300 hidden sm:inline shrink-0">|</span>
                            <span class="hidden sm:inline truncate max-w-[200px]">{{ $ovaData->nombre_asignatura }}</span>
                        @endif
                        @if($ovaData->carrera)
                            <span class="text-primary-400 hidden md:inline shrink-0">|</span>
                            <span class="hidden md:inline truncate max-w-[180px]">{{ $ovaData->carrera }}</span>
                        @endif
                        @if($ovaData->semestre)
                            <span class="text-primary-400 hidden lg:inline shrink-0">|</span>
                            <span class="hidden lg:inline whitespace-nowrap">Sem {{ $ovaData->semestre }}</span>
                        @endif
                        @if($ovaData->codigo_asignatura)
                            <span class="text-primary-400 hidden xl:inline shrink-0">|</span>
                            <span class="hidden xl:inline whitespace-nowrap">Cód: {{ $ovaData->codigo_asignatura }}</span>
                        @endif
                    </div>
                    @if($ovaData->programa_academico)
                        <span class="text-primary-200 text-[10px] sm:text-xs hidden xs:inline whitespace-nowrap">{{ $ovaData->programa_academico }}</span>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Navigation Header --}}
        <header class="bg-gradient-to-r from-primary-700 to-primary-900 text-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-14">
                    <!-- Breadcrumb -->
                    <div class="flex items-center gap-3">
                        <a href="{{ route('estudiante.ova.show', $ovaData->id ?? 0) }}" class="text-primary-300 hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <span class="font-sans text-lg font-bold tracking-wider">OVA</span>
                        @if(isset($leccion) && $leccion)
                            <span class="text-primary-300">|</span>
                            <span class="font-medium truncate max-w-xs">{{ $leccion->titulo ?? 'Actividad' }}</span>
                        @endif
                        @if(isset($actividad) && $actividad)
                            <span class="text-primary-300">/</span>
                            <span class="text-sm text-primary-200">{{ $actividad->titulo }}</span>
                        @endif
                    </div>

                    <!-- Botón volver -->
                    <div class="flex items-center gap-2">
                        @auth
                            <a href="{{ isset($leccion) && $leccion ? route('estudiante.leccion.show', $leccion->id) : route('estudiante.dashboard') }}"
                               class="flex items-center gap-2 px-3 py-1.5 bg-primary-600 hover:bg-primary-500 rounded-lg text-sm font-medium transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                                Volver
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>
    </div>

    <!-- Contenido de la actividad (sin sidebar) -->
    <main class="min-h-screen py-6">
        {{ $slot }}
    </main>

    @stack('modals')
    @stack('scripts')
    @livewireScripts
</body>
</html>