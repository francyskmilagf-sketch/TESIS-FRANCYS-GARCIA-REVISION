<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Editar OVA: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif
            <form action="{{ route('profesor.ova.update', $ova->id) }}" method="POST">
                @csrf
                @method('PUT') <!-- importante para que Laravel sepa que es UPDATE -->

                <div class="mb-4">
                    <label for="numero_modulo" class="block text-gray-700 font-semibold mb-2">Número de Módulo</label>
                    <input type="number" name="numero_modulo" id="numero_modulo" min="1"
                           class="w-full border-gray-300 rounded p-2"
                           value="{{ old('numero_modulo', $ova->numero_modulo) }}">
                    @error('numero_modulo')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="titulo" class="block text-gray-700 font-semibold mb-2">Título</label>
                    <input type="text" name="titulo" id="titulo" 
                           class="w-full border-gray-300 rounded p-2" 
                           value="{{ old('titulo', $ova->titulo) }}">
                    @error('titulo')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="proposito" class="block text-gray-700 font-semibold mb-2">Propósito de Formación</label>
                    <p class="text-base text-gray-500 mb-2">Metas y objetivos de aprendizaje del OVA</p>
                    <textarea name="proposito" id="proposito" rows="4" 
                              class="w-full border-gray-300 rounded p-2">{{ old('proposito', $ova->proposito) }}</textarea>
                    @error('proposito')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="descripcion" class="block text-gray-700 font-semibold mb-2">Descripción</label>
                    <textarea name="descripcion" id="descripcion" rows="4" 
                              class="w-full border-gray-300 rounded p-2">{{ old('descripcion', $ova->descripcion) }}</textarea>
                    @error('descripcion')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="h-px bg-gradient-to-r from-transparent via-primary-200 to-transparent my-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Identificación del Curso</h3>
                <p class="text-base text-gray-500 mb-4">Información académica del OVA</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="nombre_asignatura" class="block text-gray-700 font-semibold mb-2">Nombre de la Asignatura</label>
                        <input type="text" name="nombre_asignatura" id="nombre_asignatura" class="w-full border-gray-300 rounded p-2" value="{{ old('nombre_asignatura', $ova->nombre_asignatura) }}">
                        @error('nombre_asignatura') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="codigo_asignatura" class="block text-gray-700 font-semibold mb-2">Código de la Asignatura</label>
                        <input type="text" name="codigo_asignatura" id="codigo_asignatura" class="w-full border-gray-300 rounded p-2" value="{{ old('codigo_asignatura', $ova->codigo_asignatura) }}">
                        @error('codigo_asignatura') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="carrera" class="block text-gray-700 font-semibold mb-2">Carrera</label>
                        <input type="text" name="carrera" id="carrera" class="w-full border-gray-300 rounded p-2" value="{{ old('carrera', $ova->carrera) }}">
                        @error('carrera') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="programa_academico" class="block text-gray-700 font-semibold mb-2">Programa Académico</label>
                        <input type="text" name="programa_academico" id="programa_academico" class="w-full border-gray-300 rounded p-2" value="{{ old('programa_academico', $ova->programa_academico) }}">
                        @error('programa_academico') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="semestre" class="block text-gray-700 font-semibold mb-2">Semestre</label>
                        <input type="number" name="semestre" id="semestre" min="1" max="12" class="w-full border-gray-300 rounded p-2" value="{{ old('semestre', $ova->semestre) }}">
                        @error('semestre') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mb-4 p-4 bg-gray-50 rounded border border-gray-200">
                    <h3 class="font-semibold text-gray-700 mb-2">Metadatos JSON</h3>
                    <p class="text-base text-gray-600 mb-3">Administra la información del archivo metadata.json del OVA</p>
                    <a href="{{ route('profesor.ova.metadata.edit', $ova->id) }}" 
                       class="inline-block btn-primary text-sm">
                        Editar Metadatos
                    </a>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('profesor.ova.index') }}" class="mr-2 btn-secondary">
                        Cancelar
                    </a>
                    <button type="submit" class="btn-primary">
                        Actualizar OVA
                    </button>
                </div>
            </form>
        </div>

</x-app-layout>
