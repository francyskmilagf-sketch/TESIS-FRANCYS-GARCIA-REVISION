# 🗺️ ROADMAP REPOSITORIO — Implementación del Repositorio de Materiales

> **Hoja de Ruta del Repositorio**
> Basado en lineamientos UDO 2014, sección 5.3.9, punto 9.6 "Repositorio (banco de objetos de aprendizaje)"
>
> **Autora**: FRANCYS GARCÍA
> **Año**: 2026

---

## 📖 Propósito

Implementar el **Repositorio de Materiales** como banco de objetos de aprendizaje para la plataforma OVA, permitiendo a los profesores subir, organizar y compartir documentos (PDF, Word, PPT) con los estudiantes, siguiendo los lineamientos de la Universidad de Oriente (2014).

### Referencia UDO

> *"Repositorio (banco de objetos de aprendizaje)"* — Sección 5.3.9, punto 9.6 de los lineamientos UDO 2014, dentro del componente **Recursos Complementarios**.
>
> El repositorio funciona como una biblioteca digital de materiales de apoyo: libros, guías, presentaciones y documentos que complementan las Unidades de Estudio del OVA.

---

## 📋 Roles vs Acciones

| Acción | Profesor | Estudiante |
|--------|:--------:|:----------:|
| Subir archivos | ✅ | ❌ |
| Ver listado de archivos | ✅ | ✅ |
| Descargar archivos | ✅ | ✅ |
| Editar título/descripción | ✅ | ❌ |
| Reemplazar archivo | ✅ | ❌ |
| Eliminar archivos | ✅ | ❌ |

---

## 📋 LISTA DE PASOS

### 🟢 FASE 1: BASE DE DATOS

**Objetivo:** Crear la tabla y modelo para almacenar los archivos del repositorio.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.1 | **Migración `repositorio_archivos`** — id, user_id (FK), titulo, descripcion (nullable), archivo_path, tipo_archivo (pdf/doc/docx/ppt/pptx), peso_bytes (nullable), timestamps | `feat(db): create repositorio_archivos migration for file repository` | [✅] |
| 1.2 | **Modelo `RepositorioArchivo`** — $fillable, $appends (peso_formateado, icono), relación: `user()` | `feat(model): create RepositorioArchivo model with user relationship and accessors` | [✅] |
| 1.3 | **Relación en `User`** — `archivosRepositorio()` (hasMany) | `feat(model): add archivosRepositorio hasMany relationship to User model` | [✅] |

---

### 🔵 FASE 2: CONTROLADOR PROFESOR (CRUD + Upload)

**Objetivo:** El profesor gestiona los archivos del repositorio (subir, editar, eliminar).

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 2.1 | **RepositorioController (profesor)** — Crear controlador con todos los métodos (index, create, store, edit, update, destroy, download) | `feat(controller): create profesor RepositorioController with full CRUD and file upload` | [✅] |

**Métodos del controlador:**

| Método | Descripción |
|--------|-------------|
| `index()` | Lista todos los archivos con buscador por título/descripción |
| `create()` | Formulario para subir nuevo archivo |
| `store(Request)` | Validar (pdf,doc,docx,ppt,pptx, max 50MB), subir archivo a `public/repositorio/`, guardar registro |
| `edit(RepositorioArchivo)` | Formulario para editar metadatos y/o reemplazar archivo |
| `update(Request, RepositorioArchivo)` | Actualizar título/descripción. Si se sube nuevo archivo, eliminar el anterior y reemplazar |
| `destroy(RepositorioArchivo)` | Eliminar archivo físico del disco y registro de BD |
| `download(RepositorioArchivo)` | Descargar archivo al navegador |

---

### 🟡 FASE 3: CONTROLADOR ESTUDIANTE (Solo lectura)

**Objetivo:** El estudiante consulta y descarga archivos.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 3.1 | **RepositorioController (estudiante)** — Crear controlador con métodos de solo lectura y descarga | `feat(controller): create estudiante RepositorioController with read-only access and download` | [✅] |

**Métodos del controlador:**

| Método | Descripción |
|--------|-------------|
| `index()` | Lista todos los archivos disponibles (sin acciones de gestión) |
| `download(RepositorioArchivo)` | Descargar archivo al navegador |

---

### 🟠 FASE 4: VISTAS PROFESOR

**Objetivo:** Reemplazar los placeholders con vistas funcionales.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 4.1 | **`index.blade.php`** — Tabla con columnas: Título, Tipo (icono), Peso, Fecha, Acciones (Editar, Eliminar, Descargar). Barra de búsqueda. Botón "Agregar recurso". Estadísticas: total de archivos, tipos más comunes | `feat(view): create profesor repositorio index view with file table, search, and stats` | [✅] |
| 4.2 | **`create.blade.php`** — Formulario: título, descripción (textarea opcional), input file (pdf,doc,docx,ppt,pptx). Validación visual con `@error` | `feat(view): create profesor repositorio create view with file upload form` | [✅] |
| 4.3 | **`edit.blade.php`** — Formulario precargado: título, descripción. Checkbox o input file adicional para reemplazar archivo. Si se reemplaza, se elimina el anterior | `feat(view): create profesor repositorio edit view with metadata editing and file replacement` | [✅] |

---

### 🟣 FASE 5: VISTAS ESTUDIANTE

**Objetivo:** El estudiante consulta el repositorio.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 5.1 | **`index.blade.php`** — Grid de tarjetas con icono por tipo de archivo (PDF, Word, PPT), título, descripción, peso, fecha, botón "Descargar". Buscador. Sin botón Agregar | `feat(view): create estudiante repositorio index view with file cards and download` | [✅] |

---

### 🟤 FASE 6: RUTAS

**Objetivo:** Conectar URLs con controladores.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 6.1 | **Reemplazar closures en `web.php`** — Conectar rutas existentes a los nuevos controladores (profesor y estudiante) | `feat(routes): replace static repositorio route closures with controller-based routes` | [✅] |

**Rutas profesor** (dentro del grupo `profesor`):
```php
Route::resource('repositorio', RepositorioController::class)->except(['show']);
Route::get('repositorio/{repositorioArchivo}/download', [RepositorioController::class, 'download'])->name('repositorio.download');
```

**Rutas estudiante** (dentro del grupo `estudiante`):
```php
Route::get('repositorio', [RepositorioController::class, 'index'])->name('repositorio');
Route::get('repositorio/{repositorioArchivo}/download', [RepositorioController::class, 'download'])->name('repositorio.download');
```

---

### 🔴 FASE 7: PRUEBAS

**Objetivo:** Verificar que todo funcione correctamente.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 7.1 | **Test de rutas** — Verificar que las rutas devuelvan 200 con sus nombres correctos | `test: add repositorio route tests verifying 200 status and correct route names` | [✅] |
| 7.2 | **Test de subida de archivo** — Profesor puede subir un archivo PDF válido | `test: add file upload test ensuring profesor can upload valid PDF` | [✅] |
| 7.3 | **Test de validación** — Archivo inválido (.exe) es rechazado | `test: add file validation test rejecting invalid file types` | [✅] |
| 7.4 | **Test de eliminación** — Archivo se elimina de BD y del disco | `test: add file deletion test verifying both DB record and physical file removal` | [✅] |
| 7.5 | **Test de permisos** — Estudiante no puede acceder a rutas de gestión | `test: add permission test blocking estudiante from management routes with 403` | [✅] |
| 7.6 | **Test de descarga** — Estudiante y profesor pueden descargar archivos | `test: add download test ensuring both roles can download files` | [✅] |

---

### ⚪ FASE 8: EXTRAS (Post-MVP)

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 8.1 | **Categorías/Tags** — Agregar columna `categoria` para clasificar archivos (libros, guías, presentaciones, artículos) | `feat(db): add categoria column to repositorio_archivos for file classification` | [✅] |
| 8.2 | **Vista previa en navegador** — Visor inline de PDFs sin descargar | `feat(view): add browser-based PDF preview for supported file types` | [✅] |
| 8.3 | **Contador de descargas** — Columna `descargas` (integer) que se incrementa al descargar | `feat(db): add download counter to repositorio_archivos for popularity tracking` | [✅] |
| 8.4 | **Integración con OVA** — Incluir archivos del repositorio en el export HTML/SCORM (copiar a `assets/files/`) y como sección opcional en el OVA runtime | `feat(ova): integrate repositorio files into OVA standalone exports` | [✅] |
| 8.5 | **Paginación** — Paginación en listas de archivos (tanto profesor como estudiante) | — | ⏭️ |

---

## 📊 RESUMEN ESTADÍSTICO

| 📈 Métrica | 📌 Valor |
|:-----------|:--------:|
| **Total de pasos** | 20 (1 omitido) |
| **Fases obligatorias** | 7 |
| **Fase opcional** | 1 (Extras) |
| **Tablas nuevas** | 1 (repositorio_archivos) |
| **Modelos nuevos** | 1 (RepositorioArchivo) |
| **Controladores nuevos** | 2 (profesor + estudiante) |
| **Vistas nuevas** | 4 (3 profesor + 1 estudiante) |

---

## ✅ PROGRESO

**Progreso actual:** 20 de 20 pasos completados (100%)

```
████████████████████████████████████████████████ 100%
```

### Completado en esta iteración
- ✅ Migración `repositorio_archivos` ejecutada
- ✅ Modelo `RepositorioArchivo` con accessors (peso_formateado, icono)
- ✅ Relación `archivosRepositorio()` en `User`
- ✅ Controlador Profesor con CRUD completo + upload + download
- ✅ Controlador Estudiante con solo lectura + descarga
- ✅ Vista Profesor index (tabla, búsqueda, estadísticas)
- ✅ Vista Profesor create (formulario con subida de archivo)
- ✅ Vista Profesor edit (editar metadatos + reemplazar archivo)
- ✅ Vista Estudiante index (grid de tarjetas con descarga)
- ✅ Rutas actualizadas (profesor resource + estudiante read-only)
- ✅ Test de rutas (6 tests: existencia, nombres, vistas, controladores, sin closures)
- ✅ Test de subida (8 tests: PDF, DOCX, PPTX, tipo inválido, tamaño, required, permisos)
- ✅ Test de eliminación (4 tests: delete, disco, permisos, 404)
- ✅ Test de permisos (3 tests: 403 rutas gestión, acceso profesor, acceso read-only)
- ✅ Test de descarga (5 tests: profesor, estudiante, archivo inexistente, contador profesor, contador estudiante)
- ✅ Contador de descargas (migración `descargas`, incremento en `download()`, muestra en vistas)
- ✅ Integración OVA: sección "Materiales Complementarios" en runtime + export automático
- ✅ Test integración OVA (5 tests: runtime, visibilidad por profesor, ocultación sin archivos, estudiante, vista profesor)

---

## 📌 NOTAS

- El repositorio es **global** (no anidado por OVA) — aparece como opción independiente en el menú lateral del gestor
- Los archivos se almacenan en `storage/app/public/repositorio/{user_id}/` usando el disco `public` existente
- Solo se permiten: **pdf, doc, docx, ppt, pptx** (según lo acordado con el usuario)
- Tamaño máximo por archivo: **50MB**
- Seguir el patrón de `GlosarioController` para consistencia del código
- Las vistas deben usar los componentes UI existentes (`btn-primary`, `btn-secondary`, `btn-danger`, `btn-success`)
- No usar `migrate:fresh` — ejecutar migraciones individuales con `php artisan migrate`
- El archivo físico se elimina del disco cuando se elimina el registro o se reemplaza por uno nuevo
- En el formulario de edición se permite reemplazar el archivo (no solo editar metadatos)

## 📝 CONVENCIÓN DE COMMITS

Usar formato `tipo(alcance): descripción en inglés`:
| Tipo | Uso |
|------|-----|
| `feat(db)` | Migraciones nuevas |
| `feat(model)` | Modelos y relaciones Eloquent |
| `feat(controller)` | Controladores |
| `feat(view)` | Vistas Blade |
| `feat(routes)` | Rutas web |
| `test` | Tests PHPUnit |

Los commits deben ser descriptivos y en pasado (ej: `create`, `add`, `implement`).

---

*Documento creado para la tesis: "Objetos Virtuales de Aprendizaje como Apoyo a la Asignatura Comunicación de Datos (230-3454), de la Licenciatura en Informática de la Universidad de Oriente"*
