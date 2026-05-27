<?php

namespace App\Services;

use App\Models\Ova;

class OvaHtmlExportService
{
    private const FONTS_URL = 'https://fonts.bunny.net/css?family=orbitron:400,500,600,700|space-grotesk:300,400,500,600,700&display=swap';
    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp', 'bmp', 'ico'];

    public function export(Ova $ova, string $cssSource = 'auto'): string
    {
        $html = view('ova-runtime.show', compact('ova'))->render();

        $html = $this->embedStyles($html, $cssSource);

        return $html;
    }

    public function exportToFile(Ova $ova, string $cssSource = 'auto'): string
    {
        $html = $this->export($ova, $cssSource);

        $exportDir = storage_path('exports/ova-' . $ova->id);
        $this->createDir($exportDir);
        $this->createDir($exportDir . '/assets/images');
        $this->createDir($exportDir . '/assets/files');

        $assetPaths = $this->collectAssetPaths($ova, $html);

        foreach ($assetPaths as $fullPath => $relativePath) {
            $sourcePath = public_path('storage/' . $relativePath);
            if (!file_exists($sourcePath)) {
                continue;
            }

            $extension = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));
            $isImage = in_array($extension, self::IMAGE_EXTENSIONS, true);
            $assetsSubdir = $isImage ? 'assets/images' : 'assets/files';

            $targetDir = $exportDir . '/' . $assetsSubdir;
            $subdir = dirname($relativePath);
            if ($subdir !== '.') {
                $targetDir .= '/' . $subdir;
                $this->createDir($targetDir);
            }

            copy($sourcePath, $targetDir . '/' . basename($relativePath));

            $html = str_replace($fullPath, $assetsSubdir . '/' . $relativePath, $html);
        }

        $html = str_replace("'/storage/' + ", "'assets/images/' + ", $html);

        $path = $exportDir . '/index.html';
        file_put_contents($path, $html);

        return $path;
    }

    private function collectAssetPaths(Ova $ova, string $html): array
    {
        $paths = [];

        preg_match_all('/\/storage\/([^\s"\'<>]+)/', $html, $matches);
        foreach ($matches[1] as $path) {
            $paths['/storage/' . $path] = $path;
        }

        foreach ($ova->lecciones as $leccion) {
            foreach ($leccion->actividadesRefuerzo as $actividad) {
                foreach ($actividad->dragdropItems as $item) {
                    if ($item->imagen) {
                        $path = 'actividades/' . $item->imagen;
                        $paths['/storage/' . $path] = $path;
                    }
                }

                if ($actividad->memoria) {
                    foreach ($actividad->memoria->cartas as $carta) {
                        foreach ([$carta->contenido, $carta->contenido_2] as $content) {
                            if ($content && preg_match('/\.(jpeg|jpg|gif|png)$/i', $content)) {
                                $paths['/storage/' . $content] = $content;
                            }
                        }
                    }
                }
            }

            if ($leccion->bloques) {
                $bloquesHtml = is_array($leccion->bloques)
                    ? implode(' ', $leccion->bloques)
                    : (string) $leccion->bloques;
                preg_match_all('/\/storage\/([^\s"\'<>]+)/', $bloquesHtml, $blockMatches);
                foreach ($blockMatches[1] as $path) {
                    $paths['/storage/' . $path] = $path;
                }
            }
        }

        return $paths;
    }

    public function exportToZip(Ova $ova, string $cssSource = 'auto'): string
    {
        $folderPath = $this->exportToFile($ova, $cssSource);
        $exportDir = dirname($folderPath);
        $zipName = 'ova-' . $ova->id . '.ova.zip';
        $zipPath = dirname($exportDir) . '/' . $zipName;

        $zip = new \ZipArchive;
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException("No se pudo crear el ZIP en: {$zipPath}");
        }

        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($exportDir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $file) {
            $relativePath = basename($exportDir) . '/' . substr($file->getPathname(), strlen($exportDir) + 1);
            $zip->addFile($file->getPathname(), $relativePath);
        }

        $zip->close();

        return $zipPath;
    }

    private function createDir(string $path): void
    {
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
    }

    private function embedStyles(string $html, string $cssSource): string
    {
        $cssSource = $this->resolveCssSource($cssSource);
        $html = $this->removeExternalLinks($html);

        if ($cssSource === 'cdn') {
            return $this->injectCdnStyles($html);
        }

        return $this->injectBuildStyles($html);
    }

    private function resolveCssSource(string $cssSource): string
    {
        if ($cssSource !== 'auto') {
            return $cssSource;
        }

        return file_exists(public_path('build/manifest.json')) ? 'build' : 'cdn';
    }

    private function removeExternalLinks(string $html): string
    {
        $html = preg_replace('/<link[^>]*href="[^"]*fonts\.bunny\.net[^>]*\/?>/i', '', $html);
        $html = preg_replace('/<link[^>]*rel="preconnect"[^>]*\/?>/i', '', $html);
        $html = preg_replace('/<link[^>]*rel="stylesheet"[^>]*\/?>/i', '', $html);

        return $html;
    }

    private function injectCdnStyles(string $html): string
    {
        $fontStyle = "@import url('" . self::FONTS_URL . "');\n";
        $tailwindConfig = $this->extractTailwindConfigForCdn();
        $cdnScript = '<script src="https://cdn.tailwindcss.com"></script>';

        $html = str_replace(
            '</head>',
            "<style>\n{$fontStyle}\n</style>\n"
            . "<script>{$tailwindConfig}</script>\n"
            . "{$cdnScript}\n"
            . "</head>",
            $html
        );

        return $html;
    }

    private function injectBuildStyles(string $html): string
    {
        $content = $this->readCompiledCss();
        $html = str_replace('</head>', "<style>\n{$content}\n</style>\n</head>", $html);

        return $html;
    }

    private function readCompiledCss(): string
    {
        $content = "@import url('" . self::FONTS_URL . "');\n\n";

        $manifestPath = public_path('build/manifest.json');
        if (!file_exists($manifestPath)) {
            throw new \RuntimeException(
                "No se encontró el build de Vite en public/build/.\n"
                . "Ejecuta 'npm run build' primero.\n"
                . "El modo 'auto' usa CDN como fallback cuando no hay build."
            );
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);
        $cssEntry = $manifest['resources/css/app.css'] ?? null;

        if (!$cssEntry || !isset($cssEntry['file'])) {
            throw new \RuntimeException(
                "No se encontró resources/css/app.css en el manifest de Vite.\n"
                . "Verifica que 'npm run build' se haya ejecutado correctamente."
            );
        }

        $cssPath = public_path('build/' . $cssEntry['file']);
        if (!file_exists($cssPath)) {
            throw new \RuntimeException(
                "Archivo CSS compilado no encontrado: {$cssPath}\n"
                . "Ejecuta 'npm run build' nuevamente."
            );
        }

        $content .= file_get_contents($cssPath);

        return $content;
    }

    private function extractTailwindConfigForCdn(): string
    {
        $configPath = base_path('tailwind.config.js');
        if (!file_exists($configPath)) {
            return 'tailwind.config = { theme: { extend: {} } };';
        }

        $content = file_get_contents($configPath);
        $content = preg_replace('/^import\s+.*?;/m', '', $content);
        $content = preg_replace('/^export\s+default\s*/m', '', $content);
        $content = preg_replace('#/\*\*.*?\*/#s', '', $content);
        $content = str_replace("'", '"', $content);
        $content = str_replace(
            '...defaultTheme.fontFamily.sans',
            '"ui-sans-serif", "system-ui", "sans-serif", "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji"',
            $content
        );
        $content = preg_replace('/content\s*:\s*\[.*?\],\s*/s', '', $content);
        $content = preg_replace('/,\s*plugins\s*:\s*\[.*?\]/s', '', $content);
        $content = preg_replace('/,\s*}/s', "\n}", $content);
        $content = preg_replace('/\n{3,}/s', "\n\n", $content);
        $content = trim($content);

        return "tailwind.config = {$content};";
    }
}
