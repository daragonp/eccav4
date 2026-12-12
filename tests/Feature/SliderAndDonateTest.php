<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\User;
use Database\Seeders\DonationBannerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SliderAndDonateTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = new User();
        $user->name = 'Admin Slider';
        $user->email = 'admin_slider_' . uniqid() . '@test.local';
        $user->password = bcrypt('secret');
        $user->image = '';
        $user->save();

        $role = Role::firstOrCreate([
            'name'       => 'administrador',
            'guard_name' => 'web',
        ]);
        $user->assignRole($role);

        return $user->fresh();
    }

    public function test_menu_muestra_boton_donaciones_en_home(): void
    {
        $res = $this->get('/');

        $res->assertOk();
        $res->assertSee('Donaciones');
        $res->assertSee(route('donate'), false);
    }

    public function test_pagina_donaciones_muestra_invitacion_e_imagen_breb(): void
    {
        $res = $this->get('/donate');

        $res->assertOk();
        $res->assertSee('Dona para compartir');
        $res->assertSee('@EMANCIPACION');
        $res->assertSee('images/donate/bre-b-emancipacion.jpg', false);
    }

    public function test_ruta_donaciones_redirige_a_donate(): void
    {
        $this->get('/donaciones')->assertStatus(301);
    }

    public function test_seeder_crea_slide_donaciones_idempotente(): void
    {
        $this->seed(DonationBannerSeeder::class);
        $this->seed(DonationBannerSeeder::class);

        $this->assertSame(1, Banner::where('media', 'images/donate/bre-b-emancipacion.jpg')->count());

        $banner = Banner::where('media', 'images/donate/bre-b-emancipacion.jpg')->first();
        $this->assertTrue($banner->is_single);
        $this->assertSame('image', $banner->single_media_type);
        $this->assertSame('/donate', $banner->cta_url);
        $this->assertTrue($banner->active);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('images/donate/bre-b-emancipacion.jpg', false);
    }

    public function test_admin_puede_crear_slide_de_texto_y_youtube(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/addslider', [
            'layout'     => 'single',
            'media_type' => 'text',
            'badge'      => 'Anuncio',
            'title'      => 'Culto Especial',
            'subtitle'   => 'Todos los domingos a las 9:00 AM',
            'cta_text'   => 'Ver en vivo',
            'cta_url'    => '/en-vivo',
            'theme'      => 'emerald',
            'active'     => '1',
        ])->assertRedirect();

        $textSlide = Banner::where('title', 'Culto Especial')->first();
        $this->assertNotNull($textSlide);
        $this->assertTrue($textSlide->is_single);
        $this->assertSame('text', $textSlide->single_media_type);

        $this->actingAs($admin)->post('/addslider', [
            'layout'        => 'single',
            'media_type'    => 'youtube',
            'media_youtube' => 'https://youtu.be/dQw4w9WgXcQ',
            'title'         => 'Video Destacado',
            'active'        => '1',
        ])->assertRedirect();

        $ytSlide = Banner::where('title', 'Video Destacado')->first();
        $this->assertNotNull($ytSlide);
        $this->assertSame('youtube', $ytSlide->single_media_type);
        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ', $ytSlide->single_media_embed_url);
    }

    public function test_slide_dual_heredado_sigue_siendo_compatible(): void
    {
        $dual = Banner::create([
            'layout'      => 'dual',
            'image_left'  => 'izq_demo.jpg',
            'image_right' => 'https://youtu.be/dQw4w9WgXcQ',
            'active'      => true,
        ]);

        $this->assertFalse($dual->is_single);
        $this->assertSame('image', $dual->left_media_type);
        $this->assertSame('youtube', $dual->right_media_type);

        $this->get('/')->assertOk()->assertSee('izq_demo.jpg', false);
    }

    public function test_eliminar_slide_donaciones_no_borra_imagen_compartida(): void
    {
        $admin = $this->admin();
        $this->seed(DonationBannerSeeder::class);
        $banner = Banner::where('media', 'images/donate/bre-b-emancipacion.jpg')->first();

        $this->actingAs($admin)->delete('/realdelete-slider/' . $banner->id)->assertRedirect();

        $this->assertTrue(File::exists(public_path('images/donate/bre-b-emancipacion.jpg')));
    }

    public function test_qr_breb_verifica_integridad_sha256_y_bloquea_alteraciones(): void
    {
        // Sin QR configurado, la página responde OK con encabezados de seguridad y modo seguro
        $res = $this->get('/donate');
        $res->assertOk();
        $res->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $res->assertSee('Escaneo QR Bre-B protegido');

        // Con imagen válida + SHA-256 coincidente, muestra el QR verificado
        $validHash = hash_file('sha256', public_path('images/donate/bre-b-emancipacion.jpg'));
        config()->set('services.breb.qr_image_path', 'images/donate/bre-b-emancipacion.jpg');
        config()->set('services.breb.qr_sha256', $validHash);

        $okRes = $this->get('/donate');
        $okRes->assertOk();
        $okRes->assertSee('QR Bre-B Verificado (SHA-256)');
        $okRes->assertSee('data:image/jpeg;base64,', false);

        // Si un atacante altera el hash o el archivo, el QR se bloquea por seguridad
        config()->set('services.breb.qr_sha256', str_repeat('0', 64));

        $tamperedRes = $this->get('/donate');
        $tamperedRes->assertOk();
        $tamperedRes->assertSee('QR bloqueado por verificación de integridad');
        $tamperedRes->assertDontSee('data:image/jpeg;base64,', false);
    }
}
