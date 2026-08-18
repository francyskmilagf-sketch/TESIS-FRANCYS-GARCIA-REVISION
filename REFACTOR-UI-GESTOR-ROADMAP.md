# 🗺️ ROADMAP — Estandarización UI y Mantenimiento del Gestor OVA

> **Hoja de Ruta del Gestor**
> Estandarización visual de todas las vistas del sidebar (dashboard, index, foro, estudiantes, calificaciones, repositorio, reportes, user, actividades) y corrección de bugs pendientes.
>
> **Autora**: FRANCYS GARCÍA
> **Año**: 2026

---

## 📖 Propósito

Unificar el ancho y estructura visual de todas las secciones del gestor (profesor, admin, estudiante) usando `max-w-7xl mx-auto bg-white shadow rounded p-6` como patrón estándar, y corregir bugs identificados durante la auditoría de la plataforma OVA.

---

## 📋 LISTA DE PASOS

### 🟢 FASE 1: SHOW/DETAIL/INDEX DE PROFESOR → max-w-7xl

**Objetivo:** Cambiar 7 vistas del profesor que aún usan `max-w-4xl` a `max-w-7xl`, limpiando wrappers redundantes.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.1 | **`profesor/ova/show.blade.php`** — Cambiar `max-w-4xl` → `max-w-7xl`. Eliminar `<main class="flex-1 p-6">` y su `</main>` (el layout ya lo provee) | `refactor(profesor): widen ova show view to max-w-7xl` | [✅] |
| 1.2 | **`profesor/lecciones/index.blade.php`** — Listado de lecciones innecesario (duplica info del show). Se redirige la ruta `index` al `profesor.ova.show`. Vista queda como dead code | `refactor(profesor): redirect lecciones index to ova show` | [✅] |
| 1.3 | **`profesor/lecciones/show.blade.php`** — Cambiar `max-w-4xl` → `max-w-7xl`. Agregar `max-w-none` a los 4 divs `prose` para que usen el ancho completo | `refactor(profesor): widen lecciones show view to max-w-7xl` | [✅] |
| 1.4 | **`profesor/lecciones/create.blade.php`** — Cambiar `max-w-4xl` → `max-w-7xl`. Eliminar `<main>` extra | `refactor(profesor): widen lecciones create view to max-w-7xl` | [✅] |
| 1.5 | **`profesor/lecciones/edit.blade.php`** — Cambiar `max-w-4xl` → `max-w-7xl`. Eliminar `<main>` extra | `refactor(profesor): widen lecciones edit view to max-w-7xl` | [✅] |
| 1.6 | **`profesor/estudiantes/show.blade.php`** — El div directo usa `max-w-4xl mx-auto`. Cambiar a `max-w-7xl mx-auto` y agregar `bg-white shadow rounded p-6` para que tenga card como las demás | `refactor(profesor): widen estudiantes show view to max-w-7xl and add card` | [✅] |
| 1.7 | **`profesor/foro/show.blade.php`** — Tiene `max-w-4xl mx-auto sm:px-6 lg:px-8`. Cambiar a `max-w-7xl mx-auto` (quitar `sm:px-6 lg:px-8`) | `refactor(profesor): widen foro show view to max-w-7xl` | [✅] |
| 1.8 | **`profesor/ova/glosario/index.blade.php`** — Tiene `max-w-4xl` dentro de `flex min-h-screen` + `<main>`. Cambiar a `max-w-7xl`, eliminar wrappers redundantes | `refactor(profesor): widen glosario index view to max-w-7xl` | [✅] |
| 1.9 | **`profesor/ova/enlaces-web/index.blade.php`** — Ídem glosario: `max-w-4xl` + wrappers extra | `refactor(profesor): widen enlaces-web index view to max-w-7xl` | [✅] |
| 1.10 | **`profesor/ova/referencias/index.blade.php`** — Ídem glosario: `max-w-4xl` + wrappers extra | `refactor(profesor): widen referencias index view to max-w-7xl` | [✅] |
| 1.11 | **`profesor/foro/config.blade.php`** — Tiene `max-w-3xl mx-auto sm:px-6 lg:px-8`. Cambiar a `max-w-7xl mx-auto` | `refactor(profesor): widen foro config view to max-w-7xl` | [✅] |
| 1.12 | **`profesor/ova/Guia/show.blade.php`** — Tiene `max-w-3xl` dentro de `flex min-h-screen` + `<main>`. Cambiar a `max-w-7xl`, eliminar wrappers | `refactor(profesor): widen Guia show view to max-w-7xl` | [✅] |
| 1.13 | **`profesor/foro/edit.blade.php`** — Tiene `max-w-3xl mx-auto sm:px-6 lg:px-8` dentro de `py-6`. Cambiar a `max-w-7xl`, eliminar wrappers | `refactor(profesor): widen foro edit view to max-w-7xl` | [✅] |
| 1.14 | **`profesor/foro/create.blade.php`** — Ídem foro/edit | `refactor(profesor): widen foro create view to max-w-7xl` | [✅] |
| 1.15 | **`profesor/ova/creditos/edit.blade.php`** — Tiene `max-w-2xl` dentro de `flex` + `<main>`. Cambiar a `max-w-7xl`, eliminar wrappers | `refactor(profesor): widen creditos edit view to max-w-7xl` | [✅] |
| 1.16 | **`profesor/ova/creditos/create.blade.php`** — Ídem creditos/edit | `refactor(profesor): widen creditos create view to max-w-7xl` | [✅] |
| 1.17 | **`profesor/ova/create.blade.php`** — `flex`+`main`+`max-w-2xl` → `max-w-7xl` | `refactor(profesor): widen ova create view to max-w-7xl` | [✅] |
| 1.18 | **`profesor/ova/edit.blade.php`** — Ídem | `refactor(profesor): widen ova edit view to max-w-7xl` | [✅] |
| 1.19 | **`profesor/ova/glosario/create.blade.php`** — Ídem | `refactor(profesor): widen glosario create view to max-w-7xl` | [✅] |
| 1.20 | **`profesor/ova/glosario/edit.blade.php`** — Ídem | `refactor(profesor): widen glosario edit view to max-w-7xl` | [✅] |
| 1.21 | **`profesor/ova/enlaces-web/create.blade.php`** — Ídem | `refactor(profesor): widen enlaces-web create view to max-w-7xl` | [✅] |
| 1.22 | **`profesor/ova/enlaces-web/edit.blade.php`** — Ídem | `refactor(profesor): widen enlaces-web edit view to max-w-7xl` | [✅] |
| 1.23 | **`profesor/ova/referencias/create.blade.php`** — Ídem | `refactor(profesor): widen referencias create view to max-w-7xl` | [✅] |
| 1.24 | **`profesor/ova/referencias/edit.blade.php`** — Ídem | `refactor(profesor): widen referencias edit view to max-w-7xl` | [✅] |
| 1.25 | **`profesor/ova/Guia/create.blade.php`** — Ídem | `refactor(profesor): widen Guia create view to max-w-7xl` | [✅] |
| 1.26 | **`profesor/ova/Guia/edit.blade.php`** — Ídem | `refactor(profesor): widen Guia edit view to max-w-7xl` | [✅] |
| 1.27 | **`profesor/ova/metadata/edit.blade.php`** — Ídem | `refactor(profesor): widen metadata edit view to max-w-7xl` | [✅] |
| 1.28 | **`profesor/ova/import.blade.php`** — Ídem | `refactor(profesor): widen import view to max-w-7xl` | [✅] |
| 1.29 | **`profesor/estudiantes/asignar.blade.php`** — `flex`+`main` sin wrapper → `max-w-7xl` + card | `refactor(profesor): widen estudiantes asignar view to max-w-7xl` | [✅] |
| 1.30 | **`profesor/ova/estudiantes.blade.php`** — Ídem | `refactor(profesor): widen ova estudiantes view to max-w-7xl` | [✅] |
| 1.31 | **`profesor/repositorio/create.blade.php`** — `py-6`+`max-w-2xl`+`px-4` → `max-w-7xl` | `refactor(profesor): widen repositorio create view to max-w-7xl` | [✅] |
| 1.32 | **`profesor/repositorio/edit.blade.php`** — Ídem | `refactor(profesor): widen repositorio edit view to max-w-7xl` | [✅] |
| 1.33 | **`profesor/foro/show.blade.php`** — Limpiar `py-6` redundante alrededor de `max-w-7xl` | `refactor(profesor): clean redundant py-6 wrapper from foro show` | [✅] |
| 1.34 | **`profesor/repositorio/preview.blade.php`** — Limpiar `py-6` redundante y `px-4 sm:px-6 lg:px-8` | `refactor(profesor): clean redundant wrapper from repositorio preview` | [✅] |

---

### 🟢 FASE 1.1: HEADER SLOT CONSISTENCY

**Objetivo:** Agregar el `<x-slot name="header">` estándar (barra blanca con borde primary-500 y sombra) a las vistas del gestor profesor que aún usan títulos inline sin el slot definido en `layouts/app.blade.php`.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.35 | **`profesor/calificaciones/index.blade.php`** — Reemplazar `<h1>` inline y `mb-8` por `<x-slot name="header">` con `<h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">`. Mover subtítulo al contenido | `fix(ui): add consistent header slot to calificaciones index view` | [✅] |
| 1.36 | **`profesor/estudiantes/show.blade.php`** — Mismo patrón: reemplazar `<h1>` inline por header slot estándar, mover subtítulo al contenido | `fix(ui): add consistent header slot to estudiante show view` | [✅] |

---

### 🟢 FASE 1.2: BUTTON STANDARDIZATION (PROFESOR)

**Objetivo:** Unificar la semántica de colores y tamaños de todos los botones en las vistas del gestor profesor.

**Reglas:**
- **Cards/rows → ghost pattern:** `inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1` con colores semánticos:
  - Ver → `text-primary-700 hover:bg-primary-200`
  - Editar → `text-gray-600 hover:bg-gray-200`
  - Cerrar → `text-amber-600 hover:bg-amber-200`
  - Eliminar → `text-red-700 hover:bg-red-200`
  - Asignar → `text-blue-700 hover:bg-blue-200`
  - Descargar → `text-green-700 hover:bg-green-200`
  - Vista Estudiante → `text-purple-700 hover:bg-purple-200`
- **Agregar/Crear → `btn-primary`** (NUNCA `btn-success` — el verde es solo para descargar/completar)
- **Cancelar/Volver → `btn-secondary`**
- **Limpiar filtros → `btn-secondary`** (NUNCA `btn-danger`)
- **Eliminar → `btn-danger`**
- **Unificar `py-1.5` → `py-1`** en tamaños override

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.37 | **`lecciones/index.blade.php`** — Tabla: "Ver" → ghost primary, "Editar" → ghost secondary, "Eliminar" → ghost danger. Eliminar `min-w-[68px]`. Botón "+ Agregar Lección" `btn-success` → `btn-primary` | `style(profesor): standardize buttons in lecciones index` | [✅] |
| 1.38 | **`lecciones/show.blade.php`** — "Editar" → ghost secondary `text-gray-600 hover:bg-gray-200 text-sm px-3 py-1` | `style(profesor): standardize edit button in lecciones show` | [✅] |
| 1.39 | **`ova/show.blade.php`** — Tabla lecciones: "Ver" → ghost primary, "Editar" → ghost secondary, "Eliminar" → ghost danger. "+ Agregar Lección" `btn-success` → `btn-primary` | `style(profesor): standardize buttons in ova show` | [✅] |
| 1.40 | **`ova/index.blade.php`** — Tabla: "Ver" → ghost primary, "Editar" → ghost secondary, "Eliminar" → ghost danger. "Vista Estudiante" → ghost purple. "Exportar" dropdown → `btn-secondary text-sm px-3 py-1` | `style(profesor): standardize buttons in ova index` | [✅] |
| 1.41 | **`ova/referencias/index.blade.php`** — "+ Agregar Referencia" `btn-success` → `btn-primary`. Tabla: "Editar" → ghost secondary, "Eliminar" → ghost danger | `style(profesor): standardize buttons in referencias index` | [✅] |
| 1.42 | **`ova/enlaces-web/index.blade.php`** — "+ Agregar Enlace" `btn-success` → `btn-primary`. Tabla: "Editar" → ghost secondary, "Eliminar" → ghost danger | `style(profesor): standardize buttons in enlaces-web index` | [✅] |
| 1.43 | **`ova/glosario/index.blade.php`** — "+ Agregar Término" `btn-success` → `btn-primary`. Tabla: "Editar" → ghost secondary, "Eliminar" → ghost danger | `style(profesor): standardize buttons in glosario index` | [✅] |
| 1.44 | **`estudiantes/index.blade.php`** — Tabla: "Ver" → ghost primary, "Asignar" → ghost green, "Eliminar" → ghost danger. Unificar tamaños | `style(profesor): standardize buttons in estudiantes index` | [✅] |
| 1.45 | **`foro/index.blade.php`** — "Ver tema" `btn-success` → `btn-primary` → ghost primary. "Editar" → ghost secondary. "Cerrar" → ghost secondary → ghost amber. "Eliminar" → ghost danger con SVG trash | `style(profesor): standardize buttons in foro index` | [✅] |
| 1.46 | **`repositorio/index.blade.php`** — "Limpiar" `btn-danger` → `btn-secondary`. "Filtrar" unificar `py-1.5` → `py-1`. Tabla: "Ver" → ghost primary, "Editar" → ghost secondary, "Descargar" → ghost green, "Eliminar" → ghost danger | `style(profesor): standardize buttons in repositorio index` | [✅] |
| 1.47 | **`repositorio/preview.blade.php`** — "Descargar" `btn-success`, "Volver" `btn-secondary` — verificar que usen tamaños estándar sin override | `style(profesor): verify button consistency in repositorio preview` | [✅] |
| 1.48 | **`ova/estudiantes.blade.php`** — "Descargar lista" mantener `btn-success`. "Ver perfil" → ghost primary. "Asignar OVA" → ghost green | `style(profesor): standardize buttons in ova estudiantes` | [✅] |
| 1.49 | **`ova/vista-estudiante.blade.php`** — "Vista previa" `btn-primary text-sm` (mantener). "Volver" `btn-secondary` (mantener) | `style(profesor): verify button consistency in ova vista-estudiante` | [✅] |
| 1.50 | **`estudiantes/show.blade.php`** — "+ Asignar OVA" `btn-success text-xs px-3 py-1.5` → `btn-primary text-xs px-2 py-1`. "Agregar Comentario" mantener | `style(profesor): standardize buttons in estudiantes show` | [✅] |
| 1.51 | **`foro/show.blade.php`** — "Editar" ghost secondary, "Cerrar tema" ghost secondary, "Eliminar" ghost danger. Botones de modal "Cancelar"/"Publicar respuesta" mantener | `style(profesor): standardize buttons in foro show` | [✅] |

---

### 🟢 FASE 1.3: NON-TABLE BUTTON STANDARDIZATION (PROFESOR)

**Objetivo:** Unificar todos los botones fuera de tablas — reemplazar links de "Volver" con estilo texto por `btn-secondary`, y corregir "Guardar" en formularios create que usan `btn-success` en lugar de `btn-primary`.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.52 | **`foro/create.blade.php`** — "← Volver al foro" de texto link → `btn-secondary` | `style(profesor): standardize back link to btn-secondary in foro create` | [✅] |
| 1.53 | **`foro/edit.blade.php`** — "← Volver al tema" de texto link → `btn-secondary` | `style(profesor): standardize back link to btn-secondary in foro edit` | [✅] |
| 1.54 | **`foro/config.blade.php`** — "← Volver al foro" de texto link → `btn-secondary` | `style(profesor): standardize back link to btn-secondary in foro config` | [✅] |
| 1.55 | **`foro/show.blade.php`** — "← Volver al foro" de texto link → `btn-secondary` | `style(profesor): standardize back link to btn-secondary in foro show` | [✅] |
| 1.56 | **`lecciones/show.blade.php`** — "Volver al Módulo" de texto link → `btn-secondary` | `style(profesor): standardize back link to btn-secondary in lecciones show` | [✅] |
| 1.57 | **`ova/Guia/create.blade.php`** — "Guardar Guía" `btn-success` → `btn-primary` | `style(profesor): standardize save button to btn-primary in guia create` | [✅] |
| 1.58 | **`ova/referencias/create.blade.php`** — "Guardar Referencia" `btn-success` → `btn-primary` | `style(profesor): standardize save button to btn-primary in referencias create` | [✅] |
| 1.59 | **`ova/enlaces-web/create.blade.php`** — "Guardar Enlace" `btn-success` → `btn-primary` | `style(profesor): standardize save button to btn-primary in enlaces-web create` | [✅] |
| 1.60 | **`ova/glosario/create.blade.php`** — "Guardar Término" `btn-success` → `btn-primary` | `style(profesor): standardize save button to btn-primary in glosario create` | [✅] |
| 1.61 | **`ova/creditos/create.blade.php`** — "Guardar Créditos" `btn-success` → `btn-primary` | `style(profesor): standardize save button to btn-primary in creditos create` | [✅] |

---

### 🟢 FASE 1.4: VOLVER BUTTONS MOVE TO TOP (PROFESOR)

**Objetivo:** Unificar la posición del botón "Volver" en todas las vistas del profesor, moviéndolo de la parte inferior a la parte superior (justo debajo del header), siguiendo el patrón de foro.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.62 | **`lecciones/show.blade.php`** — Mover "Volver al Módulo" de abajo → arriba `<div class="mb-4">` | `style(profesor): move back button to top in lecciones show` | [✅] |
| 1.63 | **`ova/show.blade.php`** — Mover "Volver a la lista de OVA" de abajo → arriba | `style(profesor): move back button to top in ova show` | [✅] |
| 1.64 | **`lecciones/index.blade.php`** — Mover "Volver a la lista de OVA" de abajo → arriba | `style(profesor): move back button to top in lecciones index` | [✅] |
| 1.65 | **`ova/referencias/index.blade.php`** — Mover "Volver al OVA" de abajo → arriba | `style(profesor): move back button to top in referencias index` | [✅] |
| 1.66 | **`ova/enlaces-web/index.blade.php`** — Mover "Volver al OVA" de abajo → arriba | `style(profesor): move back button to top in enlaces-web index` | [✅] |
| 1.67 | **`ova/glosario/index.blade.php`** — Mover "Volver al OVA" de abajo → arriba | `style(profesor): move back button to top in glosario index` | [✅] |
| 1.68 | **`ova/Guia/show.blade.php`** — Mover "← Volver al Módulo" de abajo → arriba | `style(profesor): move back button to top in guia show` | [✅] |
| 1.69 | **`estudiantes/show.blade.php`** — Mover "Volver a Gestión de Estudiantes" de abajo → arriba | `style(profesor): move back button to top in estudiantes show` | [✅] |
| 1.70 | **`lecciones/create.blade.php`** — Mover "Volver al Módulo" de abajo (junto a submit) → arriba | `style(profesor): move back button to top in lecciones create` | [✅] |
| 1.71 | **`lecciones/edit.blade.php`** — Mover "Volver" de abajo (junto a submit) → arriba | `style(profesor): move back button to top in lecciones edit` | [✅] |
| 1.72 | **`lecciones/leccion-preview.blade.php`** — Mover "Volver al OVA" con SVG de abajo → arriba con `&larr;` | `style(profesor): move back button to top in leccion preview` | [✅] |
| 1.73 | **`ova/vista-estudiante.blade.php`** — Mover "Volver a Mis OVAs" con SVG de abajo → arriba con `&larr;` | `style(profesor): move back button to top in vista-estudiante` | [✅] |
| 1.74 | **`estudiantes/asignar.blade.php`** — Mover "Volver a Gestión de Estudiantes" de abajo → arriba, limpiar `inline-block` extra | `style(profesor): move back button to top in estudiantes asignar` | [✅] |
| 1.75 | **`ova/import.blade.php`** — Limpiar `mb-4 inline-block` extra, unificar `←` → `&larr;` | `style(profesor): clean extra classes and unify arrow in ova import` | [✅] |
| 1.76 | **`ova/estudiantes.blade.php`** — Unificar `←` → `&larr;` en Volver | `style(profesor): unify arrow format in ova estudiantes` | [✅] |

---

### 🟢 FASE 1.5: EMPTY STATES (PROFESOR)

**Objetivo:** Reemplazar mensajes de "sin datos" en texto plano por el componente `<x-empty-state>` para consistencia visual.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.77 | **`ova/glosario/index.blade.php`** — Reemplazar `<p class="text-gray-500 text-center py-8">` por `<x-empty-state>` | `style(profesor): use x-empty-state in glosario index` | [✅] |
| 1.78 | **`ova/enlaces-web/index.blade.php`** — Ídem | `style(profesor): use x-empty-state in enlaces-web index` | [✅] |
| 1.79 | **`ova/referencias/index.blade.php`** — Ídem | `style(profesor): use x-empty-state in referencias index` | [✅] |
| 1.80 | **`ova/show.blade.php`** — Reemplazar 5 empty states en texto plano (guía, glosario, enlaces, referencias, créditos) | `style(profesor): use x-empty-state in ova show sections` | [✅] |

---

### 🟢 FASE 1.6: TABLE HEADERS (PROFESOR)

**Objetivo:** Unificar headers de tablas a `bg-primary-600 text-white` para consistencia con el resto del gestor.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.81 | **`repositorio/index.blade.php`** — Cambiar `<thead>` de `bg-gray-50 text-xs font-medium text-gray-500 uppercase` a `bg-primary-600 text-white` | `style(profesor): unify table header to primary-600 in repositorio` | [✅] |
| 1.82 | **`ova/{glosario,enlaces-web,referencias}/index.blade.php`** (3 archivos) — Cambiar `<thead>` de `bg-gray-100` a `bg-primary-600 text-white` | `style(profesor): unify table headers to primary-600 in ova sub-views` | [✅] |

---

### 🟢 FASE 1.7: FLASH MESSAGES (PROFESOR)

**Objetivo:** Estandarizar todos los flash messages al patrón `mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded`.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.83 | **`ova/index.blade.php`** — `bg-green-100 text-green-800 rounded` → agregar `border border-green-400`, corregir text color | `style(profesor): standardize flash message in ova index` | [✅] |
| 1.84 | **`ova/import.blade.php`** — `p-3 bg-red-100 text-red-800 rounded` → `p-4`, agregar `border` | `style(profesor): standardize flash message in ova import` | [✅] |
| 1.85 | **`estudiantes/show.blade.php` y `perfil/edit.blade.php`** — Alternar de `bg-green-50 border border-green-200 rounded-lg` + SVG al patrón estándar | `style(profesor): standardize flash messages in estudiantes show and perfil` | [✅] |

---

### 🟢 FASE 1.8: OVERFLOW-X-AUTO EN TABLAS (PROFESOR)

**Objetivo:** Agregar `overflow-x-auto` a tablas que pueden desbordar en pantallas estrechas.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.86 | **`ova/index.blade.php`** — Envolver `<table>` en `<div class="overflow-x-auto">` | `style(profesor): add overflow-x-auto to ova index table` | [✅] |
| 1.87 | **`repositorio/index.blade.php`** — Envolver `<table>` (8 columnas) en `<div class="overflow-x-auto">` | `style(profesor): add overflow-x-auto to repositorio index table` | [✅] |

---

### 🟢 FASE 1.9: FONT-SANS EN HEADER SLOTS (PROFESOR)

**Objetivo:** Agregar clase `font-sans` a todos los `<h2>` dentro de `<x-slot name="header">` que aún no la tienen (~18 vistas).

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.88 | **ova/{index,show,create,edit,estudiantes,import,glosario/index,enlaces-web/index,referencias/index,metadata/edit,Guia/show,Guia/create}.blade.php** (12 vistas) — Agregar `font-sans` a header `<h2>` | `style(profesor): add font-sans to header slots in ova views` | [✅] |
| 1.89 | **lecciones/{index,show,create}.blade.php** (3 vistas) — Agregar `font-sans` a header `<h2>` | `style(profesor): add font-sans to header slots in lecciones views` | [✅] |
| 1.90 | **repositorio/{index,preview}.blade.php y estudiantes/asignar.blade.php** (3 vistas) — Agregar `font-sans` a header `<h2>` | `style(profesor): add font-sans to header slots in repositorio and asignar` | [✅] |

---

### 🟢 FASE 1.10: CARD RADIUS CONSISTENCY (PROFESOR)

**Objetivo:** Unificar `rounded-xl` → `rounded` en las 6 vistas del foro para consistencia con el estándar `bg-white shadow rounded p-6`.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.91 | **foro/{index,show,config,create,edit}.blade.php** (5 vistas) — Cambiar `rounded-xl` → `rounded` en cards | `style(profesor): unify card radius to rounded in foro views` | [✅] |
| 1.92 | **calificaciones/index.blade.php** — Cambiar `rounded-xl` → `rounded` en card principal | `style(profesor): unify card radius in calificaciones index` | [✅] |

---

### 🟢 FASE 1.11: BUTTON SEMANTIC FIX (PROFESOR)

**Objetivo:** Cambiar todos los botones "Asignar OVA" de verde/morado a azul (`btn-info` / `text-blue-700`).

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.93 | **`estudiantes/show.blade.php`, `estudiantes/index.blade.php`, `ova/estudiantes.blade.php`, `estudiantes/asignar.blade.php`** — Todos los botones "Asignar" cambian a azul (`btn-info` / `text-blue-700 hover:bg-blue-200`). Se agrega `btn-info` a `app.css` | `style(profesor): unify all asignar buttons to blue (btn-info)` | [✅] |
| 1.94 | **`ova/index.blade.php`, `ova/{glosario,enlaces-web,referencias}/index.blade.php`, `estudiantes/index.blade.php`, `repositorio/index.blade.php`, `foro/index.blade.php`** (7 archivos) — Reemplazar texto "Eliminar" por SVG trash icon en botones ghost de tablas | `style(profesor): replace text Eliminar with SVG trash icon in 7 views` | [✅] |

---

### 🟢 FASE 1.12: DATATABLES EN REPOSITORIO (PROFESOR)

**Objetivo:** Agregar DataTables a la tabla del repositorio (única tabla con suficientes filas para justificarlo).

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.95 | **`repositorio/index.blade.php`** — Inicializar DataTables en la tabla (buscar, paginar, ordenar). Seguir el patrón de `estudiantes/index.blade.php` | `feat(profesor): add DataTables to repositorio index` | [✅] |

---

### 🟡 FASE 2: VISTAS DE ESTUDIANTE → max-w-7xl

**Objetivo:** Cambiar 11 vistas de estudiante que usan `max-w-4xl`/`max-w-3xl`/`max-w-5xl` a `max-w-7xl`.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 2.1 | **`estudiante/foro/show.blade.php`** — Tiene `max-w-4xl mx-auto sm:px-6 lg:px-8`. Cambiar a `max-w-7xl mx-auto` | `refactor(estudiante): widen foro show view to max-w-7xl` | [✅] |
| 2.2 | **`estudiante/actividades/quiz-encapsulado.blade.php`** — Buscar `max-w-4xl` en el layout o wrapper y cambiar a `max-w-7xl` | `refactor(estudiante): widen quiz encapsulado view to max-w-7xl` | [✅] |
| 2.3 | **`estudiante/actividades/memoria-encapsulado.blade.php`** — Ídem | `refactor(estudiante): widen memoria encapsulado view to max-w-7xl` | [✅] |
| 2.4 | **`estudiante/actividades/dragdrop-encapsulado.blade.php`** — Ídem | `refactor(estudiante): widen dragdrop encapsulado view to max-w-7xl` | [✅] |
| 2.5 | **`estudiante/actividades/crucigrama-encapsulado.blade.php`** — Ídem | `refactor(estudiante): widen crucigrama encapsulado view to max-w-7xl` | [✅] |
| 2.6 | **`estudiante/actividades/sopa-encapsulado.blade.php`** — Ídem | `refactor(estudiante): widen sopa encapsulado view to max-w-7xl` | [✅] |
| 2.7 | **`estudiante/actividades/autoevaluacion-encapsulado.blade.php`** — Ídem | `refactor(estudiante): widen autoevaluacion encapsulado view to max-w-7xl` | [✅] |
| 2.8 | **`estudiante/ova/guia/show.blade.php`** — Cambiar `max-w-3xl` → `max-w-7xl`, eliminar `flex min-h-screen` + `<main>` redundante. Botón Volver → `btn-secondary` con `&larr;`. Agregar `font-sans` a header | `refactor(estudiante): widen guia show view to max-w-7xl and clean structure` | [✅] |
| 2.9 | **`estudiante/foro/create.blade.php`** — Cambiar `max-w-3xl` → `max-w-7xl`, eliminar `py-6` + `sm:px-6 lg:px-8`. Volver → `btn-secondary`. `rounded-xl` → `rounded` | `refactor(estudiante): widen foro create view to max-w-7xl` | [✅] |
| 2.10 | **`estudiante/lecciones/show-encapsulado.blade.php`** — Cambiar `max-w-5xl` → `max-w-7xl` | `refactor(estudiante): widen lecciones show-encapsulado to max-w-7xl` | [✅] |

**Nota:** Las vistas `*-encapsulado` usan `<x-ova-actividad-layout>`. Revisar primero el layout (en `resources/views/components/`) para ver si el `max-w-4xl` está ahí. Si es así, cambiarlo en el layout para que afecte a todas de una sola vez.

---

### 🟡 FASE 2.1: BUTTON STANDARDIZATION (ESTUDIANTE)

**Objetivo:** Unificar botones en vistas de estudiante siguiendo el mismo estándar que profesor: `btn-success` solo para descargar, "Volver" como `btn-secondary`, ghost pattern en tablas.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 2.11 | **`estudiante/foro/index.blade.php`** — "Ver tema" `btn-success` → `btn-primary` → ghost primary. "Editar" → ghost secondary. "Eliminar" → ghost danger con SVG trash | `style(estudiante): standardize foro index buttons to ghost pattern` | [✅] |
| 2.12 | **`estudiante/ova/index.blade.php`** — "Ver lecciones" cambia de `btn-success` → `btn-primary`. Agregar `font-sans` a header | `style(estudiante): fix btn-success misuse in ova index` | [✅] |
| 2.13 | **`estudiante/foro/show.blade.php`** — "Volver" de texto link raw → `btn-secondary`. "Eliminar" respuesta de texto raw → ghost pattern con SVG trash | `style(estudiante): standardize buttons in foro show` | [✅] |
| 2.14 | **`estudiante/ova/show-encapsulado.blade.php`** — "Volver al inicio" de `btn-primary` → `btn-secondary` | `style(estudiante): fix volver button in show-encapsulado` | [✅] |

---

### 🟡 FASE 2.2: PERFIL + DASHBOARD + CALIFICACIONES ESTUDIANTE

**Objetivo:** Estandarizar vistas del estudiante que usaban `<h1>` inline sin header slot, flash messages con SVG, o faltaba `font-sans`.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 2.15 | **`estudiante/perfil/edit.blade.php`** — Agregar `font-sans` al `<h2>` del header slot | `style(estudiante): add font-sans to perfil header` | [✅] |
| 2.16 | **`estudiante/perfil/edit.blade.php`** — Reemplazar flash message con SVG (`bg-green-50 border-green-200` + icono) por el estándar `mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded` sin icono | `style(estudiante): standardize flash message in perfil edit` | [✅] |
| 2.17 | **`estudiante/dashboard.blade.php`** — Reemplazar `<h1>` inline por header slot estándar con `font-sans`. Mover subtítulo al body | `style(estudiante): add header slot to dashboard view` | [✅] |
| 2.18 | **`estudiante/calificaciones/index.blade.php`** — Reemplazar `<h1>` inline por header slot estándar con `font-sans`. Mover subtítulo al body | `style(estudiante): add header slot to calificaciones view` | [✅] |

---

### 🟡 FASE 2.3: ESTUDIANTE — WRAPPERS, GHOST PATTERN, VOLVER

**Objetivo:** Estandarizar vistas de estudiante con wrappers viejos (`flex min-h-screen`), botones sólidos en cards con texto, y Volver sin flecha. **Items 2.23 y 2.24 diferidos para después.**

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 2.19 | **`estudiante/repositorio/index.blade.php`** — "Ver" y "Descargar" de `btn-primary`/`btn-success` sólidos a ghost pattern (`text-primary-700 hover:bg-primary-200`, `text-green-700 hover:bg-green-200`) porque están en cards con texto extenso | `style(estudiante): ghost pattern for repositorio index buttons` | [✅] |
| 2.20 | **`estudiante/ova/show.blade.php`** — Reemplazar wrapper viejo `flex min-h-screen bg-gray-100` + `<main>` por `max-w-7xl mx-auto bg-white shadow rounded p-6` estándar | `style(estudiante): clean wrapper in ova show view` | [✅] |
| 2.21 | **`estudiante/repositorio/preview.blade.php`** — Agregar `&larr;` al botón Volver (`btn-secondary`) para consistencia con el profesor | `style(estudiante): add arrow to volver button in repositorio preview` | [✅] |
| 2.22 | **`estudiante/lecciones/show.blade.php`** — Reemplazar wrapper viejo `flex min-h-screen bg-gray-100` + `<main>` por `max-w-7xl mx-auto` estándar | `style(estudiante): clean wrapper in lecciones show view` | [✅] |
| 2.23 | **`estudiante/lecciones/autoevaluacion.blade.php`** (+ componente) — Reescribir standalone HTML (CDN Tailwind, Inter font, indigo) usando `x-app-layout` o `x-layouts.blank`, Vite build, Space Grotesk, `btn-*` clases y `font-sans` | `refactor(estudiante): rebuild autoevaluacion with standard layout and styles` | [🚫] |
| 2.24 | **`components/leccion-contenido.blade.php`** — Reemplazar 6 botones con estilos inline hardcoded (`bg-yellow-500`, `bg-green-600 text-black`) por `btn-primary`/`btn-success` o ghost según contexto | `style(components): standardize leccion-contenido buttons to btn-* classes` | [🚫] |

---

### 🔵 FASE 3: ADMIN Y COMPONENTES → max-w-7xl

**Objetivo:** Estandarizar vistas de admin (actividades crud) y componentes que usan `max-w-5xl`/`max-w-4xl`, wrappers viejos y `btn-success` mal usado.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 3.1 | **`admin/actividades/create.blade.php`** — `max-w-4xl` + `flex min-h-screen` + `<main>` → `max-w-7xl`. `btn-success` → `btn-primary`. `font-sans` al header | `refactor(admin): standardize actividades create view` | [✅] |
| 3.2 | **`admin/actividades/store.blade.php`** — `max-w-5xl` + `flex min-h-screen` + `<main>` → `max-w-7xl`. `btn-success` → `btn-primary` | `refactor(admin): standardize actividades store view` | [✅] |
| 3.3 | **`admin/actividades/edit.blade.php`** — `max-w-5xl` + `flex min-h-screen` + `<main>` → `max-w-7xl`. **Título corregido:** "Dashboard del Estudiante" → "Editar Actividad de Refuerzo". `font-sans` al header | `refactor(admin): standardize actividades edit view and fix title` | [✅] |
| 3.4 | **`components/leccion-contenido.blade.php`** — `max-w-5xl` → `max-w-7xl`. Solo ancho | `refactor(components): widen leccion-contenido to max-w-7xl` | [✅] |
| 3.5 | **`components/actividades/dragdrop.blade.php`** — `max-w-5xl` → `max-w-7xl`. Solo ancho | `refactor(components): widen dragdrop component to max-w-7xl` | [✅] |
| 3.6 | **`admin/actividades/index.blade.php`** — `btn-success` → `btn-primary` para "+ Nueva Actividad" | `style(admin): fix btn-success misuse in actividades index` | [✅] |
| 3.7 | **`admin/ova/create.blade.php`** — `max-w-4xl` + `py-12` → `max-w-7xl`. `font-sans` al header | `refactor(admin): widen ova create view to max-w-7xl` | [✅] |
| 3.8 | **`admin/ova/edit.blade.php`** — `max-w-4xl` + `py-12` → `max-w-7xl`. `font-sans` al header | `refactor(admin): widen ova edit view to max-w-7xl` | [✅] |
| 3.9 | **`admin/perfil/edit.blade.php`** — `font-sans` al header. Flash message con SVG → estándar sin icono | `style(admin): add font-sans and clean flash in perfil edit` | [✅] |
| 3.10 | **`admin/actividades/index.blade.php`** — `font-sans` al header | `style(admin): add font-sans to actividades index header` | [✅] |
| 3.11 | **`admin/actividades/store.blade.php`** — `font-sans` al header | `style(admin): add font-sans to actividades store header` | [✅] |
| 3.12 | **`admin/ova/index.blade.php`** — `font-sans` al header | `style(admin): add font-sans to ova index header` | [✅] |

---

### 🔵 FASE 3.2: ADMIN — GHOST PATTERN, TABLE HEADERS, EMPTY STATES, VOLVER

**Objetivo:** Completar la estandarización de vistas admin con los mismos criterios aplicados en profesor Fase 1: ghost pattern en tablas, table headers estándar, empty states, Volver/Cancelar faltantes, flash messages, y card radius.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 3.13 | **`admin/actividades/index.blade.php`** — Botones Editar/Eliminar de sólidos (`btn-secondary`/`btn-danger`) a ghost pattern (`text-gray-600 hover:bg-gray-200`, `text-red-700 hover:bg-red-200` + SVG trash). Tabla header `bg-gray-200` → `bg-gray-50 text-gray-800`. Agregar `<x-empty-state>` para tabla vacía | `style(admin): standardize actividades index with ghost pattern and empty state` | [✅] |
| 3.14 | **`admin/actividades/store.blade.php`** — Agregar botón Cancelar (`btn-secondary`) que lleve al index de actividades | `style(admin): add cancel button to actividades store view` | [✅] |
| 3.15 | **`admin/actividades/edit.blade.php`** — Agregar botón Cancelar (`btn-secondary`) que lleve al index de actividades | `style(admin): add cancel button to actividades edit view` | [✅] |
| 3.16 | **`admin/ova/index.blade.php`** — Tabla header `bg-gray-100` → `bg-gray-50 text-gray-800`. Flash message `p-3 text-green-800` sin borde → estándar `mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded` | `style(admin): standardize ova index table header and flash message` | [✅] |
| 3.17 | **`admin/dashboard.blade.php`** — Card welcome `rounded-xl` → `rounded` | `style(admin): unify card radius in dashboard` | [✅] |
| 3.18 | **`admin/user/index.blade.php`** — Agregar `<x-empty-state>` para tabla de usuarios vacía. Flash message `px-4 py-3` → `p-4` | `style(admin): add empty state to user index and fix flash padding` | [✅] |

---

### 🟠 FASE 4: TYPOGRAPHY AUDIT

**Objetivo:** Revisar y ajustar textos que aún usan `text-sm` (14px) donde deberían usar `text-base` (16px) según lineamientos UDO 5.3.5.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 4.1 | **Revisar vistas show/index modificadas** — Buscar `class="... text-sm ..."` en elementos `<p>`, `<span>`, `<li>`, `<div>` que contengan texto descriptivo/informativo. NO cambiar botones, labels de tabla, sidebar ni inputs. Cambiar solo los que sean body text | `style: adjust body text to text-base per UDO guidelines` | [✅] |

---

### 🟣 FASE 5: BROKEN LINKS

**Objetivo:** Reemplazar enlaces `href="#"` por rutas reales.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 5.1 | **`estudiante/ova/show-encapsulado.blade.php:53`** — Link "Ver guía" apunta a `#`. Reemplazar con `route('estudiante.ova.guia.show', $ova->id)` si la ruta existe. Si no existe, crearla | `fix(estudiante): add route to guia link in show-encapsulado` | [✅] |
| 5.2 | **`profesor/ova/estudiantes.blade.php:28`** — Botón "Descargar lista" apunta a `#`. Crear ruta y método que genere CSV con lista de estudiantes del OVA, o marcarlo como "Próximamente" | `fix(profesor): wire download students list button to route` | [✅] |
| 5.3 | **`admin/reportes.blade.php:17`** — Tarjeta "Estadísticas Generales" → implementar reporte real (total OVAs, estudiantes, profesores, lecciones) | `feat(admin): implement general statistics report` | [✅] |
| 5.4 | **`admin/reportes.blade.php:29,41`** — Tarjetas "OVAs Más Populares" y "Ranking Estudiantes" → dejar como "Próximamente" estilo la de Calificaciones | `fix(admin): mark unfinished reports as próximamente` | [✅] |

---

### 🟤 FASE 6: BUGS CONOCIDOS

**Objetivo:** Corregir bugs identificados durante la auditoría.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 6.1 | **`AdministradorController.php:27`** — `$promedioNotas = 0` hardcodeado. Reemplazar con query real: `DB::table('estudiante_leccion')->whereNotNull('nota')->avg('nota') ?? 0`. Verificar nombre real de la tabla en migraciones | `fix(admin): calculate promedioNotas from estudiante_leccion table` | [✅] |
| 6.2 | **`navigation-menu.blade.php`** — `Auth::user()->name` llamado sin `@auth` guard. Envolver el bloque de usuario logueado con `@auth` / `@endauth` | `fix: guard user block with @auth in navigation-menu` | [✅] |
| 6.3 | **`profesor/ova/Guia/` (mayúscula)** — Renombrar directorio a `guia/` (minúscula) para consistencia con `glosario/`, `enlaces-web/`, etc. Actualizar referencias en controladores que usen `'profesor.ova.Guia.'` | `refactor: rename Guia directory to lowercase for consistency` | [✅] |
| 6.4 | **`StudentProgressCalculationTest`** — 7 tests fallan con `no such table: users` en SQLite. Probar agregando `use RefreshDatabase;` en lugar de `DatabaseTransactions`. Verificar phpunit.xml | `fix(tests): add RefreshDatabase to StudentProgressCalculationTest` | [✅] |

---

### ⚪ FASE 7: INFRAESTRUCTURA (Post-MVP)

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 7.1 | **CI workflows** — Crear `.github/workflows/tests.yml` con composer install, npm install, php artisan test | `ci: add test workflow` | [🚫] |
| 7.2 | **`.env.example`** — Copiar `.env` a `.env.example`, limpiar claves reales | `chore: add .env.example` | [✅] |
| 7.3 | **Vistas legacy OVA1** — Verificar si las 3 vistas en `resources/views/OVA1/` están en uso. Si no, eliminarlas o mover a `_archive/` | `chore: remove unused OVA1 legacy views` | [✅] |

---

## ✅ PROGRESO

**Progreso actual:** 149 de 149 pasos completados (100%) 🎉

```
███████████████████████████████░░░░░░░░░ 89%
```
████████████░░░░░░░░░░░░░░░░░░░░░░░░░░ 56%
```

### Completado en iteraciones anteriores
- ✅ 13 vistas del sidebar estandarizadas a `max-w-7xl` (dashboard, foro, estudiantes, calificaciones, repositorio, reportes, user, ova index, actividades index, perfil, notificaciones)
- ✅ `profesor/repositorio/index.blade.php` reestructurado a card único
- ✅ `profesor/ova/index.blade.php` limpiado de wrapper redundante
- ✅ `profesor/repositorio/index.blade.php` vuelto a `max-w-7xl` con `px-4 lg:px-8` para margen
- ✅ Foro eliminado de `show-encapsulado.blade.php` (vista encapsulada)

---

## 📌 NOTAS

- **Solo cambiar vistas del gestor** — las vistas encapsuladas del OVA (show-encapsulado, *-encapsulado) usan layouts especiales (`<x-ova-layout>`, `<x-ova-actividad-layout>`) y tienen sus propias reglas de ancho. Solo cambiar si están explícitamente listadas arriba
- **Formularios ya convertidos a `max-w-7xl`** — Las vistas create/edit del profesor se cambiaron en Fase 1. Fase 1.5 agrega `focus:ring-primary-500` a sus inputs para pulido visual
- **No ejecutar `migrate:fresh`** — Usar `php artisan migrate` para migraciones individuales
- **Verificar con tests** — Después de cada fase, ejecutar `php artisan test` para asegurar que no se rompió nada
- **Las actividades encapsuladas** tienen el ancho en su layout compartido (`resources/views/components/`). Revisar primero si el `max-w-4xl` está en el layout antes de cambiar cada vista individual

## 📝 CONVENCIÓN DE COMMITS

Usar formato `tipo(alcance): descripción en inglés`:
| Tipo | Uso |
|------|-----|
| `refactor(profesor)` | Cambios en vistas del profesor |
| `refactor(estudiante)` | Cambios en vistas del estudiante |
| `refactor(admin)` | Cambios en vistas del admin |
| `refactor(components)` | Cambios en componentes Blade |
| `style` | Ajustes de tipografía/css |
| `fix` | Corrección de bugs |
| `feat` | Nuevas funcionalidades |
| `ci` | Workflows de CI |
| `chore` | Tareas de mantenimiento |

Los commits deben ser descriptivos y en pasado (ej: `widen`, `fix`, `add`, `create`, `rename`).

---

*Documento creado para la tesis: "Objetos Virtuales de Aprendizaje como Apoyo a la Asignatura Comunicación de Datos (230-3454), de la Licenciatura en Informática de la Universidad de Oriente"*
