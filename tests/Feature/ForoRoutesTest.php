<?php

namespace Tests\Feature;

use Tests\TestCase;

class ForoRoutesTest extends TestCase
{
    public function test_profesor_foro_routes_exist()
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();

        $expected = [
            'GET' => ['profesor/foro', 'profesor/foro/create', 'profesor/foro/config', 'profesor/foro/{foroTema}', 'profesor/foro/{foroTema}/edit'],
            'POST' => ['profesor/foro', 'profesor/foro/{foroTema}/respuestas'],
            'PUT' => ['profesor/foro/config', 'profesor/foro/{foroTema}', 'profesor/foro/{foroTema}/cerrar'],
            'DELETE' => ['profesor/foro/{foroTema}', 'profesor/foro/{foroTema}/respuestas/{respuesta}'],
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

        $this->assertEmpty($missing, 'Faltan rutas profesor foro: ' . implode(', ', $missing));
    }

    public function test_estudiante_foro_routes_exist()
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();

        $expected = [
            'GET' => ['estudiante/foro', 'estudiante/foro/create', 'estudiante/foro/{foroTema}', 'estudiante/foro/{foroTema}/edit', 'estudiante/ovas/{ova}/foro'],
            'POST' => ['estudiante/foro', 'estudiante/foro/{foroTema}/respuestas'],
            'PUT' => ['estudiante/foro/{foroTema}'],
            'DELETE' => ['estudiante/foro/{foroTema}', 'estudiante/foro/{foroTema}/respuestas/{respuesta}'],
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

        $this->assertEmpty($missing, 'Faltan rutas estudiante foro: ' . implode(', ', $missing));
    }

    public function test_foro_route_names_exist()
    {
        $expected = [
            'profesor.foro.index',
            'profesor.foro.create',
            'profesor.foro.store',
            'profesor.foro.show',
            'profesor.foro.edit',
            'profesor.foro.update',
            'profesor.foro.destroy',
            'profesor.foro.config',
            'profesor.foro.config.update',
            'profesor.foro.respuestas.store',
            'profesor.foro.cerrar',
            'profesor.foro.respuestas.destroy',
            'estudiante.foro',
            'estudiante.foro.create',
            'estudiante.foro.store',
            'estudiante.foro.show',
            'estudiante.foro.edit',
            'estudiante.foro.update',
            'estudiante.foro.destroy',
            'estudiante.foro.respuestas.store',
            'estudiante.foro.respuestas.destroy',
            'estudiante.ova.foro',
        ];

        $missing = [];

        foreach ($expected as $name) {
            if (!\Illuminate\Support\Facades\Route::has($name)) {
                $missing[] = $name;
            }
        }

        $this->assertEmpty($missing, 'Faltan nombres de ruta foro: ' . implode(', ', $missing));
    }

    public function test_foro_controllers_exist()
    {
        $this->assertTrue(class_exists(\App\Http\Controllers\profesor\ForoController::class));
        $this->assertTrue(class_exists(\App\Http\Controllers\estudiante\ForoController::class));
    }

    public function test_foro_views_exist()
    {
        $expected = [
            'profesor.foro.index',
            'profesor.foro.show',
            'profesor.foro.create',
            'profesor.foro.edit',
            'profesor.foro.config',
            'estudiante.foro.index',
            'estudiante.foro.show',
            'estudiante.foro.create',
        ];

        $missing = [];

        foreach ($expected as $view) {
            if (!view()->exists($view)) {
                $missing[] = $view;
            }
        }

        $this->assertEmpty($missing, 'Faltan vistas foro: ' . implode(', ', $missing));
    }

    public function test_foro_routes_use_controllers_not_closures()
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();

        $closureRoutes = [];

        foreach ($routes as $route) {
            $uri = $route->uri();
            if (!str_starts_with($uri, 'profesor/foro') && !str_starts_with($uri, 'estudiante/foro')) {
                continue;
            }

            $action = $route->getAction('uses');
            if ($action instanceof \Closure) {
                $closureRoutes[] = $route->uri();
            }
        }

        $this->assertEmpty($closureRoutes, 'Hay rutas foro con closures: ' . implode(', ', $closureRoutes));
    }
}
