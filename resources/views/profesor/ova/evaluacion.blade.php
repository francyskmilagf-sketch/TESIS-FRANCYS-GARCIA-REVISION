<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            {{ $tipo === 'pre' ? 'Pre-test' : 'Post-test' }}: {{ $ova->titulo }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
        <div class="mb-4">
            <a href="{{ route('profesor.ova.show', $ova->id) }}" class="btn-secondary">&larr; Volver al OVA</a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">{{ session('error') }}</div>
        @endif

        @if(!$evaluacion)
            <div class="bg-gray-50 border border-gray-200 rounded p-6 text-center">
                <p class="text-gray-600 text-base mb-4">
                    Aún no has creado el {{ $tipo === 'pre' ? 'Pre-test' : 'Post-test' }} para este OVA.
                </p>
                <form action="{{ route('profesor.ova.evaluacion.store', [$ova->id, $tipo]) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary">+ Crear {{ $tipo === 'pre' ? 'Pre-test' : 'Post-test' }}</button>
                </form>
            </div>
        @else
            <form action="{{ route('profesor.ova.evaluacion.update', [$ova->id, $tipo]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Título</label>
                    <input type="text" name="titulo" value="{{ old('titulo', $evaluacion->titulo) }}"
                           class="w-full border-gray-300 rounded p-2">
                </div>

                <div class="mb-6">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block font-semibold">Preguntas</label>
                        <button type="button" id="agregar-pregunta" class="btn-primary text-sm px-2 py-1">+ Agregar Pregunta</button>
                    </div>

                    <div id="preguntas-container">
                        @foreach($evaluacion->preguntas as $pIndex => $pregunta)
                            <div class="pregunta mb-4 border p-2 rounded" data-index="{{ $pIndex }}">
                                <input type="hidden" name="preguntas[{{ $pIndex }}][id]" value="{{ $pregunta->id }}">

                                <label class="block text-sm font-semibold text-gray-700 mb-1">Pregunta</label>
                                <input type="text" name="preguntas[{{ $pIndex }}][texto]"
                                       value="{{ $pregunta->pregunta }}" placeholder="Escribe aquí la pregunta"
                                       class="border rounded p-2 w-full mb-3">

                                <label class="block text-sm font-semibold text-gray-700 mb-1">Explicación o retroalimentación</label>
                                <textarea name="preguntas[{{ $pIndex }}][explicacion]"
                                          class="border rounded p-2 w-full mb-3" rows="2"
                                          placeholder="Texto que verá el estudiante si responde incorrectamente">{{ $pregunta->explicacion }}</textarea>

                                <div class="mt-3">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Opciones de respuesta</label>
                                    @foreach($pregunta->opciones as $oIndex => $op)
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="text-gray-600 text-sm w-20 font-semibold">Opción {{ $oIndex + 1 }}:</span>
                                            <input type="text"
                                                   name="preguntas[{{ $pIndex }}][opciones][{{ $oIndex }}][texto]"
                                                   value="{{ $op->texto }}"
                                                   placeholder="Texto de la opción {{ $oIndex + 1 }}"
                                                   class="border rounded p-2 w-full">
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-3">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Selecciona la respuesta correcta</label>
                                    <select name="preguntas[{{ $pIndex }}][correcta]"
                                            class="border rounded p-2 w-full bg-white">
                                        <option value="" disabled>— Elegir opción correcta —</option>
                                        @foreach($pregunta->opciones as $oIndex => $op)
                                            <option value="{{ $oIndex }}" {{ $op->correcta ? 'selected' : '' }}>
                                                Opción {{ $oIndex + 1 }} → "{{ $op->texto }}"
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="button" class="eliminar-pregunta btn-danger text-xs px-2 py-1 mt-2">Eliminar Pregunta</button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-between">
                    <button type="submit" class="btn-primary">Guardar Cambios</button>
                    <button type="button" id="btn-eliminar-evaluacion" class="btn-danger">
                        Eliminar {{ $tipo === 'pre' ? 'Pre-test' : 'Post-test' }}
                    </button>
                </div>
            </form>

            <form id="form-eliminar-evaluacion" action="{{ route('profesor.ova.evaluacion.destroy', [$ova->id, $tipo]) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>

            <script>
            document.getElementById('btn-eliminar-evaluacion')?.addEventListener('click', function() {
                if (confirm('¿Seguro que deseas eliminar todo el {{ $tipo === 'pre' ? 'Pre-test' : 'Post-test' }}?')) {
                    document.getElementById('form-eliminar-evaluacion').submit();
                }
            });
            </script>
        @endif
    </div>

</x-app-layout>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contenedor = document.getElementById('preguntas-container');
    if (!contenedor) return;

    let preguntaIndex = document.querySelectorAll('#preguntas-container .pregunta').length;

    document.getElementById('agregar-pregunta').addEventListener('click', function() {
        const div = document.createElement('div');
        div.classList.add('pregunta', 'mb-4', 'border', 'p-2', 'rounded');
        div.dataset.index = preguntaIndex;

        div.innerHTML = `
            <label class="block text-sm font-semibold text-gray-700 mb-1">Pregunta</label>
            <input type="text" name="preguntas[${preguntaIndex}][texto]" placeholder="Escribe aquí la pregunta"
                   class="border rounded p-2 w-full mb-3">

            <label class="block text-sm font-semibold text-gray-700 mb-1">Explicación o retroalimentación</label>
            <textarea name="preguntas[${preguntaIndex}][explicacion]" placeholder="Texto que verá el estudiante si responde incorrectamente"
                      class="border rounded p-2 w-full mb-3" rows="2"></textarea>

            <div class="mt-3">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Opciones de respuesta</label>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-gray-600 text-sm w-20 font-semibold">Opción 1:</span>
                    <input type="text" name="preguntas[${preguntaIndex}][opciones][0][texto]" placeholder="Texto de la opción 1"
                           class="border rounded p-2 w-full">
                </div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-gray-600 text-sm w-20 font-semibold">Opción 2:</span>
                    <input type="text" name="preguntas[${preguntaIndex}][opciones][1][texto]" placeholder="Texto de la opción 2"
                           class="border rounded p-2 w-full">
                </div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-gray-600 text-sm w-20 font-semibold">Opción 3:</span>
                    <input type="text" name="preguntas[${preguntaIndex}][opciones][2][texto]" placeholder="Texto de la opción 3"
                           class="border rounded p-2 w-full">
                </div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-gray-600 text-sm w-20 font-semibold">Opción 4:</span>
                    <input type="text" name="preguntas[${preguntaIndex}][opciones][3][texto]" placeholder="Texto de la opción 4"
                           class="border rounded p-2 w-full">
                </div>
            </div>

            <div class="mt-3">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Selecciona la respuesta correcta</label>
                <select name="preguntas[${preguntaIndex}][correcta]" class="border rounded p-2 w-full mb-2 bg-white">
                    <option value="0">Opción 1 correcta</option>
                    <option value="1">Opción 2 correcta</option>
                    <option value="2">Opción 3 correcta</option>
                    <option value="3">Opción 4 correcta</option>
                </select>
            </div>

            <button type="button" class="eliminar-pregunta btn-danger text-xs px-2 py-1 mt-2">Eliminar Pregunta</button>
        `;

        contenedor.appendChild(div);
        preguntaIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('eliminar-pregunta')) {
            const preguntaDiv = e.target.closest('.pregunta');
            if (preguntaDiv) preguntaDiv.remove();
        }
    });
});
</script>
