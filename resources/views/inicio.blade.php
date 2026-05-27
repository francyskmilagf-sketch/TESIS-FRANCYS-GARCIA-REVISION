<x-app-layout>
    <div class="min-h-[calc(100vh-4rem)] flex items-center justify-center">
        <div class="text-center max-w-2xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 font-display">
                Bienvenido a <span class="text-primary-600">OVA</span> Learning
            </h1>
            <p class="text-xl text-gray-600 mb-10 font-sans">
                Plataforma de Objetos Virtuales de Aprendizaje diseñada para potenciar tu educación
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                @guest
                    <a href="{{ route('login') }}" class="btn-primary">
                        Iniciar Sesión
                    </a>
                    <a href="{{ route('register') }}" class="btn-secondary">
                        Registrarse
                    </a>
                @else
                    @if(auth()->user()->isEstudiante())
                        <a href="{{ route('estudiante.dashboard') }}" class="btn-primary">
                            Ir al Dashboard
                        </a>
                    @elseif(auth()->user()->isProfesor())
                        <a href="{{ route('profesor.dashboard') }}" class="btn-primary">
                            Ir al Dashboard
                        </a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn-primary">
                            Ir al Dashboard
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</x-app-layout>
