@php
if (!function_exists('_darken')) {
    function _darken($hex, $pct) {
        $hex = ltrim($hex, '#');
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        $r = max(0, min(255, (int)($r * (1 - $pct))));
        $g = max(0, min(255, (int)($g * (1 - $pct))));
        $b = max(0, min(255, (int)($b * (1 - $pct))));
        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }
}
$paleta = [
    1 => '#CC6633', 2 => '#0099FF', 3 => '#0D7675', 4 => '#6CB231',
    5 => '#6600FF', 6 => '#FF0066', 7 => '#FFCC00', 8 => '#003366',
    9 => '#D18CAF', 10 => '#001527',
];
$sem_idx = isset($ova) && $ova && $ova->semestre ? (int)$ova->semestre : 5;
$sem_idx = max(1, min(10, $sem_idx));
$sc_color = $paleta[$sem_idx] ?? '#6600FF';
$sc_dark = _darken($sc_color, 0.22);
$sc_darker = _darken($sc_color, 0.38);
@endphp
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
    <style>:root{--sc-clr:{{ $sc_color }};--sc-drk:{{ $sc_dark }};--sc-drkr:{{ $sc_darker }};}</style>
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-50">
    <x-banner />

    <!-- Header OVA (sticky) -->
    <header style="background:linear-gradient(to right,var(--sc-drk),var(--sc-drkr));" class="text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Fila principal: logo + info en columna --}}
            <div class="flex items-center justify-between py-2 min-h-[72px]">
                <div class="flex items-center gap-4 min-w-0">
                    <img src="{{ asset('imagenes/logo-udo.png') }}" alt="UDO" class="h-12 w-auto shrink-0">

                    @if(isset($ova) && $ova)
                        <div class="flex flex-col min-w-0 leading-tight">
                            <span class="font-medium truncate text-base">{{ $ova->nombre_asignatura ?? $ova->titulo }}</span>
                            @if($ova->carrera || $ova->programa_academico)
                                <div class="flex items-center gap-1.5 text-xs text-white/80">
                                    @if($ova->carrera)
                                        <span class="truncate">{{ $ova->carrera }}</span>
                                    @endif
                                    @if($ova->carrera && $ova->programa_academico)
                                        <span class="text-white/40 shrink-0">—</span>
                                    @endif
                                    @if($ova->programa_academico)
                                        <span class="truncate">{{ $ova->programa_academico }}</span>
                                    @endif
                                </div>
                            @endif
                            <div class="flex items-center gap-1.5 text-xs text-white/60">
                                @if($ova->semestre)
                                    <span>Sem {{ $ova->semestre }}</span>
                                @endif
                                @if($ova->semestre && $ova->codigo_asignatura)
                                    <span class="text-white/40 shrink-0">|</span>
                                @endif
                                @if($ova->codigo_asignatura)
                                    <span>Cód: {{ $ova->codigo_asignatura }}</span>
                                @endif
                            </div>
                        </div>
                    @else
                        <span class="font-medium">OVA</span>
                    @endif
                </div>

                <!-- Derecha: cerrar -->
                <div class="flex items-center gap-4 shrink-0">
                    @auth
                        <button onclick="window.close()"
                           class="flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-500 rounded-lg text-sm font-medium transition-colors duration-200 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cerrar
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Contenido principal del OVA (sin sidebar) -->
    <main class="min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            {!! $slot !!}
        </div>
    </main>

    <!-- Footer institucional UDO -->
    <footer class="bg-white border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @php $anioCred = isset($ova) && $ova && $ova->creditos ? $ova->creditos->anio_produccion : date('Y'); @endphp
            <div class="text-center text-sm text-gray-500 space-y-1">
                <p class="font-semibold text-gray-700">Universidad de Oriente</p>
                <p class="flex flex-wrap items-center justify-center gap-x-2">
                    <span>© {{ $anioCred }} Todos los Derechos Reservados</span>
                    @if(isset($ova) && $ova && $ova->creditos)
                    <span class="text-gray-300">·</span>
                    <a onclick="document.getElementById('creditos-modal').classList.remove('hidden')" class="inline-flex items-center gap-1 font-medium cursor-pointer transition-colors hover:opacity-80" style="color:var(--sc-clr)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Créditos
                    </a>
                    @endif
                </p>
            </div>
        </div>
    </footer>

    @stack('modals')
    @stack('scripts')
    @livewireScripts
</body>
</html>