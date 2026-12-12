<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_layout_uses_sticky_footer_and_modern_institutional_pages_render(): void
    {
        $routes = [
            '/mision'      => 'Nuestra Misión',
            '/objetivos'   => 'Objetivos',
            '/declaracion' => 'Declaración de fe',
            '/meta'        => 'Nuestra Meta',
            '/mensajero'   => 'Mensajero veloz',
            '/herencia'    => 'Herencia',
            '/rights'      => 'Derechos del titular',
            '/pqr'         => 'PQR en línea',
            '/lumbrera'    => 'Lumbrera a mi camino',
            '/ojos'        => 'Viéndome con los ojos de Dios',
            '/worship-home' => 'Palabras de vida',
            '/history'     => 'Historial de mensajes',
            '/newsweek'    => 'Mensaje de la semana',
            '/opinion'     => 'Mirada Afro',
            '/bischool-home' => 'Estudios y cultos anteriores',
            '/biblia'        => 'Biblia en línea',
        ];

        foreach ($routes as $uri => $expectedText) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('min-h-svh flex flex-col', false)
                ->assertSee('page-container flex-1 w-full', false)
                ->assertSee('mt-auto shrink-0', false)
                ->assertSee($expectedText);
        }
    }
}
