# 🧪 Testing de Rutas - OVA Learning Platform

Este directorio contiene herramientas de testing para validar que todas las rutas de la aplicación funcionen correctamente.

## 📁 Estructura de Tests

```
├── tests/
│   └── Feature/
│       └── RoutesValidationTest.php    # Tests PHPUnit (Backend)
├── e2e/
│   └── tests/
│       └── routes.spec.ts              # Tests E2E con Playwright
├── scripts/
│   └── validate-routes.php             # Script PHP standalone
└── README.md                           # Este archivo
```

## 🚀 Opciones de Testing

### Opción 1: Script PHP Rápido (Recomendado para desarrollo)

El script más rápido y sencillo para verificar rutas básicas:

```bash
# Navegar al directorio del proyecto
cd C:\Users\USER\Documents\Proyectos\TesisFrancys\tesis

# Ejecutar script de validación
php scripts/validate-routes.php

# Opciones disponibles:
php scripts/validate-routes.php --quick                    # Solo rutas públicas
php scripts/validate-routes.php --group=profesor          # Solo rutas de profesor
php scripts/validate-routes.php --url=http://localhost:8000 # URL personalizada
```

### Opción 2: Comando Artisan

Comando integrado de Laravel:

```bash
# Validar todas las rutas
php artisan routes:validate

# Validar grupos específicos
php artisan routes:validate --group=public
php artisan routes:validate --group=profesor
php artisan routes:validate --group=estudiante
php artisan routes:validate --group=admin

# Usar URL diferente
php artisan routes:validate --url=http://localhost:8000
```

### Opción 3: Tests PHPUnit (Backend)

Tests unitarios completos con PHPUnit:

```bash
# Ejecutar todos los tests de rutas
php artisan test --filter=RoutesValidationTest

# Ejecutar grupos específicos
php artisan test --filter=public-routes
php artisan test --filter=auth-required
php artisan test --filter=profesor-routes
php artisan test --filter=estudiante-routes
php artisan test --filter=complete-routes-test
```

### Opción 4: Tests E2E con Playwright (Navegador Real)

Tests end-to-end que abren un navegador real:

```bash
# Instalar dependencias (si no están instaladas)
npm install
npx playwright install

# Ejecutar tests E2E
npx playwright test e2e/tests/routes.spec.ts

# Ejecutar con navegador visible
npx playwright test e2e/tests/routes.spec.ts --headed

# Ejecutar solo un grupo
npx playwright test e2e/tests/routes.spec.ts --grep "Rutas Públicas"

# Ejecutar en modo debug
npx playwright test e2e/tests/routes.spec.ts --debug
```

## 📝 Grupos de Tests Disponibles

### Tests Públicos
- `/` - Página de inicio
- `/inicio` - Página inicio explícita
- `/login` - Login
- `/register` - Registro
- `/autoevaluacion` - Autoevaluación

### Tests de Profesor
- `/profesor/dashboard`
- `/profesor/ova`
- `/profesor/ova/create`
- `/profesor/foro`
- `/profesor/repositorio`
- `/profesor/estudiantes`

### Tests de Estudiante
- `/estudiante/dashboard`
- `/estudiante/ovas`
- `/estudiante/foro`
- `/estudiante/repositorio`

### Tests de Administrador
- `/admin/dashboard`
- `/admin/ova`
- `/admin/ova/create`

## 🔍 Interpretación de Resultados

### Códigos HTTP Esperados

| Código | Significado | Cuándo es OK |
|--------|-------------|--------------|
| **200** | OK | Rutas públicas y con auth |
| **302** | Redirect | Rutas protegidas sin auth (redirigen a login) |
| **404** | Not Found | Rutas con parámetros no proporcionados |
| **500** | Server Error | **Error - Revisar logs** |

### Ejemplos de Output

#### ✅ Éxito
```
✓ GET  /              Página de inicio
✓ GET  /inicio        Página inicio explícita
✓ GET  /login         Login
...
✅ ¡TODAS LAS RUTAS VALIDARON CORRECTAMENTE!
```

#### ❌ Errores
```
✗ GET  /profesor/dashboard
   Esperado: HTTP 200
   Recibido: HTTP 500

💡 Posibles causas:
   • El servidor no está corriendo
   • Falta la vista o controlador
   • Error en la base de datos
```

## 🛠️ Troubleshooting

### Error: "No se puede conectar al servidor"

```bash
# Solución: Iniciar servidor Laravel
php artisan serve

# O en otro puerto
php artisan serve --port=8001
```

### Error: "View [xxx] not found"

```bash
# Limpiar caché de vistas
php artisan view:clear

# Verificar que la vista exista
ls resources/views/xxx.blade.php
```

### Error: "Controller not found"

```bash
# Regenerar autoload
composer dump-autoload

# Verificar namespace del controlador
```

### Tests E2E fallan

```bash
# Instalar navegadores de Playwright
npx playwright install

# Verificar versión
npx playwright --version
```

## 📊 CI/CD Integración

Para integrar en GitHub Actions o similar:

```yaml
# .github/workflows/test-routes.yml
name: Test Routes

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    
    steps:
    - uses: actions/checkout@v3
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.4'
    
    - name: Install dependencies
      run: composer install
    
    - name: Start Laravel server
      run: php artisan serve &
    
    - name: Wait for server
      run: sleep 5
    
    - name: Test routes
      run: php scripts/validate-routes.php
```

## 🎯 Buenas Prácticas

1. **Ejecutar tests antes de commitear**
   ```bash
   php scripts/validate-routes.php --quick
   ```

2. **Ejecutar tests completos antes de deploy**
   ```bash
   php artisan test --filter=RoutesValidationTest
   npx playwright test
   ```

3. **Verificar después de cambios en rutas**
   ```bash
   php artisan routes:validate --group=all
   ```

4. **Monitorear en producción**
   - Usar herramientas como Laravel Telescope
   - Logs en `storage/logs/laravel.log`
   - Monitoreo con services externos (Pingdom, UptimeRobot)

## 📈 Métricas de Calidad

Objetivos:
- ✅ 100% rutas públicas funcionando
- ✅ 100% rutas protegidas redirigiendo correctamente
- ✅ < 3 segundos tiempo de carga (rutas públicas)
- ✅ < 5 segundos tiempo de carga (dashboards con auth)
- ✅ 0 errores 500

## 🆘 Soporte

Si encuentras problemas:

1. Verificar logs: `tail -f storage/logs/laravel.log`
2. Listar rutas: `php artisan route:list`
3. Limpiar caché: `php artisan cache:clear`
4. Regenerar autoload: `composer dump-autoload`

## 📚 Recursos Adicionales

- [Laravel Testing Docs](https://laravel.com/docs/12.x/testing)
- [Playwright Docs](https://playwright.dev/)
- [PHPUnit Docs](https://phpunit.readthedocs.io/)
