# OVA Learning Platform

Plataforma educativa desarrollada con Laravel 12 para la gestión de Objetos Virtuales de Aprendizaje (OVAs).

## 📖 Descripción

Sistema web con tres roles de usuario:
- **Profesor**: Gestiona OVAs, lecciones, actividades interactivas y evalúa estudiantes
- **Estudiante**: Accede a OVAs asignadas, realiza actividades y evaluaciones
- **Administrador**: Gestiona usuarios, OVAs y reportes del sistema

## 👤 Autor

**FRANCYS GARCÍA**

## 🛠 Tech Stack

- **Backend**: Laravel 12, PHP 8.4, Jetstream + Livewire
- **Frontend**: Tailwind CSS v3, Vite, jQuery, DataTables
- **Base de datos**: MySQL 8 (producción), SQLite in-memory (tests)
- **H5P**: `packages/h5p/h5p-php-library-master/` mapeado como `H5P\`

## 🚀 Instalación

### Prerrequisitos
- PHP 8.4+
- Composer
- Node.js y npm
- MySQL 8 (o SQLite para desarrollo)

### Pasos

```bash
# 1. Clonar el repositorio
git clone <repo-url>
cd tesis

# 2. Instalar dependencias
composer install && npm install

# 3. Configurar entorno
cp .env.example .env
# Editar .env con credenciales de base de datos

# 4. Generar clave de aplicación
php artisan key:generate

# 5. Ejecutar migraciones y seeders
php artisan migrate --seed

# 6. Iniciar servidor de desarrollo
composer run dev
```

## 📝 Comandos Disponibles

```bash
composer run dev                  # Inicia: serve, queue, pail, vite (concurrently)
php artisan test                  # Ejecuta todas las pruebas (SQLite in-memory)
php artisan test --filter=Name    # Ejecuta una prueba específica
php artisan pint                  # Linting de código
npm run build                     # Build de producción
```

## 📁 Estructura del Proyecto

### Controladores
- `app/Http/Controllers/profesor/` - Funcionalidades del profesor
- `app/Http/Controllers/estudiante/` - Funcionalidades del estudiante
- `app/Http/Controllers/administrador/` - Funcionalidades del administrador

### Vistas
- `resources/views/profesor/` - Panel del profesor
- `resources/views/estudiante/` - Panel del estudiante
- `resources/views/admin/` - Panel del administrador
- `resources/views/components/actividades/` - Actividades interactivas (quiz, memoria, sopa-de-letras, dragdrop, crucigrama)

### OVA1 (Contenido demo)
- `resources/views/OVA1/` - Lecciones de demostración

## 🎨 Estándares de UI (Implementados)

- **Color primario**: `#6600FF` configurado en `tailwind.config.js`
- **Tipografía**: `Space Grotesk` (body), `Orbitron` (headings) vía Google Fonts
- **Layout**: Dashboard con sidebar fijo, header móvil responsivo
- **Componentes reutilizables**: `<x-dashboard.card>`, `<x-dashboard.stat>`, `<x-sidebar-link>`
- **DataTables**: Encabezados con colores `primary-600`, paginación personalizada
- **Formularios**: Inputs con `focus:ring-primary-500`, botones `btn-primary`, `btn-secondary`, `btn-danger`, `btn-success`

## 🧪 Testing

Las pruebas utilizan SQLite `:memory:` (ver `phpunit.xml`). No requiere MySQL para testing.

```bash
php artisan test
```

## ⚠️ Problemas Conocidos

- Los controladores usan directorios en minúsculas (non-PSR-4): `App\Http\Controllers\profesor\`
- `AppServiceProvider` está vacío (boot/register no hacen nada)
- Ruta `/inicio` y `/` ambas renderizan `inicio.blade.php`
- No hay workflows de CI (`.github/workflows/`)
- No se trackea `.env.example` (debe crearse desde `.env`)

## 🔧 Configuraciones Importantes

### Frontend Quirks
- **jQuery**: Aliased en `vite.config.js`, inicializado en `resources/js/app.js`
- **DataTables**: Importar `datatables.net-dt` (NO `jquery.dataTables`)
- **CSS**: `datatables.net-dt/css/dataTables.dataTables.min.css`

### Layout
`layouts/app.blade.php` usa `{{ $slot }}` (sintaxis de componente Blade). Usar siempre `<x-app-layout>` + contenido, NO `@extends('layouts.app')` + `@section('content')`.

## 📖 Documentación Adicional

Ver [AGENTS.md](AGENTS.md) para:
- Guías técnicas detalladas
- Problemas comunes y soluciones
- Convenciones del proyecto

## 📄 Licencia

MIT License

---

**Desarrollado por**: FRANCYS GARCÍA  
**Año**: 2026  
**Tesis**: Plataforma de Aprendizaje OVA con Actividades Interactivas
