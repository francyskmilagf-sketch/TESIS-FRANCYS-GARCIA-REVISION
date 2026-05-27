import { test, expect } from '@playwright/test';

/**
 * Configuración base
 */
const BASE_URL = process.env.BASE_URL || 'http://127.0.0.1:8000';

/**
 * Test de Rutas Públicas
 * Estas rutas no requieren autenticación
 */
test.describe('🌐 Rutas Públicas', () => {
  
  test('Página de inicio / debe cargar correctamente', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/`);
    expect(response?.status()).toBe(200);
    await expect(page).toHaveTitle(/OVA|Learning|Bienvenido/i);
  });

  test('Página /inicio debe cargar correctamente', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/inicio`);
    expect(response?.status()).toBe(200);
  });

  test('Página de login debe ser accesible', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/login`);
    expect(response?.status()).toBe(200);
    await expect(page.locator('form')).toBeVisible();
  });

  test('Página de registro debe ser accesible', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/register`);
    expect(response?.status()).toBe(200);
  });

  test('Página de autoevaluación debe cargar', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/autoevaluacion`);
    expect(response?.status()).toBe(200);
    await expect(page.locator('text=Autoevaluación')).toBeVisible();
  });
});

/**
 * Test de Rutas Protegidas (sin autenticación)
 * Deberían redirigir al login
 */
test.describe('🔒 Rutas Protegidas - Sin Autenticación', () => {
  
  test('Dashboard debe redirigir a login', async ({ page }) => {
    await page.goto(`${BASE_URL}/dashboard`);
    await expect(page).toHaveURL(/login/);
  });

  test('Profesor dashboard debe redirigir a login', async ({ page }) => {
    await page.goto(`${BASE_URL}/profesor/dashboard`);
    await expect(page).toHaveURL(/login/);
  });

  test('Estudiante dashboard debe redirigir a login', async ({ page }) => {
    await page.goto(`${BASE_URL}/estudiante/dashboard`);
    await expect(page).toHaveURL(/login/);
  });

  test('Admin dashboard debe redirigir a login', async ({ page }) => {
    await page.goto(`${BASE_URL}/admin/dashboard`);
    await expect(page).toHaveURL(/login/);
  });
});

/**
 * Test de Rutas de Profesor (con autenticación)
 */
test.describe('👨‍🏫 Rutas de Profesor - Con Autenticación', () => {
  
  test.beforeEach(async ({ page }) => {
    // Login como profesor
    await page.goto(`${BASE_URL}/login`);
    await page.fill('input[name="email"]', 'profesor@test.com');
    await page.fill('input[name="password"]', 'password');
    await page.click('button[type="submit"]');
    await page.waitForURL(/dashboard|profesor/);
  });

  test('Dashboard de profesor debe cargar', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/profesor/dashboard`);
    expect(response?.status()).toBe(200);
    await expect(page.locator('text=Dashboard')).toBeVisible();
  });

  test('Listado de OVAs debe cargar', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/profesor/ova`);
    expect(response?.status()).toBe(200);
  });

  test('Foro de profesor debe cargar', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/profesor/foro`);
    expect(response?.status()).toBe(200);
  });

  test('Repositorio de profesor debe cargar', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/profesor/repositorio`);
    expect(response?.status()).toBe(200);
  });

  test('Listado de estudiantes debe cargar', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/profesor/estudiantes`);
    expect(response?.status()).toBe(200);
  });
});

/**
 * Test de Rutas de Estudiante (con autenticación)
 */
test.describe('👨‍🎓 Rutas de Estudiante - Con Autenticación', () => {
  
  test.beforeEach(async ({ page }) => {
    // Login como estudiante
    await page.goto(`${BASE_URL}/login`);
    await page.fill('input[name="email"]', 'estudiante@test.com');
    await page.fill('input[name="password"]', 'password');
    await page.click('button[type="submit"]');
    await page.waitForURL(/dashboard|estudiante/);
  });

  test('Dashboard de estudiante debe cargar', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/estudiante/dashboard`);
    expect(response?.status()).toBe(200);
  });

  test('Listado de OVAs debe cargar', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/estudiante/ovas`);
    expect(response?.status()).toBe(200);
  });

  test('Foro de estudiante debe cargar', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/estudiante/foro`);
    expect(response?.status()).toBe(200);
  });

  test('Repositorio de estudiante debe cargar', async ({ page }) => {
    const response = await page.goto(`${BASE_URL}/estudiante/repositorio`);
    expect(response?.status()).toBe(200);
  });
});

/**
 * Test de Navegación Completa (Flujo de Usuario)
 */
test.describe('🧭 Flujo de Navegación Completo', () => {
  
  test('Usuario puede navegar desde inicio hasta login', async ({ page }) => {
    await page.goto(`${BASE_URL}/`);
    await expect(page.locator('text=Iniciar Sesión')).toBeVisible();
    
    await page.click('text=Iniciar Sesión');
    await expect(page).toHaveURL(/login/);
  });

  test('Navegación en dashboard de profesor', async ({ page }) => {
    // Login
    await page.goto(`${BASE_URL}/login`);
    await page.fill('input[name="email"]', 'profesor@test.com');
    await page.fill('input[name="password"]', 'password');
    await page.click('button[type="submit"]');
    
    // Navegar a OVAs
    await page.click('text=OVAs');
    await expect(page).toHaveURL(/ova/);
    
    // Navegar a Foro
    await page.click('text=Foro');
    await expect(page).toHaveURL(/foro/);
    
    // Navegar a Estudiantes
    await page.click('text=Estudiantes');
    await expect(page).toHaveURL(/estudiantes/);
  });
});

/**
 * Test de API Routes (si aplica)
 */
test.describe('🔌 API Routes', () => {
  
  test('Ruta de alumno completar OVA debe existir', async ({ request }) => {
    const response = await request.post(`${BASE_URL}/alumno/ova/1/completar`);
    // Debería retornar 302 (redirección) o 401/403 (no autorizado)
    expect([302, 401, 403, 200, 419]).toContain(response.status());
  });
});

/**
 * Test de Dead Links (Validación de enlaces internos)
 */
test.describe('🔗 Validación de Enlaces Internos', () => {
  
  test('No hay enlaces rotos en la página de inicio', async ({ page }) => {
    await page.goto(`${BASE_URL}/`);
    
    // Obtener todos los enlaces internos
    const links = await page.locator('a[href^="/"]').all();
    const errors = [];
    
    for (const link of links.slice(0, 10)) { // Limitar a 10 para no sobrecargar
      const href = await link.getAttribute('href');
      if (href && !href.includes('#')) {
        const response = await page.goto(`${BASE_URL}${href}`);
        if (response && response.status() >= 400) {
          errors.push(`${href} -> ${response.status()}`);
        }
        await page.goBack();
      }
    }
    
    expect(errors).toHaveLength(0);
  });
});

/**
 * Test de Performance
 */
test.describe('⚡ Performance de Rutas', () => {
  
  test('Página de inicio carga en menos de 3 segundos', async ({ page }) => {
    const startTime = Date.now();
    await page.goto(`${BASE_URL}/`);
    const loadTime = Date.now() - startTime;
    
    expect(loadTime).toBeLessThan(3000);
  });

  test('Dashboard carga en menos de 5 segundos (con auth)', async ({ page }) => {
    // Login primero
    await page.goto(`${BASE_URL}/login`);
    await page.fill('input[name="email"]', 'profesor@test.com');
    await page.fill('input[name="password"]', 'password');
    await page.click('button[type="submit"]');
    
    // Medir carga del dashboard
    const startTime = Date.now();
    await page.goto(`${BASE_URL}/profesor/dashboard`);
    const loadTime = Date.now() - startTime;
    
    expect(loadTime).toBeLessThan(5000);
  });
});
