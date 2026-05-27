<?php

namespace App\Console\Commands;

use App\Models\Ova;
use App\Services\OvaExportService;
use App\Services\OvaHtmlExportService;
use App\Services\OvaSchemaValidator;
use Illuminate\Console\Command;

class OvaExport extends Command
{
    protected $signature = 'ova:export {id : The ID of the OVA to export}
        {--format=json : Export format: json, html or scorm}
        {--css=auto : CSS source for html export: auto, build (from Vite) or cdn (Tailwind CDN)}';

    protected $description = 'Export a complete OVA to JSON, standalone HTML or SCORM package';

    public function handle(): int
    {
        $id = $this->argument('id');
        $format = $this->option('format');
        $cssSource = $this->option('css');

        if (!in_array($format, ['json', 'html', 'scorm'], true)) {
            $this->error("Invalid format '{$format}'. Use 'json', 'html' or 'scorm'.");

            return 1;
        }

        if ($format === 'html' && !in_array($cssSource, ['auto', 'build', 'cdn'], true)) {
            $this->error("Invalid css source '{$cssSource}'. Use 'auto', 'build' or 'cdn'.");

            return 1;
        }

        $ova = Ova::with([
            'lecciones.actividadesRefuerzo.dragdropItems',
            'lecciones.actividadesRefuerzo.crucigrama.palabras',
            'lecciones.actividadesRefuerzo.sopaDeLetras.palabras',
            'lecciones.actividadesRefuerzo.memoria.cartas',
            'lecciones.actividadesRefuerzo.preguntas.opciones',
            'lecciones.autoevaluacionRelacion.preguntas.opciones',
            'guia',
        ])->find($id);

        if (! $ova) {
            $this->error("OVA with ID {$id} not found.");

            return 1;
        }

        $this->info("Exporting OVA: {$ova->titulo} (ID: {$id}) to {$format}...");

        if ($format === 'html') {
            return $this->exportHtml($ova, $cssSource);
        }

        if ($format === 'scorm') {
            return $this->exportScorm($ova);
        }

        return $this->exportJson($ova);
    }

    private function exportJson(Ova $ova): int
    {
        try {
            $exportService = new OvaExportService;
            $json = $exportService->exportToJson($ova);
        } catch (\InvalidArgumentException $e) {
            $this->error('Validation failed: '.$e->getMessage());

            return 1;
        } catch (\Throwable $e) {
            $this->error('Export error: '.$e->getMessage());

            return 1;
        }

        $exportDir = storage_path('exports');

        if (! is_dir($exportDir)) {
            mkdir($exportDir, 0755, true);
        }

        $filename = "ova-{$ova->id}.json";
        $path = $exportDir.DIRECTORY_SEPARATOR.$filename;

        if (file_put_contents($path, $json) === false) {
            $this->warn("Could not write file to {$path}.");
            $this->line('JSON content (stdout):');
            $this->line($json);

            return 1;
        }

        $this->info("Exported to: {$path}");

        return 0;
    }

    private function exportHtml(Ova $ova, string $cssSource): int
    {
        try {
            $service = new OvaHtmlExportService;
            $path = $service->exportToFile($ova, $cssSource);
        } catch (\Throwable $e) {
            $this->error('Export error: '.$e->getMessage());

            return 1;
        }

        $this->info("Exported to: {$path}");
        $this->line('This HTML file is self-contained. Open it in any browser.');

        return 0;
    }

    private function exportScorm(Ova $ova): int
    {
        try {
            $service = new OvaScormExportService;
            $path = $service->exportToScorm($ova);
        } catch (\Throwable $e) {
            $this->error('Export error: '.$e->getMessage());

            return 1;
        }

        $this->info("Exported to: {$path}");
        $this->line('This SCORM package can be uploaded to any LMS (Moodle, Canvas, etc).');

        return 0;
    }
}
