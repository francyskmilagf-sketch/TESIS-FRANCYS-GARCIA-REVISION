@php
    $hotFile = public_path('hot');
    $isDev = file_exists($hotFile) && trim(file_get_contents($hotFile)) !== '';
    if ($isDev) {
        $cssHref = 'http://localhost:5173/resources/css/app.css';
    } elseif (file_exists(public_path('build/manifest.json'))) {
        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
        $cssHref = '/build/'.($manifest['resources/css/app.css']['file'] ?? 'assets/app.css');
    } else {
        $cssHref = '';
    }
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'OVA Runtime')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=orbitron:400,500,600,700|space-grotesk:300,400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ $cssHref }}">
    <script>
(function(){if(typeof window.SCORM_API!=='undefined')return;var e=null;function n(t,o){if(o>10)return null;if(!t)return null;try{if(t.API!=null)return t.API;if(t.API_1484_11!=null)return t.API_1484_11}catch(r){}return n(t.parent,o+1)}window.SCORM_API={initialize:function(){if(e)return true;e=n(window,0);if(e&&e.LMSInitialize){try{e.LMSInitialize('')}catch(t){}}return e!=null},isReady:function(){return e!=null},setScore:function(n,t,o){if(!e)return;try{e.LMSSetValue('cmi.core.score.raw',String(n));e.LMSSetValue('cmi.core.score.max',String(t));e.LMSSetValue('cmi.core.score.min',String(o||0))}catch(r){}},setStatus:function(n){if(!e)return;try{e.LMSSetValue('cmi.core.lesson_status',n)}catch(t){}},setLocation:function(n){if(!e)return;try{e.LMSSetValue('cmi.core.lesson_location',n)}catch(t){}},commit:function(){if(!e)return;try{e.LMSCommit('')}catch(n){}},finish:function(){if(!e)return;try{e.LMSFinish('')}catch(n){}}};document.addEventListener('DOMContentLoaded',function(){window.SCORM_API.initialize()});window.addEventListener('beforeunload',function(){window.SCORM_API.commit();window.SCORM_API.finish()})})();
    </script>
</head>
<body class="font-sans antialiased bg-gray-50">
    <header class="bg-gradient-to-r from-primary-700 to-primary-900 text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <span class="font-display text-xl font-bold tracking-wider">OVA</span>
                    @if(isset($ova) && $ova)
                        <span class="text-primary-300">|</span>
                        <span class="font-medium truncate max-w-md">{{ $ova->titulo ?? 'Objeto Virtual de Aprendizaje' }}</span>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <main class="min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between text-sm text-gray-500">
                <span>OVA - Plataforma de Aprendizaje</span>
                @if(isset($ova) && $ova && ($ova->numero_modulo ?? null))
                    <span>Módulo {{ $ova->numero_modulo }}</span>
                @endif
            </div>
        </div>
    </footer>
</body>
</html>
