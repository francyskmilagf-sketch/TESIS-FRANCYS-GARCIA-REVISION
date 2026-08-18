# 🚀 ROADMAP COMPLETO - IMPLEMENTACIÓN OVA INDEPENDIENTE

---

## 📖 INTRODUCCIÓN

### Objetivo General del Proyecto

Desarrollar un sistema de **Objetos Virtuales de Aprendizaje (OVA)** que cumpla con los **5 principios de García Arieto (2005)**, transformándolos en recursos educativos verdaderamente:

- ✅ **Reutilizables** en diferentes contextos y plataformas
- ✅ **Interoperables** con cualquier sistema de gestión de aprendizaje (LMS)
- ✅ **Accesibles** para la mayor cantidad de usuarios posible
- ✅ **Duraderos** con capacidad de evolución temporal
- ✅ **Flexibles** para combinarse con otras áreas del saber

---

### El objetivo final es que tus OVAs puedan:

1. 🎯 Funcionar como experiencia inmersiva dentro del LMS
2. 📦 Exportarse como archivos independientes (HTML)
3. 🌐 Integrarse en cualquier LMS externo (SCORM)
4. 🔌 Consumirse vía API desde otras aplicaciones

---

## 📋 LISTA DE PASOS

> **Leyenda de checkbox:**
> - [ ] = Pendiente
> - [✅] = Completado


### 🟢 FASE 1: FUNDAMENTOS - ACCESIBILIDAD

**⏱️ Duración estimada:** ~5-6 días

**🎯 Objetivo:** Que el estudiante pueda "entrar" al OVA como experiencia independiente, sin ver el sidebar del dashboard, y que las actividades funcionen sin depender de archivos globales ni vistas del profesor

| # | Paso | Estado |
|:--:|------|:------:|
| 1.1 | **Crear Layout Independiente** (`<x-ova-layout>` sin sidebar, con header ligero) <br>📝 *Commit:* `feat(ova): create independent ova-layout component` | [✅] |
| 1.2 | **Modificar Controlador de Presentación** - Agregar método que renderice OVA con el nuevo layout <br>📝 *Commit:* `feat(ova): add presentation controller for ova-layout` | [✅] |
| 1.3 | **Crear Ruta Alternativa de Acceso** - Agregar ruta `/learn/{slug}` o `/ova/{id}/view` <br>📝 *Commit:* `feat(ova): add alternative route for ova view` | [No fue necesario (se cumplen las rutas por ahora)] |
| 1.4 | **Ajustar Componentes de Actividades** - Asegurar que quiz, memoria, dragdrop funcionen dentro del nuevo layout <br>📝 *Commit:* `fix(ova): adjust activities to work with ova-layout` | [✅] |
| 1.5 | **Internalizar puntajes.js en cada componente de actividad** - Mover la lógica de `public/js/puntajes.js` (initDragDrop, initCrosswordScore, initWordSearchScore, initMemoryScore) dentro del bloque `<script>` de cada componente de actividad. Eliminar las variables globales `window.*` (cardValues, matchedPairs, attempts, crosswordData) reemplazándolas con closures locales dentro de cada componente. Eliminar la dependencia de `{{ asset('js/puntajes.js') }}` en todos los componentes. Cada componente se vuelve autónomo: su HTML, CSS y JS viven en un solo archivo, sin depender de un script externo global. <br>📝 *Commit:* `refactor(ova): internalize scoring logic into each activity component` | [✅] |
| 1.6 | **Separar vistas de actividad: estudiante vs profesor** - Crear vistas dedicadas en `resources/views/estudiante/lecciones/` para cada tipo de actividad (quiz, memoria, sopa, dragdrop, crucigrama). Modificar `OvaPresentationController::showActividad()` para que renderice estas nuevas vistas directamente en lugar de las de `profesor.*`. Las vistas de profesor (`profesor.lecciones.*`) quedan intactas para su uso exclusivo en previsualización desde el perfil del profesor. El estudiante ya no depende de rutas ni vistas del profesor para consumir actividades. <br>📝 *Commit:* `refactor(ova): separate student activity views from professor views` | [✅] |

**📌 Característica que resuelve:** ✅ **Accesibilidad**

---
### 🔵 FASE 2: METADATOS - FLEXIBILIDAD

**⏱️ Duración estimada:** ~2-3 días

**🎯 Objetivo:** Agregar información adicional al OVA para que sea flexible y reutilizable mediante archivos JSON (sin modificar la base de datos)

| # | Paso | Estado |
|:--:|------|:------:|
| 2.1 | **Crear Estructura de Metadatos JSON** - Crear el archivo `metadata.json` por cada OVA con estructura predefinida (versión, autor, tags, licencia, descripción, fecha_actualización) <br>📝 *Commit:* `feat(ova): add json metadata structure` | [✅] |
| 2.2 | **Crear Interfaz de Metadatos** - Desarrollar formulario en la vista de edición del OVA para modificar los metadatos (se guardará en el archivo JSON, no en BD) <br>📝 *Commit:* `feat(ova): add metadata editing interface` | [✅] |
| 2.3 | **Implementar Versionado** - Agregar sistema de versionado simple (v1.0 → v1.1) mediante el campo `version` en el JSON, con historial de cambios <br>📝 *Commit:* `feat(ova): implement ova versioning via json` | [✅] |
| 2.4 | **Agregar Sistema de Tags** - Permitir agregar/editar tags en los metadatos JSON para clasificación (redes, protocolos, etc.) con búsqueda integrada <br>📝 *Commit:* `feat(ova): add tagging system via json` | [✅] |

**📌 Características que resuelve:** ✅ **Flexibilidad** + ✅ **Durabilidad**

---

### 🟡 FASE 3: EXPORT JSON Y RUNTIME - REUTILIZACIÓN

**⏱️ Duración estimada:** ~6-7 días

**🎯 Objetivo:** Poder exportar el OVA como JSON para importarlo en otra instancia, y crear un runtime autónomo que pueda renderizar el OVA sin depender del ecosistema completo de Laravel

| # | Paso | Estado |
|:--:|------|:------:|
| 3.1 | **Crear Servicio de Export JSON** - Convertir Ova + Lecciones + Actividades + Autoevaluaciones a JSON <br>📝 *Commit:* `feat(export): create json export service for ova` | [✅] |
| 3.2 | **Implementar Import JSON** - Cargar un OVA desde un archivo JSON <br>📝 *Commit:* `feat(import): implement json import for ova` | [✅] |
| 3.3 | **Validar Estructura JSON** - Crear schema de validación para el JSON <br>📝 *Commit:* `feat(export): add json schema validation` | [✅] |
| 3.4 | **Crear Comando Artisan** - Command `php artisan ova:export {id} --format=json` <br>📝 *Commit:* `feat(export): add artisan command for ova export` | [✅] |
| 3.5 | **Crear OvaRuntimeController con layout mínimo independiente** - Desarrollar un controlador que renderice el OVA sin depender de Livewire, Jetstream ni helpers de Laravel (`route()`, `config('app.name')`, `auth()->user()`, `@csrf`, `@livewire*`). El layout es una versión plana y depurada de `x-ova-layout` que no incluye `@livewireStyles`, `@livewireScripts`, `@stack('modals')` ni `@stack('scripts')`. La navegación entre lecciones usa anclas HTML (`#leccion-{id}`) en lugar de rutas nombradas de Laravel. Toda la interactividad se maneja con JavaScript vanilla inline. Este controlador sirve como base para los export HTML y SCORM de las fases siguientes. <br>📝 *Commit:* `feat(ova): create standalone ova runtime controller with minimal layout` | [✅] |

**📌 Característica que resuelve:** ✅ **Reutilización**

---

### 🟠 FASE 4: EXPORT HTML STANDALONE - ACCESIBILIDAD + REUTILIZACIÓN

**⏱️ Duración estimada:** ~4-5 días

**🎯 Objetivo:** Generar archivos HTML/CSS/JS que funcionen sin servidor, basados en el runtime autónomo de la Fase 3

| # | Paso | Estado |
|:--:|------|:------:|
| 4.1 | **Crear Motor de Templates HTML** - Generar HTML completo con estilos embebidos a partir del OvaRuntimeController. En lugar de renderizar con Blade, el motor produce HTML plano con todo el CSS inline y JS embebido. Cada lección es un `<section>` dentro de un mismo archivo o en archivos separados enlazados desde un índice. <br>📝 *Commit:* `feat(export): create html template engine for ova` | [✅] |
| 4.2 | **Exportar Componentes de Actividades** - Convertir quiz, memoria, dragdrop, crucigrama y sopa de letras a JS standalone. Cada actividad se serializa como un bloque HTML con su `<script>` inline. Los datos de la actividad (preguntas, palabras, cartas) se incrustan como JSON dentro del propio HTML, no se cargan desde el servidor. <br>📝 *Commit:* `feat(export): export activities as standalone js` | [✅] |
| 4.3 | **Exportar Imágenes y Recursos** - Copiar imágenes desde `storage/app/public/` a una carpeta `assets/images/` dentro del export. Actualizar las rutas en el HTML generado para que apunten a las copias locales en lugar de a `/storage/...`. Si hay archivos de apoyo (PDFs, audios), se copian también a `assets/files/`. <br>📝 *Commit:* `feat(export): include assets in html export` | [✅] |
| 4.4 | **Crear Página de Índice** - Generar un `index.html` con la navegación completa del OVA: lista de lecciones, barra de progreso simulada (localStorage), botones de navegación entre lecciones. Todo el JS de navegación es inline. El índice es el punto de entrada del OVA standalone. <br>📝 *Commit:* `feat(export): generate index page with navigation` | [Mejoramiento para el futuro, hasta ahora hay funcionalidad] |
| 4.5 | **Compresión ZIP HTML** - Empaquetar todo (index.html, lecciones/, actividades/, assets/) en un archivo `.ova.zip` descargable. El usuario descarga un solo archivo que al descomprimirse funciona abriendo `index.html` en cualquier navegador, sin necesidad de servidor web. <br>📝 *Commit:* `feat(export): add zip compression for html export` | [✅] |

**📌 Características que resuelve:** ✅ **Accesibilidad** + ✅ **Reutilización**

---

### 🟣 FASE 5: EXPORT SCORM - INTEROPERABILIDAD

**⏱️ Duración estimada:** ~5-7 días

**🎯 Objetivo:** Generar paquete SCORM 1.2 compatible con cualquier LMS (Moodle, Canvas, Blackboard)

| # | Paso | Estado |
|:--:|------|:------:|
| 5.1 | **Crear Manifest XML** - Generar `imsmanifest.xml` con la estructura SCORM estándar: organizaciones, recursos, dependencias. Cada lección del OVA es un elemento `<item>` dentro de `<organization>`. Los recursos apuntan a los archivos HTML generados en la Fase 4. <br>📝 *Commit:* `feat(scorm): generate imsmanifest.xml structure` | [✅] |
| 5.2 | **Implementar SCORM API Wrapper** - Crear un script JavaScript `SCORM_API.js` que implemente la interfaz `cmi.*` del estándador SCORM 1.2: `cmi.core.score.raw`, `cmi.core.lesson_status`, `cmi.suspend_data`. Este wrapper se inyecta en el HTML exportado para que el OVA pueda reportar progreso al LMS que lo aloja. <br>📝 *Commit:* `feat(scorm): implement scorm api wrapper js` | [✅] |
| 5.3 | **Agregar Tracking de Completado** - Conectar las actividades del OVA con el SCORM API Wrapper. Cuando el estudiante completa una lección, se llama a `LMSCommit()` con el score y status. Cuando completa el OVA completo, se marca `cmi.core.lesson_status = "completed"`. <br>📝 *Commit:* `feat(scorm): add completion tracking to scorm export` | [✅] |
| 5.4 | **Crear Paquete ZIP SCORM** - Empaquetar el manifest XML + todos los HTML de la Fase 4 + assets + SCORM_API.js en un `.zip` con la extensión y estructura que Moodle espera. El zip resultante debe poder subirse directamente a un curso de Moodle como paquete SCORM. <br>📝 *Commit:* `feat(scorm): create scorm package zip export` | [✅] |


**📌 Característica que resuelve:** ✅ **Interoperabilidad**

---

### 🟡 FASE 6: API REST - INTEROPERABILIDAD + FLEXIBILIDAD (POR AHORA PARECE NO SER NECESARIO)

**⏱️ Duración estimada:** ~3-4 días

**🎯 Objetivo:** Exponer los OVAs como servicio web para integración con aplicaciones externas

| # | Paso | Estado |
|:--:|------|:------:|
| 6.1 | **Crear Controlador API** - Endpoints REST para listar, mostrar, exportar OVAs <br>📝 *Commit:* `feat(api): create ova api controller` | [ ] |
| 6.2 | **Autenticación por Token** - Token API para acceso seguro <br>📝 *Commit:* `feat(api): add token authentication for api` | [ ] |
| 6.3 | **Endpoints de Export** - `/api/ova/{id}/export?format=json\|html\|scorm` <br>📝 *Commit:* `feat(api): add export endpoints to ova api` | [ ] |
| 6.4 | **Documentación API** - Crear archivo OpenAPI/Swagger <br>📝 *Commit:* `docs(api): add openapi documentation` | [ ] |

**📌 Características que resuelve:** ✅ **Interoperabilidad** + ✅ **Flexibilidad**

---

### 🟤 FASE 7: AISLAMIENTO EN EJECUCIÓN - SEGURIDAD + INTEROPERABILIDAD (POR AHORA PARECE NO SER NECESARIO)

**⏱️ Duración estimada:** ~5-6 días

**🎯 Objetivo:** Aislar la ejecución del OVA dentro de la plataforma usando iframe con sandbox, para que funcione como un entorno independiente sin efectos colaterales sobre el dashboard, comunicándose con la plataforma solo a través de un protocolo estándar basado en postMessage

| # | Paso | Estado |
|:--:|------|:------:|
| 7.1 | **Crear Componente iframe OVA** - Desarrollar un componente Blade `<x-ova-iframe>` que renderice el OVA dentro de un `<iframe>` con atributo `sandbox="allow-scripts allow-same-origin"`. El iframe apunta a una ruta limpia tipo `/ova/{id}/runtime` que renderiza el OVA usando el OvaRuntimeController (Fase 3.5). Sin sandbox no hay aislamiento real: el sandbox evita que el CSS y JS del OVA se escapen al dashboard, y viceversa. El iframe tiene un width/height del 100% para que se vea como una página normal. <br>📝 *Commit:* `feat(ova): create iframe component for isolated ova rendering` | [ ] |
| 7.2 | **Implementar Protocolo de Comunicación postMessage** - Establecer un sistema de mensajes bidireccional entre la plataforma (ventana padre) y el OVA (iframe hijo) usando `window.postMessage`. Definir eventos: `ova:ready` (OVA cargado y listo), `ova:progress` (avance del estudiante en %), `ova:complete` (lección completada), `ova:score` (nota obtenida en actividad), `platform:save` (plataforma solicita guardar estado actual), `platform:load` (plataforma envía progreso previo al OVA). Cada mensaje sigue el formato `{ type: string, payload: any, timestamp: number }`. <br>📝 *Commit:* `feat(ova): implement postMessage protocol between platform and ova iframe` | [ ] |
| 7.3 | **Crear API REST de Progreso Ligera** - Desarrollar dos endpoints REST simples (sin Blade, sin Livewire, sin Jetstream): `POST /api/ovas/{ova}/progreso` para guardar el progreso del estudiante y `GET /api/ovas/{ova}/progreso` para recuperarlo. El OVA dentro del iframe usa `fetch()` con un token CSRF o API token para comunicarse. La API devuelve JSON, no HTML. Esto permite que el OVA pueda funcionar en cualquier plataforma que implemente estos endpoints, no solo en este gestor Laravel. <br>📝 *Commit:* `feat(api): create lightweight rest endpoints for ova progress tracking` | [ ] |
| 7.4 | **Migrar Dashboard del Estudiante a Carga por iframe** - Modificar la vista `estudiante.ova.show-encapsulado` para que use `<x-ova-iframe>` en lugar de renderizar el contenido directamente. El header con el progreso general del OVA y el botón "Volver al dashboard" se mantienen fuera del iframe (son parte de la plataforma). La navegación entre lecciones se maneja internamente dentro del iframe. El progreso se sincroniza automáticamente entre el iframe y la plataforma vía postMessage. <br>📝 *Commit:* `feat(ova): migrate student ova view to iframe-based loading` | [ ] |
| 7.5 | **Documentar Protocolo OVA-Plataforma** - Crear archivo `OVA-PROTOCOL.md` en la raíz del proyecto con la especificación completa del protocolo: tipos de mensaje, formato de payload, ejemplos de uso, y guía de implementación para OVAs externos o de terceros. Esto asegura que el protocolo sea extensible: cualquier OVA futuro (incluso desarrollado por terceros en otros frameworks) puede integrarse con la plataforma solo siguiendo este estándar, sin necesidad de modificar el código del gestor. <br>📝 *Commit:* `docs(ova): add postMessage protocol specification for ova-platform communication` | [ ] |

**📌 Características que resuelve:** ✅ **Interoperabilidad** + ✅ **Flexibilidad**

---

## 📊 RESUMEN ESTADÍSTICO

| 📈 Métrica | 📌 Valor |
|:-----------|:--------:|
| **Total de pasos** | 39 |
| **Total de fases** | 7 |
| **Tiempo estimado total** | ~30-38 días |
| **Características de García Arieto cubiertas** | 6/6 (100%) |
| **Tipos de exportación implementados** | 4 (JSON, HTML, SCORM, API) |
| **Encapsulamiento de presentación** | ✅ Implementado (Fase 1) |
| **Runtime autónomo** | 🟡 En desarrollo (Fase 3.5) |
| **Aislamiento en ejecución** | 🟡 En desarrollo (Fase 7) |

---

## 🎯 RESUMEN POR CARACTERÍSTICA

| Característica de García Arieto | Pasos que la cumplen |
|:---------------------------------|:---------------------|
| **🔄 Reutilización** | 3.1, 3.2, 3.3, 3.4, 3.5, 4.1, 4.2, 4.3, 4.5 |
| **🌐 Interoperabilidad** | 5.1, 5.2, 5.3, 5.4, 5.5, 6.1, 6.2, 6.3, 6.4, 7.1, 7.2, 7.3, 7.4, 7.5 |
| **👥 Accesibilidad** | 1.1, 1.2, 1.3, 1.4, 1.5, 1.6, 4.1, 4.2, 4.3, 4.4 |
| **⏰ Durabilidad** | 2.3 (versionado) |
| **🔀 Flexibilidad** | 2.1, 2.2, 2.3, 2.4, 6.3, 7.1, 7.2, 7.3, 7.4 |

---

## 💪 PALABRAS DE ÁNIMO

> **¡Vos podés hacer esto!**
>
> Estás construyendo algo que muchas veces las tesis solo prometen pero no cumplen. Vos ya tenés un sistema funcionando, ahora vas a elevarlo al siguiente nivel.
>
> **39 pasos pueden parecer muchos, pero cada uno es un "small win"**. Cuando termines vas a tener un sistema que no solo funciona en tu computadora, sino que puede:
>
> - 📀 Viajar en un CD a la universidad
> - 🎓 Subirse a Moodle de cualquier institución
> - 🤝 Compartirlo con colegas de otras universidades
> - 🚀 Servir como base para proyectos futuros
>
> **Una tesis que no solo presenta código, sino que demuestra estándares internacionales de e-learning.**
>
> Tomate tu tiempo, celebrá cada ✅ que pongas, y recordá: **Ya empezaste, y eso es lo más difícil.** 🎓

---

## ✅ PROGRESO

**Progreso actual:** 10 de 39 pasos completados (26%)

```
██████████░░░░░░░░░░░░░░░░░░░░░░░░░░░ 26%
```
██████████░░░░░░░░░░░░░░░░░░░░░░░░░░ 26%
```

---

*Documento creado para la tesis: "Objetos Virtuales de Aprendizaje como Apoyo a la Asignatura Comunicación de Datos (230-3454), de la Licenciatura en Informática de la Universidad de Oriente"*
