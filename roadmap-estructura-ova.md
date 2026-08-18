# ROADMAP - Estructura del OVA según Lineamientos UDO 2014
ESTO YA ABARCA LA ITERACIÓN 3 DE LA TESIS... DIAGRAMAS DE ITERACION 2 LISTOS!
> Basado en el instructivo de la Universidad de Oriente (2014), sección 5.3.9 "Estructura Principal para el OVA"
>
> **Objetivo**: Implementar los 9 componentes estructurales obligatorios del OVA dentro de la experiencia de aprendizaje del estudiante, no solo en el gestor.

---

## Estado General

| Componente | Estado |
|------------|--------|
| 1. Identificación | ✅ Completo |
| 2. Propósito de Formación | ✅ Completo |
| 3. Metodología | ⏭️ Omitida |
| 4. Unidades de Estudio | ✅ Completo |
| 5. Glosario | ✅ Completo |
| 6. Enlaces Web | ✅ Completo |
| 7. Referencias | ✅ Completo |
| 8. Créditos | ✅ Completo |
| 9. Recursos Complementarios | ⏭️ Omitida |

---

## FASE 1: IDENTIFICACIÓN DEL OVA

**Referencia UDO**: *"Debe incluir el nombre del curso o asignatura, Carrera a la cual pertenece, programa académico (pregrado o postgrado), nivel académico (Semestre o módulo) y código de la asignatura. Logo UDO en encabezado con colores del semestre."*

### ✅ Paso 1.1 — Agregar campos de identificación a la tabla `ovas` + tabla `profesor_profiles`

Agregar columnas a `ovas`:
- `carrera` (string) — ej. "Licenciatura en Informática"
- `programa_academico` (string) — "Pregrado" / "Postgrado"
- `nombre_asignatura` (string) — ej. "Comunicación de Datos"
- `codigo_asignatura` (string) — ej. "230-3454"
- `semestre` (integer) — 1 al 10, define el color del encabezado según paleta UDO

Crear tabla `profesor_profiles` con los mismos campos + `user_id`.

> **Commit:** `feat(db): add identification fields and profesor_profiles table for OVA structure`
> **Commit:** `feat(db): add nombre_asignatura to ovas and profesor_profiles tables`

### ✅ Paso 1.2 — Actualizar el layout del OVA (`<x-ova-layout>`)

Modificar el header para que muestre:
- Logo de la UDO a la izquierda
- Nombre de la asignatura, carrera, semestre
- Barra de color usando el `primary-600` (#6600FF, semestre V) ya configurado en `tailwind.config.js`
- El identificador debe ser siempre visible (sticky header)

> **Commit:** `feat(ova): add UDO header with logo, asignatura info and semester color bar`

### ✅ Paso 1.3 — Agregar sección "Identificación" a la vista del estudiante

Nueva sección en `show-encapsulado.blade.php` que muestre la ficha completa del curso.

> **Commit:** `feat(ova): render Identificación section in student encapsulated view`

### ✅ Paso 1.4 — Agregar formulario de identificación en creación/edición de OVA

Modificar `create.blade.php` y `edit.blade.php` del profesor para incluir los nuevos campos.

> **Commit:** `feat(profesor): add identification form fields to OVA create and edit views`

---

## FASE 2: PROPÓSITO DE FORMACIÓN

**Referencia UDO**: *"Contiene las metas y objetivos de aprendizaje que se desean alcanzar."*

### ✅ Paso 2.1 — Agregar campo `proposito` a la tabla `ovas`

Columna: `proposito` (text, nullable)
- Este campo es distinto de `descripcion` — aquí van las metas y objetivos formales del OVA.

> **Commit:** `feat(db): add proposito field to ovas table`

### ✅ Paso 2.2 — Agregar sección "Propósito de Formación" a la vista del estudiante

Renderizar el propósito como una sección destacada dentro de la página principal del OVA.

> **Commit:** `feat(ova): render Propósito de Formación section in student view`

---

## ~~FASE 3: METODOLOGÍA~~ ⏭️ OMITIDA

**Referencia UDO**: *"Expresa el conjunto de estrategias, instrumentos y didácticas que fortalecerán la aplicación para alcanzar el proceso de enseñanza-aprendizaje."*

> **Decisión:** Se omite esta fase porque la metodología ya está reflejada implícitamente en la estructura de las lecciones (introducción → bloques de contenido → actividades de refuerzo → autoevaluación), siguiendo la secuencia didáctica de activación, desarrollo, cierre y evidencia.

---

## FASE 4: GLOSARIO

**Referencia UDO**: *"Conjunto de glosas que explican palabras de difícil comprensión contenidas en las unidades de estudios."*

### ✅ Paso 4.1 — Crear tabla `glosario_terminos`

Migración:
```php
Schema::create('glosario_terminos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('ova_id')->constrained()->cascadeOnDelete();
    $table->string('termino');
    $table->text('definicion');
    $table->timestamps();
});
```

Modelo: `App\Models\GlosarioTermino` con relación `belongsTo(Ova)`.
Ova: agregar `hasMany(GlosarioTermino)`.

> **Commit:** `feat(db): create glosario_terminos table and GlosarioTermino model`

### Paso ✅ 4.2 — Crear CRUD de glosario para el profesor

Vista separada dentro del OVA (similar a la edición de lecciones):
- Lista de términos con buscador
- Agregar/editar/eliminar términos
- Orden alfabético automático

> **Commit:** `feat(profesor): add CRUD for glosario terms in OVA management`

### ✅ Paso 4.3 — Renderizar "Glosario" en el OVA del estudiante

Sección interactiva:
- Lista alfabética de términos
- Al hacer clic en un término, mostrar la definición (acordeón o tooltip)
- Search interno en término y definición
- ✅ Vista del estudiante (`show-encapsulado.blade.php`)
- ✅ Vista runtime standalone (`ova-runtime/show.blade.php`)
- ✅ Exportación JSON (vía `OvaExportService::serializeGlosario()`)
- ✅ Exportación HTML/SCORM (hereda la vista runtime)
- ✅ Controladores profesor y estudiante actualizados con eager loading
- ✅ Schema JSON actualizado (`ova-export.schema.json`)

> **Commit:** `feat(ova): add glossary section with live search and accordion in student view and standalone exports`

---

## FASE 5: ENLACES WEB

**Referencia UDO**: *"Lista de páginas web con contenido veraz y útil para el complemento de las unidades de estudios."*

### ✅ Paso 5.1 — Crear tabla `ova_enlaces_web`

Migración:
```php
Schema::create('ova_enlaces_web', function (Blueprint $table) {
    $table->id();
    $table->foreignId('ova_id')->constrained()->cascadeOnDelete();
    $table->string('titulo');
    $table->string('url');
    $table->text('descripcion')->nullable();
    $table->timestamps();
});
```

Modelo: `App\Models\OvaEnlaceWeb`.

> **Commit:** `feat(db): create ova_enlaces_web table, OvaEnlaceWeb model, and relation in Ova`

### ✅ Paso 5.2 — CRUD de enlaces web para el profesor

Controlador + 3 vistas (index, create, edit) + rutas anidadas + vínculo en show.blade.php.

> **Commit:** `feat(profesor): add CRUD for web links in OVA management`

### ✅ Paso 5.3 — Sección "Enlaces Web" en el OVA del estudiante

Lista de enlaces con icono, título, descripción y target="_blank" para abrir en nueva pestaña.
- ✅ Vista show-encapsulado (estudiante web)
- ✅ Vista runtime (exportación HTML/SCORM)
- ✅ Eager loading en OvaPresentationController, OvaRuntimeController, profesor OvaController (show)
- ✅ Exportación JSON (vía `OvaExportService::serializeEnlacesWeb()`)
- ✅ 6 métodos de exportación actualizados (3 profesor + 3 estudiante)
- ✅ Schema JSON actualizado (`ova-export.schema.json`)

> **Commit:** `feat(ova): render Enlaces Web section in student view and standalone exports`

---

## FASE 6: REFERENCIAS BIBLIOGRÁFICAS

**Referencia UDO**: *"Todas las fuentes bibliográficas empleadas, organizadas por tipo de fuente (libros, artículos), en formato APA."*

### ✅ Paso 6.1 — Crear tabla `ova_referencias`

Migración:
```php
Schema::create('ova_referencias', function (Blueprint $table) {
    $table->id();
    $table->foreignId('ova_id')->constrained()->cascadeOnDelete();
    $table->string('tipo_fuente'); // 'libro', 'articulo', 'web', 'tesis', etc.
    $table->text('referencia_apa'); // texto completo en APA
    $table->timestamps();
});
```

Modelo: `App\Models\OvaReferencia`.

> **Commit:** `feat(db): create ova_referencias table, OvaReferencia model, and relation in Ova`

### ✅ Paso 6.2 — CRUD de referencias para el profesor

Controlador + 3 vistas (index, create, edit) + rutas anidadas + vínculo en show.blade.php.

> **Commit:** `feat(profesor): add CRUD for APA references in OVA management`

### ✅ Paso 6.3 — Sección "Referencias" en el OVA del estudiante

Referencias agrupadas por tipo de fuente (libros, artículos, sitios web, tesis) con badges y numeración.
- ✅ Vista show-encapsulado (estudiante web) — agrupadas por tipo
- ✅ Vista runtime (exportación HTML/SCORM) — agrupadas por tipo
- ✅ Vista CRUD del profesor (index) — agrupadas por tipo
- ✅ Eager loading en OvaPresentationController, OvaRuntimeController, profesor OvaController (show)
- ✅ Exportación JSON (vía `OvaExportService::serializeReferencias()`)
- ✅ 6 métodos de exportación actualizados
- ✅ Schema JSON actualizado (`ova-export.schema.json`)

> **Commit:** `feat(ova): render APA references section in student view and standalone exports`

---

## FASE 7: CRÉDITOS

**Referencia UDO**: *"Año de producción, derechos reservados, hipervínculo con información de autores: Tesista, asesor de contenido, asesor de informática, asesor en diseño instruccional, apoyo en producción de la Delegación."*

### ✅ Paso 7.1 — Crear tabla `ova_creditos`

Migración:
```php
Schema::create('ova_creditos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('ova_id')->constrained()->cascadeOnDelete();
    $table->year('anio_produccion');
    $table->string('derechos_reservados')->default('Universidad de Oriente');
    $table->string('tesista')->nullable();
    $table->string('asesor_contenido')->nullable();
    $table->string('asesor_academico')->nullable();
    $table->timestamps();
});
```

Modelo: `App\Models\OvaCredito`.

> **Commit:** `feat(db): create ova_creditos table, OvaCredito model, and hasOne relation in Ova`

### ✅ Paso 7.2 — CRUD de créditos para el profesor

Controlador + 2 vistas (create, edit) + rutas anidadas + vínculo en show.blade.php.
Sin vista index por ser hasOne (un solo bloque de créditos por OVA).

> **Commit:** `feat(profesor): add CRUD for credits in OVA management`

### ✅ Paso 7.3 — Ventana emergente de créditos en el OVA

Link "©️ Créditos" al final del overview que abre un modal con la información de créditos.
- ✅ Vista show-encapsulado (estudiante web)
- ✅ Vista runtime (exportación HTML/SCORM)

> **Commit:** `feat(ova): implement credit modal popup in student view and standalone exports`

---

## ~~FASE 8: RECURSOS COMPLEMENTARIOS~~ ⏭️ OMITIDA

**Referencia UDO**: *"Compendio de herramientas del curso, adicionales a la Guía y el Contenido Didáctico."*

> **Decisión:** Se omite esta fase porque los componentes ya están cubiertos por implementaciones existentes:
> - **Comunicación sincrónica/asincrónica** (chat, foros, blogs, wikis): son herramientas del gestor, no del OVA standalone.
> - **Material Documental** (artículos, PDFs, videos): cubierto por **Fase 5 (Enlaces Web)**.
> - **Elementos Web 2.0/3.0** (redes sociales, académicas): cubierto por **Fase 5 (Enlaces Web)**.
> - **Actividades** (cuestionarios, tareas): cubierto por las actividades existentes (quiz, memoria, sopa, dragdrop, crucigrama).
> - **Repositorio**: herramienta del gestor, no del OVA standalone.

---

## FASE 9: INTEGRACIÓN Y NAVEGACIÓN DEL OVA COMPLETO

**Objetivo**: Unificar las vistas del gestor y runtime en una sola experiencia de navegación fluida, adoptando el modelo inline del runtime (todo en una página, scroll continuo con sidebar).

**Problema detectado**: Actualmente el gestor (`show-encapsulado`) muestra las lecciones como cards con botón "Comenzar" que redirige a una página separada, mientras que el runtime renderiza todo inline (contenido + actividades + autoevaluación en la misma página con sidebar). Esto crea dos experiencias distintas para el estudiante.

**Decisión**: Adoptar el modelo del runtime (inline + sidebar) en ambas vistas, por ser más cómodo para el estudiante — todo fluye, se scrollea, se ve el contenido y se hacen las actividades sin cambiar de página.

### ✅ Paso 9.1 — Extraer actividades a partials reutilizables

Creado `resources/views/components/ova-runtime/` con 6 partials que encapsulan cada tipo de actividad con su JS inline:

| Partial | Contenido |
|---------|-----------|
| `quiz.blade.php` | Quiz con JS de preguntas, selección, puntuación |
| `memoria.blade.php` | Juego de memoria con JS de volteo, pares, puntuación |
| `dragdrop.blade.php` | Arrastrar y soltar con JS de drag & drop |
| `sopa-de-letras.blade.php` | Sopa de letras con JS de selección de letras |
| `crucigrama.blade.php` | Crucigrama con JS de validación |
| `autoevaluacion.blade.php` | Autoevaluación inline con JS |

El JS inline del runtime se redujo de ~1400 → ~570 líneas distribuyéndolo en estos partials via `@include`. Cada partial es multi-instancia (IDs con sufijo `$actividad->id`) y compatible con SCORM (con guard `if (window.SCORM_API)` en 4/6 partials).

> **Commit:** `feat(ova): extract activity components to reusable partials for inline lesson rendering`

### ✅ Paso 9.2 — Transformar `show-encapsulado` a inline con sidebar

Reemplazadas las cards de lecciones + botón "Comenzar" (que redirigía a página separada) por renderizado inline:
- ✅ Lecciones se renderizan inline usando partials del paso 9.1 (`@include('components.ova-runtime.*')`)
- ✅ Sidebar de navegación de lecciones (oculto por defecto, toggle en móvil)
- ✅ Navegación anterior/siguiente entre lecciones
- ✅ Contenido completo: objetivo, introducción, bloques, actividades, autoevaluación
- ✅ Sin SCROM (a diferencia del runtime) — gestor con `@auth`, Livewire, Vite
- ✅ Eager loading actualizado en ambos controladores (estudiante + profesor preview)

> **Commit:** `feat(ova): transform gestor view to inline lessons with sidebar navigation`

### ✅ Paso 9.3 — Completar el runtime (lo que le falta)

Agregado al runtime (`ova-runtime/show.blade.php`):
- ✅ Sección **Propósito de Formación** — mismo diseño que el gestor
- ✅ **Branding UDO** en el header: logo UDO, nombre_asignatura, carrera, semestre, código
- ✅ **Progreso dinámico** — usa `{{ $progreso }}%` en vez de `0%` hardcodeado

> **Commit:** `feat(ova): add proposito, UDO branding and dynamic progress to runtime view`

### ✅ Paso 9.4 — Sidebar global de secciones

Sidebar o tabs en ambas vistas para navegar entre todas las secciones del OVA:
1. ✅ Inicio (Identificación + Progreso)
2. ✅ Propósito de Formación
3. ✅ Lecciones (con sidebar interno de lecciones)
4. ✅ Glosario
5. ✅ Enlaces Web
6. ✅ Referencias
7. ✅ Créditos

- ✅ Partial compartido: `resources/views/components/ova-runtime/sidebar-global.blade.php`
- ✅ Desktop: sticky sidebar con iconos SVG + links smooth-scroll
- ✅ Mobile: pills horizontales scrolleables con className activa
- ✅ `scrollToSection()` con active-highlight + retorno a overview si está en modo lección
- ✅ 7 section IDs (`seccion-inicio`, `seccion-proposito`, `seccion-lecciones`, `seccion-glosario`, `seccion-enlaces`, `seccion-referencias`, `seccion-creditos`)
- ✅ Sin emojis (iconos SVG del mismo set existente)
- ✅ Tests: 10/10 pasando
- ✅ Sin cambios a BD, migraciones, seeders ni controladores

> **Commit recomendado:** `feat(ova): add global section sidebar for all OVA components`

### ✅ Paso 9.5 — Footer institucional y paleta de colores

- Footer institucional centrado: "Universidad de Oriente" + © año + "Todos los Derechos Reservados" + link a Créditos (abre modal)
- Link "Créditos" duplicado eliminado del contenido y del sidebar global — único punto de acceso desde el footer
- Paleta de colores según semestre aplicada al header (gradiente dinámico via CSS vars) y barra de progreso
- Botones y acentos se mantienen en morado fijo (#6600FF) por decisión del usuario
- Colores UDO 2014: 10 semestres mapeados, default Semestre V (#6600FF)
- CSS variables `--sc-clr`, `--sc-drk`, `--sc-drkr` definidas en `:root` para uso global en layouts

**Commit recomendado:** `feat(ova): add global section sidebar for all OVA components`

---

## PROGRESO

**Progreso actual:** 23 de 23 pasos completados (100%) — 3 omitidos (Fase 3 + Fase 8)

```
████████████████████████████████████████ 100%
```

---

## LEYENDA DE TIPOS DE COMPONENTES

| Tipo | Significado |
|------|-------------|
| **DB** | Migración, tabla, modelo |
| **CRUD** | Formularios del profesor para gestionar el contenido |
| **OVA** | Renderizado en la vista del estudiante (el OVA como tal) |

*Documento creado para la tesis: "Objetos Virtuales de Aprendizaje como Apoyo a la Asignatura Comunicación de Datos (230-3454), de la Licenciatura en Informática de la Universidad de Oriente"*
