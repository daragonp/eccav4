<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Notifica al protocolo IndexNow (Bing, DuckDuckGo, Yandex, etc.)
 * cuando se publican o actualizan URLs públicas del sitio.
 */
class IndexNowService
{
    /**
     * Envía una única URL a IndexNow.
     */
    public function submitUrl(string $url): bool
    {
        return $this->submitUrls([$url]);
    }

    /**
     * Envía un lote de URLs absolutas (o rutas relativas) a IndexNow.
     * Nunca lanza excepciones hacia el usuario/admin ante fallos de red.
     *
     * @param array<int, string> $urls
     */
    public function submitUrls(array $urls): bool
    {
        $key = trim((string) config('services.indexnow.key'));
        if ($key === '') {
            return false;
        }

        if (! app()->environment('production') && ! app()->runningUnitTests() && ! app()->runningInConsole()) {
            return false;
        }

        $baseUrl = rtrim(url('/'), '/');
        $host = parse_url($baseUrl, PHP_URL_HOST);
        if (empty($host)) {
            return false;
        }

        $normalized = [];
        foreach ($urls as $url) {
            $url = trim((string) $url);
            if ($url === '') {
                continue;
            }
            if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://')) {
                $url = $url === '/' ? $baseUrl . '/' : $baseUrl . '/' . ltrim($url, '/');
            }
            if (parse_url($url, PHP_URL_HOST) === $host) {
                $normalized[$url] = $url;
            }
        }

        if (empty($normalized)) {
            return false;
        }

        $endpoint = (string) config('services.indexnow.endpoint', 'https://api.indexnow.org/indexnow');
        $keyLocation = $baseUrl . '/' . $key . '.txt';

        try {
            $sentAll = true;
            foreach (array_chunk(array_values($normalized), 10000) as $batch) {
                $response = Http::timeout(5)
                    ->acceptJson()
                    ->post($endpoint, [
                        'host'        => $host,
                        'key'         => $key,
                        'keyLocation' => $keyLocation,
                        'urlList'     => $batch,
                    ]);

                if (! $response->successful()) {
                    $sentAll = false;
                    Log::warning('IndexNow rechazó el lote de URLs', [
                        'status' => $response->status(),
                        'count'  => count($batch),
                    ]);
                }
            }

            return $sentAll;
        } catch (\Throwable $e) {
            Log::warning('IndexNow no pudo enviar notificación', [
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
