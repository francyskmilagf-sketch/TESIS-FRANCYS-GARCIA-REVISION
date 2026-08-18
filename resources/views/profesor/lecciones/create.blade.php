<x-app-layout>

    <x-slot name="header">
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Crear Nueva Lección (Módulo: {{ $ova->titulo }})
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
        <div class="mb-4">
            <a href="{{ route('profesor.ova.show', $ova->id) }}" class="btn-secondary">&larr; Volver al Módulo</a>
        </div>
                <form action="{{ route('profesor.ova.lecciones.store', $ova->id) }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Título -->
                    <div class="mb-4">
                        <label class="block font-semibold">Título</label>
                        <input type="text" name="titulo" value="{{ old('titulo') }}" 
                               class="w-full border-gray-300 rounded p-2" required>
                    </div>

                    <!-- Objetivo -->
                    <div class="mb-4">
                        <label class="block font-semibold">Objetivo de la lección</label>
                        <textarea name="objetivo" class="w-full border-gray-300 rounded p-2">{{ old('objetivo') }}</textarea>
                    </div>

                    <!-- Introducción -->
                    <div class="mb-4">
                        <label class="block font-semibold">Introducción</label>
                        <textarea name="introduccion" class="w-full border-gray-300 rounded p-2">{{ old('introduccion') }}</textarea>
                    </div>

                    <!-- Bloques combinados -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block font-semibold">Bloques de la Lección</label>
                            <div class="space-x-2">
                                <button type="button" id="add-contenido" class="btn-primary text-sm">+ Contenido</button>
                                <button type="button" id="add-imagen" class="btn-primary text-sm">+ Imagen</button>
                                <button type="button" id="add-video" class="btn-primary text-sm">+ Video</button>
                                <button type="button" id="add-actividad" class="btn-primary text-sm">+ Actividad</button>
                            </div>
                        </div>

                        <div id="bloques-container" class="space-y-3">
                            <!-- Aquí se agregarán dinámicamente los bloques de contenido -->
                        </div>

                        <div id="actividades-container" class="space-y-3 mt-4">
                            <!-- ACTIVIDADES DE REFUERZO NUEVAS -->

                            <!-- Bloque plantilla Drag & Drop -->
                            <template id="template-dragdrop">
                                <div class="bloque border border-gray-300 rounded-lg p-3 shadow-sm bg-yellow-50" data-type="actividad">
                                    <label class="block font-semibold">Título de la actividad</label>
                                    <input type="text" name="actividades[__INDEX__][titulo]" class="w-full border rounded p-2 mb-2">

                                    <label class="block font-semibold">Tipo de actividad</label>
                                    <select name="actividades[__INDEX__][subtipo]" class="w-full border rounded p-2 mb-2">
                                        <option value="dragdrop" selected>Drag & Drop</option>
                                        <option value="quiz">Quiz</option>
                                        <option value="sopa">Sopa de Letras</option>
                                        <option value="crucigrama">Crucigrama</option>
                                        <option value="memoria">Memoria</option>
                                    </select>

                                    <label class="block font-semibold">Instrucciones</label>
                                    <textarea name="actividades[__INDEX__][instrucciones]" class="w-full border rounded p-2 mb-2"></textarea>

                                    <div class="zonas-container mb-2"></div>
                                    <button type="button" class="add-zona btn-secondary px-2 py-1 text-sm mb-2">+ Agregar Zona</button>

                                    <div class="dragdrop-items mb-2"></div>
                                    <button type="button" class="add-dragdrop-item btn-secondary px-2 py-1 text-sm mb-2">+ Agregar Item</button>

                                    <div class="flex justify-end mt-2">
                                        <button type="button" class="remove-bloque btn-danger text-sm px-2 py-1 mt-3">Eliminar Actividad</button>
                                    </div>
                                </div>
                            </template>

                            <!-- Bloque plantilla Crucigrama -->
                            <template id="template-crucigrama">
                                <div class="bloque border border-gray-300 rounded-lg p-3 shadow-sm bg-yellow-50" data-type="actividad">
                                    <label class="block font-semibold">Título de la actividad</label>
                                    <input type="text" name="actividades[__INDEX__][titulo]" class="w-full border rounded p-2 mb-2">

                                    <label class="block font-semibold">Tipo de actividad</label>
                                    <select name="actividades[__INDEX__][subtipo]" class="w-full border rounded p-2 mb-2">
                                        <option value="crucigrama" selected>Crucigrama</option>
                                        <option value="dragdrop">Drag & Drop</option>
                                        <option value="quiz">Quiz</option>
                                        <option value="sopa">Sopa de Letras</option>
                                        <option value="memoria">Memoria</option>
                                    </select>

                                    <label class="block font-semibold">Instrucciones</label>
                                    <textarea name="actividades[__INDEX__][instrucciones]" class="w-full border rounded p-2 mb-2"></textarea>

                                    <div class="crucigrama-campos grid grid-cols-2 gap-2 mb-3">
                                        <div>
                                            <label class="block font-semibold">Filas totales</label>
                                            <input type="number" name="actividades[__INDEX__][crucigrama][filas]" min="1" class="border rounded p-2 w-full" required>
                                        </div>
                                        <div>
                                            <label class="block font-semibold">Columnas totales</label>
                                            <input type="number" name="actividades[__INDEX__][crucigrama][columnas]" min="1" class="border rounded p-2 w-full" required>
                                        </div>
                                    </div>

                                    <div class="palabras-crucigrama mb-2 border border-gray-300 rounded p-3 bg-white"></div>
                                    <button type="button" class="add-palabra btn-secondary text-sm px-2 py-1 mt-2">+ Agregar palabra</button>

                                    <div class="flex justify-end mt-2">
                                        <button type="button" class="remove-bloque btn-danger text-sm px-2 py-1 mt-3">Eliminar Actividad</button>
                                    </div>
                                </div>
                            </template>

                            <!-- Bloque plantilla Sopa de Letras -->
                            <template id="template-sopa">
                                <div class="bloque border border-gray-300 rounded-lg p-3 shadow-sm bg-yellow-50" data-type="actividad">
                                    <label class="block font-semibold">Título de la actividad</label>
                                    <input type="text" name="actividades[__INDEX__][titulo]" class="w-full border rounded p-2 mb-2">

                                    <label class="block font-semibold">Tipo de actividad</label>
                                    <select name="actividades[__INDEX__][subtipo]" class="w-full border rounded p-2 mb-2">
                                        <option value="sopa" selected>Sopa de Letras</option>
                                        <option value="dragdrop">Drag & Drop</option>
                                        <option value="quiz">Quiz</option>
                                        <option value="crucigrama">Crucigrama</option>
                                        <option value="memoria">Memoria</option>
                                    </select>

                                    <label class="block font-semibold">Instrucciones</label>
                                    <textarea name="actividades[__INDEX__][instrucciones]" class="w-full border rounded p-2 mb-2"></textarea>

                                    <div class="grid grid-cols-2 gap-2 mb-2">
                                        <div>
                                            <label>Filas</label>
                                            <input type="number" name="actividades[__INDEX__][sopa][filas]" class="border rounded p-2 w-full" min="1" required>
                                        </div>
                                        <div>
                                            <label>Columnas</label>
                                            <input type="number" name="actividades[__INDEX__][sopa][columnas]" class="border rounded p-2 w-full" min="1" required>
                                        </div>
                                    </div>

                                    <div class="palabras-sopa mb-2 border border-gray-300 rounded p-3 bg-white"></div>
                                    <button type="button" class="add-palabra-sopa btn-secondary px-2 py-1 text-sm mb-2">+ Agregar palabra</button>

                                    <div class="flex justify-end mt-2">
                                        <button type="button" class="remove-bloque btn-danger text-sm px-2 py-1 mt-3">Eliminar Actividad</button>
                                    </div>
                                </div>
                            </template>

                            <!-- Bloque plantilla Memoria -->
                            <template id="template-memoria">
                                <div class="bloque border border-gray-300 rounded-lg p-3 shadow-sm bg-green-50" data-type="actividad">
                                    <label class="block font-semibold">Título de la actividad</label>
                                    <input type="text" name="actividades[__INDEX__][titulo]" class="w-full border rounded p-2 mb-2">

                                    <label class="block font-semibold">Tipo de actividad</label>
                                    <select name="actividades[__INDEX__][subtipo]" class="w-full border rounded p-2 mb-2">
                                        <option value="memoria" selected>Memoria</option>
                                        <option value="dragdrop">Drag & Drop</option>
                                        <option value="quiz">Quiz</option>
                                        <option value="crucigrama">Crucigrama</option>
                                        <option value="sopa">Sopa de Letras</option>
                                    </select>

                                    <label class="block font-semibold">Instrucciones</label>
                                    <textarea name="actividades[__INDEX__][instrucciones]" class="w-full border rounded p-2 mb-2"></textarea>

                                    <div class="grid grid-cols-2 gap-2 mb-3">
                                        <div>
                                            <label>Filas</label>
                                            <input type="number" name="actividades[__INDEX__][memoria][filas]" class="border rounded p-2 w-full" min="1" required>
                                        </div>
                                        <div>
                                            <label>Columnas</label>
                                            <input type="number" name="actividades[__INDEX__][memoria][columnas]" class="border rounded p-2 w-full" min="1" required>
                                        </div>
                                    </div>

                                    <div class="cartas-memoria mb-2 border border-gray-300 rounded p-3 bg-white"></div>
                                    <button type="button" class="add-carta-memoria btn-secondary px-2 py-1 text-sm mb-2">+ Agregar par de carta</button>

                                    <div class="flex justify-end mt-2">
                                        <button type="button" class="remove-bloque btn-danger text-sm px-2 py-1 mt-3">Eliminar Actividad</button>
                                    </div>
                                </div>
                            </template>

                            <!-- Bloque plantilla Quiz -->
<template id="template-quiz">
    <div class="bloque border border-gray-300 rounded-lg p-3 shadow-sm bg-yellow-50" data-type="actividad">
        <label class="block font-semibold">Título de la actividad</label>
        <input type="text" name="actividades[__INDEX__][titulo]" class="w-full border rounded p-2 mb-2">

        <label class="block font-semibold">Tipo de actividad</label>
        <select name="actividades[__INDEX__][subtipo]" class="w-full border rounded p-2 mb-2">
            <option value="quiz" selected>Quiz</option>
            <option value="dragdrop">Drag & Drop</option>
            <option value="sopa">Sopa de Letras</option>
            <option value="crucigrama">Crucigrama</option>
            <option value="memoria">Memoria</option>
        </select>

        <label class="block font-semibold">Instrucciones</label>
        <textarea name="actividades[__INDEX__][instrucciones]" class="w-full border rounded p-2 mb-3"></textarea>

        <div class="preguntas-container space-y-3"></div>
        <button type="button" class="add-pregunta-quiz btn-primary text-sm px-2 py-1">+ Agregar Pregunta</button>

        <div class="flex justify-end mt-2">
            <button type="button" class="remove-bloque btn-danger text-sm px-2 py-1 mt-3">Eliminar Actividad</button>
        </div>
    </div>
</template>

                        </div> <!-- fin actividades-container -->
                    </div> <!-- fin bloques -->


<!-- Autoevaluación -->
<div class="mb-4">
    <label class="block font-semibold">Autoevaluación</label>
    <div id="preguntas-container-autoevaluacion">
        @if($leccion->autoevaluacionRelacion && $leccion->autoevaluacionRelacion->preguntas)
            @foreach($leccion->autoevaluacionRelacion->preguntas as $pIndex => $pregunta)
                <div class="pregunta mb-4 border p-2 rounded" data-index="{{ $pIndex }}">
                    <input type="hidden" name="preguntas[{{ $pIndex }}][id]" value="{{ $pregunta->id }}">
                    <!-- Resto del HTML de la pregunta igual que en edit -->
                </div>
            @endforeach
        @endif
    </div>
    <button type="button" id="agregar-pregunta-autoevaluacion" class="btn-primary mt-2">Agregar Pregunta</button>
</div>

                    <!-- Botones -->
                    <div class="flex">
                        <button type="submit" class="btn-primary">
                            Crear Lección
                        </button>
                    </div>
                </form>
    </div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // ===== Contenedores principales =====
    const contenedorBloques = document.getElementById('bloques-container');
    const contenedorPreguntas = document.getElementById('preguntas-container');

    if (contenedorBloques) {
        new Sortable(contenedorBloques, {
            animation: 150,
            ghostClass: 'bg-gray-200',
            handle: '.bloque',
            draggable: '.bloque',
        });
    }

    // ===== Índices globales =====
    let actividadIndex = document.querySelectorAll('[data-type="actividad"]').length;


    // ===== Función crear bloque de contenido =====
    function crearBloqueContenido() {
        const div = document.createElement('div');
        div.className = 'bloque border border-gray-300 rounded-lg p-3 shadow-sm bg-gray-50';
        div.setAttribute('draggable', 'true');
        div.dataset.type = 'contenido';
        div.innerHTML = `
            <span class="font-semibold text-gray-700 text-sm">Contenido</span>
            <textarea class="w-full border border-gray-300 rounded p-2 mt-2 contenido-texto tinymce" rows="10" placeholder="Escribe aquí el contenido..."></textarea>
            <input type="hidden" name="bloques[]" class="input-hidden-bloque" value='{"tipo":"contenido","contenido":""}'>
            <div class="flex justify-end mt-2">
                <button type="button" class="remove-bloque btn-danger text-xs px-2 py-1">Eliminar</button>
            </div>
        `;
        const textarea = div.querySelector('textarea');
        const hidden = div.querySelector('.input-hidden-bloque');
        textarea.addEventListener('input', () => {
            hidden.value = JSON.stringify({ tipo: 'contenido', contenido: textarea.value });
        });
        return div;
    }

    // ===== Función crear bloque de imagen =====
    function crearBloqueImagen() {
        const div = document.createElement('div');
        div.className = 'bloque border border-gray-300 rounded-lg p-3 shadow-sm bg-white';
        div.dataset.type = 'imagen';
        div.innerHTML = `
            <span class="font-semibold text-gray-700 text-sm">Imagen</span>
            <div class="mt-2">
                <input type="file" accept="image/*" class="imagen-input w-full border border-gray-300 rounded p-2">
                <div class="imagen-preview mt-2 hidden">
                    <img class="max-h-48 rounded-lg shadow-md mx-auto">
                    <button type="button" class="btn-danger text-xs px-2 py-1 mt-2 remove-imagen">Quitar imagen</button>
                </div>
            </div>
            <input type="text" placeholder="Descripción alternativa (alt)" class="imagen-alt w-full border border-gray-300 rounded p-2 mt-2">
            <input type="hidden" name="bloques[]" class="input-hidden-bloque" value='{"tipo":"imagen","url":"","alt":""}'>
            <div class="flex justify-end mt-2">
                <button type="button" class="remove-bloque btn-danger text-xs px-2 py-1">Eliminar</button>
            </div>
        `;
        const fileInput = div.querySelector('.imagen-input');
        const preview = div.querySelector('.imagen-preview');
        const previewImg = preview.querySelector('img');
        const altInput = div.querySelector('.imagen-alt');
        const hidden = div.querySelector('.input-hidden-bloque');

        fileInput.addEventListener('change', async () => {
            const file = fileInput.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('imagen', file);

            try {
                const response = await fetch('{{ route('profesor.lecciones.upload-imagen') }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: formData
                });
                const data = await response.json();
                if (data.url) {
                    previewImg.src = '/storage/' + data.url;
                    preview.classList.remove('hidden');
                    fileInput.classList.add('hidden');
                    hidden.value = JSON.stringify({ tipo: 'imagen', url: data.url, alt: altInput.value });
                }
            } catch (e) {
                alert('Error al subir la imagen');
            }
        });

        altInput.addEventListener('input', () => {
            const current = JSON.parse(hidden.value || '{}');
            current.alt = altInput.value;
            hidden.value = JSON.stringify(current);
        });

        div.querySelector('.remove-imagen')?.addEventListener('click', () => {
            preview.classList.add('hidden');
            fileInput.classList.remove('hidden');
            fileInput.value = '';
            hidden.value = JSON.stringify({ tipo: 'imagen', url: '', alt: '' });
        });

        return div;
    }

    // ===== Función crear bloque de video =====
    function parseVideoInput(val) {
        val = val.trim();
        if (val.startsWith('<iframe')) {
            let iframe = val;
            iframe = iframe.replace(/\s+(width|height)=["']\d+["']/g, '');
            if (!iframe.includes('class="')) {
                iframe = iframe.replace('<iframe ', '<iframe class="absolute inset-0 w-full h-full" ');
            } else {
                iframe = iframe.replace(/class=["'][^"']*["']/, 'class="absolute inset-0 w-full h-full"');
            }
            return iframe;
        }
        let match;
        match = val.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/);
        if (match) {
            return '<iframe src="https://www.youtube.com/embed/' + match[1] + '" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen class="absolute inset-0 w-full h-full"></iframe>';
        }
        match = val.match(/vimeo\.com\/(\d+)/);
        if (match) {
            return '<iframe src="https://player.vimeo.com/video/' + match[1] + '" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen class="absolute inset-0 w-full h-full"></iframe>';
        }
        return null;
    }

    window.parseVideoInput = parseVideoInput;

    function crearBloqueVideo() {
        const div = document.createElement('div');
        div.className = 'bloque border border-gray-300 rounded-lg p-3 shadow-sm bg-white';
        div.dataset.type = 'video';
        div.innerHTML = `
            <span class="font-semibold text-gray-700 text-sm">Video</span>
            <textarea placeholder="Pega la URL o el código embed de YouTube/Vimeo&#10;Ej: https://www.youtube.com/watch?v=...&#10;Ej: &lt;iframe src='...' allow='...'&gt;&lt;/iframe&gt;" class="video-url w-full border border-gray-300 rounded p-2 mt-2 font-mono text-sm" rows="3"></textarea>
            <div class="video-preview mt-2 hidden">
                <div class="aspect-video relative bg-gray-100 rounded-lg overflow-hidden"></div>
            </div>
            <input type="text" placeholder="Descripción del video" class="video-desc w-full border border-gray-300 rounded p-2 mt-2">
            <input type="hidden" name="bloques[]" class="input-hidden-bloque" value='{"tipo":"video","embed":"","url":"","descripcion":""}'>
            <div class="flex justify-end mt-2">
                <button type="button" class="remove-bloque btn-danger text-xs px-2 py-1">Eliminar</button>
            </div>
        `;
        const input = div.querySelector('.video-url');
        const preview = div.querySelector('.video-preview');
        const previewDiv = preview.querySelector('.aspect-video');
        const descInput = div.querySelector('.video-desc');
        const hidden = div.querySelector('.input-hidden-bloque');

        input.addEventListener('input', () => {
            const val = input.value.trim();
            const embed = parseVideoInput(val);
            const current = JSON.parse(hidden.value || '{"tipo":"video","embed":"","url":"","descripcion":""}');
            if (embed) {
                previewDiv.innerHTML = embed;
                preview.classList.remove('hidden');
                current.embed = embed;
                current.url = val;
            } else {
                preview.classList.add('hidden');
                previewDiv.innerHTML = '';
                current.embed = '';
                current.url = val;
            }
            hidden.value = JSON.stringify(current);
        });

        descInput.addEventListener('input', () => {
            const current = JSON.parse(hidden.value || '{"tipo":"video","embed":"","url":"","descripcion":""}');
            current.descripcion = descInput.value;
            hidden.value = JSON.stringify(current);
        });

        return div;
    }

    // ===== Función crear bloque de actividad =====
    function crearBloqueActividad(index, titulo = 'Nueva Actividad', subtipo = 'dragdrop') {
        const div = document.createElement('div');
        div.className = 'bloque border border-gray-300 rounded-lg p-3 shadow-sm bg-yellow-50';
        div.dataset.type = 'actividad';
        div.dataset.index = index;

        div.innerHTML = `
            <input type="hidden" name="actividades[${index}][eliminar]" value="0">
            <label class="block font-semibold mb-1">Título de la actividad</label>
            <input type="text" name="actividades[${index}][titulo]" value="${titulo}" class="w-full border rounded p-2 mb-3">

            <label class="block font-semibold mb-1">Tipo de actividad</label>
            <select name="actividades[${index}][subtipo]" class="actividad-tipo w-full border rounded p-2 mb-3">
                <option value="dragdrop" ${subtipo === 'dragdrop' ? 'selected' : ''}>Drag & Drop</option>
                <option value="quiz" ${subtipo === 'quiz' ? 'selected' : ''}>Quiz</option>
                <option value="sopa" ${subtipo === 'sopa' ? 'selected' : ''}>Sopa de Letras</option>
                <option value="crucigrama" ${subtipo === 'crucigrama' ? 'selected' : ''}>Crucigrama</option>
                <option value="memoria" ${subtipo === 'memoria' ? 'selected' : ''}>Memoria</option>
            </select>

            <div class="actividad-detalle"></div>

            <div class="flex justify-end mt-2">
                <button type="button" class="remove-bloque btn-danger text-xs px-2 py-1">Eliminar Actividad</button>
            </div>
        `;

        renderDetalle(div, subtipo);

        // Cambiar tipo de actividad
        const selectTipo = div.querySelector('.actividad-tipo');
        selectTipo.addEventListener('change', e => renderDetalle(div, e.target.value));

        return div;
    }

    // ===== Render detalle según tipo de actividad =====
    function renderDetalle(bloque, tipo) {
        const index = bloque.dataset.index;
        const detalle = bloque.querySelector('.actividad-detalle');

        if (tipo === 'dragdrop') {
            detalle.innerHTML = `
                <label class="block font-semibold">Instrucciones</label>
                <textarea name="actividades[${index}][instrucciones]" class="w-full border rounded p-2 mb-2" rows="2"></textarea>

                <label class="block font-semibold">Zonas</label>
                <div class="zonas-container mb-2"></div>
                <button type="button" class="add-zona btn-secondary px-2 py-1 text-sm mb-2">+ Agregar Zona</button>

                                <label class="block font-semibold">Items Drag & Drop</label>
                                <div class="dragdrop-items mb-2"></div>
                                <button type="button" class="add-dragdrop-item btn-secondary px-2 py-1 text-sm mb-2">+ Agregar Item</button>
            `;
        } else if (tipo === 'crucigrama') {

            detalle.innerHTML = `
                <div class="crucigrama-campos">
                    <label class="block font-semibold">Instrucciones</label>
                    <textarea name="actividades[${index}][instrucciones]" class="w-full border rounded p-2 mb-2" rows="2"></textarea>

                    <div class="grid grid-cols-2 gap-2 mb-2">
                        <div>
                            <label class="block font-semibold">Filas totales del crucigrama</label>
                            <input type="number" name="actividades[${index}][crucigrama][filas]" class="border rounded p-2 w-full mb-1" min="1" required>
                        </div>
                        <div>
                            <label class="block font-semibold">Columnas totales del crucigrama</label>
                            <input type="number" name="actividades[${index}][crucigrama][columnas]" class="border rounded p-2 w-full mb-1" min="1" required>
                        </div>
                    </div>

                    <label class="block font-semibold mt-2">Palabras del Crucigrama</label>
                    <div class="palabras-crucigrama mb-2 border border-gray-300 rounded p-3 bg-white"></div>

                    <button type="button" class="add-palabra btn-secondary text-sm px-2 py-1">+ Agregar palabra</button>
                </div>
            `;

            actividadesData.push({}); // Agregar un objeto vacío para el nuevo crucigramaaaa
            
        } else if (tipo === 'sopa') {
            detalle.innerHTML = `
                <div class="sopa-campos">
                    <label class="block font-semibold">Instrucciones</label>
                    <textarea name="actividades[${index}][instrucciones]" class="w-full border rounded p-2 mb-2" rows="2"></textarea>

                    <div class="grid grid-cols-2 gap-2 mb-2">
                        <div>
                            <label class="block font-semibold">Filas totales de la sopa</label>
                            <input type="number" name="actividades[${index}][sopa][filas]" class="border rounded p-2 w-full mb-1" min="5" required>
                        </div>
                        <div>
                            <label class="block font-semibold">Columnas totales de la sopa</label>
                            <input type="number" name="actividades[${index}][sopa][columnas]" class="border rounded p-2 w-full mb-1" min="5" required>
                        </div>
                    </div>

                    <label class="block font-semibold mt-2">Palabras de la Sopa de Letras</label>
                    <div class="palabras-sopa mb-2 border border-gray-300 rounded p-3 bg-white"></div>

                    <button type="button" class="add-palabra-sopa btn-secondary text-sm px-2 py-1">+ Agregar palabra</button>
                </div>
            `;

        } else if (tipo === 'memoria') {
            detalle.innerHTML = `
                <label class="block font-semibold">Instrucciones</label>
                <textarea name="actividades[${index}][instrucciones]" class="w-full border rounded p-2 mb-2" rows="2"></textarea>

                <div class="grid grid-cols-2 gap-2 mb-2">
                    <div>
                        <label class="block font-semibold">Filas</label>
                        <input type="number" name="actividades[${index}][memoria][filas]" class="border rounded p-2 w-full mb-1" min="1" value="2" required>
                    </div>
                    <div>
                        <label class="block font-semibold">Columnas</label>
                        <input type="number" name="actividades[${index}][memoria][columnas]" class="border rounded p-2 w-full mb-1" min="1" value="2" required>
                    </div>
                </div>

                <label class="block font-semibold mt-2">Cartas (pares)</label>
                <div class="cartas-memoria mb-2 border border-gray-300 rounded p-3 bg-white"></div>
                <button type="button" class="add-carta-memoria btn-secondary px-2 py-1 text-sm mb-2">+ Agregar carta</button>
            `;
        } 

        else if (tipo === 'quiz') {
    detalle.innerHTML = `
        <label class="block font-semibold">Preguntas del Quiz</label>
        <div class="preguntas-container"></div>
        <button type="button" class="agregar-pregunta btn-primary mt-2">Agregar Pregunta</button>
    `;

    const container = detalle.querySelector('.preguntas-container');
    const agregarBtn = detalle.querySelector('.agregar-pregunta');
    let preguntaIndex = 0;

    // nueva preguntaaaa
        function agregarPregunta() {
            const div = document.createElement('div');
            div.className = 'pregunta mb-4 border p-2 rounded';
            div.dataset.index = preguntaIndex;

            div.innerHTML = `
                <label class="block text-sm font-semibold mb-1">Pregunta</label>
                <input type="text" name="actividades[${bloque.dataset.index}][preguntas][${preguntaIndex}][texto]" class="border rounded p-2 w-full mb-2" placeholder="Escribe la pregunta">

                <label class="block text-sm font-semibold mb-1">Explicación o retroalimentación</label>
                <textarea name="actividades[${bloque.dataset.index}][preguntas][${preguntaIndex}][explicacion]" class="border rounded p-2 w-full mb-2" rows="2" placeholder="Texto que verá el estudiante si responde incorrectamente"></textarea>

                <div class="mt-2 opciones">
                    <label class="block text-sm font-semibold mb-1">Opciones de respuesta</label>
                    ${[0,1,2,3].map(i => `
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-gray-600 text-sm w-20 font-semibold">Opción ${i+1}:</span>
                            <input type="text" name="actividades[${bloque.dataset.index}][preguntas][${preguntaIndex}][opciones][${i}][texto]" class="border rounded p-2 w-full opcion-input">
                        </div>
                    `).join('')}
                </div>

                <!-- Selección correcta -->
                <div class="mt-2">
                    <label class="block text-sm font-semibold mb-1">Selecciona la respuesta correcta</label>
                    <select name="actividades[${bloque.dataset.index}][preguntas][${preguntaIndex}][correcta]" class="border rounded p-2 w-full bg-white correcta-select">
                        <option value="" disabled selected>— Elegir opción correcta —</option>
                        ${[0,1,2,3].map(i => `<option value="${i}">Opción ${i+1}</option>`).join('')}
                    </select>
                </div>

                <button type="button" class="eliminar-pregunta btn-danger text-xs px-2 py-1 mt-2">Eliminar Pregunta</button>
            `;

            // Delegar eliminación
            div.querySelector('.eliminar-pregunta').addEventListener('click', () => div.remove());

            // Actualizar los textos del select según lo que se escribe en los inputs
            const opcionInputs = div.querySelectorAll('.opcion-input');
            const selectCorrecta = div.querySelector('.correcta-select');

            opcionInputs.forEach((input, i) => {
                input.addEventListener('input', () => {
                    const opcion = selectCorrecta.querySelector(`option[value="${i}"]`);
                    if(opcion) {
                        opcion.textContent = `Opción ${i+1} → "${input.value}"`;
                    }
                });
            });

            container.appendChild(div);
            preguntaIndex++;
        }



    agregarBtn.addEventListener('click', agregarPregunta);

        } else {
            detalle.innerHTML = '';
        }
    }

    // ===== Botones agregar contenido y actividad =====
    document.getElementById('add-contenido').addEventListener('click', () => {
        const bloque = crearBloqueContenido();
        contenedorBloques.appendChild(bloque);
        const textarea = bloque.querySelector('textarea.tinymce');
        if (textarea && typeof initTinyMCE === 'function') {
            initTinyMCE(textarea);
        }
    });

    document.getElementById('add-imagen').addEventListener('click', () => {
        contenedorBloques.appendChild(crearBloqueImagen());
    });

    document.getElementById('add-video').addEventListener('click', () => {
        contenedorBloques.appendChild(crearBloqueVideo());
    });

    document.getElementById('add-actividad').addEventListener('click', () => {
        contenedorBloques.appendChild(crearBloqueActividad(actividadIndex));
        actividadIndex++;
    });

    document.addEventListener('click', e => {
        const bloque = e.target.closest('.bloque');

        if(e.target.classList.contains('remove-bloque') && bloque){
            const inputEliminar = bloque.querySelector('input[name*="[eliminar]"]');
            if(inputEliminar){
                inputEliminar.value = 1;
                bloque.style.display = 'none';
            } else {
                bloque.remove();
            }
        }

        if(!bloque) return;


// DRAG AND DROP 

        const aIndex = bloque.dataset.index;

        // Agregar zona
        if (e.target.classList.contains('add-zona')) {
            const zonasContainer = bloque.querySelector('.zonas-container');
            const zonaIndex = zonasContainer.children.length;

            const div = document.createElement('div');
            div.className = 'mb-2 relative';
            div.innerHTML = `
                <input type="text" name="actividades[${aIndex}][zonas][${zonaIndex}]" 
                    placeholder="Nombre de zona" class="border rounded p-2 w-full mb-1 nueva-zona">
                <button type="button" class="remove-zona absolute top-1 right-1 text-red-600 text-xs hover:text-red-800">X</button>
            `;

            zonasContainer.appendChild(div);
            actualizarSelectZonas(bloque);
            const inputZona = div.querySelector('input');
            inputZona.addEventListener('input', () => actualizarSelectZonas(bloque));
        }

        // Agregar item Drag & Drop
        if(e.target.classList.contains('add-dragdrop-item')){
            const itemsContainer = bloque.querySelector('.dragdrop-items');
            const itemIndex = itemsContainer.children.length;
            const zonas = Array.from(bloque.querySelectorAll('.zonas-container input')).map(z => z.value);
            const divItem = document.createElement('div');
            divItem.className = 'mb-2 p-2 border rounded bg-white relative';
            divItem.innerHTML = `
                <input type="text" name="actividades[${aIndex}][dragdropItems][${itemIndex}][texto]" placeholder="Texto del ítem" class="border rounded p-2 w-full mb-1">
                <select name="actividades[${aIndex}][dragdropItems][${itemIndex}][zona]" class="border rounded p-2 w-full mb-1">
                    <option value="">Selecciona zona</option>
                    ${zonas.map(z => `<option value="${z}">${z}</option>`).join('')}
                </select>
                <input type="file" name="actividades[${aIndex}][dragdropItems][${itemIndex}][imagen]" class="border rounded p-2 w-full mb-1">
                <button type="button" class="remove-item absolute top-1 right-1 text-red-600 text-xs hover:text-red-800">X</button>
            `;
            itemsContainer.appendChild(divItem);
        }

        // Eliminar zona/item
        if(e.target.classList.contains('remove-zona') || e.target.classList.contains('remove-item')){
            e.target.closest('div').remove();
            if(e.target.classList.contains('remove-zona')) actualizarSelectZonas(bloque);
        }
    });

    // ===== Función actualizar select zonas =====
function actualizarSelectZonas(bloque) {
    const zonasContainer = bloque.querySelector('.zonas-container');
    const itemsContainer = bloque.querySelector('.dragdrop-items');
    if (!itemsContainer) return;

    // Obtener todas las zonas actualizadas
    const zonas = Array.from(zonasContainer.querySelectorAll('input'))
        .map(z => z.value.trim())
        .filter(z => z !== "");  // Solo incluir zonas con valores

    // Actualizar todos los selects de los items Drag & Drop
    Array.from(itemsContainer.querySelectorAll('select')).forEach(select => {
        const valorActual = select.value;
        select.innerHTML = '<option value="">Selecciona zona</option>';

        // Añadir nuevas opciones para cada zona
        zonas.forEach(z => {
            const option = document.createElement('option');
            option.value = z;
            option.textContent = z;
            select.appendChild(option);
        });

        // Mantener el valor seleccionado, si existe
        if (valorActual && zonas.includes(valorActual)) {
            select.value = valorActual;
        } else if (valorActual) {
            const opt = document.createElement('option');
            opt.value = valorActual;
            opt.textContent = `${valorActual} (no listada)`;
            opt.selected = true;
            select.appendChild(opt);
        }
    });
}

// ===== Sincronizar selects de zonas al cargar =====
document.querySelectorAll('.bloque[data-type="actividad"]').forEach(bloque => {
    const subtipo = bloque.querySelector('input[name*="[subtipo]"]').value;
    if (subtipo !== 'dragdrop') return;

    const zonasContainer = bloque.querySelector('.zonas-container');
    const itemsContainer = bloque.querySelector('.dragdrop-items');
    if (!zonasContainer || !itemsContainer) return;

    // Crear un array con los nombres de todas las zonas (incluso vacías se ignoran)
    const zonas = Array.from(zonasContainer.querySelectorAll('input'))
        .map(z => z.value.trim())
        .filter(z => z !== "");

    // Para cada ítem Drag & Drop, actualizar select
    Array.from(itemsContainer.querySelectorAll('select')).forEach(select => {
        const valorActual = select.value;
        select.innerHTML = '<option value="">Selecciona zona</option>';
        zonas.forEach(z => {
            const option = document.createElement('option');
            option.value = z;
            option.textContent = z;
            select.appendChild(option);
        });

        // Mantener selección previa, si corresponde
        if (valorActual && zonas.includes(valorActual)) {
            select.value = valorActual;
        } else if (valorActual) {
            // Si la zona ya no existe, mostrarla como "no listada"
            const opt = document.createElement('option');
            opt.value = valorActual;
            opt.textContent = `${valorActual} (no listada)`;
            opt.selected = true;
            select.appendChild(opt);
        }
    });
});


//CRUCIGRAMA

document.addEventListener('click', e => {
    window.crosswordData = @json($crosswordData);
    const bloque = e.target.closest('.bloque');
    if (!bloque) return;

    // === Agregar palabra Crucigrama ===
    if (e.target.classList.contains('add-palabra')) {
        const index = bloque.dataset.index;
        const contenedor = bloque.querySelector('.palabras-crucigrama');
        if (!contenedor) return;

        const pIndex = contenedor.querySelectorAll('.palabra').length;
        const div = document.createElement('div');
        div.className = 'palabra mb-3 p-3 border rounded bg-gray-50 relative';
        div.innerHTML = `
            <button type="button" class="remove-palabra absolute top-1 right-1 text-red-600 text-xs hover:text-red-800">X</button>

            <label class="block text-sm font-semibold">Palabra</label>
            <input type="text" name="actividades[${index}][crucigrama][palabras][${pIndex}][palabra]" class="border rounded p-2 w-full mb-1" required>

            <label class="block text-sm font-semibold">Pista</label>
            <input type="text" name="actividades[${index}][crucigrama][palabras][${pIndex}][pista]" class="border rounded p-2 w-full mb-1">

            <div class="grid grid-cols-2 gap-2 mb-2">
                <div>
                    <label class="block text-sm font-semibold">Fila inicio (opcional)</label>
                    <input type="number" name="actividades[${index}][crucigrama][palabras][${pIndex}][fila_inicio]" class="border rounded p-2 w-full mb-1" placeholder="Automática si vacío">
                </div>
                <div>
                    <label class="block text-sm font-semibold">Columna inicio (opcional)</label>
                    <input type="number" name="actividades[${index}][crucigrama][palabras][${pIndex}][col_inicio]" class="border rounded p-2 w-full mb-1" placeholder="Automática si vacío">
                </div>
            </div>

            <!-- Asegúrate de añadir este select para la dirección -->
            <select name="actividades[${index}][crucigrama][palabras][${pIndex}][direccion]" class="border rounded p-2 w-full mb-1">
                <option value="horizontal">Horizontal</option>
                <option value="vertical">Vertical</option>
            </select>
        `;
        contenedor.appendChild(div);
    }

    // === Eliminar palabra Crucigrama ===
    if (e.target.classList.contains('remove-palabra')) {
        e.target.closest('.palabra').remove();
    }
});


//SOPA DE LETRAS

document.addEventListener('click', e => {
    const bloque = e.target.closest('.bloque');
    if (!bloque) return;

    // Agregar palabra
    if (e.target.classList.contains('add-palabra-sopa')) {
        const index = bloque.dataset.index; // índice del bloque
        const contenedor = bloque.querySelector('.palabras-sopa');
        if (!contenedor) return;

        const pIndex = contenedor.querySelectorAll('.palabra').length;

        const div = document.createElement('div');
        div.className = 'palabra mb-3 p-3 border rounded bg-gray-50 relative';
        div.innerHTML = `
            <button type="button" class="remove-palabra absolute top-1 right-1 text-red-600 text-xs hover:text-red-800">X</button>

            <label class="block text-sm font-semibold">Palabra</label>
            <input type="text" name="actividades[${index}][sopa][palabras][${pIndex}][palabra]"
                class="border rounded p-2 w-full mb-1" required>
        `;
        contenedor.appendChild(div);
    }

    // Eliminar palabra
    if (e.target.classList.contains('remove-palabra')) {
        const palabraDiv = e.target.closest('.palabra');
        if (palabraDiv) palabraDiv.remove();
    }
});


//MEMORIA

document.addEventListener('click', e => {
    const bloque = e.target.closest('.bloque');
    if (!bloque) return;

    // ===== Agregar carta memoria =====
    if (e.target.classList.contains('add-carta-memoria')) {
        const index = bloque.dataset.index; // índice del bloque
        const contenedor = bloque.querySelector('.cartas-memoria');
        if (!contenedor) return;

        const cIndex = contenedor.querySelectorAll('.carta').length;

        const div = document.createElement('div');
        div.className = 'carta mb-3 p-2 border rounded bg-gray-50 relative';
        div.innerHTML = `
            <button type="button" class="remove-carta absolute top-1 right-1 text-red-600 text-xs hover:text-red-800">X</button>

            <label class="block text-sm font-semibold">Contenido de la carta</label>
            <input type="text" name="actividades[${index}][memoria][cartas][${cIndex}][contenido]" class="border rounded p-2 w-full mb-1" required>
            
            <label class="block text-sm font-semibold">ID del par</label>
            <input type="number" name="actividades[${index}][memoria][cartas][${cIndex}][pair_id]" class="border rounded p-2 w-full mb-1" required>

            <label class="block text-sm font-semibold">Contenido 2</label>
            <div class="flex gap-2 mb-1">
                <button type="button" class="toggle-content-2 bg-gray-200 px-2 py-1 rounded text-sm" data-target="texto">Texto</button>
                <button type="button" class="toggle-content-2 bg-gray-200 px-2 py-1 rounded text-sm" data-target="imagen">Imagen</button>
            </div>
            <input type="text" name="actividades[${index}][memoria][cartas][${cIndex}][contenido_2_texto]" class="border rounded p-2 w-full mb-1 contenido-2-texto" placeholder="Escribe texto">
            <input type="file" name="actividades[${index}][memoria][cartas][${cIndex}][contenido_2_imagen]" class="border rounded p-2 w-full mb-1 contenido-2-imagen hidden">
        `;
        contenedor.appendChild(div);
    }

    // ===== Toggle contenido 2 (delegación) =====
    if (e.target.classList.contains('toggle-content-2')) {
        const parent = e.target.closest('.carta');
        const tipo = e.target.dataset.target;

        parent.querySelector('.contenido-2-texto').classList.add('hidden');
        parent.querySelector('.contenido-2-imagen').classList.add('hidden');

        if(tipo === 'texto') parent.querySelector('.contenido-2-texto').classList.remove('hidden');
        if(tipo === 'imagen') parent.querySelector('.contenido-2-imagen').classList.remove('hidden');
    }

    // ===== Eliminar carta memoria =====
    if (e.target.classList.contains('remove-carta')) {
        e.target.closest('.carta').remove();
    }
});

//quizzzzzzzzzzzzzzz


let preguntaIndexQuiz = document.querySelectorAll('#preguntas-container-quiz .pregunta').length;

const quizData = @json($quizData); 
console.log(quizData[0]?.texto); // imprime undefined si no existe

if (!Array.isArray(quizData) || quizData.length === 0) {
    console.warn("No hay preguntas cargadas en el quizData");
    
    // Desactivar el botón de agregar pregunta si no hay preguntasssss
    const btnAgregarPreguntaQuiz = document.getElementById('agregar-pregunta-quiz');
    if (btnAgregarPreguntaQuiz) {
        btnAgregarPreguntaQuiz.disabled = true;
    }
}

function agregarPreguntaQuiz() {
    const contenedorPreguntas = document.getElementById('preguntas-container-quiz');
    if (!contenedorPreguntas) return;

    const div = document.createElement('div');
    div.classList.add('pregunta', 'mb-4', 'border', 'p-2', 'rounded');
    div.dataset.index = preguntaIndexQuiz;

    div.innerHTML = `
        <!-- Campo oculto para indicar que es tipo quiz -->
        <input type="hidden" name="preguntas[${preguntaIndexQuiz}][tipo]" value="quiz">
        
        <input type="text" name="preguntas[${preguntaIndexQuiz}][question]" placeholder="Pregunta" class="border rounded p-2 w-full mb-2" required> <!-- Cambié 'texto' a 'question' -->

        <input type="text" name="preguntas[${preguntaIndexQuiz}][opciones][0][texto]" placeholder="Opción 1" class="border rounded p-2 w-full mb-1" required>
        <input type="text" name="preguntas[${preguntaIndexQuiz}][opciones][1][texto]" placeholder="Opción 2" class="border rounded p-2 w-full mb-1" required>
        <input type="text" name="preguntas[${preguntaIndexQuiz}][opciones][2][texto]" placeholder="Opción 3" class="border rounded p-2 w-full mb-1" required>
        <input type="text" name="preguntas[${preguntaIndexQuiz}][opciones][3][texto]" placeholder="Opción 4" class="border rounded p-2 w-full mb-1" required>

        <select name="preguntas[${preguntaIndexQuiz}][correcta]" class="border rounded p-2 w-full mb-2">
            <option value="0">Opción 1 correcta</option>
            <option value="1">Opción 2 correcta</option>
            <option value="2">Opción 3 correcta</option>
            <option value="3">Opción 4 correcta</option>
        </select>

        <button type="button" class="eliminar-pregunta btn-danger text-xs px-2 py-1 mt-2">Eliminar Pregunta</button>
    `;

    contenedorPreguntas.appendChild(div);
    preguntaIndexQuiz++;
}


document.addEventListener('click', function(e) {
    if(e.target && e.target.classList.contains('eliminar-pregunta')) {
        const preguntaDiv = e.target.closest('.pregunta');
        if (preguntaDiv) preguntaDiv.remove();
    }
});


const btnAgregarPreguntaQuiz = document.getElementById('agregar-pregunta-quiz');
if (btnAgregarPreguntaQuiz) {
    btnAgregarPreguntaQuiz.addEventListener('click', agregarPreguntaQuiz);
}


const btnEliminarQuiz = document.getElementById('eliminar-quiz');
if (btnEliminarQuiz) {
    btnEliminarQuiz.addEventListener('click', function () {
        const quizSection = btnEliminarQuiz.closest('.mb-4');
        if (quizSection) quizSection.style.display = 'none';

        const form = btnEliminarQuiz.closest('form');
        if (!form) return;

        let input = form.querySelector('input[name="eliminar_quiz"]');
        if (!input) {
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'eliminar_quiz';
            input.value = '1';
            form.appendChild(input);
        }
    });
}

// ===== AUTOEVALUACION =====

// Contar preguntas existentes en el formulario
let preguntaIndexAuto = document.querySelectorAll('#preguntas-container-autoevaluacion .pregunta').length;

function agregarPreguntaAuto() {
    const contenedorPreguntas = document.getElementById('preguntas-container-autoevaluacion');
    if (!contenedorPreguntas) return;

    const div = document.createElement('div');
    div.classList.add('pregunta', 'mb-4', 'border', 'p-2', 'rounded');
    div.dataset.index = preguntaIndexAuto;

    div.innerHTML = `
        <!-- Campo oculto para indicar que es tipo autoevaluacion -->
        <input type="hidden" name="preguntas[${preguntaIndexAuto}][tipo]" value="autoevaluacion">

        <!-- Pregunta -->
        <label class="block text-sm font-semibold text-gray-700 mb-1">Pregunta</label>
        <input type="text" name="preguntas[${preguntaIndexAuto}][texto]" placeholder="Escribe aquí la pregunta" class="border rounded p-2 w-full mb-3" required>

        <!-- Explicación -->
        <label class="block text-sm font-semibold text-gray-700 mb-1">Explicación o retroalimentación</label>
        <textarea name="preguntas[${preguntaIndexAuto}][explicacion]" placeholder="Texto que verá el estudiante si responde incorrectamente" class="border rounded p-2 w-full mb-3" rows="2"></textarea>

        <!-- Opciones de respuesta -->
        <div class="mt-3">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Opciones de respuesta</label>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-gray-600 text-sm w-20 font-semibold">Opción 1:</span>
                <input type="text" name="preguntas[${preguntaIndexAuto}][opciones][0][texto]" placeholder="Texto de la opción 1" class="border rounded p-2 w-full" required>
            </div>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-gray-600 text-sm w-20 font-semibold">Opción 2:</span>
                <input type="text" name="preguntas[${preguntaIndexAuto}][opciones][1][texto]" placeholder="Texto de la opción 2" class="border rounded p-2 w-full" required>
            </div>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-gray-600 text-sm w-20 font-semibold">Opción 3:</span>
                <input type="text" name="preguntas[${preguntaIndexAuto}][opciones][2][texto]" placeholder="Texto de la opción 3" class="border rounded p-2 w-full" required>
            </div>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-gray-600 text-sm w-20 font-semibold">Opción 4:</span>
                <input type="text" name="preguntas[${preguntaIndexAuto}][opciones][3][texto]" placeholder="Texto de la opción 4" class="border rounded p-2 w-full" required>
            </div>
        </div>

        <!-- Selección de la opción correcta -->
        <div class="mt-3">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Selecciona la respuesta correcta</label>
            <select name="preguntas[${preguntaIndexAuto}][correcta]" class="border rounded p-2 w-full mb-2 bg-white">
                <option value="0">Opción 1 correcta</option>
                <option value="1">Opción 2 correcta</option>
                <option value="2">Opción 3 correcta</option>
                <option value="3">Opción 4 correcta</option>
            </select>
        </div>

        <!-- Botón eliminar pregunta -->
        <button type="button" class="eliminar-pregunta btn-danger text-xs px-2 py-1 mt-2">Eliminar Pregunta</button>
    `;

    contenedorPreguntas.appendChild(div);
    preguntaIndexAuto++;
}

// Evento agregar nueva pregunta
document.getElementById('agregar-pregunta-autoevaluacion').addEventListener('click', agregarPreguntaAuto);

// Delegación para eliminar pregunta
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('eliminar-pregunta')) {
        const preguntaDiv = e.target.closest('.pregunta');
        if (preguntaDiv) preguntaDiv.remove();
    }
});

// Botón eliminar toda la autoevaluación
const btnEliminarAuto = document.getElementById('eliminar-autoevaluacion');
if (btnEliminarAuto) {
    btnEliminarAuto.addEventListener('click', function () {
        const autoevalSection = btnEliminarAuto.closest('.mb-4');
        if (autoevalSection) autoevalSection.style.display = 'none';

        const form = btnEliminarAuto.closest('form');
        if (!form) return;

        let input = form.querySelector('input[name="eliminar_autoevaluacion"]');
        if (!input) {
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'eliminar_autoevaluacion';
            input.value = '1';
            form.appendChild(input);
        }
    });
}

});


</script>

</x-app-layout>


