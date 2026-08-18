# 🗺️ ROADMAP FORO — Implementación del Foro Electrónico

> **Hoja de Ruta del Foro**
> Basado en lineamientos UDO 2014, sección 5.3.9, punto 9.3 "Comunicación Asincrónica"
>
> **Autora**: FRANCYS GARCÍA
> **Año**: 2026

---

## 📖 Propósito

Implementar el **Foro Electrónico** como herramienta de **Comunicación Asincrónica** para la plataforma OVA, permitiendo la interacción entre profesores y estudiantes a través de temas y respuestas, siguiendo los lineamientos de la Universidad de Oriente (2014).

### Referencia UDO

> *"3.1) Al elaborar un Foro electrónico debe contener:
a) Establecer reglas claras para la participación del foro.
b) Definir con claridad y exactitud el tipo, objetivo y temática del foro.
c) Establecer un moderador para el foro.
d) Plantear preguntas abiertas que propicien la discusión
e) Leer e incentivar a que los demás lean todas las participaciones del foro.
f) Velar para que las participaciones sean pertinentes, cuenten con argumentos y promuevan la continuidad de la discusión.
g) Monitorear que las participaciones no se salgan de la temática, ni atenten contra la integridad de los participantes.
h) Resumir, sintetizar e hilvanar las ideas generadas en el foro.
i) Revisar el foro constantemente para que no se acumulen muchos mensajes.
j) Cerrar el foro y presentar las conclusiones."*

---

## 📋 Roles vs Acciones

| Acción | Profesor | Estudiante |
|--------|:--------:|:----------:|
| Crear tema | ✅ | ✅ |
| Ver temas | ✅ | ✅ |
| Responder a cualquier tema | ✅ | ✅ |
| Editar **su propio** tema | ✅ | ✅ |
| Eliminar **su propio** tema | ✅ | ✅ |
| Cerrar **cualquier** tema | ✅ | ❌ |
| Eliminar **cualquier** respuesta | ✅ (moderación) | ❌ |
| Eliminar **su propia** respuesta | ✅ | ✅ |

---

## 📋 LISTA DE PASOS

### 🟢 FASE 1: BASE DE DATOS

**Objetivo:** Crear las tablas y modelos para almacenar temas, respuestas y configuración del foro.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 1.1 | **Migración `foro_temas`** — id, user_id (FK), ova_id (nullable FK), titulo, contenido, conclusion (nullable), cerrado (bool), timestamps | `feat(db): create foro_temas migration for forum threads` | [✅] |
| 1.2 | **Migración `foro_config`** — Tabla singleton con columna `reglas` (text). Una sola fila con las reglas globales del foro | `feat(db): create foro_config singleton table for global forum participation rules` | [✅] |
| 1.3 | **Migración `foro_respuestas`** — id, tema_id (FK), user_id (FK), contenido (text), timestamps | `feat(db): create foro_respuestas migration for forum reply chains linked to topics` | [✅] |
| 1.4 | **Modelo `ForoTema`** — $fillable, $casts (cerrado → boolean), relaciones: `user()`, `ova()`, `respuestas()` | `feat(model): create ForoTema model with relationships to user, ova, and replies` | [✅] |
| 1.5 | **Modelo `ForoRespuesta`** — $fillable, relaciones: `tema()`, `user()` | `feat(model): create ForoRespuesta model with polymorphic relationship to forum topics` | [✅] |
| 1.6 | **Modelo `ForoConfig`** — Singleton con método estático `reglas()` que retorna reglas o texto por defecto si no existen | `feat(model): create ForoConfig singleton model with default rules fallback method` | [✅] |
| 1.7 | **Relaciones en `User`** — `foroTemas()`, `foroRespuestas()` | `feat(model): add foroTemas and foroRespuestas hasMany relationships to User model` | [✅] |
| 1.8 | **Relación opcional en `Ova`** — `foroTemas()` (hasMany) | `feat(model): add foroTemas hasMany relationship to Ova model for optional forum filtering` | [✅] |

---

### 🔵 FASE 2: CONTROLADOR PROFESOR (CRUD + Moderación + Participación)

**Objetivo:** El profesor gestiona temas, modera y responde.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 2.1 | **ForoController (profesor)** — Crear controlador con todos los métodos (index, create, store, show, edit, update, destroy, storeRespuesta, cerrar, destroyRespuesta, config, updateConfig) | `feat(controller): create profesor ForoController with full CRUD, moderation, and forum config management` | [✅] |

**Métodos del controlador:**

| Método | Descripción | UDO |
|--------|-------------|:---:|
| `index()` | Lista todos los temas con conteo de respuestas y última actividad. Muestra las reglas del foro (desde ForoConfig) | a, e |
| `create()` | Formulario nuevo tema (título, contenido, ova_id opcional) | b |
| `store()` | Validar y guardar tema | |
| `show($tema)` | Ver tema completo + respuestas + formulario responder | e |
| `edit($tema)` | Formulario editar tema | |
| `update($tema)` | Validar y actualizar tema | |
| `destroy($tema)` | Eliminar tema y sus respuestas en cascada | |
| `storeRespuesta($tema, $request)` | Responder a cualquier tema (de estudiante o profesor) | d |
| `cerrar($tema)` | Marcar como cerrado + guardar conclusión | h, j |
| `destroyRespuesta($tema, $respuesta)` | Eliminar respuesta inapropiada (moderación) | f, g |
| `config()` | Vista para editar las reglas del foro | a |
| `updateConfig()` | Guardar las reglas editadas en `ForoConfig` | a |

---

### 🟡 FASE 3: CONTROLADOR ESTUDIANTE (Participación)

**Objetivo:** El estudiante participa en el foro.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 3.1 | **ForoController (estudiante)** — Crear controlador con métodos de participación, edición y eliminación propios | `feat(controller): create estudiante ForoController with topic participation, own-edit, and own-delete capabilities` | [✅] |

**Métodos del controlador:**

| Método | Descripción | UDO |
|--------|-------------|:---:|
| `index()` | Lista temas abiertos y cerrados (con indicador visual) | e |
| `create()` | Formulario nuevo tema (título, contenido, ova_id opcional) | d |
| `store()` | Crear nuevo tema (estudiante puede preguntar) | d |
| `show($tema)` | Ver tema + respuestas + formulario responder | e |
| `edit($tema)` | Formulario editar **su propio** tema (verifica auth) | |
| `update($tema)` | Actualizar **su propio** tema | |
| `destroy($tema)` | Eliminar **su propio** tema | |
| `storeRespuesta($tema)` | Responder a un tema existente | d |
| `destroyRespuesta($tema, $respuesta)` | Eliminar **su propia** respuesta (verifica auth) | |

---

### 🟠 FASE 4: VISTAS PROFESOR

**Objetivo:** Reemplazar los placeholders con vistas funcionales.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 4.1 | **`index.blade.php`** — Lista de temas con: título, autor, fecha, # respuestas, badge cerrado/abierto, última actividad, botón "Nuevo tema", acciones (editar, eliminar, cerrar). Banner con las reglas del foro al inicio | `feat(view): create profesor foro index view with topic listing, status badges, and rules banner` | [✅] |
| 4.2 | **`show.blade.php`** — Cabecera del tema (título, autor), respuestas anidadas (usuario, fecha, contenido, editar/eliminar si es propio), formulario "Escribir respuesta", botón "Cerrar tema" si es profesor, botón "Eliminar" en cada respuesta para moderación | `feat(view): create profesor foro show view with threaded replies, reply form, and moderation actions` | [✅] |
| 4.3 | **`create.blade.php`** — Formulario: título, contenido, OVA relacionado (select opcional) | `feat(view): create profesor foro create view with topic title, content, and optional ova selector` | [✅] |
| 4.4 | **`edit.blade.php`** — Formulario precargado para editar tema | `feat(view): create profesor foro edit view with preloaded form for topic updates` | [✅] |
| 4.5 | **`config.blade.php`** — Formulario para editar las reglas del foro: textarea con editor, botón "Guardar reglas" | `feat(view): create profesor foro config view with rich textarea for editing global forum rules` | [✅] |

---

### 🟣 FASE 5: VISTAS ESTUDIANTE

**Objetivo:** El estudiante interactúa con el foro.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 5.1 | **`index.blade.php`** — Lista de temas sin moderación. Badge "Cerrado". Indicador de respuestas. Botón "Nuevo tema". Banner con reglas del foro | `feat(view): create estudiante foro index view with topic list, closed badges, and rules display` | [✅] |
| 5.2 | **`show.blade.php`** — Tema + respuestas + formulario "Escribir respuesta". Si está cerrado, mostrar conclusión y ocultar formulario | `feat(view): create estudiante foro show view with reply form and closed-topic conclusion display` | [✅] |
| 5.3 | **`create.blade.php`** — Formulario simple: título, contenido, selección de OVA (opcional) | `feat(view): create estudiante foro create view for submitting new discussion topics` | [✅] |

---

### 🟤 FASE 6: RUTAS

**Objetivo:** Conectar URLs con controladores.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 6.1 | **Reemplazar closures en `web.php`** — Conectar rutas existentes a los nuevos controladores (profesor y estudiante) | `feat(routes): replace static forum route closures with controller-based routes for profesor and estudiante roles` | [✅] |

**Rutas profesor** (dentro del grupo `profesor`):
```php
Route::resource('foro', ForoController::class)->except(['show']);
Route::get('foro/{foroTema}', [ForoController::class, 'show'])->name('foro.show');
Route::post('foro/{foroTema}/respuestas', [ForoController::class, 'storeRespuesta'])->name('foro.respuestas.store');
Route::put('foro/{foroTema}/cerrar', [ForoController::class, 'cerrar'])->name('foro.cerrar');
Route::delete('foro/{foroTema}/respuestas/{respuesta}', [ForoController::class, 'destroyRespuesta'])->name('foro.respuestas.destroy');
Route::get('foro/config', [ForoController::class, 'config'])->name('foro.config');
Route::put('foro/config', [ForoController::class, 'updateConfig'])->name('foro.config.update');
```

**Rutas estudiante** (dentro del grupo `estudiante`):
```php
Route::get('foro', [ForoController::class, 'index'])->name('foro');
Route::get('foro/{foroTema}', [ForoController::class, 'show'])->name('foro.show');
Route::post('foro', [ForoController::class, 'store'])->name('foro.store');
Route::post('foro/{foroTema}/respuestas', [ForoController::class, 'storeRespuesta'])->name('foro.respuestas.store');
```

---

### 🔴 FASE 7: PRUEBAS

**Objetivo:** Verificar que todo funcione correctamente.

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 7.1 | **Test de rutas** — Verificar que las rutas devuelvan 200 con sus nombres correctos | `test: add forum route tests verifying 200 status and correct route names for all endpoints` | [✅] |
| 7.2 | **Test de creación de tema** — Profesor y estudiante pueden crear temas | `test: add forum topic creation tests for both profesor and estudiante roles` | [✅] |
| 7.3 | **Test de respuestas** — Usuario puede responder a un tema | `test: add forum reply submission tests ensuring users can respond to topics` | [✅] |
| 7.4 | **Test de cierre** — Solo profesor puede cerrar un tema | `test: add forum topic closure test verifying profesor-only close permission` | [✅] |
| 7.5 | **Test de moderación** — Solo profesor puede eliminar respuestas ajenas | `test: add forum moderation test ensuring only profesor can delete others replies` | [✅] |
| 7.6 | **Test de permisos** — Estudiante no puede acceder a rutas de moderación | `test: add forum permission test blocking estudiante from moderation routes with 403` | [✅] |

---

### ⚪ FASE 8: EXTRAS (Post-MVP)

| # | Paso | Commit Sugerido | Estado |
|:--:|------|-----------------|:------:|
| 8.1 | **Notificaciones** — Notificar al profesor cuando un estudiante crea tema o responde | `feat(notifications): add forum activity notifications for profesor when students post topics or replies` | [✅] |
| 8.2 | **Contador de no leídos** — Marcar temas con respuestas nuevas desde la última visita | — | ⏭️ |
| 8.3 | **Paginación** — Paginación en listas de temas | — | ⏭️ |
| 8.4 | **Foro por OVA** — Filtrar temas por OVA específico desde la vista del OVA | `feat(forum): add OVA-scoped forum filtering to display topics related to a specific learning object` | [✅] |

---

## 📊 RESUMEN ESTADÍSTICO

| 📈 Métrica | 📌 Valor |
|:-----------|:--------:|
| **Total de pasos** | 26 (2 omitidos) |
| **Fases obligatorias** | 7 |
| **Fase opcional** | 1 (Extras) |
| **Tablas nuevas** | 3 (foro_temas, foro_respuestas, foro_config) |
| **Modelos nuevos** | 3 (ForoTema, ForoRespuesta, ForoConfig) |
| **Controladores nuevos** | 2 (profesor + estudiante) |
| **Vistas nuevas** | 9 (5 profesor + 3 estudiante + 1 edit) |
| **Requisitos UDO cubiertos** | 10/10 (100%) |

---

## ✅ PROGRESO

**Progreso actual:** 27 de 27 pasos completados (100%) — 2 omitidos

```
████████████████████████████████████████ 100%
```

---

## 📌 NOTAS

- Seguir el patrón exacto de `GlosarioController`, `EnlaceWebController` y `ReferenciaController` para consistencia
- Usar convención de nombres del proyecto: `foroTema`, `foroRespuesta` para route-model binding
- Las vistas deben usar los componentes UI existentes (`btn-primary`, `btn-secondary`, `btn-danger`, `btn-success`)
- No usar `migrate:fresh` — ejecutar migraciones individuales con `php artisan migrate`
- Las reglas del foro (UDO a) van en `foro_config` (tabla singleton), NO en cada tema — aplican globalmente al foro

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
