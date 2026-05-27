<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

class ValidateRoutes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'routes:validate 
                            {--filter= : Filtrar rutas por patrón}
                            {--group= : Ejecutar solo un grupo de pruebas (public, auth, profesor, estudiante, admin, all)}
                            {--url=http://localhost:8000 : URL base para pruebas}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Valida que todas las rutas respondan correctamente';

    protected $results = [];

    protected $errors = [];

    protected $warnings = [];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Iniciando validación de rutas...');
        $this->newLine();

        $filter = $this->option('filter');
        $group = $this->option('group') ?? 'all';
        $baseUrl = $this->option('url');

        // Obtener todas las rutas
        $routes = collect(Route::getRoutes())->map(function ($route) {
            return [
                'methods' => $route->methods(),
                'uri' => $route->uri(),
                'name' => $route->getName(),
                'action' => $route->getActionName(),
                'middleware' => $route->gatherMiddleware(),
            ];
        });

        // Filtrar si se especificó
        if ($filter) {
            $routes = $routes->filter(function ($route) use ($filter) {
                return str_contains($route['uri'], $filter) ||
                       str_contains($route['name'] ?? '', $filter);
            });
        }

        $this->info("📊 Total de rutas encontradas: {$routes->count()}");
        $this->newLine();

        // Ejecutar grupos de pruebas
        switch ($group) {
            case 'public':
                $this->testPublicRoutes($routes, $baseUrl);
                break;
            case 'auth':
                $this->testAuthRoutes($routes, $baseUrl);
                break;
            case 'profesor':
                $this->testProfesorRoutes($routes, $baseUrl);
                break;
            case 'estudiante':
                $this->testEstudianteRoutes($routes, $baseUrl);
                break;
            case 'admin':
                $this->testAdminRoutes($routes, $baseUrl);
                break;
            case 'all':
            default:
                $this->testPublicRoutes($routes, $baseUrl);
                $this->testAuthRoutes($routes, $baseUrl);
                $this->testProfesorRoutes($routes, $baseUrl);
                $this->testEstudianteRoutes($routes, $baseUrl);
                $this->testAdminRoutes($routes, $baseUrl);
                break;
        }

        $this->printSummary();

        return count($this->errors) > 0 ? 1 : 0;
    }

    protected function testPublicRoutes($routes, $baseUrl)
    {
        $this->info('🌐 Probando rutas públicas...');

        $publicRoutes = [
            '/',
            '/inicio',
            '/login',
            '/register',
            '/autoevaluacion',
        ];

        $bar = $this->output->createProgressBar(count($publicRoutes));
        $bar->start();

        foreach ($publicRoutes as $uri) {
            $this->testRoute('GET', $uri, $baseUrl, [200, 302]);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
    }

    protected function testAuthRoutes($routes, $baseUrl)
    {
        $this->info('🔒 Probando rutas que requieren autenticación (sin login)...');

        $authRoutes = [
            '/dashboard',
            '/profesor/dashboard',
            '/profesor/ova',
            '/estudiante/dashboard',
            '/estudiante/ovas',
            '/admin/dashboard',
        ];

        $bar = $this->output->createProgressBar(count($authRoutes));
        $bar->start();

        foreach ($authRoutes as $uri) {
            // Sin autenticación debería redirigir (302)
            $this->testRoute('GET', $uri, $baseUrl, [302, 301]);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
    }

    protected function testProfesorRoutes($routes, $baseUrl)
    {
        $this->info('👨‍🏫 Probando rutas de profesor...');

        $profesorRoutes = $routes->filter(function ($route) {
            return str_starts_with($route['uri'], 'profesor/') &&
                   ! str_contains($route['uri'], '{'); // Ignorar rutas con parámetros
        });

        $bar = $this->output->createProgressBar($profesorRoutes->count());
        $bar->start();

        foreach ($profesorRoutes as $route) {
            $this->testRoute('GET', '/'.$route['uri'], $baseUrl, [200, 302, 404]);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
    }

    protected function testEstudianteRoutes($routes, $baseUrl)
    {
        $this->info('👨‍🎓 Probando rutas de estudiante...');

        $estudianteRoutes = $routes->filter(function ($route) {
            return str_starts_with($route['uri'], 'estudiante/') &&
                   ! str_contains($route['uri'], '{');
        });

        $bar = $this->output->createProgressBar($estudianteRoutes->count());
        $bar->start();

        foreach ($estudianteRoutes as $route) {
            $this->testRoute('GET', '/'.$route['uri'], $baseUrl, [200, 302, 404]);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
    }

    protected function testAdminRoutes($routes, $baseUrl)
    {
        $this->info('👑 Probando rutas de administrador...');

        $adminRoutes = $routes->filter(function ($route) {
            return str_starts_with($route['uri'], 'admin/') &&
                   ! str_contains($route['uri'], '{');
        });

        $bar = $this->output->createProgressBar($adminRoutes->count());
        $bar->start();

        foreach ($adminRoutes as $route) {
            $this->testRoute('GET', '/'.$route['uri'], $baseUrl, [200, 302, 404]);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
    }

    protected function testRoute($method, $uri, $baseUrl, $expectedCodes)
    {
        $url = $baseUrl.$uri;

        try {
            // Simular petición HTTP
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_NOBODY, true); // HEAD request
            curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $result = [
                'method' => $method,
                'uri' => $uri,
                'status' => $httpCode,
                'expected' => $expectedCodes,
            ];

            if (in_array($httpCode, (array) $expectedCodes)) {
                $result['status_text'] = '✅ OK';
            } else {
                $result['status_text'] = '❌ ERROR';
                $this->errors[] = $result;
            }

            $this->results[] = $result;

        } catch (\Exception $e) {
            $this->errors[] = [
                'method' => $method,
                'uri' => $uri,
                'status' => 'EXCEPTION',
                'error' => $e->getMessage(),
            ];
        }
    }

    protected function printSummary()
    {
        $this->newLine();
        $this->info('📊 RESUMEN DE VALIDACIÓN');
        $this->info(str_repeat('=', 60));

        $total = count($this->results);
        $errors = count($this->errors);
        $success = $total - $errors;

        $this->table(
            ['Métrica', 'Valor'],
            [
                ['Total de rutas probadas', $total],
                ['Rutas exitosas', "✅ {$success}"],
                ['Rutas con errores', "❌ {$errors}"],
                ['Porcentaje de éxito', $total > 0 ? round(($success / $total) * 100, 2).'%' : '0%'],
            ]
        );

        if (count($this->errors) > 0) {
            $this->newLine();
            $this->error('❌ RUTAS CON ERRORES:');
            $this->info(str_repeat('-', 60));

            foreach ($this->errors as $error) {
                $this->error("  {$error['method']} {$error['uri']}");
                $this->line("     Código recibido: {$error['status']}");
                $this->line('     Códigos esperados: '.implode(', ', (array) $error['expected']));
            }
        }

        if (count($this->warnings) > 0) {
            $this->newLine();
            $this->warn('⚠️  ADVERTENCIAS:');
            foreach ($this->warnings as $warning) {
                $this->warn("  - {$warning}");
            }
        }

        $this->newLine();

        if ($errors === 0) {
            $this->info('✅ ¡Todas las rutas validaron correctamente!');
        } else {
            $this->error("❌ Se encontraron {$errors} rutas con problemas.");
            $this->line('💡 Tips:');
            $this->line('   - Asegúrate de que el servidor esté corriendo: php artisan serve');
            $this->line('   - Verifica que las vistas existan');
            $this->line('   - Revisa los logs en storage/logs/laravel.log');
        }
    }
}
