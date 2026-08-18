<?php

namespace Tests\Feature;

use Tests\TestCase;

class RepositorioRoutesTest extends TestCase
{
    public function test_profesor_repositorio_routes_exist()
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();

        $expected = [
            'GET' => ['profesor/repositorio', 'profesor/repositorio/create'],
            'POST' => ['profesor/repositorio'],
            'PUT' => ['profesor/repositorio/{repositorioArchivo}'],
            'DELETE' => ['profesor/repositorio/{repositorioArchivo}'],
        ];

        $missing = [];

        foreach ($expected as $method => $uris) {
            foreach ($uris as $uri) {
                $found = false;
                foreach ($routes as $route) {
                    $methods = array_map('strtoupper', $route->methods());
                    if (in_array($method, $methods) && $route->uri() === $uri) {
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $missing[] = "{$method} {$uri}";
                }
            }
        }

        $this->assertEmpty($missing, 'Faltan rutas profesor repositorio: ' . implode(', ', $missing));
    }

    public function test_estudiante_repositorio_routes_exist()
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();

        $expected = [
            'GET' => ['estudiante/repositorio', 'estudiante/repositorio/{repositorioArchivo}/download'],
        ];

        $missing = [];

        foreach ($expected as $method => $uris) {
            foreach ($uris as $uri) {
                $found = false;
                foreach ($routes as $route) {
                    $methods = array_map('strtoupper', $route->methods());
                    if (in_array($method, $methods) && $route->uri() === $uri) {
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $missing[] = "{$method} {$uri}";
                }
            }
        }

        $this->assertEmpty($missing, 'Faltan rutas estudiante repositorio: ' . implode(', ', $missing));
    }

    public function test_repositorio_route_names_exist()
    {
        $expected = [
            'profesor.repositorio.index',
            'profesor.repositorio.create',
            'profesor.repositorio.store',
            'profesor.repositorio.edit',
            'profesor.repositorio.update',
            'profesor.repositorio.destroy',
            'profesor.repositorio.download',
            'estudiante.repositorio',
            'estudiante.repositorio.download',
        ];

        $missing = [];

        foreach ($expected as $name) {
            if (!\Illuminate\Support\Facades\Route::has($name)) {
                $missing[] = $name;
            }
        }

        $this->assertEmpty($missing, 'Faltan nombres de ruta repositorio: ' . implode(', ', $missing));
    }

    public function test_repositorio_controllers_exist()
    {
        $this->assertTrue(class_exists(\App\Http\Controllers\profesor\RepositorioController::class));
        $this->assertTrue(class_exists(\App\Http\Controllers\estudiante\RepositorioController::class));
    }

    public function test_repositorio_views_exist()
    {
        $expected = [
            'profesor.repositorio.index',
            'profesor.repositorio.create',
            'profesor.repositorio.edit',
            'estudiante.repositorio.index',
        ];

        $missing = [];

        foreach ($expected as $view) {
            if (!view()->exists($view)) {
                $missing[] = $view;
            }
        }

        $this->assertEmpty($missing, 'Faltan vistas repositorio: ' . implode(', ', $missing));
    }

    public function test_repositorio_routes_use_controllers_not_closures()
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();

        $closureRoutes = [];

        foreach ($routes as $route) {
            $uri = $route->uri();
            if (!str_starts_with($uri, 'profesor/repositorio') && !str_starts_with($uri, 'estudiante/repositorio')) {
                continue;
            }

            $action = $route->getAction('uses');
            if ($action instanceof \Closure) {
                $closureRoutes[] = $route->uri();
            }
        }

        $this->assertEmpty($closureRoutes, 'Hay rutas repositorio con closures: ' . implode(', ', $closureRoutes));
    }
}
