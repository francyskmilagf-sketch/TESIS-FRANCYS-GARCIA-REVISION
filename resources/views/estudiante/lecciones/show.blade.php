<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $leccion->titulo }}
        </h2>
        <p class="text-sm text-gray-500">
            OVA:
            <a href="{{ route('estudiante.ova.show', $leccion->ova->id) }}" class="text-blue-600 hover:underline">
                {{ $leccion->ova->titulo }}
            </a>
        </p>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">
        
        <main class="flex-1 p-6">
            <x-leccion-contenido :leccion="$leccion" modo="estudiante"/>
        </main>
    </div>
</x-app-layout>
