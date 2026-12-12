<?php

namespace Tests\Feature;

use App\Models\Verse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_palabra_de_vida_slider_with_previous_dates_text_and_clean_width(): void
    {
        $today = Carbon::now()->toDateString();
        $yesterday = Carbon::now()->subDay()->toDateString();

        Verse::create([
            'image'     => 'hoy.jpg',
            'video'     => 'hoy.pdf',
            'date'      => $today,
            'text'      => 'El Señor es mi pastor, nada me faltará.',
            'reference' => 'Salmos 23:1',
        ]);

        Verse::create([
            'image'     => 'ayer.jpg',
            'video'     => 'ayer.pdf',
            'date'      => $yesterday,
            'text'      => 'Todo lo puedo en Cristo que me fortalece.',
            'reference' => 'Filipenses 4:13',
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('PALABRA DE VIDA')
            ->assertSee('Salmos 23:1')
            ->assertSee('El Señor es mi pastor, nada me faltará.')
            ->assertSee('Filipenses 4:13')
            ->assertSee('Todo lo puedo en Cristo que me fortalece.')
            ->assertSee('hoy.pdf')
            ->assertDontSee('w-[95dvw]', false);
    }
}
