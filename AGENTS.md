# AGENTS.md - OVA Learning Platform

Laravel 12 educational platform with three roles: Profesor, Estudiante, Administrador.

## Tech Stack

- **Backend**: Laravel 12, PHP 8.4, Jetstream + Livewire
- **Frontend**: Tailwind CSS v3, Vite, jQuery, DataTables
- **Database**: MySQL 8 (production), SQLite in-memory (tests)
- **H5P**: `packages/h5p/h5p-php-library-master/` mapped as `H5P\` namespace

## Commands

```bash
composer install && npm install   # setup
composer run dev                  # starts: serve, queue, pail, vite (concurrently)
php artisan test                  # run all tests (SQLite in-memory)
php artisan test --filter=Name    # single test
php artisan pint                  # lint
npm run build                     # production build
```

## Frontend Quirks

- **jQuery**: aliased in `vite.config.js`, initialized in `resources/js/app.js`
- **DataTables**: import `datatables.net-dt` (NOT `jquery.dataTables`)
- **CSS**: `datatables.net-dt/css/dataTables.dataTables.min.css`

## Architecture

- Controllers: `app/Http/Controllers/{profesor,estudiante,administrador}/` (lowercase dirs)
- Views: `resources/views/{profesor,estudiante,admin}/`
- Activities: `resources/views/components/actividades/` (quiz, memoria, sopa-de-letras, dragdrop, crucigrama)
- OVA1 content: `resources/views/OVA1/`

## Testing

Tests use SQLite `:memory:` (see `phpunit.xml`). No MySQL needed for tests.

## Known Issues

- Controller namespaces use lowercase directories (non-PSR-4 style): `App\Http\Controllers\profesor\`
- `AppServiceProvider` is empty (boot/register do nothing)
- Route `/inicio` and `/` both render `inicio.blade.php` (view exists)

## Missing

- No CI workflows (`.github/workflows/`)
- No `.env.example` tracked (must create from `.env`)

## ⚠️ CRITICAL RULES

- **Database safety**: NEVER run `migrate:fresh`, `migrate:fresh --seed`, or any destructive DB command without explicit user approval. Prefer surgical fixes (delete specific rows, update records) over dropping/recreating tables. This project has real data — treat it as production.
- **⚠️ migrate:fresh corruption risk**: MySQL can partially apply `migrate:fresh` — tables get created but migration entries don't register, leaving the DB in an inconsistent state. Columns can be missing while tables exist. This is why `migrate:fresh` is FORBIDDEN. If you need to add a column, use `Schema::table()` via tinker. If a migration is missing from the `migrations` table but its changes exist, register it manually with `DB::table('migrations')->insert([...])`.

## Common Pitfalls (learned the hard way)

- **Layout mismatch**: `layouts/app.blade.php` uses `{{ $slot }}` (Blade component syntax). Always use `<x-app-layout>` + content, NOT `@extends('layouts.app')` + `@section('content')`.
- **Guest pages crash**: `navigation-menu.blade.php` calls `Auth::user()->name` without `@auth` guard. Wrap user-dropdown blocks with `@auth` / `@endauth`.
- **MySQL connection errors**: Check `.env` has correct `DB_PORT` (commonly 3306, not 3307). If MySQL isn't running, switch to `DB_CONNECTION=sqlite` for dev.
- **⚠️ NEVER run `php artisan config:cache`**: It caches the database config (MySQL) and breaks tests — `RefreshDatabase`/`migrate` will connect to MySQL instead of SQLite `:memory:`, potentially destroying data. If already cached, run `php artisan config:clear` immediately.
- **Mail not sending**: `.env` uses `MAIL_MAILER=log` by default — emails go to `storage/logs/laravel.log`, not inbox. Use `bcrypt('password')` in tinker to reset passwords instead of email resets.

## UDO Lineamientos OVA

Referencia obligatoria para todo el diseño del OVA. Ver `docs/lineamientos-udo.md` (extracto del PDF oficial UDO 2014).

Puntos clave del instructivo:
- **5 componentes educativos**: intencionalidad, contenidos, actividades, motivación, orientaciones
- **Secuencia didáctica**: activación → desarrollo → cierre → evidencia
- **Estructura del OVA**: identificación → propósito → metodología → unidades de estudio → glosario → enlaces → referencias → créditos → recursos complementarios
- **Autoevaluaciones**: pre-test (conocimientos previos), por lección, post-test (evaluación final)
- **Colores por semestre**: ver paleta en `docs/lineamientos-udo.md`
- **Tipografía**: palo seco, 12pt, alto contraste. Ver sección Typography abajo.

## UI Standardization (implemented)

- **Color primary**: `#6600FF` configured in `tailwind.config.js` as `primary` color scale (50-900)
- **Typography**: `Space Grotesk` via `font-sans` class (single font for all UI, no Orbitron)
- **Layout**: Dashboard admin style with fixed sidebar (`app.blade.php`), responsive mobile header
- **Components**: Reusable `<x-dashboard.card>`, `<x-dashboard.stat>`, `<x-sidebar-link>`
- **DataTables**: Styled header in `primary-600`, pagination with primary colors, initialized via `resources/js/app.js`
- **Forms**: Standardized inputs with `focus:ring-primary-500`, buttons: `btn-primary` (primary-600), `btn-secondary`, `btn-danger`, `btn-success`
- **Sidebar nav**: Role-based (`estudiante`/`profesor`/`administrador`) with active state highlighting

## Button Standards (implemented in Fase 1.2)

### CSS classes (defined in `resources/css/app.css`)
| Class | Style |
|-------|-------|
| `btn-primary` | `bg-primary-600 text-white` — purple |
| `btn-secondary` | `bg-gray-100 text-gray-700` — gray |
| `btn-danger` | `bg-red-600 text-white` — red |
| `btn-success` | `bg-green-600 text-white` — green |

All `btn-*` include: `inline-flex items-center justify-center px-4 py-2.5 font-medium rounded-lg text-sm`

### Semantic color mapping
| Action | Class |
|--------|-------|
| **Crear, Agregar, Guardar, Buscar** | `btn-primary` |
| **Cancelar, Volver, Editar, Limpiar filtros** | `btn-secondary` |
| **Eliminar, Remover** | `btn-danger` |
| **Descargar, Ver completa, Acción final positiva** | `btn-success` |
| **Asignar** | `btn-info` |

**Rules:**
- `btn-success` is NEVER used for "Agregar/Crear" — those are always `btn-primary`.
- `btn-info` (blue) is specifically for **Asignar** actions only.

### Ghost pattern for table row actions
```
inline-flex items-center justify-center rounded font-semibold text-sm px-3 py-1
```
| Action | Color classes |
|--------|---------------|
| Ver | `text-primary-700 hover:bg-primary-200` |
| Editar | `text-gray-600 hover:bg-gray-200` |
| Cerrar | `text-amber-600 hover:bg-amber-200` |
| Eliminar | `text-red-700 hover:bg-red-200` |
| Asignar | `text-blue-700 hover:bg-blue-200` |
| Descargar | `text-green-700 hover:bg-green-200` |
| Vista Estudiante | `text-purple-700 hover:bg-purple-200` |

### Acciones por item en cards con texto extenso (Ghost pattern)

Si el contenedor es una card que incluye títulos, metadatos y párrafos de texto (como hilos de foro, comentarios o artículos de blog), la acción de "Ver más" o "Ver tema" debe ser ghost o un enlace estilizado, incluso si es la única acción. El botón sólido queda prohibido aquí para proteger la legibilidad del contenido.

### Size tiers
| Context | Override |
|---------|----------|
| Form submits / page actions | (none — CSS default `px-4 py-2.5`) |
| Table row actions | `text-sm px-3 py-1` |
| Dense tables (many action cols) | `text-xs px-2 py-1` |
| Sub-item JS add buttons (zonas, palabras) | `text-sm px-2 py-1` |
| JS remove/delete inline | `text-xs px-2 py-1` |
| Avoid `py-1.5` — use `py-1` or default only | — |
| Avoid `min-w-[*px]` hardcoded widths | — |

## Typography Standards (UDO Lineamientos 5.3.5)

- **Font family**: `Space Grotesk` — palo seco (sans-serif), única fuente para toda la UI y el OVA. Usar clase `font-sans`. Orbitron fue eliminado.
- **Interletrado (letter-spacing)**: Mínimo 2px. Space Grotesk incluye tracking nativo adecuado; usar `tracking-normal` por defecto y `tracking-wide`/`tracking-wider` solo para títulos o énfasis.
- **Contraste**: Texto principal del OVA encapsulado en `text-black` (#000000) sobre fondo blanco. Gestor/UI usa `text-gray-900` (#111827). Evitar `text-gray-500`/`text-gray-600` para contenido informativo.
- **Tamaño**: Texto principal a 12pt (~16px, `text-base`). UI (labels, botones, tablas, sidebar) puede usar `text-sm` (14px).
- **Párrafos**: Evitar mayúsculas sostenidas completas. Usar negrita (`font-semibold`/`font-bold`) o cursiva para énfasis.
- **Alineación**: Mantener uniformidad por sección. Texto alineado a la izquierda por defecto; centrado solo para títulos principales o branding.
- **Gestor body content**: 38 occurrences of `text-sm` changed to `text-base` across 19 gestor files (dashboards, OVAs, calificaciones, perfiles, import, vista-estudiante, show-encapsulado, lecciones). Auth pages excluded. Only body/descriptive text changed — labels, buttons, tables, sidebar, inputs kept at `text-sm`.
