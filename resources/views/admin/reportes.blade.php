<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">Reportes</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Tarjeta 1: Estadísticas Generales -->
                <div class="bg-white shadow-sm rounded-lg p-6 h-full flex flex-col">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h3 class="font-sans text-lg font-semibold text-gray-800">Estadísticas Generales</h3>
                    </div>
                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Total OVAs</span>
                            <span class="font-bold text-gray-900">{{ $totalOVAs }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Estudiantes</span>
                            <span class="font-bold text-gray-900">{{ $totalEstudiantes }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Profesores</span>
                            <span class="font-bold text-gray-900">{{ $totalProfesores }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Lecciones</span>
                            <span class="font-bold text-gray-900">{{ $totalLecciones }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 2: OVAs Más Populares (PRÓXIMAMENTE) -->
                <div class="bg-white shadow-sm rounded-lg p-6 h-full flex flex-col opacity-75">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6m2-5a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2h-12a2 2 0 01-2-2V5z"/></svg>
                        </div>
                        <h3 class="font-sans text-lg font-semibold text-gray-800">OVAs Más Populares</h3>
                    </div>
                    <p class="text-gray-900 mb-4">Ranking por estudiantes asignados</p>
                    <div class="mb-4">
                        <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">Próximamente</span>
                    </div>
                    <a href="#" class="btn-secondary w-full text-center block mt-auto opacity-50 cursor-not-allowed">Ver Reporte</a>
                </div>

                <!-- Tarjeta 3: Ranking Estudiantes (PRÓXIMAMENTE) -->
                <div class="bg-white shadow-sm rounded-lg p-6 h-full flex flex-col opacity-75">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.528a9 9 0 11-11.994 0A9.94 9.94 0 0112 20c4.41 0 8.38-2.952 9.618-7.34l-2.148-1.39A5.978 5.978 0 0012 8c-1.657 0-3.155.988-3.868 2.528L12 14z"/></svg>
                        </div>
                        <h3 class="font-sans text-lg font-semibold text-gray-800">Ranking Estudiantes</h3>
                    </div>
                    <p class="text-gray-900 mb-4">Estudiantes con mayor progreso</p>
                    <div class="mb-4">
                        <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">Próximamente</span>
                    </div>
                    <a href="#" class="btn-secondary w-full text-center block mt-auto opacity-50 cursor-not-allowed">Ver Reporte</a>
                </div>

                <!-- Tarjeta 4: Calificaciones (PRÓXIMAMENTE) -->
                <div class="bg-white shadow-sm rounded-lg p-6 h-full flex flex-col opacity-75">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2h2a2 2 0 012-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <h3 class="font-sans text-lg font-semibold text-gray-800">Calificaciones</h3>
                    </div>
                    <p class="text-gray-900 mb-4">Promedio de notas por OVA</p>
                    <div class="mb-4">
                        <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">Próximamente</span>
                    </div>
                    <a href="#" class="btn-secondary w-full text-center block mt-auto opacity-50 cursor-not-allowed">Ver Reporte</a>
                </div>
            </div>
    </div>
</x-app-layout>
