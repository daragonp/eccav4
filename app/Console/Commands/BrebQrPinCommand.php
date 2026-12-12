<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Calcula y fija el hash SHA-256 del código QR oficial de Bre-B en .env
 * para proteger la página de donaciones contra alteraciones no autorizadas.
 */
class BrebQrPinCommand extends Command
{
    protected $signature = 'breb:pin
                            {path=images/donate/breb-qr-oficial.png : Ruta relativa dentro de public/ de la imagen QR oficial del banco}
                            {--write : Actualizar BREB_QR_IMAGE_PATH y BREB_QR_SHA256 en .env}';

    protected $description = 'Calcula y fija el hash SHA-256 del QR oficial de Bre-B para protección contra alteraciones';

    public function handle(): int
    {
        $relative = ltrim((string) $this->argument('path'), '/');
        $publicRoot = realpath(public_path());
        $fullPath = realpath(public_path($relative));

        if (! $publicRoot || ! $fullPath || ! str_starts_with($fullPath, $publicRoot . DIRECTORY_SEPARATOR) || ! is_file($fullPath)) {
            $this->error("No se encontró el archivo dentro de public/: {$relative}");

            return self::FAILURE;
        }

        $hash = hash_file('sha256', $fullPath);
        $this->info('Archivo verificado: public/' . $relative);
        $this->line('SHA-256: ' . $hash);
        $this->newLine();
        $this->line("BREB_QR_IMAGE_PATH={$relative}");
        $this->line("BREB_QR_SHA256={$hash}");

        if ($this->option('write')) {
            $envPath = base_path('.env');
            if (! is_file($envPath)) {
                $this->error('No existe .env en la raíz del proyecto.');

                return self::FAILURE;
            }

            $content = file_get_contents($envPath);
            $content = $this->upsertEnv($content, 'BREB_QR_IMAGE_PATH', $relative);
            $content = $this->upsertEnv($content, 'BREB_QR_SHA256', $hash);
            file_put_contents($envPath, $content);

            $this->info('Variables actualizadas en .env. Ejecuta `php artisan config:clear` si la configuración estaba cacheada.');
        }

        return self::SUCCESS;
    }

    private function upsertEnv(string $content, string $key, string $value): string
    {
        $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';
        $line = $key . '=' . $value;

        if (preg_match($pattern, $content)) {
            return (string) preg_replace($pattern, $line, $content);
        }

        return rtrim($content) . "\n" . $line . "\n";
    }
}
