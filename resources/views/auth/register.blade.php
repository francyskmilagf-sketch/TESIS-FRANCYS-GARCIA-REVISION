<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registro - OVA Learning Platform</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=orbitron:400,500,600,700|space-grotesk:300,400,500,600,700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white overflow-hidden">
    <!-- Session Status -->
    @if (session('status'))
        <div class="fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg">
            {{ session('status') }}
        </div>
    @endif

    <div class="min-h-screen flex">
        <!-- Left Section (Purple Diagonal) -->
        <div class="hidden lg:flex lg:w-2/5 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 relative overflow-hidden">
            <!-- Diagonal overlay for visual effect -->
            <div class="absolute inset-0 bg-gradient-to-br from-primary-500/20 to-transparent"></div>
            
            <!-- Decorative circles -->
            <div class="absolute top-20 left-10 w-32 h-32 bg-white/10 rounded-full blur-xl"></div>
            <div class="absolute bottom-20 right-10 w-48 h-48 bg-primary-400/20 rounded-full blur-2xl"></div>
            
            <!-- Content -->
            <div class="relative z-10 flex flex-col items-center justify-center h-full px-12 text-white">
                <!-- Logo -->
                <div class="mb-8">
                    <div class="w-24 h-24 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white/20">
                        <span class="font-display text-5xl font-bold">O</span>
                    </div>
                </div>
                
                <!-- Title -->
                <h1 class="font-display text-4xl font-bold mb-2 text-center">OVA</h1>
                <p class="font-display text-xl font-medium mb-1 text-primary-200">Learning</p>
                <p class="font-sans text-lg text-primary-300 text-center mt-4">Plataforma de Objetos<br>Virtuales de Aprendizaje</p>
                
                <!-- Features -->
                <div class="mt-12 space-y-4">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="font-sans text-sm text-primary-200">Aprendizaje interactivo</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span class="font-sans text-sm text-primary-200">Biblioteca de OVAs</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-6a2 2 0 012-2h8z"/></svg>
                        <span class="font-sans text-sm text-primary-200">Foros de discusión</span>
                    </div>
                </div>
            </div>
            
            <!-- Diagonal edge decoration -->
            <div class="absolute -right-24 top-0 bottom-0 w-48 bg-white transform rotate-12"></div>
        </div>

        <!-- Right Section (White with Pattern) -->
        <div class="flex-1 flex items-center justify-center px-6 py-12 lg:px-20 relative bg-gray-50">
            <!-- Subtle background pattern -->
            <div class="absolute inset-0 opacity-5">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="wave" x="0" y="0" width="200" height="60" patternUnits="userSpaceOnUse">
                            <path d="M0 30 Q50 0 100 30 Q150 60 200 30" fill="none" stroke="#6600FF" stroke-width="2"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#wave)"/>
                </svg>
            </div>
            
            <!-- Abstract leaf shape decoration -->
            <div class="absolute bottom-10 right-10 w-64 h-64 bg-primary-100/30 rounded-full blur-3xl"></div>
            
            <!-- Register Card -->
            <div class="relative z-10 w-full max-w-md">
                <!-- Mobile Logo (visible only on mobile) -->
                <div class="lg:hidden text-center mb-8">
                    <span class="font-display text-3xl font-bold text-primary-600">OVA</span>
                    <p class="font-sans text-sm text-gray-500">Learning Platform</p>
                </div>
                
                <!-- Card -->
                <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 p-8 lg:p-10">
                    <!-- Form Title -->
                    <div class="text-center mb-8">
                        <h2 class="font-display text-3xl font-bold text-gray-900">Crear Cuenta</h2>
                        <p class="font-sans text-sm text-gray-500 mt-2">Regístrate en OVA Learning Platform</p>
                    </div>
                    
                    <!-- Validation Errors -->
                    <x-validation-errors class="mb-4" />
                    
                    <!-- Register Form -->
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <!-- Name -->
                        <div class="mb-6">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2 font-sans">
                                Nombre completo
                            </label>
                            <input id="name" 
                                   type="text" 
                                   name="name" 
                                   :value="old('name')" 
                                   required 
                                   autofocus 
                                   autocomplete="name"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition-all font-sans text-sm"
                                   placeholder="Tu nombre completo">
                        </div>
                        
                        <!-- Email -->
                        <div class="mb-6">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2 font-sans">
                                Correo electrónico
                            </label>
                            <input id="email" 
                                   type="email" 
                                   name="email" 
                                   :value="old('email')" 
                                   required 
                                   autocomplete="username"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition-all font-sans text-sm"
                                   placeholder="ejemplo@gmail.com">
                        </div>
                        
                        <!-- Password -->
                        <div class="mb-6">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2 font-sans">
                                Contraseña
                            </label>
                            <input id="password" 
                                   type="password" 
                                   name="password" 
                                   required 
                                   autocomplete="new-password"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition-all font-sans text-sm"
                                   placeholder="••••••••">
                        </div>
                        
                        <!-- Confirm Password -->
                        <div class="mb-6">
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2 font-sans">
                                Confirmar contraseña
                            </label>
                            <input id="password_confirmation" 
                                   type="password" 
                                   name="password_confirmation" 
                                   required 
                                   autocomplete="new-password"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition-all font-sans text-sm"
                                   placeholder="••••••••">
                        </div>
                        
                        <!-- Terms and Privacy Policy -->
                        @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                            <div class="mb-6">
                                <label for="terms" class="flex items-start cursor-pointer">
                                    <input id="terms" 
                                           type="checkbox" 
                                           name="terms"
                                           class="mt-1 w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                                    <span class="ml-2 text-sm text-gray-600 font-sans">
                                        Acepto los <a href="{{ route('terms.show') }}" target="_blank" class="text-primary-600 hover:text-primary-700 underline">Términos de Servicio</a> y la <a href="{{ route('policy.show') }}" target="_blank" class="text-primary-600 hover:text-primary-700 underline">Política de Privacidad</a>
                                    </span>
                                </label>
                            </div>
                        @endif
                        
                        <!-- Register Button -->
                        <button type="submit" 
                                class="w-full bg-primary-600 text-white font-medium py-3 px-4 rounded-xl hover:bg-primary-700 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-all duration-200 font-sans text-sm">
                            Crear Cuenta
                        </button>
                        
                        <!-- Login Link -->
                        <div class="mt-6 text-center">
                            <p class="font-sans text-sm text-gray-600">
                                ¿Ya tienes cuenta?
                                <a href="{{ route('login') }}" 
                                   class="font-medium text-primary-600 hover:text-primary-700">
                                    Inicia sesión aquí
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
                
                <!-- Footer -->
                <p class="text-center text-xs text-gray-400 mt-8 font-sans">
                    © 2026 OVA Learning Platform. Todos los derechos reservados.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
