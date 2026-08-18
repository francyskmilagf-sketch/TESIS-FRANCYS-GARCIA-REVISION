<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'OVA Platform') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-50">
    <x-banner />

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <!-- Sidebar Overlay -->
        <div id="sidebar-overlay"
             onclick="toggleSidebar()"
             class="fixed inset-0 bg-black bg-opacity-50 z-20 transition-opacity duration-300 lg:hidden hidden">
        </div>

        <aside id="sidebar" class="w-64 bg-gradient-to-b from-primary-800 to-primary-900 text-white flex flex-col fixed h-full z-30 transform transition-transform duration-300 ease-in-out md:translate-x-0 -translate-x-full">
            <!-- Logo -->
            <div class="flex items-center justify-between h-16 px-6 border-b border-primary-700">
                <a href="/" class="flex items-center gap-3">
                    <img src="{{ asset('imagenes/logo-udo.png') }}" alt="UDO" class="h-12 w-auto">
                    <div class="flex flex-col leading-tight">
                        <span class="font-sans text-sm font-bold tracking-wider">OVA</span>
                        <span class="text-primary-300 text-xs">Platform</span>
                    </div>
                </a>
                <button onclick="toggleSidebar()" class="lg:hidden text-white hover:text-primary-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                @auth
                    <!-- Dashboard (destacado, siempre primero) -->
                    <x-sidebar-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard') || request()->routeIs('*.dashboard')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"/></svg>
                        Dashboard
                    </x-sidebar-link>

                    <!-- ========== ADMIN: secciones colapsables ========== -->
                    @if(auth()->user()->isAdmin())
                        <x-sidebar-section title="Administrador" :open="true">
                            <x-sidebar-link href="{{ route('admin.ova.index') }}" :active="request()->routeIs('admin.ova.*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2h-4a2 2 0 00-2 2z"/></svg>
                                Todos los OVAs
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('admin.user.index') }}" :active="request()->routeIs('admin.user.*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                                Gestionar Usuarios
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('admin.actividades.index') }}" :active="request()->routeIs('admin.actividades.*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                Monitorear Actividades
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('admin.reportes') }}" :active="request()->routeIs('admin.reportes')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                Ver Reportes
                            </x-sidebar-link>
                        </x-sidebar-section>

                        <x-sidebar-section title="Profesor" :open="false">
                            <x-sidebar-link href="{{ route('profesor.ova.index') }}" :active="request()->routeIs('profesor.ova.*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2h-4a2 2 0 00-2 2z"/></svg>
                                Mis OVAs
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('profesor.repositorio.index') }}" :active="request()->routeIs('profesor.repositorio.*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                Repositorio
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('profesor.foro.index') }}" :active="request()->routeIs('profesor.foro*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-6a2 2 0 012-2h8z"/></svg>
                                Foro
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('profesor.estudiantes.index') }}" :active="request()->routeIs('profesor.estudiantes.*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                                Estudiantes
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('profesor.calificaciones') }}" :active="request()->routeIs('profesor.calificaciones')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                Calificaciones
                            </x-sidebar-link>
                        </x-sidebar-section>

                        <x-sidebar-section title="Estudiante" :open="false">
                            <x-sidebar-link href="{{ route('estudiante.ova.index') }}" :active="request()->routeIs('estudiante.ova.index')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2h-4a2 2 0 00-2 2z"/></svg>
                                Mis OVAs
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('estudiante.repositorio') }}" :active="request()->routeIs('repositorio') || request()->routeIs('estudiante.repositorio.*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                Repositorio
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('estudiante.foro') }}" :active="request()->routeIs('estudiante.foro*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-6a2 2 0 012-2h8z"/></svg>
                                Foro
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('estudiante.calificaciones') }}" :active="request()->routeIs('estudiante.calificaciones')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                Calificaciones
                            </x-sidebar-link>
                        </x-sidebar-section>

                    @else
                        <!-- ========== PROFESOR: items planos ========== -->
                        @if(auth()->user()->isProfesor())
                            <x-sidebar-link href="{{ route('profesor.ova.index') }}" :active="request()->routeIs('profesor.ova.*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2h-4a2 2 0 00-2 2z"/></svg>
                                Mis OVAs
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('profesor.repositorio.index') }}" :active="request()->routeIs('profesor.repositorio.*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                Repositorio
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('profesor.foro.index') }}" :active="request()->routeIs('profesor.foro*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-6a2 2 0 012-2h8z"/></svg>
                                Foro
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('profesor.estudiantes.index') }}" :active="request()->routeIs('profesor.estudiantes.*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                                Estudiantes
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('profesor.calificaciones') }}" :active="request()->routeIs('profesor.calificaciones')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                Calificaciones
                            </x-sidebar-link>
                        @endif

                        <!-- ========== ESTUDIANTE: items planos ========== -->
                        @if(auth()->user()->isEstudiante())
                            <x-sidebar-link href="{{ route('estudiante.ova.index') }}" :active="request()->routeIs('estudiante.ova.index')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2h-4a2 2 0 00-2 2z"/></svg>
                                Mis OVAs
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('estudiante.repositorio') }}" :active="request()->routeIs('repositorio') || request()->routeIs('estudiante.repositorio.*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                Repositorio
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('estudiante.foro') }}" :active="request()->routeIs('estudiante.foro*')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-6a2 2 0 012-2h8z"/></svg>
                                Foro
                            </x-sidebar-link>
                            <x-sidebar-link href="{{ route('estudiante.calificaciones') }}" :active="request()->routeIs('estudiante.calificaciones')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                Calificaciones
                            </x-sidebar-link>
                        @endif
                    @endif

                    <!-- Separador entre contenido principal y secundario -->
                    <div class="h-px bg-gradient-to-r from-transparent via-primary-400 to-transparent my-3"></div>

                    <!-- Perfil (siempre visible) -->
                    <x-sidebar-link href="{{ route('perfil') }}" :active="request()->routeIs('*.perfil.*')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Perfil
                    </x-sidebar-link>

                    <!-- Notificaciones (siempre visible) -->
                    @php
                        $notificacionesCount = \App\Models\Notificacion::where('user_id', auth()->id())->where('leida', false)->count();
                    @endphp
                    <x-sidebar-link href="{{ route('notificaciones') }}" :active="request()->routeIs('notificaciones')">
                        <div class="flex items-center justify-between w-full">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                <span>Notificaciones</span>
                            </div>
                            @if($notificacionesCount > 0)
                                <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-medium rounded-full bg-red-500 text-white">
                                    {{ $notificacionesCount > 9 ? '9+' : $notificacionesCount }}
                                </span>
                            @endif
                        </div>
                    </x-sidebar-link>
                @endauth
            </nav>

            <!-- User Info -->
            @auth
                <div class="p-4 border-t border-primary-700">
                    <div class="flex items-center gap-3">
                        @if(Auth::user()->profile_photo_path)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="{{ Auth::user()->name }}" class="w-10 h-10 rounded-full object-cover shadow-lg shadow-primary-500/50">
                        @else
                            <div class="w-10 h-10 rounded-full bg-primary-600 flex items-center justify-center font-bold text-white shadow-lg shadow-primary-500/50">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate">{{ Auth::user()->name }}</p>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-xs text-primary-300 hover:text-white transition">Cerrar sesión</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth
        </aside>

        <!-- Main Content -->
        <div class="flex-1 md:ml-64 min-h-screen">
            <!-- Mobile Header -->
            <header class="lg:hidden bg-white shadow-sm border-b sticky top-0 z-20">
                <div class="flex items-center justify-between px-4 h-16">
                    <button onclick="toggleSidebar()" class="text-gray-600 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('imagenes/logo-udo.png') }}" alt="UDO" class="h-7 w-auto">
                        <span class="font-sans text-lg font-bold text-primary-600">OVA</span>
                    </div>
                </div>
            </header>

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white border-b-2 border-primary-500 shadow-sm">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <h2 class="text-xl font-bold text-gray-900 font-sans">
                            {{ $header }}
                        </h2>
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }
    </script>

    @stack('modals')
    @stack('scripts')
    @livewireScripts
</body>
</html>
