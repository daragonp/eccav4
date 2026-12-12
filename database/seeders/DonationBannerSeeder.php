<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

/**
 * Siembra el slide destacado de Donaciones (Llave Bre-B @EMANCIPACION) en el
 * carrusel principal. Es idempotente: si ya existe un banner con esa imagen,
 * no crea duplicados.
 */
class DonationBannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::firstOrCreate(
            ['media' => 'images/donate/bre-b-emancipacion.jpg'],
            [
                'layout'     => 'single',
                'media_type' => 'image',
                'badge'      => 'Generosidad • Llave Bre-B',
                'title'      => 'Intercede, comparte y dona por el Ministerio Emancipación',
                'subtitle'   => 'Apoya nuestra emisora, el culto dominical y las obras del ministerio donando a la llave Bre-B @EMANCIPACION.',
                'cta_text'   => 'Ir a Donaciones',
                'cta_url'    => '/donate',
                'theme'      => 'gold',
                'sort_order' => -1,
                'active'     => true,
            ]
        );
    }
}
