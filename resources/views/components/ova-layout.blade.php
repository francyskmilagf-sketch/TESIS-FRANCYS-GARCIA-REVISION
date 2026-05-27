<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' - ' . config('app.name', 'OVA Platform') : config('app.name', 'OVA Platform') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=orbitron:400,500,600,700|space-grotesk:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-50">
    <x-banner />

    <!-- Header ligero para OVA -->
    <header class="bg-gradient-to-r from-primary-700 to-primary-900 text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Título del OVA -->
                <div class="flex items-center gap-3">
                    <span class="font-display text-xl font-bold tracking-wider">OVA</span>
                    @if(isset($ova) && $ova)
                        <span class="text-primary-300">|</span>
                        <span class="font-medium truncate max-w-md">{{ $ova->titulo ?? 'Objeto Virtual de Aprendizaje' }}</span>
                    @endif
                </div>

                <!-- Botones de navegación -->
                <div class="flex items-center gap-4">
                    @auth
                        <button onclick="window.close()"
                           class="flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-500 rounded-lg text-sm font-medium transition-colors duration-200 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cerrar
                        </button>

                        <!-- Indicador de progreso si está disponible -->
                        @if(isset($progreso))
                            <div class="flex items-center gap-2 bg-primary-800 px-3 py-1 rounded-full">
                                <span class="text-xs text-primary-300">Progreso:</span>
                                <div class="w-24 bg-primary-900 rounded-full h-2">
                                    <div class="bg-green-400 h-2 rounded-full" style="width: {{ $progreso }}%"></div>
                                </div>
                                <span class="text-xs font-medium">{{ $progreso }}%</span>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Contenido principal del OVA (sin sidebar) -->
    <main class="min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            {{ $slot }}
        </div>
    </main>

    <!-- Footer opcional -->
    @if(isset($showFooter) && $showFooter)
        <footer class="bg-white border-t border-gray-200 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between text-sm text-gray-500">
                    <span>OVA - Plataforma de Aprendizaje</span>
                    @if(isset($ova) && $ova && $ova->numero_modulo)
                        <span>Módulo {{ $ova->numero_modulo }}</span>
                    @endif
                </div>
            </div>
        </footer>
    @endif

    @stack('modals')
    @stack('scripts')
    @livewireScripts
</body>
</html>