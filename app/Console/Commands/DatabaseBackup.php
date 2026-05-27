<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class DatabaseBackup extends Command
{
    protected $signature = 'db:backup
                            {--compress : Comprimir el backup en ZIP}
                            {--keep= : Número de backups recientes a conservar}
                            {--path= : Ruta personalizada para guardar el backup}';

    protected $description = 'Genera un backup completo de la base de datos (estructura + datos)';

    public function handle(): int
    {
        $dbHost = config('database.connections.mysql.host');
        $dbPort = config('database.connections.mysql.port');
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');

        if (! $dbName || $dbName === 'laravel') {
            $this->error('Base de datos no configurada en .env');

            return self::FAILURE;
        }

        $backupDir = $this->option('path') ?: storage_path('backups');
        if (! File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $timestamp = now()->format('Y-m-d_H-i-s');
        $sqlFile = "{$backupDir}/backup_{$timestamp}.sql";
        $zipFile = "{$backupDir}/backup_{$timestamp}.zip";

        $this->line("📦 Respaldando base de datos: <comment>{$dbName}</comment>");
        $this->line("   Host: {$dbHost}:{$dbPort}");
        $this->line('');

        $this->components->task('Exportando con mysqldump', function () use ($dbHost, $dbPort, $dbName, $dbUser, $dbPass, $sqlFile) {
            $command = sprintf(
                'mysqldump --host=%s --port=%s --user=%s --password=%s --routines --events --triggers --add-drop-database --databases %s > "%s" 2>&1',
                escapeshellarg($dbHost),
                escapeshellarg($dbPort),
                escapeshellarg($dbUser),
                escapeshellarg($dbPass),
                escapeshellarg($dbName),
                $sqlFile
            );
            exec($command, $output, $exitCode);

            return $exitCode === 0;
        });

        if (! file_exists($sqlFile) || filesize($sqlFile) === 0) {
            $this->error('Error: El archivo SQL está vacío o no se generó. Verifica credenciales.');

            return self::FAILURE;
        }

        if ($this->option('compress')) {
            $this->components->task('Comprimiendo en ZIP', function () use ($sqlFile, $zipFile) {
                try {
                    $zip = new \ZipArchive;
                    if ($zip->open($zipFile, \ZipArchive::CREATE) === true) {
                        $zip->addFile($sqlFile, basename($sqlFile));
                        $zip->close();
                        unlink($sqlFile);

                        return true;
                    }

                    return false;
                } catch (\Exception $e) {
                    return false;
                }
            });
            $finalFile = $zipFile;
        } else {
            $finalFile = $sqlFile;
        }

        $size = $this->humanFilesize(filesize($finalFile));

        $this->line('');
        $this->components->twoColumnDetail('<fg=green>✓ Backup completado</>', basename($finalFile));
        $this->components->twoColumnDetail('Ruta', $finalFile);
        $this->components->twoColumnDetail('Tamaño', $size);

        $keep = $this->option('keep');
        if ($keep) {
            $this->cleanOldBackups($backupDir, (int) $keep);
        }

        return self::SUCCESS;
    }

    private function cleanOldBackups(string $dir, int $keep): void
    {
        $pattern = $this->option('compress') ? 'backup_*.zip' : 'backup_*.sql';
        $files = collect(File::glob($dir.'/'.$pattern))
            ->sortByDesc(fn ($f) => filemtime($f));

        $deleted = 0;
        foreach ($files->slice($keep) as $oldFile) {
            File::delete($oldFile);
            $deleted++;
        }

        if ($deleted > 0) {
            $this->components->twoColumnDetail('Backups eliminados (antiguos)', "{$deleted} archivo(s)");
        }
    }

    private function humanFilesize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2).' '.$units[$i];
    }
}
