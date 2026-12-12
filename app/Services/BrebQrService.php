<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * Resuelve y verifica criptográficamente el código QR oficial de Bre-B.
 *
 * Seguridad contra alteración/suplantación:
 *   - La ruta y el hash SHA-256 esperado viven exclusivamente en .env / config
 *     (fuera de la base de datos, inmunes a SQLi o compromiso del panel admin).
 *   - En cada render se recalcula el hash SHA-256 del archivo en disco y se
 *     compara en tiempo constante (hash_equals). Si no coincide o falta el hash,
 *     se bloquea el QR y se registra una alerta crítica.
 *   - El QR verificado se entrega embebido como data URI inline para evitar
 *     peticiones a terceros o reemplazos en tránsito.
 */
class BrebQrService
{
    private const ALLOWED_MIMES = [
        'image/png',
        'image/jpeg',
        'image/webp',
    ];

    public function resolve(): array
    {
        $key = (string) (config('services.breb.key') ?: '@EMANCIPACION');
        $holder = (string) (config('services.breb.holder') ?: 'Emancipación Comunidad Cristiana Afro');
        $relativePath = trim((string) config('services.breb.qr_image_path'));
        $expectedHash = strtolower(trim((string) config('services.breb.qr_sha256')));

        if ($relativePath === '') {
            return [
                'key'        => $key,
                'holder'     => $holder,
                'configured' => false,
                'verified'   => false,
                'tampered'   => false,
                'data_uri'   => null,
                'sha256'     => null,
            ];
        }

        $publicRoot = realpath(public_path());
        $candidate = realpath(public_path(ltrim($relativePath, '/')));

        // Prevenir path traversal fuera de public/ o archivo ausente
        if (! $publicRoot || ! $candidate || ! str_starts_with($candidate, $publicRoot . DIRECTORY_SEPARATOR) || ! is_file($candidate)) {
            Log::critical('Bre-B QR: archivo configurado ausente o fuera de public/.', [
                'path' => $relativePath,
            ]);

            return [
                'key'        => $key,
                'holder'     => $holder,
                'configured' => true,
                'verified'   => false,
                'tampered'   => true,
                'data_uri'   => null,
                'sha256'     => null,
            ];
        }

        // Debe existir un hash SHA-256 válido fijado en el entorno del servidor
        if (! preg_match('/^[a-f0-9]{64}$/', $expectedHash)) {
            Log::critical('Bre-B QR: falta BREB_QR_SHA256 válido; QR bloqueado por seguridad.');

            return [
                'key'        => $key,
                'holder'     => $holder,
                'configured' => true,
                'verified'   => false,
                'tampered'   => true,
                'data_uri'   => null,
                'sha256'     => null,
            ];
        }

        $actualHash = strtolower((string) hash_file('sha256', $candidate));
        if (! hash_equals($expectedHash, $actualHash)) {
            Log::critical('Bre-B QR: discrepancia de integridad SHA-256 detectada. Posible alteración.', [
                'path'     => $relativePath,
                'expected' => $expectedHash,
                'actual'   => $actualHash,
            ]);

            return [
                'key'        => $key,
                'holder'     => $holder,
                'configured' => true,
                'verified'   => false,
                'tampered'   => true,
                'data_uri'   => null,
                'sha256'     => null,
            ];
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $candidate) : null;
        if ($finfo) {
            finfo_close($finfo);
        }

        if (! in_array($mime, self::ALLOWED_MIMES, true)) {
            Log::critical('Bre-B QR: tipo MIME no permitido.', [
                'path' => $relativePath,
                'mime' => $mime,
            ]);

            return [
                'key'        => $key,
                'holder'     => $holder,
                'configured' => true,
                'verified'   => false,
                'tampered'   => true,
                'data_uri'   => null,
                'sha256'     => null,
            ];
        }

        $contents = file_get_contents($candidate);
        $dataUri = 'data:' . $mime . ';base64,' . base64_encode((string) $contents);

        return [
            'key'        => $key,
            'holder'     => $holder,
            'configured' => true,
            'verified'   => true,
            'tampered'   => false,
            'data_uri'   => $dataUri,
            'sha256'     => $actualHash,
        ];
    }
}
