#!/usr/bin/env php
<?php

/**
 * Script de Validación de Rutas - OVA Learning Platform
 *
 * Uso: php validate-routes.php [opciones]
 *
 * Opciones:
 *   --quick        Ejecuta solo pruebas básicas (rápido)
 *   --full         Ejecuta pruebas completas (lento)
 *   --url=URL      Especifica URL base (default: http://127.0.0.1:8000)
 *   --group=GRUPO  Ejecuta solo un grupo: public, auth, profesor, estudiante, admin
 *
 * Ejemplos:
 *   php validate-routes.php
 *   php validate-routes.php --quick
 *   php validate-routes.php --url=http://localhost:8000
 *   php validate-routes.php --group=profesor
 */

require __DIR__.'/../vendor/autoload.php';

use Symfony\Component\Console\Output\ConsoleOutput;

$output = new ConsoleOutput;

// Colores ANSI
$colors = [
    'reset' => "\033[0m",
    'green' => "\033[32m",
    'red' => "\033[31m",
    'yellow' => "\033[33m",
    'blue' => "\033[34m",
    'cyan' => "\033[36m",
];

// Parsear argumentos
$options = getopt('', ['quick', 'full', 'url:', 'group:']);
$baseUrl = $options['url'] ?? 'http://127.0.0.1:8000';
$group = $options['group'] ?? 'all';
$quickMode = isset($options['quick']);
$fullMode = isset($options['full']);

$output->writeln('');
$output->writeln("{$colors['cyan']}╔════════════════════════════════════════════════════════════╗{$colors['reset']}");
$output->writeln("{$colors['cyan']}║     🔍 VALIDADOR DE RUTAS - OVA Learning Platform        ║{$colors['reset']}");
$output->writeln("{$colors['cyan']}╚════════════════════════════════════════════════════════════╝{$colors['reset']}");
$output->writeln('');
$output->writeln('URL Base: '.$colors['blue'].$baseUrl.$colors['reset']);
$modoTexto = $quickMode ? $colors['yellow'].'Rápido'.$colors['reset'] : ($fullMode ? $colors['blue'].'Completo'.$colors['reset'] : $colors['green'].'Normal'.$colors['reset']);
$output->writeln('Modo: '.$modoTexto);
$output->writeln('Grupo: '.$colors['blue'].$group.$colors['reset']);
$output->writeln('');

// Verificar que el servidor esté corriendo
$output->write('Verificando conexión al servidor... ');
$ch = curl_init($baseUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_NOBODY, true);
curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 0) {
    $output->writeln("{$colors['red']}✗ ERROR{$colors['reset']}");
    $output->writeln('');
    $output->writeln("{$colors['red']}❌ No se puede conectar al servidor en {$baseUrl}{$colors['reset']}");
    $output->writeln('');
    $output->writeln($colors['yellow'].'💡 Asegúrate de que el servidor esté corriendo con:'.$colors['reset']);
    $output->writeln('   php artisan serve');
    $output->writeln('');
    exit(1);
}

$output->writeln("{$colors['green']}✓ OK{$colors['reset']} (HTTP {$httpCode})");
$output->writeln('');

// Definir rutas a probar
$testRoutes = [
    'public' => [
        ['GET', '/', 200, 'Página de inicio'],
        ['GET', '/inicio', 200, 'Página inicio explícita'],
        ['GET', '/login', 200, 'Login'],
        ['GET', '/register', 200, 'Registro'],
        ['GET', '/autoevaluacion', 200, 'Autoevaluación'],
    ],
    'auth' => [
        ['GET', '/dashboard', 302, 'Dashboard (redirige)'],
        ['GET', '/profesor/dashboard', 302, 'Dashboard Profesor (redirige)'],
        ['GET', '/estudiante/dashboard', 302, 'Dashboard Estudiante (redirige)'],
        ['GET', '/admin/dashboard', 302, 'Dashboard Admin (redirige)'],
    ],
    'profesor' => [
        ['GET', '/profesor/dashboard', 200, 'Dashboard'],
        ['GET', '/profesor/ova', 200, 'Listado OVAs'],
        ['GET', '/profesor/ova/create', 200, 'Crear OVA'],
        ['GET', '/profesor/foro', 200, 'Foro'],
        ['GET', '/profesor/repositorio', 200, 'Repositorio'],
        ['GET', '/profesor/estudiantes', 200, 'Estudiantes'],
    ],
    'estudiante' => [
        ['GET', '/estudiante/dashboard', 200, 'Dashboard'],
        ['GET', '/estudiante/ovas', 200, 'OVAs'],
        ['GET', '/estudiante/foro', 200, 'Foro'],
        ['GET', '/estudiante/repositorio', 200, 'Repositorio'],
    ],
    'admin' => [
        ['GET', '/admin/dashboard', 200, 'Dashboard'],
        ['GET', '/admin/ova', 200, 'Listado OVAs'],
        ['GET', '/admin/ova/create', 200, 'Crear OVA'],
    ],
];

// Filtrar según grupo
if ($group !== 'all') {
    if (isset($testRoutes[$group])) {
        $testRoutes = [$group => $testRoutes[$group]];
    } else {
        $output->writeln("{$colors['red']}❌ Grupo '{$group}' no encontrado{$colors['reset']}");
        $output->writeln('Grupos disponibles: public, auth, profesor, estudiante, admin, all');
        exit(1);
    }
}

// Si es modo rápido, solo probar rutas públicas
if ($quickMode) {
    $testRoutes = ['public' => $testRoutes['public']];
}

// Ejecutar pruebas
$results = [];
$totalTests = 0;
$passedTests = 0;
$failedTests = 0;

foreach ($testRoutes as $groupName => $routes) {
    $output->writeln('');
    $output->writeln("{$colors['cyan']}▶ Probando grupo: {$groupName}{$colors['reset']}");
    $output->writeln(str_repeat('-', 70));

    foreach ($routes as [$method, $uri, $expectedCode, $description]) {
        $totalTests++;

        $url = $baseUrl.$uri;

        // Hacer petición
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $success = ($httpCode === $expectedCode);

        if ($success) {
            $passedTests++;
            $statusIcon = "{$colors['green']}✓{$colors['reset']}";
        } else {
            $failedTests++;
            $statusIcon = "{$colors['red']}✗{$colors['reset']}";
        }

        $results[] = [
            'group' => $groupName,
            'method' => $method,
            'uri' => $uri,
            'expected' => $expectedCode,
            'actual' => $httpCode,
            'status' => $success,
            'description' => $description,
        ];

        $statusText = $success
            ? "{$colors['green']}✓{$colors['reset']}"
            : "{$colors['red']}✗ {$httpCode}≠{$expectedCode}{$colors['reset']}";

        $output->writeln(sprintf(
            '  %s %-6s %-35s %s',
            $statusText,
            $method,
            $uri,
            $colors['gray'].$description.$colors['reset']
        ));
    }
}

// Mostrar resumen
$output->writeln('');
$output->writeln("{$colors['cyan']}".str_repeat('=', 70)."{$colors['reset']}");
$output->writeln("{$colors['cyan']}                    📊 RESUMEN DE RESULTADOS{$colors['reset']}");
$output->writeln("{$colors['cyan']}".str_repeat('=', 70)."{$colors['reset']}");
$output->writeln('');

$percentage = $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 2) : 0;

$output->writeln(sprintf(
    "  {$colors['blue']}Total de pruebas:{$colors['reset']}    %d",
    $totalTests
));
$output->writeln(sprintf(
    "  {$colors['green']}Exitosas:{$colors['reset']}          %d (%s%%)",
    $passedTests,
    $percentage
));
$output->writeln(sprintf(
    "  {$colors['red']}Fallidas:{$colors['reset']}          %d",
    $failedTests
));

$output->writeln('');

if ($failedTests > 0) {
    $output->writeln("{$colors['red']}❌ RUTAS CON ERRORES:{$colors['reset']}");
    $output->writeln('');

    foreach ($results as $result) {
        if (! $result['status']) {
            $output->writeln(sprintf(
                "  {$colors['red']}✗{$colors['reset']} %s %s",
                $result['method'],
                $result['uri']
            ));
            $output->writeln("     Esperado: HTTP {$result['expected']}");
            $output->writeln("     Recibido: HTTP {$result['actual']}");
            $output->writeln('');
        }
    }

    $output->writeln("{$colors['yellow']}💡 Posibles causas:{$colors['reset']}");
    $output->writeln('   • El servidor no está corriendo');
    $output->writeln('   • Falta la vista o controlador');
    $output->writeln('   • Error en la base de datos');
    $output->writeln('   • Problema de autenticación');
    $output->writeln('');
    $output->writeln("{$colors['yellow']}📋 Comandos útiles:{$colors['reset']}");
    $output->writeln('   php artisan route:list        # Listar todas las rutas');
    $output->writeln('   php artisan cache:clear       # Limpiar caché');
    $output->writeln('   php artisan view:clear        # Limpiar vistas compiladas');
    $output->writeln('   tail -f storage/logs/*.log    # Ver logs');
    $output->writeln('');

    exit(1);
} else {
    $output->writeln("{$colors['green']}✅ ¡TODAS LAS RUTAS VALIDARON CORRECTAMENTE!{$colors['reset']}");
    $output->writeln('');

    if (! $quickMode) {
        $output->writeln("{$colors['cyan']}💡 Pruebas adicionales disponibles:{$colors['reset']}");
        $output->writeln('   php artisan test                    # PHPUnit tests');
        $output->writeln('   php artisan routes:validate         # Comando Artisan');
        $output->writeln('   npx playwright test                 # Tests E2E');
        $output->writeln('');
    }

    exit(0);
}
