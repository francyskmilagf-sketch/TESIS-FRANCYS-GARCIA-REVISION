# 🗺️ ROADMAP OVA — Fase Final

> Mejora integral del Objeto Virtual de Aprendizaje para la tesis:
> *"Objetos Virtuales de Aprendizaje como Apoyo a la Asignatura Comunicación de Datos (230-3454), de la Licenciatura en Informática de la Universidad de Oriente"*

---

## 📋 VISIÓN GENERAL

Transformar el OVA en una experiencia de aprendizaje interactiva y profesional (estilo Platzi/Duolingo) con:
- Barra de progreso granular que refleje el avance real del estudiante (pre-test, actividades, post-test)
- Lecciones con contenido multimedia (imágenes, videos, texto enriquecido)
- Evaluación de conocimientos previos y posteriores (pre-test / post-test)
- Guía del OVA completa y estructurada
- Nuevas actividades de refuerzo (Verdadero/Falso, Relacionar columnas, Ordenar secuencia)
- Animaciones y micro-interacciones para una experiencia pulida

**Además**, se mejorará el perfil del **Administrador** con un panel de monitoreo de actividades que muestre métricas de completitud, scores y exportación de datos. Estos pasos están marcados como **[Admin]** y se inyectan en las fases 1 y 6 por compartir infraestructura (tabla `estudiante_actividad`).

---

## 🔴 FASE 1: PROGRESO GRANULAR

**Objetivo:** Reemplazar el progreso actual (marca "completada" al hacer clic en "Comenzar") por un sistema que refleje el avance real del estudiante.

> **Nota:** Los pasos marcados como **[Admin]** son mejoras al panel de monitoreo del perfil Administrador, no al OVA en sí. Se incluyen aquí porque dependen de la misma infraestructura (tabla `estudiante_actividad`) que las fases del OVA.

**Pesos del progreso:**

| Componente | % del total |
|------------|:-----------:|
| Pre-test completado | 10% |
| Lecciones (N lecciones, peso equitativo) | 70% |
| Post-test completado | 10% |
| Revisión de materiales (glosario, enlaces, referencias) | 10% |

Una lección se completa solo cuando TODAS sus actividades de refuerzo tienen un intento registrado.

### Pasos

| # | Paso | Detalle |
|:-:|------|---------|
| # | Paso | Detalle | Estado |
|:-:|------|---------|:------:|
| 1.1 | Crear tabla `estudiante_actividad` | Migración: `id`, `user_id`, `actividad_refuerzo_id`, `completed_at` (nullable timestamp), `puntaje` (decimal 5,2 nullable), `timestamps`. FK con cascade delete. | ✅ |
| 1.2 | Crear modelo `EstudianteActividad` | Relaciones: `belongsTo User`, `belongsTo ActividadRefuerzo`. | ✅ |
| 1.3 | Modificar lógica de guardado en actividades runtime | Cada componente runtime (quiz, memoria, dragdrop, sopa, crucigrama) al finalizar debe hacer un POST a una ruta que cree/actualice registro en `estudiante_actividad` con `puntaje` y `completed_at`. | ✅ |
| 1.4 | Eliminar marcación automática en `showLeccion` | En `OvaPresentationController::showLeccion`, quitar el `syncWithoutDetaching` que marca `completed_at` al visitar la lección. | ✅ |
| 1.5 | Método `progresoReal()` en modelo `Ova` | Calcular progreso basado en: pre-test (10%), lecciones completadas/total (70%), post-test (10%), materiales revisados (10%). | ✅ |
| 1.6 | Reemplazar `progreso()` por `progresoReal()` | En `show-encapsulado.blade.php` y cualquier lugar que muestre el progreso. | ✅ |
| 1.7 | Animación de barra de progreso | CSS `transition: width 1s ease-in-out` para que la barra se anime de 0 al % real al cargar. | ✅ |
| 1.8 | Mostrar desglose del progreso en UI | Debajo de la barra, pequeño texto: "Pre-test: ✓ 10% · Lecciones: 2/5 28% · Post-test: ⬜ 0% · Materiales: 3/4 7.5% · Total: 45.5%" | ✅ |
| 1.9 | **[Admin]** Columna "Estudiantes que completaron" en monitoreo | En `admin/actividades/index`, agregar columna que muestre cuántos estudiantes han registrado intento en `estudiante_actividad` para cada actividad. | ✅ |
| 1.10 | **[Admin]** Tasa de completitud por actividad | Mostrar % de estudiantes asignados al OVA que completaron la actividad. Ej: "15/20 (75%)". | ✅ |
| 1.11 | **[Admin]** Score promedio por actividad | Consultar AVG(`puntaje`) desde `estudiante_actividad` agrupado por `actividad_refuerzo_id`. Mostrar en tabla. | ✅ |

---

## 🔴 FASE 2: IMÁGENES, VIDEOS Y TEXTO ENRIQUECIDO EN LECCIONES

**Objetivo:** Permitir que el profesor agregue contenido multimedia a las lecciones (no solo texto plano).

### Pasos

| # | Paso | Detalle | Estado |
|:-:|------|---------|:------:|
| 2.1 | Instalar TinyMCE vía npm | `npm install tinymce`. Inicializar en `resources/js/app.js` con init automático en textareas `.tinymce`. | ✅ |
| 2.2 | TinyMCE reemplaza textarea en bloque `contenido` | En `create.blade.php` y `edit.blade.php`, el textarea del bloque `contenido` usa clase `.tinymce`. Se guarda HTML directamente. Un solo tipo `contenido` (no se crea `texto_enriquecido` separado). | ✅ |
| 2.3 | Renderizar HTML con helper seguro | Helper `Str::of($contenido)->contains('<')` en 3 archivos: si tiene HTML → `{!! $contenido !!}` con `prose`, si no → `{!! nl2br(e(...)) !!}` (legacy). Sin migración. | ✅ |
| 2.4 | Nuevo tipo de bloque: `imagen` | Input file + previsualización + AJAX upload. Almacenar en `storage/app/public/lecciones/`. Guardar JSON: `{"tipo":"imagen","url":"lecciones/nombre.jpg","alt":"descripción"}`. | 🔲 |
| 2.5 | Mostrar imagen en vista estudiante | `<img src="{{ asset('storage/' . $bloque['url']) }}" alt="{{ $bloque['alt'] }}" class="rounded-lg max-w-full mx-auto shadow-md">`. | 🔲 |
| 2.6 | Nuevo tipo de bloque: `video` | Input para URL de YouTube/Vimeo. Extraer ID automáticamente y generar embed. Guardar: `{"tipo":"video","embed":"<iframe ...>","url":"https://..."}`. | 🔲 |
| 2.7 | Renderizar video responsivo | Wrapper `<div class="aspect-video">` con iframe 100% ancho. Clases: `rounded-lg shadow-md`. | 🔲 |

---

## 🔴 FASE 3: PRE-TEST Y POST-TEST DEL OVA

**Objetivo:** Medir el avance del estudiante comparando lo que sabía antes vs después de cursar el OVA.

### Pasos

| # | Paso | Detalle |
|:-:|------|---------|
| 3.1 | Crear tabla `ova_evaluacions` | Columnas: `id`, `ova_id` (FK), `tipo` (enum: pre, post), `titulo`, `timestamps`. |
| 3.2 | Agregar `ova_evaluacion_id` a `preguntas` | Migración: columna nullable FK a `ova_evaluacions`. Una pregunta puede pertenecer a una lección O a una evaluación global. |
| 3.3 | Crear `OvaEvaluacionController` | CRUD para que el profesor cree preguntas de pre-test y post-test desde la edición del OVA. Reutilizar el patrón de creador de preguntas de autoevaluación. |
| 3.4 | Vista profesor: crear/editar evaluaciones | Sección nueva en la vista de edición del OVA. Reutilizar componente de preguntas con opciones (mismo JS que autoevaluación). |
| 3.5 | Rutas para responder desde estudiante | POST a `/estudiante/ovas/{ova}/evaluacion/{tipo}`. Guardar respuestas, calcular puntaje, registrar en `estudiante_actividad`. |
| 3.6 | Vista estudiante: pre-test | Aparece al hacer clic en "Comenzar OVA", antes de la primera lección. Modal o sección a pantalla completa. Obligatorio para desbloquear lecciones. | ✅ |
| 3.7 | Vista estudiante: post-test | Aparece al completar todas las lecciones. Similar al pre-test pero con mensaje de "Evaluación final". | ✅ |
| 3.8 | Vista comparativa de resultados | Mostrar "Pre-test: X% — Post-test: Y% — ¡Mejoraste Z puntos!" en la página del OVA después de cursado. | ✅ |
| 3.9 | Tabla `ova_evaluacion_resultados` | Guardar `user_id`, `ova_evaluacion_id`, `puntaje`, `total`, `fecha`. Para historial y reportes. | ✅ |
| 3.10 | Integrar pre/post en barra de progreso | Completar pre-test = 10% del progreso total. Completar post-test = 10% adicional. | ✅ |

---

## 🟡 FASE 4: MEJORAR LA GUÍA DEL OVA

**Objetivo:** Convertir la Guía en una sección rica y estructurada que oriente al estudiante sobre qué, cómo y cuándo estudiar.

### Pasos

| # | Paso | Detalle |
|:-:|------|---------|
| 4.1 | Agregar campos a tabla `guias` | Migración: `metodologia` (text), `evaluacion_criterios` (text), `duracion_estimada` (string), `requisitos` (text). |
| 4.2 | Actualizar modelo `Guia` | Agregar nuevos campos a `$fillable`. |
| 4.3 | Actualizar vistas profesor de Guía | `create.blade.php` y `edit.blade.php`: agregar textareas para metodología, criterios, requisitos y duración. |
| 4.4 | Migrar `material_apoyo` a múltiples archivos | Cambiar columna `material_apoyo` a JSON que almacene array de `{nombre, path, tipo}`. O crear tabla `guia_archivos`. |
| 4.5 | Actualizar controlador para múltiples archivos | En `storeGuia` y `updateGuia`, procesar array de archivos. |
| 4.6 | Rediseñar vista estudiante de Guía | Sección completa con diseño estructurado: |
| | | - 🎯 **¿Qué voy a aprender?** (objetivos) |
| | | - 📖 **¿Cómo lo voy a aprender?** (metodología) |
| | | - ✅ **¿Cómo me van a evaluar?** (criterios) |
| | | - ⏱ **Duración estimada** |
| | | - 📎 **Material de apoyo** (lista descargable con iconos) |
| 4.7 | Integrar Guía en `show-encapsulado` | Mostrar resumen de la guía como sección en la página principal del OVA (entre Propósito y Lecciones), con botón "Ver guía completa". |

---

## 🟡 FASE 5: NUEVAS ACTIVIDADES DE REFUERZO

**Objetivo:** Agregar 4 tipos de actividades interactivas para enriquecer la experiencia de aprendizaje.

### 5.1 Verdadero / Falso (reutiliza tablas existentes)

**No necesita tablas nuevas.** Usa `preguntas` y `opciones`:

| Elemento | Uso |
|----------|-----|
| `preguntas.pregunta` | El enunciado |
| `preguntas.tipo` | Se agrega valor `'vf'` al enum |
| `preguntas.explicacion` | Feedback al responder |
| `preguntas.actividad_refuerzo_id` | Relación con la actividad |
| `opciones` | Se generan automáticamente 2: "Verdadero" y "Falso". El profesor solo indica cuál es la correcta. |

| # | Paso | Detalle |
|:-:|------|---------|
| 5.1.1 | Agregar tipo `'vf'` al enum de `preguntas.tipo` | Migración: `DB::statement("ALTER TABLE preguntas MODIFY COLUMN tipo ENUM('opcion_multiple','vf') NOT NULL DEFAULT 'opcion_multiple'")`. |
| 5.1.2 | Vista profesor: crear preguntas V/F | En el creador de actividades, cuando el subtipo es `vf`, mostrar toggle "Verdadero / Falso" en vez del selector de 4 opciones. Generar 2 opciones al guardar. |
| 5.1.3 | Componente runtime: `vf.blade.php` | Mostrar preguntas una por una con botones "Verdadero" y "Falso". Feedback inmediato (verde/rojo). SCORM al finalizar. |
| 5.1.4 | Vista encapsulada: `vf-encapsulado.blade.php` | Usar `ova-actividad-layout`. Incluir `components.actividades.vf`. |
| 5.1.5 | Registrar intento en `estudiante_actividad` | POST al finalizar con puntaje = (aciertos/total)*100. |

### 5.2 Relacionar columnas

| # | Paso | Detalle |
|:-:|------|---------|
| 5.2.1 | Migración: `actividades_relacionar` | Columnas: `id`, `actividad_refuerzo_id`, `timestamps`. |
| 5.2.2 | Migración: `relacionar_pares` | Columnas: `id`, `relacionar_id` (FK), `izquierda` (text), `derecha` (text), `orden` (int). |
| 5.2.3 | Modelos: `ActividadRelacionar`, `RelacionarPar` | |
| 5.2.4 | Vista profesor: crear pares | Inputs de texto: "Elemento izquierda" → "Elemento derecha". JS para agregar/eliminar pares. |
| 5.2.5 | Componente runtime: `relacionar.blade.php` | Columna izquierda con ítems fijos, columna derecha mezclada. Arrastrar ítem derecho al izquierdo. Feedback al verificar. SCORM. |
| 5.2.6 | Vista encapsulada: `relacionar-encapsulado.blade.php` | |
| 5.2.7 | Registrar intento en `estudiante_actividad` | |

### 5.3 Ordenar secuencia

| # | Paso | Detalle |
|:-:|------|---------|
| 5.3.1 | Migración: `actividades_ordenar` | Columnas: `id`, `actividad_refuerzo_id`, `timestamps`. |
| 5.3.2 | Migración: `ordenar_elementos` | Columnas: `id`, `ordenar_id` (FK), `texto` (text), `orden_correcto` (int). |
| 5.3.3 | Modelos: `ActividadOrdenar`, `OrdenarElemento` | |
| 5.3.4 | Vista profesor: crear elementos | Input de texto + número de orden. JS para reordenar y agregar. |
| 5.3.5 | Componente runtime: `ordenar.blade.php` | Lista vertical de ítems arrastrables (SortableJS). El estudiante los ordena y presiona "Verificar". Feedback. SCORM. |
| 5.3.6 | Vista encapsulada | |
| 5.3.7 | Registrar intento | |

### 5.4 Completar espacios (bonus — alta complejidad)

| # | Paso | Detalle |
|:-:|------|---------|
| 5.4.1 | Migración: `actividades_completar` | Columnas: `id`, `actividad_refuerzo_id`, `texto_con_huecos` (text), `timestamps`. |
| 5.4.2 | Migración: `completar_huecos` | Columnas: `id`, `completar_id` (FK), `palabra_correcta` (string), `pista` (string nullable), `orden` (int). |
| 5.4.3 | Vista profesor: crear texto con huecos | Input de texto donde el profesor marca palabras ocultas con sintaxis `[palabra]` o similar. JS extrae las palabras y las guarda como huecos. |
| 5.4.4 | Componente runtime: `completar.blade.php` | Mostrar texto con inputs en lugar de palabras ocultas. El estudiante escribe y verifica. SCORM. |
| 5.4.5 | Registrar intento | |

---

## 🟢 FASE 6: ANIMACIONES Y LOOK PROFESIONAL

**Objetivo:** Pulir la experiencia visual para que se sienta moderna, fluida y atractiva (inspiración: Platzi, Duolingo).

### Pasos

| # | Paso | Detalle |
|:-:|------|---------|
| 6.1 | Unificar fondos de layouts | Elegir `bg-gray-50` para ambos `ova-layout` y `ova-actividad-layout`. |
| 6.2 | Color por semestre en `ova-actividad-layout` | Inyectar `--sc-clr` desde el controlador. Reemplazar colores `primary-*` fijos por variables CSS. |
| 6.3 | Transiciones suaves entre secciones | Reemplazar `display: none/block` en `showLesson()`/`showOverview()` por clases `opacity-0`/`opacity-100` + `transition-opacity duration-500`. |
| 6.4 | Micro-interacción en cards de lecciones | `hover:shadow-xl hover:-translate-y-1 transition-all duration-200`. |
| 6.5 | Badge "Completada" con check animado | Badge verde con SVG check y animación `scale-0` → `scale-100` al aparecer. |
| 6.6 | Animaciones AOS (Animate On Scroll) | `npm install aos`. Inicializar en `app.js`. Aplicar `data-aos="fade-up"` a secciones principales, `data-aos="zoom-in"` a cards. |
| 6.7 | Botón "Siguiente Lección" con slide | Al cambiar de lección, la sección actual se desliza hacia la izquierda (`translate-x-full + opacity-0`) y la nueva aparece desde la derecha. |
| 6.8 | Skeleton loaders | Esqueletos animados (pulse) mientras carga el OVA. Ocultar con `display: none` cuando `DOMContentLoaded` dispara. |
| 6.9 | Revisar contraste de texto | Cambiar `text-gray-600`/`text-gray-700` en cuerpo de texto a `text-black` (lineamientos UDO). |
| 6.10 | Mejorar jerarquía tipográfica | Títulos de sección: `text-3xl font-bold tracking-wide`. Subtítulos: `text-xl font-semibold`. Cuerpo: `text-base leading-relaxed`. |
| 6.11 | Responsive design pass | Sidebar colapsable en móvil, cards full-width, imágenes responsivas, tipografía adaptable. |
| 6.12 | Sonidos de feedback (opcional) | Efectos sonoros sutiles al completar actividades, pasar lección, recibir puntaje. Usar Web Audio API, sin archivos externos. |
| 6.13 | **[Admin]** Exportar CSV del listado de actividades | Botón "Exportar CSV" que descargue el listado filtrado actual. Usar streaming response con `fputcsv()` o `league/csv`. |
| 6.14 | **[Admin]** Gráfico de barras de distribución de tipos | Reemplazar la card de "Distribución por tipo" (texto) por un gráfico de barras con Chart.js. Cargar desde CDN o npm. |

---

## 📊 PROGRESO

| Fase | Pasos | Estado |
|------|:-----:|:------:|
| 1. Progreso granular | 11/11 | 🟢 100% |
| 2. Multimedia en lecciones | 7/7 | 🟢 100% |
| 3. Pre-test / Post-test | 10/10 | 🟢 100% |
| 4. Guía mejorada | 0/7 | 🔲 |
| 5. Nuevas actividades (V/F, Relacionar, Ordenar, Completar) | 0/24 | 🔲 |
| 6. Animaciones y look profesional | 0/14 | 🔲 |
| **Total** | **28/73** | **🔵 38%** |

---

## 📌 NOTAS TÉCNICAS

### TinyMCE
- `npm install tinymce` — versión 8.8.0
- Importar en `resources/js/app.js`: theme silver, plugins necesarios (advlist, autolink, lists, link, image, charmap, visualblocks, code)
- Inicializar con `initTinyMCE(textarea)` — función global expuesta en `window.initTinyMCE`
- Toolbar: `undo redo | bold italic underline | bullist numlist | link image | removeformat`
- `tinymce.init()` llamado desde `DOMContentLoaded` para textareas `.tinymce` estáticos, y desde `crearBloqueContenido()` para nuevos bloques
- El evento `change` del editor hace `editor.save()` + dispara `input` en el textarea nativo para mantener el hidden input sincronizado

### Nuevas actividades (desde 0)
- Cada actividad sigue el patrón existente: migration → modelo → vista profesor → componente runtime → vista encapsulada → ruta
- Todas deben incluir SCORM (`if (window.SCORM_API)`) al finalizar
- Todas deben registrar el intento en `estudiante_actividad`
- El runtime JS puede ser vanilla JS (como las existentes) o Alpine.js si se prefiere

### Progreso
- `estudiante_actividad` es la tabla clave: sin registro = actividad no hecha
- El método `progresoReal()` consulta `estudiante_actividad` + `estudiante_leccion` + resultados de evaluaciones
- La barra de progreso se actualiza via Livewire o recarga de página al completar cada hito

### SCORM
- Preservar todas las llamadas `SCORM_API` existentes
- Las nuevas actividades deben incluir `SCORM_API.setScore(puntaje)` al finalizar

### Prioridad de implementación sugerida

```
Semana 1: Fase 1 (Progreso granular) — base del resto
Semana 2: Fase 2 (Multimedia) — contenido enriquecido
Semana 3: Fase 3 (Pre/Post test) — evaluación
Semana 4: Fase 5 (V/F y Relacionar) — actividades rápidas
Semana 5: Fase 4 (Guía) — estructura
Semana 6: Fase 5 (Ordenar y Completar) — actividades complejas
Semana 7: Fase 6 (Animaciones) — polish final
```

---

*Documento creado para la tesis de Francys García — Julio 2026*
