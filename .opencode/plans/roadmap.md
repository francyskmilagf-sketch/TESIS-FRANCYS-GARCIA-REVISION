# 🗺️ Roadmap: Implementación de OVA - Transmisión de Datos

## 📋 Resumen Ejecutivo

Este documento detalla el plan completo para implementar un Objeto Virtual de Aprendizaje (OVA) para la materia **Transmisión de Datos** (5to semestre - UDI) en la plataforma Laravel existente.

### Objetivos Principales
1. ✅ Crear OVA funcional en versión web (online)
2. ✅ Implementar sistema de exportación a HTML autónomo (offline)
3. ✅ Respetar identidad visual institucional (color morado UDI)
4. ✅ Garantizar funcionamiento offline con sincronización posterior

### Stack Tecnológico Confirmado
- **Backend:** Laravel 12 + PHP 8.4
- **Frontend:** Tailwind CSS v3 + Blade + jQuery (existente)
- **Database:** MySQL 8 con 42 migraciones existentes
- **Componentes:** 5 actividades interactivas ya desarrolladas

---

## 📊 FASE 0: Análisis del Estado Actual

### ✅ Lo que YA EXISTE (No reinventar)

#### 0.1 Base de Datos (42 migraciones funcionando)

**Tablas Core del Sistema OVA:**

| Tabla | Propósito | Estado |
|-------|-----------|--------|
| `ovas` | Almacena objetos de aprendizaje | ✅ Funcional |
| `leccions` | Lecciones dentro de cada OVA | ✅ Funcional con JSON |
| `estudiante_ova` | Inscripción estudiantes-OVAs | ✅ Funcional |
| `estudiante_leccion` | Progreso por lección | ✅ Funcional |
| `autoevaluacions` | Evaluaciones finales | ✅ Funcional |
| `preguntas` + `opcions` | Banco de preguntas | ✅ Funcional |
| `actividades_refuerzo` | Actividades interactivas | ✅ Funcional |
| `guias` | Guías del módulo | ✅ Funcional |

**Tipos de Actividades Soportadas:**
1. ✅ Quiz (opción múltiple)
2. ✅ Sopa de letras
3. ✅ Memoria (parejas)
4. ✅ Drag & Drop
5. ✅ Crucigrama

#### 0.2 Componentes de Actividades (5 archivos listos)

**Ubicación:** `resources/views/components/actividades/`

```
components/actividades/
├── quiz.blade.php          # Quiz con retroalimentación
├── sopa-de-letras.blade.php # Sopa de letras interactiva
├── memoria.blade.php       # Juego de memoria
├── dragdrop.blade.php      # Arrastrar y soltar
└── crucigrama.blade.php    # Crucigrama dinámico
```

**Estado de los componentes:**
- ✅ **Funcionalidad:** Todas las actividades funcionan correctamente
- ⚠️ **Estilos:** Usan colores azules/indigo, necesitan cambio a morado
- ⚠️ **JavaScript:** Código inline en algunos, referencias externas en otros
- ⚠️ **Props:** Inconsistente uso de `@props()`

#### 0.3 Modelos Eloquent (Estructura lista)

**Principales modelos funcionando:**

```php
// Ova.php - Gestión de OVAs
- Relaciones: lecciones(), estudiantes(), guia()
- Método: progreso($user_id) calcula % de avance

// Leccion.php - Contenido de lecciones
- Campos JSON: bloques, refuerzo, autoevaluacion
- Relaciones: ova(), estudiantes(), actividadesRefuerzo()
- Casts automáticos para arrays JSON

// User.php - Gestión de usuarios
- Relaciones: ovas(), lecciones() (inscripciones)
- Método: nota($ova_id) - obtiene calificación
```

#### 0.4 Vistas Existentes

**Profesor (gestión):**
- ✅ `profesor/ova/index.blade.php` - Listado de OVAs
- ✅ `profesor/ova/show.blade.php` - Detalle de OVA
- ✅ `profesor/lecciones/` - Gestión completa de lecciones

**Estudiante (consumo):**
- ✅ `estudiante/ova/index.blade.php` - Mis OVAs
- ✅ `estudiante/ova/show.blade.php` - Ver OVA
- ✅ `components/leccion-contenido.blade.php` - Contenido dinámico

#### 0.5 Rutas Definidas (web.php)

```php
// OVA management
Route::resource('profesor/ova', OvaController::class);
Route::resource('profesor/ova.lecciones', LeccionController::class);

// Student access
Route::get('/estudiante/ovas', [EstudianteController::class, 'ovas']);
Route::get('/estudiante/ovas/{ova}', [EstudianteController::class, 'showOva']);
```

---

### ❌ Lo que FALTA o NECESITA MEJORAS

#### 0.6 Limitaciones Críticas Identificadas

**1. Sin sistema de roles (AGENTS.md menciona 3 roles)**
- No hay campo `role` en tabla users
- Sin distinción Profesor/Estudiante/Administrador en BD

**2. Modelo Ova incompleto (faltan campos)**
```php
// FALTAN estos campos en tabla ovas:
- semestre          // Para identificar 5to semestre
- materia           // "Comunicación de Datos"
- color_tema        // Morado UDI #7c3aed
- imagen_portada    // Portada del OVA
- estado            // draft/publicado/archivado
- orden             // Secuencia en el currículo
- tiempo_estimado   // Duración total estimada
```

**3. Modelo Leccion incompleto**
```php
// FALTAN campos importantes:
- orden             // Secuencia dentro del OVA (CRÍTICO)
- tiempo_estimado   // Minutos estimados
- requisitos        // JSON: lecciones previas requeridas
- tipo              // teoria/practica/evaluacion
- icono             // Icono representativo
```

**4. Sin tracking detallado de actividades**
- No hay tabla para guardar respuestas individuales
- No se registra tiempo por actividad
- No hay histórico de intentos

**5. Sin tema visual institucional**
- Componentes usan azul/indigo en lugar de morado
- No hay configuración centralizada de colores
- Estilos dispersos en múltiples archivos

**6. Sin sistema de exportación offline**
- No existe funcionalidad para exportar a HTML
- No hay empaquetado ZIP
- No hay Service Worker para modo offline

---

## 🎯 FASE 1: Preparación y Diseño Visual

### OBJETIVO
Configurar la base visual del OVA con el tema morado institucional y estructura de datos completa.

---

### Tarea 1.1: Extender Tablas de Base de Datos

**Descripción:**
Agregar campos faltantes a las tablas `ovas` y `leccions` mediante migraciones.

**Archivos a crear:**
```
database/migrations/2026_05_02_000001_add_institutional_fields_to_ovas_table.php
database/migrations/2026_05_02_000002_add_sequencing_to_leccions_table.php
database/migrations/2026_05_02_000003_create_estudiante_actividad_resultados_table.php
```

**Pasos detallados:**

1. **Crear migración para tabla ovas:**
```bash
php artisan make:migration add_institutional_fields_to_ovas_table --table=ovas
```

2. **Editar la migración creada:**
```php
<?php
// database/migrations/2026_05_02_000001_add_institutional_fields_to_ovas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ovas', function (Blueprint $table) {
            $table->string('semestre')->nullable()->after('descripcion');
            $table->string('materia')->nullable()->after('semestre');
            $table->string('color_tema')->default('#7c3aed')->after('materia');
            $table->string('imagen_portada')->nullable()->after('color_tema');
            $table->enum('estado', ['draft', 'publicado', 'archivado'])->default('draft')->after('imagen_portada');
            $table->integer('orden')->default(0)->after('estado');
            $table->integer('tiempo_estimado')->nullable()->comment('Minutos')->after('orden');
            $table->foreignId('autor_id')->nullable()->constrained('users')->after('tiempo_estimado');
        });
    }

    public function down(): void
    {
        Schema::table('ovas', function (Blueprint $table) {
            $table->dropColumn([
                'semestre', 'materia', 'color_tema', 'imagen_portada',
                'estado', 'orden', 'tiempo_estimado', 'autor_id'
            ]);
        });
    }
};
```

3. **Ejecutar migración:**
```bash
php artisan migrate
```

4. **Actualizar modelo Ova.php:**
```php
// app/Models/Ova.php

protected $fillable = [
    'numero_modulo',
    'titulo',
    'descripcion',
    'semestre',        // NUEVO
    'materia',         // NUEVO
    'color_tema',      // NUEVO
    'imagen_portada',  // NUEVO
    'estado',          // NUEVO
    'orden',           // NUEVO
    'tiempo_estimado', // NUEVO
    'autor_id',        // NUEVO
];

protected $casts = [
    'estado' => 'string',
];

// Relación al autor
public function autor()
{
    return $this->belongsTo(User::class, 'autor_id');
}
```

**Validación:**
```bash
php artisan migrate:status
# Debe mostrar la nueva migración como "Ran"

php artisan tinker
>>> App\Models\Ova::first()->fillable
# Debe incluir los nuevos campos
```

---

### Tarea 1.2: Configurar Tema Morado UDI en Tailwind

**Descripción:**
Extender la configuración de Tailwind para incluir colores institucionales del semestre (morado intenso).

**Archivos a modificar:**
```
tailwind.config.js
resources/css/ova-theme.css (nuevo)
```

**Pasos detallados:**

1. **Editar tailwind.config.js:**
```javascript
// tailwind.config.js

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            colors: {
                // Colores institucionales UDI - 5to semestre
                'udi-primary': {
                    DEFAULT: '#7c3aed',    // Violeta 600 (morado base)
                    50: '#f5f3ff',
                    100: '#ede9fe',
                    200: '#ddd6fe',
                    300: '#c4b5fd',
                    400: '#a78bfa',
                    500: '#8b5cf6',
                    600: '#7c3aed',    // Principal
                    700: '#6d28d9',
                    800: '#5b21b6',
                    900: '#4c1d95',
                },
                'udi-secondary': {
                    DEFAULT: '#9333ea',    // Púrpura 600
                    50: '#faf5ff',
                    100: '#f3e8ff',
                    200: '#e9d5ff',
                    300: '#d8b4fe',
                    400: '#c084fc',
                    500: '#a855f7',
                    600: '#9333ea',    // Secundario
                    700: '#7e22ce',
                    800: '#6b21a8',
                    900: '#581c87',
                },
                // Colores de semáforo para estados
                'udi-success': '#10b981',
                'udi-warning': '#f59e0b',
                'udi-error': '#ef4444',
            },
            fontFamily: {
                'udi': ['Inter', 'system-ui', 'sans-serif'],
            },
        },
    },

    plugins: [forms],
};
```

2. **Crear archivo CSS de tema:**
```css
/* resources/css/ova-theme.css */

/* Variables CSS para uso global */
:root {
    --udi-primary: #7c3aed;
    --udi-primary-hover: #6d28d9;
    --udi-secondary: #9333ea;
    --udi-success: #10b981;
    --udi-error: #ef4444;
    --udi-bg-light: #f5f3ff;
    --udi-bg-dark: #4c1d95;
}

/* Clases utilitarias del tema UDI */
.udi-gradient {
    background: linear-gradient(135deg, #7c3aed 0%, #9333ea 100%);
}

.udi-card {
    @apply bg-white rounded-xl shadow-lg border border-udi-primary-200;
}

.udi-btn-primary {
    @apply bg-udi-primary hover:bg-udi-primary-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-300;
}

.udi-btn-secondary {
    @apply bg-udi-secondary hover:bg-udi-secondary-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-300;
}

/* Estados de actividades */
.udi-correct {
    @apply bg-udi-success text-white border-udi-success;
}

.udi-incorrect {
    @apply bg-udi-error text-white border-udi-error;
}

.udi-selected {
    @apply bg-udi-primary-200 border-udi-primary;
}

/* Animaciones */
@keyframes udi-pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

.udi-pulse {
    animation: udi-pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
```

3. **Importar tema en app.css:**
```css
/* resources/css/app.css */

@import 'ova-theme.css';  /* Agregar esta línea al inicio */

@tailwind base;
@tailwind components;
@tailwind utilities;

/* ... resto del archivo ... */
```

4. **Recompilar assets:**
```bash
npm run build
```

**Validación:**
- Abrir cualquier vista y verificar que las clases `bg-udi-primary` funcionen
- Verificar que no haya errores en consola del navegador

---

### Tarea 1.3: Crear Layout Maestro para OVA

**Descripción:**
Crear un layout específico para OVAs que sea independiente del layout principal de Laravel (sin navegación de Jetstream).

**Archivos a crear:**
```
resources/views/layouts/ova.blade.php
resources/views/components/ova/navbar.blade.php
resources/views/components/ova/sidebar.blade.php
resources/views/components/ova/footer.blade.php
resources/views/components/ova/progress-bar.blade.php
```

**Pasos detallados:**

1. **Crear layout principal OVA:**
```blade
{{-- resources/views/layouts/ova.blade.php --}}

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'OVA - Transmisión de Datos') | UDI</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Estilos específicos de OVA -->
    <style>
        /* Asegurar que el OVA ocupe toda la pantalla */
        .ova-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Scrollbar personalizada morada */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f5f3ff;
        }
        ::-webkit-scrollbar-thumb {
            background: #7c3aed;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #6d28d9;
        }
    </style>
    
    @stack('styles')
</head>
<body class="font-udi bg-gray-50">
    <div class="ova-container">
        {{-- Navbar del OVA --}}
        <x-ova.navbar :ova="$ova ?? null" />
        
        {{-- Contenido principal con sidebar --}}
        <div class="flex flex-1 overflow-hidden">
            {{-- Sidebar de navegación de lecciones --}}
            @if(isset($ova) && $ova)
                <x-ova.sidebar :ova="$ova" :leccion-actual="$leccion ?? null" />
            @endif
            
            {{-- Área de contenido --}}
            <main class="flex-1 overflow-y-auto p-6">
                <div class="max-w-5xl mx-auto">
                    {{-- Barra de progreso --}}
                    @if(isset($progreso))
                        <x-ova.progress-bar :progreso="$progreso" />
                    @endif
                    
                    {{-- Contenido de la página --}}
                    @yield('content')
                </div>
            </main>
        </div>
        
        {{-- Footer del OVA --}}
        <x-ova.footer :ova="$ova ?? null" />
    </div>
    
    @stack('scripts')
</body>
</html>
```

2. **Crear componente Navbar:**
```blade
{{-- resources/views/components/ova/navbar.blade.php --}}

@props(['ova' => null])

<nav class="bg-udi-gradient text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            {{-- Logo y título --}}
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                    <span class="text-2xl font-bold">UDI</span>
                </div>
                <div class="hidden md:block">
                    <div class="flex items-baseline space-x-2">
                        <span class="text-sm opacity-80">5to Semestre</span>
                        <span class="text-xs">|</span>
                        <span class="font-semibold">{{ $ova?->materia ?? 'Transmisión de Datos' }}</span>
                    </div>
                </div>
            </div>
            
            {{-- Información del OVA --}}
            @if($ova)
                <div class="flex items-center space-x-4">
                    <h1 class="text-lg font-semibold truncate max-w-md">
                        {{ $ova->titulo }}
                    </h1>
                    @if($ova->imagen_portada)
                        <img src="{{ asset('storage/' . $ova->imagen_portada) }}" 
                             alt="Portada" 
                             class="h-10 w-10 rounded-full object-cover border-2 border-white">
                    @endif
                </div>
            @endif
            
            {{-- Acciones --}}
            <div class="flex items-center space-x-3">
                <button onclick="toggleFullscreen()" 
                        class="p-2 rounded-lg hover:bg-white/20 transition"
                        title="Pantalla completa">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                    </svg>
                </button>
                <a href="{{ route('estudiante.dashboard') }}" 
                   class="p-2 rounded-lg hover:bg-white/20 transition"
                   title="Volver al dashboard">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
function toggleFullscreen() {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen();
    } else {
        document.exitFullscreen();
    }
}
</script>
```

3. **Crear componente Sidebar:**
```blade
{{-- resources/views/components/ova/sidebar.blade.php --}}

@props(['ova', 'leccionActual' => null])

<aside class="w-80 bg-white shadow-xl overflow-y-auto hidden lg:block">
    <div class="p-4">
        {{-- Header del menú --}}
        <div class="mb-4 pb-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Contenido del Módulo</h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ $ova->lecciones->count() }} lecciones
            </p>
        </div>
        
        {{-- Lista de lecciones --}}
        <nav class="space-y-2">
            @foreach($ova->lecciones()->orderBy('orden', 'asc')->get() as $index => $leccion)
                @php
                    $esActual = $leccionActual && $leccionActual->id === $leccion->id;
                    $completada = auth()->user()->lecciones->contains($leccion->id);
                    $progresoLeccion = $completada ? 100 : 0;
                @endphp
                
                <a href="{{ route('estudiante.leccion.show', $leccion) }}"
                   class="block p-3 rounded-lg transition-colors duration-200
                          {{ $esActual ? 'bg-udi-primary-100 border-l-4 border-udi-primary' : 'hover:bg-gray-50' }}
                          {{ $completada ? 'opacity-75' : '' }}">
                    <div class="flex items-start space-x-3">
                        {{-- Número/Estado --}}
                        <div class="flex-shrink-0">
                            @if($completada)
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-udi-success text-white text-sm">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                            @else
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full 
                                           {{ $esActual ? 'bg-udi-primary text-white' : 'bg-gray-200 text-gray-600' }} text-sm font-semibold">
                                    {{ $index + 1 }}
                                </span>
                            @endif
                        </div>
                        
                        {{-- Información --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">
                                {{ $leccion->titulo }}
                            </p>
                            @if($leccion->tiempo_estimado)
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $leccion->tiempo_estimado }} min
                                </p>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </nav>
        
        {{-- Guía del módulo --}}
        @if($ova->guia)
            <div class="mt-6 pt-4 border-t border-gray-200">
                <a href="{{ route('estudiante.ova.guia.show', $ova) }}"
                   class="flex items-center space-x-2 text-udi-primary hover:text-udi-primary-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span class="text-sm font-medium">Guía del Módulo</span>
                </a>
            </div>
        @endif
    </div>
</aside>
```

4. **Crear componente Progress Bar:**
```blade
{{-- resources/views/components/ova/progress-bar.blade.php --}}

@props(['progreso' => 0])

<div class="mb-6 bg-white rounded-lg shadow p-4">
    <div class="flex justify-between items-center mb-2">
        <span class="text-sm font-medium text-gray-700">Tu progreso</span>
        <span class="text-sm font-bold text-udi-primary">{{ $progreso }}%</span>
    </div>
    <div class="w-full bg-gray-200 rounded-full h-2.5">
        <div class="bg-udi-primary h-2.5 rounded-full transition-all duration-500" 
             style="width: {{ $progreso }}%"></div>
    </div>
</div>
```

5. **Crear componente Footer:**
```blade
{{-- resources/views/components/ova/footer.blade.php --}}

@props(['ova' => null])

<footer class="bg-white border-t border-gray-200 py-4">
    <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
        <div class="text-sm text-gray-500">
            © {{ date('Y') }} Universidad de Investigación y Desarrollo (UDI)
        </div>
        <div class="flex items-center space-x-4">
            @if($ova)
                <span class="text-sm text-gray-600">
                    Módulo {{ $ova->numero_modulo }} | {{ $ova->materia }}
                </span>
            @endif
            <span class="px-2 py-1 bg-udi-primary-100 text-udi-primary text-xs rounded-full">
                5to Semestre
            </span>
        </div>
    </div>
</footer>
```

**Validación:**
```bash
# Verificar que los componentes existan
ls -la resources/views/components/ova/

# Verificar que el layout existe
ls -la resources/views/layouts/ova.blade.php
```

---

### Tarea 1.4: Adaptar Componentes de Actividades al Tema Morado

**Descripción:**
Modificar los 5 componentes de actividades existentes para usar el tema morado UDI en lugar de colores azules/indigo.

**Archivos a modificar:**
```
resources/views/components/actividades/quiz.blade.php
resources/views/components/actividades/sopa-de-letras.blade.php
resources/views/components/actividades/memoria.blade.php
resources/views/components/actividades/dragdrop.blade.php
resources/views/components/actividades/crucigrama.blade.php
```

**Cambios requeridos por componente:**

**1. Quiz Component:**
```php
// REEMPLAZAR esto:
class="bg-indigo-600 hover:bg-indigo-700"
class="text-indigo-600"

// CON esto:
class="bg-udi-primary hover:bg-udi-primary-700"
class="text-udi-primary"
```

**2. Sopa de letras:**
```css
/* REEMPLAZAR esto: */
background-color: #2196f3;
background-color: #4CAF50;

/* CON esto: */
background-color: #7c3aed; /* udi-primary */
background-color: #10b981; /* success (mantener verde) */
```

**3. Similar para todos los componentes...**

**Script de reemplazo masivo (opcional):**
```bash
# Crear script de reemplazo
cat > replace-colors.sh << 'EOF'
#!/bin/bash
# Reemplazar colores antiguos por tema UDI

find resources/views/components/actividades -name "*.blade.php" -exec sed -i \
    -e 's/indigo-600/udi-primary/g' \
    -e 's/indigo-700/udi-primary-700/g' \
    -e 's/indigo-500/udi-primary-500/g' \
    -e 's/blue-500/udi-primary/g' \
    -e 's/#2196f3/#7c3aed/g' \
    -e 's/#0d47a1/#6d28d9/g' \
    {} \;

echo "Colores reemplazados exitosamente"
EOF

chmod +x replace-colors.sh
./replace-colors.sh
```

**Validación:**
- Abrir cada actividad en el navegador
- Verificar que los botones y elementos principales sean morados (#7c3aed)
- Confirmar que no queden elementos azules

---

## 📝 FASE 2: Contenido y Estructura de Datos

### OBJETIVO
Crear el contenido específico del OVA de Transmisión de Datos con 3 lecciones iniciales.

---

### Tarea 2.1: Crear Seeder para OVA de Transmisión de Datos

**Descripción:**
Crear un seeder que genere el OVA completo con sus 3 lecciones iniciales.

**Archivos a crear:**
```
database/seeders/TransmisionDatosOVASeeder.php
```

**Pasos detallados:**

1. **Crear el seeder:**
```bash
php artisan make:seeder TransmisionDatosOVASeeder
```

2. **Implementar contenido:**
```php
<?php
// database/seeders/TransmisionDatosOVASeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ova;
use App\Models\Leccion;
use App\Models\User;

class TransmisionDatosOVASeeder extends Seeder
{
    public function run(): void
    {
        // Buscar o crear profesor autor
        $profesor = User::firstOrCreate(
            ['email' => 'profesor@udi.edu.co'],
            [
                'name' => 'Profesor Demo',
                'password' => bcrypt('password')
            ]
        );

        // 1. Crear el OVA
        $ova = Ova::create([
            'numero_modulo' => 1,
            'titulo' => 'Fundamentos de Transmisión de Datos',
            'descripcion' => 'OVA completo sobre redes, tipos de transmisión y fundamentos de comunicación de datos para el 5to semestre de Ingeniería de Sistemas.',
            'semestre' => '5to',
            'materia' => 'Comunicación de Datos',
            'color_tema' => '#7c3aed',
            'estado' => 'publicado',
            'orden' => 1,
            'tiempo_estimado' => 180, // 3 horas total
            'autor_id' => $profesor->id,
        ]);

        // 2. Crear Lección 1: Introducción a Redes
        $leccion1 = Leccion::create([
            'ova_id' => $ova->id,
            'titulo' => 'Lección 1: Introducción a las Redes de Computadoras',
            'objetivo' => "Al finalizar esta lección, el estudiante será capaz de:\n\n• Definir qué es una red de computadoras\n• Identificar los componentes básicos de una red\n• Clasificar redes según su alcance (LAN, MAN, WAN)\n• Reconocer la importancia de las redes en la actualidad",
            'introduccion' => 'Las redes de computadoras han revolucionado la forma en que comunicamos, trabajamos y vivimos...',
            'orden' => 1,
            'tiempo_estimado' => 45,
            'bloques' => json_encode([
                [
                    'tipo' => 'contenido',
                    'titulo' => '¿Qué es una Red?',
                    'contenido' => "Una red de computadoras es un conjunto de dispositivos (computadoras, servidores, dispositivos móviles) interconectados entre sí para compartir recursos e información.\n\nLas redes pueden clasificarse según:\n• **Alcance geográfico**: LAN, MAN, WAN, GAN\n• **Topología**: Estrella, Bus, Anillo, Malla\n• **Medio de transmisión**: Cableadas (par trenzado, fibra óptica) o Inalámbricas (WiFi, Bluetooth)"
                ],
                [
                    'tipo' => 'actividad',
                    'actividad_tipo' => 'quiz',
                    'titulo' => 'Autoevaluación: Tipos de Redes',
                    'descripcion' => 'Demuestra lo aprendido sobre clasificación de redes'
                ],
                [
                    'tipo' => 'actividad',
                    'actividad_tipo' => 'sopa_letras',
                    'titulo' => 'Actividad de Refuerzo: Términos Clave',
                    'descripcion' => 'Encuentra los términos fundamentales sobre redes'
                ]
            ]),
        ]);

        // 3. Crear Lección 2: Medios de Transmisión
        $leccion2 = Leccion::create([
            'ova_id' => $ova->id,
            'titulo' => 'Lección 2: Medios de Transmisión',
            'objetivo' => "Al finalizar esta lección, el estudiante será capaz de:\n\n• Diferenciar medios guiados y no guiados\n• Identificar tipos de cables (UTP, STP, Fibra Óptica)\n• Comparar velocidades y capacidades de transmisión\n• Seleccionar el medio adecuado según el escenario",
            'introduccion' => 'Los medios de transmisión son el canal físico o inalámbrico por el cual viajan los datos...',
            'orden' => 2,
            'tiempo_estimado' => 60,
            'bloques' => json_encode([
                [
                    'tipo' => 'contenido',
                    'titulo' => 'Medios Guiados',
                    'contenido' => "Los medios guiados utilizan cables físicos para transmitir datos...\n\n**Cable UTP (Unshielded Twisted Pair)**: El más común, usado en redes Ethernet. Categorías: Cat 5e, Cat 6, Cat 6a, Cat 7.\n\n**Cable STP (Shielded Twisted Pair)**: Similar al UTP pero con blindaje contra interferencias.\n\n**Fibra Óptica**: Transmite datos como pulsos de luz. Alta velocidad y largas distancias. Tipos: monomodo y multimodo."
                ],
                [
                    'tipo' => 'contenido',
                    'titulo' => 'Medios No Guiados',
                    'contenido' => "Transmisión sin cables físicos...\n\n**WiFi (IEEE 802.11)**: Estándar inalámbrico más común. Versiones: 802.11a/b/g/n/ac/ax (WiFi 6).\n\n**Bluetooth**: Corto alcance, bajo consumo. Ideal para dispositivos personales.\n\n**Microondas**: Enlaces punto a punto de larga distancia."
                ],
                [
                    'tipo' => 'actividad',
                    'actividad_tipo' => 'dragdrop',
                    'titulo' => 'Clasificación de Medios',
                    'descripcion' => 'Arrastra cada medio a su categoría correspondiente'
                ]
            ]),
        ]);

        // 4. Crear Lección 3: Topologías de Red
        $leccion3 = Leccion::create([
            'ova_id' => $ova->id,
            'titulo' => 'Lección 3: Topologías de Red',
            'objetivo' => "Al finalizar esta lección, el estudiante será capaz de:\n\n• Identificar diferentes topologías de red\n• Comparar ventajas y desventajas de cada topología\n• Diseñar una red según requerimientos específicos\n• Comprender la topología en práctica (moderna)",
            'introduccion' => 'La topología de red define cómo están conectados física o lógicamente los dispositivos...',
            'orden' => 3,
            'tiempo_estimado' => 75,
            'bloques' => json_encode([
                [
                    'tipo' => 'contenido',
                    'titulo' => 'Topologías Físicas',
                    'contenido' => "**Topología Bus**: Todos los dispositivos conectados a un cable central (backbone). Obsoleta hoy en día.\n\n**Topología Estrella**: Todos conectados a un punto central (switch). La más común actualmente.\n\n**Topología Anillo**: Cada dispositivo conectado a dos vecinos formando un círculo. Usada en redes Token Ring (obsoleta).\n\n**Topología Malla**: Cada dispositivo conectado a múltiples otros. Muy redundante, usada en redes backbone."
                ],
                [
                    'tipo' => 'actividad',
                    'actividad_tipo' => 'memoria',
                    'titulo' => 'Emparejamiento: Topologías',
                    'descripcion' => 'Relaciona cada topología con sus características'
                ],
                [
                    'tipo' => 'actividad',
                    'actividad_tipo' => 'crucigrama',
                    'titulo' => 'Crucigrama: Conceptos de Topología',
                    'descripcion' => 'Completa el crucigrama con los términos aprendidos'
                ]
            ]),
        ]);

        // 5. Crear autoevaluación final del OVA
        $ova->lecciones()->first()->autoevaluacionRelacion()->create([
            'titulo' => 'Evaluación Final: Fundamentos de Transmisión de Datos',
        ]);

        $this->command->info('OVA de Transmisión de Datos creado exitosamente!');
        $this->command->info("ID del OVA: {$ova->id}");
        $this->command->info("Lecciones creadas: {$ova->lecciones()->count()}");
    }
}
```

3. **Ejecutar el seeder:**
```bash
php artisan db:seed --class=TransmisionDatosOVASeeder
```

**Validación:**
```bash
php artisan tinker
>>> App\Models\Ova::where('materia', 'Comunicación de Datos')->first()
# Debe mostrar el OVA creado

>>> App\Models\Ova::where('materia', 'Comunicación de Datos')->first()->lecciones()->count()
# Debe retornar 3
```

---

### Tarea 2.2: Crear Vista de Consumo del OVA para Estudiantes

**Descripción:**
Crear la vista principal que los estudiantes usarán para navegar el OVA con el nuevo layout.

**Archivos a crear:**
```
resources/views/estudiante/ova/ver.blade.php (nueva)
resources/views/estudiante/leccion/ver.blade.php (nueva)
```

**Pasos detallados:**

1. **Crear vista del OVA:**
```blade
{{-- resources/views/estudiante/ova/ver.blade.php --}}

@extends('layouts.ova')

@section('title', $ova->titulo)

@section('content')
    {{-- Header del OVA --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
        @if($ova->imagen_portada)
            <div class="h-48 bg-cover bg-center" 
                 style="background-image: url('{{ asset('storage/' . $ova->imagen_portada) }}')">
                <div class="h-full bg-gradient-to-t from-black/60 to-transparent flex items-end">
                    <div class="p-6">
                        <h1 class="text-3xl font-bold text-white">{{ $ova->titulo }}</h1>
                        <p class="text-white/90 mt-2">Módulo {{ $ova->numero_modulo }}</p>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-udi-gradient p-6">
                <h1 class="text-3xl font-bold text-white">{{ $ova->titulo }}</h1>
                <p class="text-white/90 mt-2">Módulo {{ $ova->numero_modulo }}</p>
            </div>
        @endif
        
        <div class="p-6">
            <p class="text-gray-700 text-lg leading-relaxed">{{ $ova->descripcion }}</p>
            
            <div class="mt-4 flex flex-wrap gap-4 text-sm text-gray-600">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-1 text-udi-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $ova->tiempo_estimado }} minutos estimados
                </span>
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-1 text-udi-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    {{ $ova->lecciones->count() }} lecciones
                </span>
            </div>
        </div>
    </div>

    {{-- Objetivos del OVA --}}
    <div class="bg-udi-primary-50 border-l-4 border-udi-primary rounded-lg p-6 mb-6">
        <h2 class="text-xl font-semibold text-udi-primary-800 mb-3">Objetivos de Aprendizaje</h2>
        <p class="text-gray-700">Al completar este módulo, serás capaz de comprender los fundamentos de transmisión de datos, identificar diferentes tipos de redes y seleccionar el medio de transmisión adecuado según el contexto.</p>
    </div>

    {{-- Botón para comenzar --}}
    <div class="text-center py-8">
        <a href="{{ route('estudiante.leccion.ver', $ova->lecciones->first()) }}" 
           class="udi-btn-primary text-xl inline-flex items-center space-x-2">
            <span>Comenzar Módulo</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </a>
    </div>
@endsection
```

2. **Crear vista de lección:**
```blade
{{-- resources/views/estudiante/leccion/ver.blade.php --}}

@extends('layouts.ova')

@section('title', $leccion->titulo)

@section('content')
    {{-- Navegación entre lecciones --}}
    <div class="flex justify-between items-center mb-6">
        @if($leccionAnterior)
            <a href="{{ route('estudiante.leccion.ver', $leccionAnterior) }}" 
               class="flex items-center text-udi-primary hover:text-udi-primary-700">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Anterior
            </a>
        @else
            <span></span>
        @endif
        
        <span class="text-gray-500">Lección {{ $leccion->orden }} de {{ $totalLecciones }}</span>
        
        @if($leccionSiguiente)
            <a href="{{ route('estudiante.leccion.ver', $leccionSiguiente) }}" 
               class="flex items-center text-udi-primary hover:text-udi-primary-700">
                Siguiente
                <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @else
            <button onclick="completarOva()" 
                    class="udi-btn-secondary">
                Finalizar Módulo
            </button>
        @endif
    </div>

    {{-- Contenido de la lección --}}
    <article class="space-y-6">
        {{-- Título y metadatos --}}
        <header>
            <h1 class="text-3xl font-bold text-gray-900">{{ $leccion->titulo }}</h1>
            @if($leccion->tiempo_estimado)
                <p class="text-gray-500 mt-2 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Tiempo estimado: {{ $leccion->tiempo_estimado }} minutos
                </p>
            @endif
        </header>

        {{-- Objetivos --}}
        @if($leccion->objetivo)
            <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-lg p-6">
                <h2 class="text-lg font-semibold text-yellow-800 mb-2">Objetivos de esta lección</h2>
                <div class="text-gray-700 whitespace-pre-line">{{ $leccion->objetivo }}</div>
            </div>
        @endif

        {{-- Introducción --}}
        @if($leccion->introduccion)
            <div class="prose max-w-none">
                <p class="text-gray-700 text-lg leading-relaxed">{{ $leccion->introduccion }}</p>
            </div>
        @endif

        {{-- Bloques de contenido dinámico --}}
        @if(!empty($leccion->bloques) && is_array($leccion->bloques))
            @foreach($leccion->bloques as $bloque)
                @if($bloque['tipo'] === 'contenido')
                    <section class="bg-white rounded-xl shadow-md p-6">
                        @if(isset($bloque['titulo']))
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">{{ $bloque['titulo'] }}</h2>
                        @endif
                        <div class="prose max-w-none text-gray-700">
                            {!! nl2br(e($bloque['contenido'])) !!}
                        </div>
                    </section>
                    
                @elseif($bloque['tipo'] === 'actividad')
                    <section class="bg-udi-primary-50 rounded-xl shadow-md p-6 border-2 border-udi-primary-200">
                        <div class="flex items-center mb-4">
                            <span class="bg-udi-primary text-white px-3 py-1 rounded-full text-sm font-semibold mr-3">
                                Actividad
                            </span>
                            @if(isset($bloque['titulo']))
                                <h2 class="text-xl font-semibold text-gray-800">{{ $bloque['titulo'] }}</h2>
                            @endif
                        </div>
                        @if(isset($bloque['descripcion']))
                            <p class="text-gray-600 mb-4">{{ $bloque['descripcion'] }}</p>
                        @endif
                        
                        {{-- Aquí se cargaría la actividad específica --}}
                        <div class="bg-white rounded-lg p-4">
                            @if(isset($bloque['actividad_tipo']))
                                <p class="text-center text-gray-500">
                                    [Actividad {{ $bloque['actividad_tipo'] }} se cargará aquí]
                                </p>
                            @endif
                        </div>
                    </section>
                @endif
            @endforeach
        @endif
    </article>

    {{-- Navegación inferior --}}
    <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
        @if($leccionAnterior)
            <a href="{{ route('estudiante.leccion.ver', $leccionAnterior) }}" 
               class="udi-btn-secondary">
                ← Lección Anterior
            </a>
        @else
            <span></span>
        @endif
        
        @if($leccionSiguiente)
            <a href="{{ route('estudiante.leccion.ver', $leccionSiguiente) }}" 
               class="udi-btn-primary">
                Siguiente Lección →
            </a>
        @else
            <button onclick="completarOva()" 
                    class="udi-btn-primary">
                Completar Módulo ✓
            </button>
        @endif
    </div>
@endsection

@push('scripts')
<script>
function completarOva() {
    if(confirm('¿Has completado todas las lecciones del módulo?')) {
        // Enviar formulario de completado
        fetch('{{ route("alumno.ova.completar", $ova) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            alert('¡Felicitaciones! Has completado el módulo.');
            window.location.href = '{{ route("estudiante.dashboard") }}';
        });
    }
}
</script>
@endpush
```

3. **Actualizar controlador:**
```php
// app/Http/Controllers/Estudiante/EstudianteController.php

public function showOva(Ova $ova)
{
    $ova->load(['lecciones' => function($query) {
        $query->orderBy('orden', 'asc');
    }]);
    
    return view('estudiante.ova.ver', compact('ova'));
}

public function showLeccion(Leccion $leccion)
{
    $leccion->load('ova.lecciones');
    
    $ova = $leccion->ova;
    $leccionAnterior = $ova->lecciones()
        ->where('orden', '<', $leccion->orden)
        ->orderBy('orden', 'desc')
        ->first();
    
    $leccionSiguiente = $ova->lecciones()
        ->where('orden', '>', $leccion->orden)
        ->orderBy('orden', 'asc')
        ->first();
    
    $totalLecciones = $ova->lecciones->count();
    
    return view('estudiante.leccion.ver', compact(
        'leccion', 'ova', 'leccionAnterior', 'leccionSiguiente', 'totalLecciones'
    ));
}
```

4. **Actualizar rutas:**
```php
// routes/web.php

Route::get('/estudiante/ovas/{ova}/ver', [EstudianteController::class, 'showOva'])
    ->name('estudiante.ova.ver');

Route::get('/estudiante/lecciones/{leccion}/ver', [EstudianteController::class, 'showLeccion'])
    ->name('estudiante.leccion.ver');
```

**Validación:**
```bash
# Verificar que las vistas existan
ls -la resources/views/estudiante/ova/ver.blade.php
ls -la resources/views/estudiante/leccion/ver.blade.php

# Verificar rutas
php artisan route:list | grep estudiante
```

---

## 🎮 FASE 3: Integración de Actividades

### OBJETIVO
Conectar las actividades interactivas existentes con el sistema de lecciones dinámicas.

---

### Tarea 3.1: Crear Sistema de Renderizado de Actividades

**Descripción:**
Crear un sistema que renderice automáticamente las actividades según el tipo definido en los bloques de la lección.

**Archivos a crear/modificar:**
```
app/Helpers/OvaHelper.php (nuevo)
resources/views/components/ova/actividad-renderer.blade.php (nuevo)
```

**Pasos detallados:**

1. **Crear helper para actividades:**
```php
<?php
// app/Helpers/OvaHelper.php

namespace App\Helpers;

use App\Models\Leccion;
use App\Models\Actividades\ActividadRefuerzo;

class OvaHelper
{
    /**
     * Obtiene o crea una actividad para un bloque específico
     */
    public static function obtenerActividad(Leccion $leccion, array $bloque, int $index): ?ActividadRefuerzo
    {
        if (!isset($bloque['actividad_tipo'])) {
            return null;
        }

        // Buscar actividad existente por título y tipo
        $actividad = ActividadRefuerzo::where('leccion_id', $leccion->id)
            ->where('subtipo', $bloque['actividad_tipo'])
            ->where('titulo', $bloque['titulo'] ?? 'Actividad ' . ($index + 1))
            ->first();

        // Si no existe, crearla
        if (!$actividad) {
            $actividad = ActividadRefuerzo::create([
                'leccion_id' => $leccion->id,
                'titulo' => $bloque['titulo'] ?? 'Actividad ' . ($index + 1),
                'subtipo' => $bloque['actividad_tipo'],
                'instrucciones' => $bloque['descripcion'] ?? 'Completa la actividad',
            ]);

            // Crear contenido específico según el tipo
            self::crearContenidoActividad($actividad, $bloque);
        }

        return $actividad;
    }

    /**
     * Crea el contenido específico para cada tipo de actividad
     */
    private static function crearContenidoActividad(ActividadRefuerzo $actividad, array $bloque): void
    {
        switch ($actividad->subtipo) {
            case 'quiz':
                self::crearQuizContenido($actividad);
                break;
            case 'sopa_letras':
                self::crearSopaLetrasContenido($actividad);
                break;
            case 'dragdrop':
                self::crearDragDropContenido($actividad);
                break;
            case 'memoria':
                self::crearMemoriaContenido($actividad);
                break;
            case 'crucigrama':
                self::crearCrucigramaContenido($actividad);
                break;
        }
    }

    private static function crearQuizContenido(ActividadRefuerzo $actividad): void
    {
        // Preguntas de ejemplo sobre redes
        $preguntas = [
            [
                'pregunta' => '¿Cuál de las siguientes opciones describe mejor una red LAN?',
                'explicacion' => 'Una LAN conecta dispositivos en un área geográfica reducida.',
                'opciones' => [
                    ['texto' => 'Una red que conecta sucursales en distintos países', 'correcta' => false],
                    ['texto' => 'Una red de cobertura global basada en satélites', 'correcta' => false],
                    ['texto' => 'Una red que conecta dispositivos dentro de un edificio', 'correcta' => true],
                    ['texto' => 'Una red que abarca toda una ciudad', 'correcta' => false],
                ]
            ],
            [
                'pregunta' => '¿Las redes MAN son ideales para conectar dispositivos dentro de una misma habitación?',
                'explicacion' => 'Las MAN cubren áreas metropolitanas, no espacios pequeños.',
                'opciones' => [
                    ['texto' => 'Verdadero', 'correcta' => false],
                    ['texto' => 'Falso', 'correcta' => true],
                ]
            ],
        ];

        foreach ($preguntas as $preguntaData) {
            $pregunta = $actividad->preguntas()->create([
                'pregunta' => $preguntaData['pregunta'],
                'explicacion' => $preguntaData['explicacion'],
                'tipo' => 'quiz',
            ]);

            foreach ($preguntaData['opciones'] as $opcion) {
                $pregunta->opciones()->create($opcion);
            }
        }
    }

    private static function crearSopaLetrasContenido(ActividadRefuerzo $actividad): void
    {
        $sopa = $actividad->sopaDeLetras()->create([
            'actividad_id' => $actividad->id,
            'filas' => 12,
            'columnas' => 12,
        ]);

        $palabras = ['LAN', 'WAN', 'MAN', 'RED', 'ROUTER', 'SWITCH', 'ETHERNET', 'PROTOCOLO'];
        
        foreach ($palabras as $palabra) {
            $sopa->palabras()->create(['palabra' => $palabra]);
        }
    }

    private static function crearDragDropContenido(ActividadRefuerzo $actividad): void
    {
        $items = [
            ['texto' => 'Red de un edificio', 'zona' => 'LAN'],
            ['texto' => 'Red de una ciudad', 'zona' => 'MAN'],
            ['texto' => 'Red entre países', 'zona' => 'WAN'],
            ['texto' => 'Cobertura global', 'zona' => 'GAN'],
            ['texto' => 'Oficina pequeña', 'zona' => 'LAN'],
            ['texto' => 'Campus universitario', 'zona' => 'MAN'],
        ];

        foreach ($items as $index => $item) {
            $actividad->dragdropItems()->create([
                'texto' => $item['texto'],
                'zona' => $item['zona'],
                'orden' => $index,
            ]);
        }
    }

    private static function crearMemoriaContenido(ActividadRefuerzo $actividad): void
    {
        $memoria = $actividad->memoria()->create([
            'filas' => 3,
            'columnas' => 4,
        ]);

        $parejas = [
            ['contenido' => 'LAN', 'contenido_2' => 'Local Area Network'],
            ['contenido' => 'WAN', 'contenido_2' => 'Wide Area Network'],
            ['contenido' => 'MAN', 'contenido_2' => 'Metropolitan Area Network'],
            ['contenido' => 'GAN', 'contenido_2' => 'Global Area Network'],
            ['contenido' => 'TCP', 'contenido_2' => 'Transmission Control Protocol'],
            ['contenido' => 'IP', 'contenido_2' => 'Internet Protocol'],
        ];

        foreach ($parejas as $index => $pareja) {
            // Crear ambas cartas de la pareja
            $memoria->cartas()->create([
                'pair_id' => $index,
                'contenido' => $pareja['contenido'],
            ]);
            $memoria->cartas()->create([
                'pair_id' => $index,
                'contenido' => $pareja['contenido_2'],
            ]);
        }
    }

    private static function crearCrucigramaContenido(ActividadRefuerzo $actividad): void
    {
        $crucigrama = $actividad->crucigrama()->create([
            'filas' => 10,
            'columnas' => 10,
        ]);

        $palabras = [
            ['palabra' => 'ETHERNET', 'pista' => 'Tecnología de red cableada más común', 'fila_inicio' => 0, 'col_inicio' => 0, 'direccion' => 'horizontal'],
            ['palabra' => 'ROUTER', 'pista' => 'Dispositivo que conecta redes diferentes', 'fila_inicio' => 2, 'col_inicio' => 3, 'direccion' => 'vertical'],
            ['palabra' => 'SWITCH', 'pista' => 'Dispositivo que conecta dispositivos en una LAN', 'fila_inicio' => 5, 'col_inicio' => 1, 'direccion' => 'horizontal'],
        ];

        foreach ($palabras as $palabraData) {
            $crucigrama->palabras()->create($palabraData);
        }
    }
}
```

2. **Crear componente renderer:**
```blade
{{-- resources/views/components/ova/actividad-renderer.blade.php --}}

@props(['leccion', 'bloque', 'index'])

@php
$actividad = \App\Helpers\OvaHelper::obtenerActividad($leccion, $bloque, $index);
@endphp

@if($actividad)
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-udi-primary-200" data-actividad-id="{{ $actividad->id }}">
        {{-- Header de la actividad --}}
        <div class="bg-udi-primary-50 px-6 py-4 border-b border-udi-primary-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span class="bg-udi-primary text-white px-3 py-1 rounded-full text-sm font-semibold">
                        Actividad {{ $index + 1 }}
                    </span>
                    <h3 class="text-lg font-semibold text-gray-800">{{ $actividad->titulo }}</h3>
                </div>
                <span class="text-sm text-gray-500 capitalize">
                    {{ str_replace('_', ' ', $actividad->subtipo) }}
                </span>
            </div>
            @if($actividad->instrucciones)
                <p class="text-gray-600 mt-2 text-sm">{{ $actividad->instrucciones }}</p>
            @endif
        </div>

        {{-- Contenido de la actividad --}}
        <div class="p-6">
            @switch($actividad->subtipo)
                @case('quiz')
                    @include('components.actividades.quiz', [
                        'actividad' => $actividad,
                        'leccion' => $leccion
                    ])
                    @break

                @case('sopa_letras')
                    @include('components.actividades.sopa-de-letras', [
                        'actividad' => $actividad
                    ])
                    @break

                @case('dragdrop')
                    @include('components.actividades.dragdrop', [
                        'actividad' => $actividad
                    ])
                    @break

                @case('memoria')
                    @include('components.actividades.memoria', [
                        'actividad' => $actividad
                    ])
                    @break

                @case('crucigrama')
                    @include('components.actividades.crucigrama', [
                        'actividad' => $actividad
                    ])
                    @break

                @default
                    <div class="text-center text-gray-500 py-8">
                        <p>Tipo de actividad no soportado: {{ $actividad->subtipo }}</p>
                    </div>
            @endswitch
        </div>

        {{-- Footer con acciones --}}
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-500" id="actividad-status-{{ $actividad->id }}">
                    Estado: Pendiente
                </span>
                <button onclick="marcarActividadCompletada({{ $actividad->id }})" 
                        class="udi-btn-primary text-sm"
                        id="btn-completar-{{ $actividad->id }}">
                    Marcar como completada
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    function marcarActividadCompletada(actividadId) {
        fetch(`/api/actividades/${actividadId}/completar`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                document.getElementById(`actividad-status-${actividadId}`).textContent = 'Estado: Completada ✓';
                document.getElementById(`actividad-status-${actividadId}`).classList.add('text-green-600');
                document.getElementById(`btn-completar-${actividadId}`).disabled = true;
                document.getElementById(`btn-completar-${actividadId}`).textContent = 'Completada';
                
                // Actualizar progreso global
                actualizarProgreso();
            }
        });
    }
    </script>
    @endpush
@else
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <p class="text-red-600">Error: No se pudo cargar la actividad</p>
    </div>
@endif
```

3. **Actualizar vista de lección para usar el renderer:**
```blade
{{-- En resources/views/estudiante/leccion/ver.blade.php --}}

{{-- REEMPLAZAR esta parte: --}}
@elseif($bloque['tipo'] === 'actividad')
    <section class="bg-udi-primary-50 rounded-xl shadow-md p-6 border-2 border-udi-primary-200">
        ...
    </section>

{{-- CON esto: --}}
@elseif($bloque['tipo'] === 'actividad')
    <x-ova.actividad-renderer 
        :leccion="$leccion" 
        :bloque="$bloque" 
        :index="$loop->index" />
@endif
```

**Validación:**
```bash
# Verificar que el helper existe
ls -la app/Helpers/OvaHelper.php

# Verificar que el componente existe
ls -la resources/views/components/ova/actividad-renderer.blade.php
```

---

## 📦 FASE 4: Sistema de Exportación Offline

### OBJETIVO
Crear el sistema para exportar OVAs como paquetes HTML autónomos que funcionen sin conexión.

---

### Tarea 4.1: Crear Servicio de Exportación de OVA

**Descripción:**
Crear un servicio Laravel que convierta un OVA dinámico en archivos HTML estáticos listos para distribución offline.

**Archivos a crear:**
```
app/Services/OVAExportService.php
app/Console/Commands/ExportOVACommand.php
```

**Pasos detallados:**

1. **Crear el servicio de exportación:**
```php
<?php
// app/Services/OVAExportService.php

namespace App\Services;

use App\Models\Ova;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use ZipArchive;

class OVAExportService
{
    private string $exportPath;
    private array $assets = [];
    
    public function __construct()
    {
        $this->exportPath = storage_path('app/ova-exports');
    }
    
    /**
     * Exporta un OVA completo a una carpeta estática
     */
    public function export(Ova $ova, string $version = '1.0'): string
    {
        $exportDir = "{$this->exportPath}/ova-{$ova->id}-v{$version}";
        
        // Limpiar exportación anterior si existe
        if (File::exists($exportDir)) {
            File::deleteDirectory($exportDir);
        }
        
        File::makeDirectory($exportDir, 0755, true);
        
        // 1. Crear estructura de carpetas
        $this->createDirectoryStructure($exportDir);
        
        // 2. Exportar cada lección como HTML estático
        foreach ($ova->lecciones()->orderBy('orden')->get() as $index => $leccion) {
            $this->exportLeccion($leccion, $exportDir, $index);
        }
        
        // 3. Crear página índice (landing del OVA)
        $this->createIndexPage($ova, $exportDir);
        
        // 4. Copiar assets estáticos
        $this->copyAssets($exportDir);
        
        // 5. Crear Service Worker para offline
        $this->createServiceWorker($ova, $exportDir);
        
        // 6. Crear manifest.json
        $this->createManifest($ova, $exportDir);
        
        return $exportDir;
    }
    
    /**
     * Empaqueta el OVA exportado en un ZIP
     */
    public function packageAsZip(string $exportDir, string $filename = null): string
    {
        $zipPath = $exportDir . '.zip';
        $filename = $filename ?: basename($exportDir) . '.zip';
        
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($exportDir),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );
            
            foreach ($files as $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = substr($filePath, strlen($exportDir) + 1);
                    $zip->addFile($filePath, $relativePath);
                }
            }
            
            $zip->close();
        }
        
        return $zipPath;
    }
    
    private function createDirectoryStructure(string $exportDir): void
    {
        $directories = [
            'css',
            'js',
            'assets/images',
            'assets/icons',
            'data',
        ];
        
        foreach ($directories as $dir) {
            File::makeDirectory("{$exportDir}/{$dir}", 0755, true);
        }
    }
    
    private function exportLeccion($leccion, string $exportDir, int $index): void
    {
        // Preparar datos para la vista estática
        $data = [
            'leccion' => $leccion,
            'ova' => $leccion->ova,
            'leccionAnterior' => $index > 0,
            'leccionSiguiente' => true,
            'totalLecciones' => $leccion->ova->lecciones->count(),
            'progreso' => 0,
            'isOffline' => true,
        ];
        
        // Renderizar la vista con datos inline
        $html = View::make('ova.export.leccion', $data)->render();
        
        // Procesar el HTML para versión offline
        $html = $this->processHtmlForOffline($html, $exportDir);
        
        // Guardar archivo
        $filename = sprintf('leccion-%02d.html', $index + 1);
        File::put("{$exportDir}/{$filename}", $html);
    }
    
    private function processHtmlForOffline(string $html, string $exportDir): string
    {
        // 1. Reemplazar rutas Laravel por rutas relativas
        $html = str_replace('href="' . url('/'), 'href="', $html);
        $html = str_replace('src="' . url('/'), 'src="', $html);
        
        // 2. Reemplazar rutas de assets
        $html = str_replace('href="/css/', 'href="css/', $html);
        $html = str_replace('src="/js/', 'src="js/', $html);
        $html = str_replace('src="/storage/', 'src="assets/', $html);
        
        // 3. Inlinear CSS crítico
        $html = $this->inlineCriticalCSS($html);
        
        // 4. Inlinear JavaScript
        $html = $this->inlineJavaScript($html);
        
        // 5. Reemplazar datos dinámicos por JSON estático
        $html = $this->inlineJsonData($html);
        
        return $html;
    }
    
    private function inlineCriticalCSS(string $html): string
    {
        $css = File::get(resource_path('css/ova-theme.css'));
        
        // Agregar estilos de Tailwind compilados
        $tailwindCss = File::get(public_path('build/assets/app.css'));
        
        $criticalStyles = "<style>\n{$tailwindCss}\n{$css}\n</style>";
        
        // Reemplazar referencias a CSS externos
        $html = preg_replace('/<link[^>]*href=["\'][^"\']*\.css["\'][^>]*>/', '', $html);
        
        // Insertar CSS inline antes de </head>
        $html = str_replace('</head>', $criticalStyles . '</head>', $html);
        
        return $html;
    }
    
    private function inlineJavaScript(string $html): string
    {
        // Leer archivos JS necesarios
        $jsFiles = [
            resource_path('js/ova-offline.js'), // Nuevo archivo para funcionalidad offline
        ];
        
        $inlineJs = "<script>\n";
        foreach ($jsFiles as $file) {
            if (File::exists($file)) {
                $inlineJs .= File::get($file) . "\n";
            }
        }
        $inlineJs .= "</script>";
        
        // Reemplazar scripts externos
        $html = preg_replace('/<script[^>]*src=["\'][^"\']*\.js["\'][^>]*><\/script>/', '', $html);
        
        // Insertar JS inline antes de </body>
        $html = str_replace('</body>', $inlineJs . '</body>', $html);
        
        return $html;
    }
    
    private function inlineJsonData(string $html): string
    {
        // Reemplazar @json() de Blade por JSON estático
        // Esto es simplificado - en realidad necesitaríamos procesar los datos
        return $html;
    }
    
    private function createIndexPage(Ova $ova, string $exportDir): void
    {
        $data = [
            'ova' => $ova,
            'isOffline' => true,
        ];
        
        $html = View::make('ova.export.index', $data)->render();
        $html = $this->processHtmlForOffline($html, $exportDir);
        
        File::put("{$exportDir}/index.html", $html);
    }
    
    private function copyAssets(string $exportDir): void
    {
        // Copiar imágenes del OVA
        // Copiar iconos
        // etc.
    }
    
    private function createServiceWorker(Ova $ova, string $exportDir): void
    {
        $cacheName = 'ova-' . $ova->id . '-v1';
        $filesToCache = [
            '/',
            '/index.html',
        ];
        
        // Agregar todas las lecciones
        foreach ($ova->lecciones as $index => $leccion) {
            $filesToCache[] = '/leccion-' . sprintf('%02d', $index + 1) . '.html';
        }
        
        $sw = <<<JAVASCRIPT
const CACHE_NAME = '{$cacheName}';
const urlsToCache = {$this->arrayToJs($filesToCache)};

self.addEventListener('install', function(event) {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(function(cache) {
                return cache.addAll(urlsToCache);
            })
    );
});

self.addEventListener('fetch', function(event) {
    event.respondWith(
        caches.match(event.request)
            .then(function(response) {
                if (response) {
                    return response;
                }
                return fetch(event.request);
            })
    );
});
JAVASCRIPT;
        
        File::put("{$exportDir}/sw.js", $sw);
    }
    
    private function createManifest(Ova $ova, string $exportDir): void
    {
        $manifest = [
            'name' => $ova->titulo,
            'short_name' => 'OVA ' . $ova->numero_modulo,
            'description' => $ova->descripcion,
            'start_url' => '/index.html',
            'display' => 'standalone',
            'background_color' => $ova->color_tema ?: '#7c3aed',
            'theme_color' => $ova->color_tema ?: '#7c3aed',
            'icons' => [
                [
                    'src' => 'assets/icons/icon-192x192.png',
                    'sizes' => '192x192',
                    'type' => 'image/png',
                ],
                [
                    'src' => 'assets/icons/icon-512x512.png',
                    'sizes' => '512x512',
                    'type' => 'image/png',
                ],
            ],
        ];
        
        File::put("{$exportDir}/manifest.json", json_encode($manifest, JSON_PRETTY_PRINT));
    }
    
    private function arrayToJs(array $array): string
    {
        return json_encode($array, JSON_PRETTY_PRINT);
    }
}
```

2. **Crear comando Artisan:**
```php
<?php
// app/Console/Commands/ExportOVACommand.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Ova;
use App\Services\OVAExportService;

class ExportOVACommand extends Command
{
    protected $signature = 'ova:export {ova_id : ID del OVA a exportar} {--zip : Incluir empaquetado ZIP}';
    protected $description = 'Exporta un OVA a formato HTML estático para uso offline';

    public function handle(OVAExportService $exporter): int
    {
        $ovaId = $this->argument('ova_id');
        $createZip = $this->option('zip');
        
        $ova = Ova::find($ovaId);
        
        if (!$ova) {
            $this->error("OVA con ID {$ovaId} no encontrado");
            return 1;
        }
        
        $this->info("Exportando OVA: {$ova->titulo}");
        $this->info("Número de lecciones: {$ova->lecciones->count()}");
        
        // Exportar
        $exportDir = $exporter->export($ova);
        $this->info("Exportación completada en: {$exportDir}");
        
        // Crear ZIP si se solicita
        if ($createZip) {
            $zipPath = $exporter->packageAsZip($exportDir);
            $this->info("ZIP creado: {$zipPath}");
            
            // Mostrar tamaño
            $size = filesize($zipPath);
            $this->info("Tamaño del archivo: " . $this->formatBytes($size));
        }
        
        $this->info('✅ Exportación completada exitosamente');
        
        return 0;
    }
    
    private function formatBytes($bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;
        
        while ($bytes >= 1024 && $unitIndex < count($units) - 1) {
            $bytes /= 1024;
            $unitIndex++;
        }
        
        return round($bytes, 2) . ' ' . $units[$unitIndex];
    }
}
```

3. **Registrar el comando:**
```php
// En app/Console/Kernel.php (si existe) o verificar que se auto-registre en Laravel 12

protected $commands = [
    // ... otros comandos
    \App\Console\Commands\ExportOVACommand::class,
];
```

**Validación:**
```bash
# Verificar que el servicio existe
ls -la app/Services/OVAExportService.php

# Verificar que el comando está registrado
php artisan list | grep ova

# Probar exportación (una vez que haya OVA creado)
php artisan ova:export 1 --zip
```

---

### Tarea 4.2: Crear Vistas de Exportación Estáticas

**Descripción:**
Crear vistas Blade específicas para generar HTML estático sin dependencias de Laravel.

**Archivos a crear:**
```
resources/views/ova/export/leccion.blade.php
resources/views/ova/export/index.blade.php
resources/views/ova/export/partials/nav-offline.blade.php
resources/js/ova-offline.js
```

**Pasos detallados:**

1. **Crear vista de lección estática:**
```blade
{{-- resources/views/ova/export/leccion.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $leccion->titulo }} | {{ $ova->titulo }}</title>
    
    {{-- CSS se inlineará durante la exportación --}}
    <link rel="manifest" href="manifest.json">
    
    <style>
        /* Estilos críticos inline */
        :root {
            --udi-primary: {{ $ova->color_tema ?: '#7c3aed' }};
            --udi-primary-hover: #6d28d9;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Inter, system-ui, sans-serif; background: #f9fafb; }
        
        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, var(--udi-primary) 0%, #9333ea 100%);
            color: white;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Layout */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            min-height: calc(100vh - 120px);
        }
        
        /* Sidebar */
        .sidebar {
            width: 280px;
            background: white;
            border-right: 1px solid #e5e7eb;
            padding: 1.5rem;
            overflow-y: auto;
        }
        
        /* Main content */
        .main {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
        }
        
        /* Navigation between lessons */
        .nav-lessons {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }
        .nav-lessons a {
            color: var(--udi-primary);
            text-decoration: none;
            font-weight: 500;
        }
        .nav-lessons a:hover {
            text-decoration: underline;
        }
        
        /* Content styles */
        .lesson-header {
            margin-bottom: 2rem;
        }
        .lesson-title {
            font-size: 2rem;
            font-weight: bold;
            color: #111827;
            margin-bottom: 0.5rem;
        }
        .lesson-meta {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .objective-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 2rem;
        }
        .objective-box h2 {
            color: #92400e;
            font-size: 1.125rem;
            margin-bottom: 0.5rem;
        }
        
        .content-block {
            background: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        /* Activity container */
        .activity-container {
            background: #f5f3ff;
            border: 2px solid #ddd6fe;
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        /* Offline indicator */
        .offline-indicator {
            position: fixed;
            bottom: 1rem;
            right: 1rem;
            background: #10b981;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            display: none;
        }
        .offline-indicator.visible {
            display: block;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar { display: none; }
        }
    </style>
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar">
        <div class="navbar-content">
            <div>
                <strong>UDI</strong>
                <span style="opacity: 0.8; margin-left: 1rem;">{{ $ova->materia }}</span>
            </div>
            <h1 style="font-size: 1.125rem; max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                {{ $ova->titulo }}
            </h1>
        </div>
    </nav>

    <div class="container">
        {{-- Sidebar --}}
        @include('ova.export.partials.nav-offline')

        {{-- Main content --}}
        <main class="main">
            {{-- Navigation --}}
            <div class="nav-lessons">
                @if($leccionAnterior)
                    <a href="leccion-{{ sprintf('%02d', $leccion->orden - 1) }}.html">← Anterior</a>
                @else
                    <span></span>
                @endif
                
                <span style="color: #6b7280;">Lección {{ $leccion->orden }} de {{ $totalLecciones }}</span>
                
                @if($leccionSiguiente)
                    <a href="leccion-{{ sprintf('%02d', $leccion->orden + 1) }}.html">Siguiente →</a>
                @else
                    <a href="index.html" style="background: var(--udi-primary); color: white; padding: 0.5rem 1rem; border-radius: 0.375rem; text-decoration: none;">
                        Finalizar ✓
                    </a>
                @endif
            </div>

            {{-- Lesson content --}}
            <article>
                <header class="lesson-header">
                    <h1 class="lesson-title">{{ $leccion->titulo }}</h1>
                    @if($leccion->tiempo_estimado)
                        <p class="lesson-meta">⏱ Tiempo estimado: {{ $leccion->tiempo_estimado }} minutos</p>
                    @endif
                </header>

                @if($leccion->objetivo)
                    <div class="objective-box">
                        <h2>🎯 Objetivos de esta lección</h2>
                        <p style="color: #78350f; white-space: pre-line;">{{ $leccion->objetivo }}</p>
                    </div>
                @endif

                @if($leccion->introduccion)
                    <div class="content-block">
                        <p style="font-size: 1.125rem; color: #374151; line-height: 1.75;">{{ $leccion->introduccion }}</p>
                    </div>
                @endif

                {{-- Dynamic content blocks --}}
                @if(!empty($leccion->bloques) && is_array($leccion->bloques))
                    @foreach($leccion->bloques as $bloque)
                        @if($bloque['tipo'] === 'contenido')
                            <div class="content-block">
                                @if(isset($bloque['titulo']))
                                    <h2 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; color: #111827;">
                                        {{ $bloque['titulo'] }}
                                    </h2>
                                @endif
                                <div style="color: #374151; line-height: 1.7;">
                                    {!! nl2br(e($bloque['contenido'])) !!}
                                </div>
                            </div>
                        @elseif($bloque['tipo'] === 'actividad')
                            <div class="activity-container" data-actividad="{{ $bloque['actividad_tipo'] }}">
                                <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                                    <span style="background: var(--udi-primary); color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 600; margin-right: 0.75rem;">
                                        Actividad
                                    </span>
                                    <h3 style="font-size: 1.125rem; font-weight: 600;">{{ $bloque['titulo'] }}</h3>
                                </div>
                                @if(isset($bloque['descripcion']))
                                    <p style="color: #6b7280; margin-bottom: 1rem;">{{ $bloque['descripcion'] }}</p>
                                @endif
                                
                                {{-- Activity content will be loaded via JS --}}
                                <div id="activity-{{ $loop->index }}" class="activity-content">
                                    <p style="text-align: center; color: #9ca3af; padding: 2rem;">
                                        Cargando actividad: {{ $bloque['actividad_tipo'] }}...
                                    </p>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </article>
        </main>
    </div>

    {{-- Offline indicator --}}
    <div class="offline-indicator" id="offline-indicator">
        ✅ Funcionando offline
    </div>

    {{-- Scripts --}}
    <script>
        // Check offline status
        if (!navigator.onLine) {
            document.getElementById('offline-indicator').classList.add('visible');
        }
        
        window.addEventListener('offline', () => {
            document.getElementById('offline-indicator').classList.add('visible');
        });
        
        window.addEventListener('online', () => {
            document.getElementById('offline-indicator').classList.remove('visible');
        });
        
        // Register Service Worker
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('sw.js')
                .then(reg => console.log('SW registrado'))
                .catch(err => console.log('Error SW:', err));
        }
    </script>
</body>
</html>
```

**Validación:**
```bash
# Verificar que las vistas existan
ls -la resources/views/ova/export/
```

---

## ✅ FASE 5: Testing y Validación

### OBJETIVO
Verificar que todo funcione correctamente antes de marcar como completado.

---

### Tarea 5.1: Checklist de Verificación

**Descripción:**
Lista de verificación para asegurar que el OVA está completo y funcional.

**Checklist:**

```markdown
## ✅ Checklist de Verificación - OVA Transmisión de Datos

### Base de Datos
- [ ] Migraciones ejecutadas sin errores
- [ ] Campos nuevos existen en tablas ovas y leccions
- [ ] Seeder crea OVA con 3 lecciones
- [ ] Datos JSON de bloques se almacenan correctamente

### Diseño Visual
- [ ] Tema morado UDI aplicado en Tailwind
- [ ] Colores institucionales visibles en toda la interfaz
- [ ] Layout ova.blade.php funciona correctamente
- [ ] Componentes de actividades usan tema morado
- [ ] Navbar, sidebar y footer se renderizan correctamente

### Funcionalidad Web (Online)
- [ ] Estudiante puede ver lista de OVAs
- [ ] Estudiante puede acceder a un OVA específico
- [ ] Navegación entre lecciones funciona
- [ ] Sidebar muestra todas las lecciones
- [ ] Barra de progreso se actualiza
- [ ] Actividades se cargan dinámicamente
- [ ] Quiz funciona con retroalimentación
- [ ] Sopa de letras es jugable
- [ ] Drag & Drop clasifica correctamente
- [ ] Memoria empareja cartas
- [ ] Crucigrama valida respuestas
- [ ] Marcar actividad como completada funciona
- [ ] Completar OVA guarda progreso

### Exportación Offline
- [ ] Comando ova:export funciona
- [ ] Se genera carpeta con estructura correcta
- [ ] Archivo ZIP se crea correctamente
- [ ] index.html abre sin errores
- [ ] Navegación entre lecciones funciona offline
- [ ] Service Worker se registra
- [ ] Actividades funcionan sin conexión
- [ ] Contenido se muestra correctamente

### Responsive
- [ ] Funciona en desktop (1920x1080)
- [ ] Funciona en laptop (1366x768)
- [ ] Funciona en tablet (768x1024)
- [ ] Funciona en móvil (375x667)

### Accesibilidad
- [ ] Contraste de colores adecuado
- [ ] Navegación por teclado funciona
- [ ] Textos alternativos en imágenes
- [ ] Estructura semántica HTML correcta
```

---

## 📚 Apéndice: Comandos Rápidos

### Instalación y Setup Inicial
```bash
# 1. Clonar/Acceder al proyecto
cd C:\Users\USER\Documents\Proyectos\TesisFrancys\tesis

# 2. Instalar dependencias
composer install
npm install

# 3. Configurar entorno
copy .env.example .env
php artisan key:generate

# 4. Ejecutar migraciones
php artisan migrate

# 5. Ejecutar seeder del OVA
php artisan db:seed --class=TransmisionDatosOVASeeder

# 6. Compilar assets
npm run build

# 7. Iniciar servidor
php artisan serve
```

### Desarrollo
```bash
# Modo desarrollo (hot reload)
npm run dev

# Ejecutar migraciones específicas
php artisan migrate --path=database/migrations/2026_05_02_000001_add_institutional_fields_to_ovas_table.php

# Refrescar base de datos (cuidado: borra datos)
php artisan migrate:fresh --seed

# Ver logs en tiempo real
php artisan tail
```

### Exportación
```bash
# Exportar OVA a HTML
php artisan ova:export 1

# Exportar y empaquetar en ZIP
php artisan ova:export 1 --zip

# Ver OVA exportados
ls -la storage/app/ova-exports/
```

---

## 🎯 Resumen de Tareas por Prioridad

### 🔴 CRÍTICO (Debe funcionar para MVP)
1. ✅ Migraciones de base de datos (Tarea 1.1)
2. ✅ Configurar tema morado (Tarea 1.2)
3. ✅ Crear layout OVA (Tarea 1.3)
4. ✅ Adaptar actividades a tema (Tarea 1.4)
5. ✅ Crear seeder con contenido (Tarea 2.1)
6. ✅ Crear vistas de consumo (Tarea 2.2)
7. ✅ Sistema de renderizado de actividades (Tarea 3.1)

### 🟡 IMPORTANTE (Mejora experiencia)
8. Sistema de exportación offline (Tarea 4.1)
9. Vistas de exportación estáticas (Tarea 4.2)
10. Testing y validación (Tarea 5.1)

### 🟢 OPCIONAL (Futuras mejoras)
11. Tracking detallado de actividades
12. Sincronización online-offline
13. Panel de métricas para profesor
14. Múltiples temas por semestre
15. Editor WYSIWYG de contenido

---

**Documento creado:** Mayo 2026
**Última actualización:** Mayo 2026
**Versión:** 1.0
**Autor:** OpenCode Agent

---

## 📞 Notas para el Desarrollador

### Si usas un agente de IA con poco contexto:

**Antes de cada tarea, proporciona:**
1. La ruta exacta del archivo a crear/modificar
2. El objetivo claro de la tarea
3. Código de ejemplo o template
4. Criterios de aceptación específicos

**Estructura de prompt recomendada:**
```
TAREA: [Nombre de la tarea del roadmap]
ARCHIVO: [Ruta exacta]
OBJETIVO: [Qué debe lograrse]
CONTEXTO: [Información relevante del proyecto]
EJEMPLO: [Código de referencia]
CRITERIOS DE ÉXITO:
- [Criterio 1]
- [Criterio 2]
```

### Dependencias externas sugeridas:

**Para exportación PDF (opcional futuro):**
```bash
composer require barryvdh/laravel-dompdf
```

**Para mejor manejo de imágenes:**
```bash
composer require intervention/image
```

**Para Service Worker avanzado (PWA):**
```bash
npm install workbox-cli --save-dev
```

---

**Fin del Roadmap**
