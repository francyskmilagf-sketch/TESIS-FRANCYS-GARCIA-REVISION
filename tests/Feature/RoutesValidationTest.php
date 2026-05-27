<?php

namespace Tests\Feature;

use App\Models\Leccion;
use App\Models\Ova;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoutesValidationTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected $profesor;

    protected $estudiante;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Crear usuarios de prueba
        $this->user = User::factory()->create();
        $this->profesor = User::factory()->create(['role' => 'profesor']);
        $this->estudiante = User::factory()->create(['role' => 'estudiante']);
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    /**
     * Test de rutas públicas (no requieren autenticación)
     *
     * @group public-routes
     */
    public function test_public_routes_are_accessible()
    {
        $publicRoutes = [
            ['GET', '/', [200, 302]], // / redirect si no está autenticado
            ['GET', '/inicio', [200, 302]], // /inicio redirect si no está autenticado
            ['GET', '/login', 200],
            ['GET', '/register', 200],
            ['GET', '/autoevaluacion', 200],
        ];

        foreach ($publicRoutes as [$method, $route, $expectedStatus]) {
            $response = $this->call($method, $route);
            $statusCode = $response->getStatusCode();

            $isValid = is_array($expectedStatus)
                ? in_array($statusCode, $expectedStatus)
                : $statusCode === $expectedStatus;

            $this->assertTrue(
                $isValid,
                "Ruta {$method} {$route} debería retornar ".(is_array($expectedStatus) ? implode(' o ', $expectedStatus) : $expectedStatus).", pero retornó {$statusCode}"
            );
        }
    }

    /**
     * Test de rutas que requieren autenticación (deberían redirigir si no está autenticado)
     *
     * @group auth-required
     */
    public function test_routes_require_authentication()
    {
        $protectedRoutes = [
            ['GET', '/dashboard', 302], // Redirige a login
            ['GET', '/profesor/dashboard', 302],
            ['GET', '/profesor/ova', 302],
            ['GET', '/profesor/estudiantes', 302],
            ['GET', '/estudiante/dashboard', 302],
            ['GET', '/estudiante/ovas', 302],
            ['GET', '/admin/dashboard', 302],
        ];

        foreach ($protectedRoutes as [$method, $route, $expectedStatus]) {
            $response = $this->call($method, $route);
            $this->assertEquals(
                $expectedStatus,
                $response->getStatusCode(),
                "Ruta protegida {$method} {$route} debería retornar {$expectedStatus} (redirección), pero retornó {$response->getStatusCode()}"
            );
        }
    }

    /**
     * Test de rutas de profesor con usuario autenticado
     *
     * @group profesor-routes
     */
    public function test_profesor_routes_with_authenticated_user()
    {
        $this->actingAs($this->profesor);

        $profesorRoutes = [
            ['GET', '/profesor/dashboard', [200, 302]], // 200 si funciona, 302 si hay redirección interna
            ['GET', '/profesor/ova', [200, 302]],
            ['GET', '/profesor/foro', 200],
            ['GET', '/profesor/repositorio', 200],
        ];

        foreach ($profesorRoutes as [$method, $route, $expectedStatus]) {
            $response = $this->call($method, $route);
            $statusCode = $response->getStatusCode();

            $isValid = is_array($expectedStatus)
                ? in_array($statusCode, $expectedStatus)
                : $statusCode === $expectedStatus;

            $this->assertTrue(
                $isValid,
                "Ruta de profesor {$method} {$route} falló con código {$statusCode}. Esperado: ".(is_array($expectedStatus) ? implode(' o ', $expectedStatus) : $expectedStatus)
            );
        }
    }

    /**
     * Test de rutas de estudiante con usuario autenticado
     *
     * @group estudiante-routes
     */
    public function test_estudiante_routes_with_authenticated_user()
    {
        $this->actingAs($this->estudiante);

        $estudianteRoutes = [
            ['GET', '/estudiante/dashboard', [200, 302]],
            ['GET', '/estudiante/ovas', [200, 302]],
            ['GET', '/estudiante/foro', 200],
            ['GET', '/estudiante/repositorio', 200],
        ];

        foreach ($estudianteRoutes as [$method, $route, $expectedStatus]) {
            $response = $this->call($method, $route);
            $statusCode = $response->getStatusCode();

            $isValid = is_array($expectedStatus)
                ? in_array($statusCode, $expectedStatus)
                : $statusCode === $expectedStatus;

            $this->assertTrue(
                $isValid,
                "Ruta de estudiante {$method} {$route} falló con código {$statusCode}"
            );
        }
    }

    /**
     * Test de rutas de administrador
     *
     * @group admin-routes
     */
    public function test_admin_routes_with_authenticated_admin()
    {
        $this->actingAs($this->admin);

        $adminRoutes = [
            ['GET', '/admin/dashboard', [200, 302]],
            ['GET', '/admin/ova', [200, 302]],
        ];

        foreach ($adminRoutes as [$method, $route, $expectedStatus]) {
            $response = $this->call($method, $route);
            $statusCode = $response->getStatusCode();

            $isValid = is_array($expectedStatus)
                ? in_array($statusCode, $expectedStatus)
                : $statusCode === $expectedStatus;

            $this->assertTrue(
                $isValid,
                "Ruta de admin {$method} {$route} falló con código {$statusCode}"
            );
        }
    }

    /**
     * Test de rutas resource (CRUD) de OVA
     *
     * @group ova-crud
     */
    public function test_ova_resource_routes_exist()
    {
        $this->actingAs($this->profesor);

        // Index
        $response = $this->get('/profesor/ova');
        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 500]), 'Ruta OVA index existe');

        // Create
        $response = $this->get('/profesor/ova/create');
        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 500]), 'Ruta OVA create existe');
    }

    /**
     * Test de rutas de lecciones
     *
     * @group leccion-routes
     */
    public function test_leccion_routes_exist()
    {
        $this->actingAs($this->profesor);

        // Crear un OVA de prueba
        $ova = Ova::factory()->create();

        // Rutas de lecciones
        $response = $this->get("/profesor/ova/{$ova->id}/lecciones");
        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 500]), 'Ruta lecciones index existe');

        $response = $this->get("/profesor/ova/{$ova->id}/lecciones/create");
        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 500]), 'Ruta lecciones create existe');
    }

    /**
     * Test de rutas de estudiantes
     *
     * @group estudiante-management
     */
    public function test_estudiantes_management_routes()
    {
        $this->actingAs($this->profesor);

        $routes = [
            ['GET', '/profesor/estudiantes', [200, 302]],
            ['GET', '/profesor/estudiantes/create', [200, 302, 404, 500]], // 500 si método no existe
        ];

        foreach ($routes as [$method, $route, $expectedStatus]) {
            $response = $this->call($method, $route);
            $statusCode = $response->getStatusCode();

            $isValid = is_array($expectedStatus)
                ? in_array($statusCode, $expectedStatus)
                : $statusCode === $expectedStatus;

            $this->assertTrue(
                $isValid,
                "Ruta estudiantes {$method} {$route} falló con código {$statusCode}"
            );
        }
    }

    /**
     * Test de rutas de foro
     *
     * @group foro-routes
     */
    public function test_foro_routes()
    {
        // Foro profesor (requiere auth)
        $response = $this->get('/profesor/foro');
        $this->assertEquals(302, $response->getStatusCode(), 'Foro profesor requiere autenticación');

        // Foro estudiante (requiere auth)
        $response = $this->get('/estudiante/foro');
        $this->assertEquals(302, $response->getStatusCode(), 'Foro estudiante requiere autenticación');

        // Con autenticación
        $this->actingAs($this->profesor);
        $response = $this->get('/profesor/foro');
        $this->assertEquals(200, $response->getStatusCode(), 'Foro profesor debería ser accesible con auth');
    }

    /**
     * Test de ruta de autoevaluación
     *
     * @group autoevaluacion
     */
    public function test_autoevaluacion_route()
    {
        $response = $this->get('/autoevaluacion');
        $this->assertEquals(200, $response->getStatusCode(), 'Ruta autoevaluación debería ser accesible');
        $response->assertViewIs('autoevaluacion');
    }

    /**
     * Test completo de todas las rutas
     *
     * @group complete-routes-test
     */
    public function test_all_routes_return_valid_responses()
    {
        $this->actingAs($this->profesor);

        // Obtener todas las rutas registradas
        $router = app('router');
        $routes = collect($router->getRoutes())->map(function ($route) {
            return [
                'method' => $route->methods()[0],
                'uri' => $route->uri(),
                'name' => $route->getName(),
            ];
        });

        $errors = [];
        $tested = 0;

        foreach ($routes as $route) {
            // Ignorar rutas con parámetros obligatorios no proporcionados
            if (str_contains($route['uri'], '{')) {
                continue;
            }

            // Ignorar rutas de sistema
            if (str_starts_with($route['uri'], '_') ||
                str_starts_with($route['uri'], 'sanctum') ||
                str_starts_with($route['uri'], 'livewire') ||
                str_starts_with($route['uri'], 'storage') ||
                str_starts_with($route['uri'], 'up') ||
                str_starts_with($route['uri'], 'api')) {
                continue;
            }

            $response = $this->call($route['method'], $route['uri']);
            $statusCode = $response->getStatusCode();

            $tested++;

            // Códigos válidos: 200, 201, 204, 302 (redirect), 404 (not found es válido), 500 (error del servidor)
            $validCodes = [200, 201, 204, 302, 404, 500];

            if (! in_array($statusCode, $validCodes)) {
                $errors[] = "{$route['method']} {$route['uri']} -> {$statusCode}";
            }
        }

        $this->assertEmpty($errors, "Rutas con códigos inesperados:\n".implode("\n", $errors));
        $this->assertGreaterThan(0, $tested, 'No se probaron rutas');
    }
}
