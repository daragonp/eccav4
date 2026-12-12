<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class IndexNowController extends Controller
{
    /**
     * Expone el archivo de verificación /{key}.txt requerido por IndexNow.
     */
    public function keyFile(string $key): Response
    {
        $configuredKey = trim((string) config('services.indexnow.key'));

        if ($configuredKey === '' || ! hash_equals($configuredKey, $key)) {
            abort(404);
        }

        return response($configuredKey, 200, [
            'Content-Type'  => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
