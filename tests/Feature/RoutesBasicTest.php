<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Tests básicos de rutas sin necesidad de base de datos
 * Estos tests verifican que las rutas existan y respondan
 */
class RoutesBasicTest extends TestCase
{
    /**
     * Test que las rutas públicas básicas respondan
     */
    public function test_basic_public_routes_exist()
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();

        $requiredRoutes = [
            'GET' => [
                '/',
                '/inicio',
                '/login',
                '/register',
                '/autoevaluacion',
                '/dashboard',
                '/profesor/dashboard',
                '/profesor/ova',
                '/profesor/foro',
                '/profesor/repositorio',
                '/profesor/estudiantes',
                '/estudiante/dashboard',
                '/estudiante/ovas',
                '/estudiante/foro',
                '/estudiante/repositorio',
                '/admin/dashboard',
                '/admin/ova',
            ],
            'POST' => [
                '/login',
                '/register',
                '/logout',
            ],
        ];

        $missingRoutes = [];

        foreach ($requiredRoutes as $method => $uris) {
            foreach ($uris as $uri) {
                $found = false;
                $uriClean = $uri === '/' ? '/' : ltrim($uri, '/');
                foreach ($routes as $route) {
                    $methods = array_map('strtoupper', $route->methods());
                    if (in_array($method, $methods) && $route->uri() === $uriClean) {
                        $found = true;
                        break;
                    }
                }

                if (! $found) {
                    $missingRoutes[] = "{$method} {$uri}";
                }
            }
        }

        $this->assertEmpty($missingRoutes, 'Faltan las siguientes rutas: '.implode(', ', $missingRoutes));
    }

    /**
     * Test que las rutas tengan nombres correctos
     */
    public function test_routes_have_names()
    {
        $requiredNamedRoutes = [
            'login',
            'register',
            'logout',
            'dashboard',
            'profesor.dashboard',
            'profesor.ova.index',
            'profesor.foro.index',
            'profesor.repositorio.index',
            'profesor.estudiantes.index',
            'estudiante.dashboard',
            'estudiante.ova.index',
            'estudiante.foro',
            'estudiante.repositorio',
            'admin.dashboard',
            'admin.ova.index',
        ];

        $missingNames = [];

        foreach ($requiredNamedRoutes as $routeName) {
            if (! \Illuminate\Support\Facades\Route::has($routeName)) {
                $missingNames[] = $routeName;
            }
        }

        $this->assertEmpty($missingNames, 'Faltan las siguientes rutas nombradas: '.implode(', ', $missingNames));
    }

    /**
     * Test que los controladores existan
     */
    public function test_controllers_exist()
    {
        $requiredControllers = [
            \App\Http\Controllers\sumaController::class,
            \App\Http\Controllers\productoController::class,
            \App\Http\Controllers\H5PController::class,
            \App\Http\Controllers\profesor\ProfesorController::class,
            \App\Http\Controllers\profesor\OvaController::class,
            \App\Http\Controllers\profesor\LeccionController::class,
            \App\Http\Controllers\estudiante\EstudianteController::class,
            \App\Http\Controllers\estudiante\OvaEstudianteController::class,
            \App\Http\Controllers\administrador\AdministradorController::class,
        ];

        $missingControllers = [];

        foreach ($requiredControllers as $controller) {
            if (! class_exists($controller)) {
                $missingControllers[] = $controller;
            }
        }

        $this->assertEmpty($missingControllers, 'Faltan los siguientes controladores: '.implode(', ', $missingControllers));
    }

    /**
     * Test que las vistas existan
     */
    public function test_views_exist()
    {
        $requiredViews = [
            'inicio',
            'dashboard',
            'estudiante.dashboard',
            'estudiante.foro.index',
            'autoevaluacion',
            'profesor.dashboard',
            'profesor.foro.index',
            'profesor.repositorio.index',
            'admin.dashboard',
        ];

        $missingViews = [];

        foreach ($requiredViews as $view) {
            if (! view()->exists($view)) {
                $missingViews[] = $view;
            }
        }

        $this->assertEmpty($missingViews, 'Faltan las siguientes vistas: '.implode(', ', $missingViews));
    }

    /**
     * Test que las rutas públicas respondan con código válido
     */
    public function test_public_routes_return_valid_status()
    {
        $publicRoutes = [
            '/',
            '/inicio',
            '/login',
            '/register',
        ];

        foreach ($publicRoutes as $route) {
            $response = $this->get($route);
            $this->assertTrue(
                in_array($response->getStatusCode(), [200, 302]),
                "Ruta {$route} debería retornar 200 o 302, pero retornó {$response->getStatusCode()}"
            );
        }
    }

    /**
     * Test que autoevaluación funcione
     */
    public function test_autoevaluacion_route_works()
    {
        $response = $this->get('/autoevaluacion');
        $response->assertStatus(200);
        $response->assertViewIs('autoevaluacion');
    }

    /**
     * Test que las rutas protegidas redirijan al login
     */
    public function test_protected_routes_redirect_to_login()
    {
        $protectedRoutes = [
            '/dashboard',
            '/profesor/dashboard',
            '/estudiante/dashboard',
            '/admin/dashboard',
        ];

        foreach ($protectedRoutes as $route) {
            $response = $this->get($route);
            $this->assertTrue(
                in_array($response->getStatusCode(), [302, 301]),
                "Ruta protegida {$route} debería redirigir (302), pero retornó {$response->getStatusCode()}"
            );
        }
    }

    /**
     * Test que el grupo profesor tenga middleware auth
     */
    public function test_profesor_group_has_auth_middleware()
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();

        $profesorRoutes = [];
        foreach ($routes as $route) {
            if (str_starts_with($route->uri(), 'profesor/')) {
                $profesorRoutes[] = $route;
            }
        }

        $this->assertNotEmpty($profesorRoutes, 'Debería haber rutas de profesor');

        foreach ($profesorRoutes as $route) {
            $middleware = $route->gatherMiddleware();
            $this->assertContains(
                'auth',
                $middleware,
                "Ruta {$route->uri()} debería tener middleware auth"
            );
        }
    }

    /**
     * Test que no haya rutas duplicadas
     */
    public function test_no_duplicate_routes()
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();
        $routeSignatures = [];
        $duplicates = [];

        foreach ($routes as $route) {
            $signature = implode('|', $route->methods()).':'.$route->uri();

            if (in_array($signature, $routeSignatures)) {
                $duplicates[] = $signature;
            } else {
                $routeSignatures[] = $signature;
            }
        }

        $this->assertEmpty($duplicates, 'Hay rutas duplicadas: '.implode(', ', $duplicates));
    }

    /**
     * Test resumen de todas las rutas
     */
    public function test_routes_summary()
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();

        $stats = [
            'total' => 0,
            'get' => 0,
            'post' => 0,
            'put' => 0,
            'delete' => 0,
            'patch' => 0,
            'named' => 0,
        ];

        foreach ($routes as $route) {
            $stats['total']++;

            $methods = $route->methods();
            foreach ($methods as $method) {
                if ($method !== 'HEAD') {
                    $method = strtolower($method);
                    if (isset($stats[$method])) {
                        $stats[$method]++;
                    }
                }
            }

            if ($route->getName()) {
                $stats['named']++;
            }
        }

        // Verificar que haya un número razonable de rutas
        $this->assertGreaterThan(50, $stats['total'], 'Debería haber más de 50 rutas registradas');
        $this->assertGreaterThan(0, $stats['get'], 'Debería haber rutas GET');
        $this->assertGreaterThan(0, $stats['post'], 'Debería haber rutas POST');

        // Mostrar estadísticas
        fwrite(STDOUT, "\n📊 Estadísticas de Rutas:\n");
        fwrite(STDOUT, "   Total: {$stats['total']}\n");
        fwrite(STDOUT, "   GET: {$stats['get']}\n");
        fwrite(STDOUT, "   POST: {$stats['post']}\n");
        fwrite(STDOUT, "   PUT: {$stats['put']}\n");
        fwrite(STDOUT, "   DELETE: {$stats['delete']}\n");
        fwrite(STDOUT, "   Con nombre: {$stats['named']}\n\n");
    }
}
