<?php

namespace Tests\Feature;

use App\Mail\AccountVerificationMail;
use App\Mail\TwoFactorCodeMail;
use App\Models\User;
use App\Models\UserBibleVerse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthCloudBibleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_register_and_unverified_reregistration_resends_verification_without_changing_password(): void
    {
        Mail::fake();
        Role::firstOrCreate(['name' => 'Lector', 'guard_name' => 'web']);

        $makeGuard = function () {
            $guard = \Illuminate\Support\Facades\Crypt::encryptString(json_encode([
                'nonce'     => \Illuminate\Support\Str::random(24),
                'answer'    => 7,
                'issued_at' => now()->subSeconds(5)->timestamp,
            ]));
            return $guard;
        };

        $response = $this->post('/register', [
            'name' => 'María Lectura',
            'email' => 'maria@example.com',
            'password' => 'ClaveSegura2026!',
            'password_confirmation' => 'ClaveSegura2026!',
            '_form_guard' => $makeGuard(),
            'human_answer' => 7,
        ]);

        $response->assertRedirect(route('verification.notice'));
        $this->assertGuest();

        $user = User::where('email', 'maria@example.com')->firstOrFail();
        $this->assertNull($user->email_verified_at);
        $this->assertNotNull($user->verification_nonce);
        $firstNonce = $user->verification_nonce;

        Mail::assertSent(AccountVerificationMail::class, 1);

        // Bot honeypot es bloqueado sin crear cuenta
        $botResp = $this->post('/register', [
            'name' => 'Test',
            'email' => 'bot@spam.example',
            'password' => 'ClaveSegura2026!',
            'password_confirmation' => 'ClaveSegura2026!',
            'website_url' => 'http://spam.example',
            '_form_guard' => $makeGuard(),
            'human_answer' => 7,
        ]);
        $botResp->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['email' => 'bot@spam.example']);

        // Reintentar registro con cuenta aún sin verificar rota el nonce y no cambia la contraseña
        $this->travel(3)->minutes();
        $second = $this->post('/register', [
            'name' => 'Otro Nombre',
            'email' => 'maria@example.com',
            'password' => 'OtraClaveDistinta99!',
            'password_confirmation' => 'OtraClaveDistinta99!',
            '_form_guard' => $makeGuard(),
            'human_answer' => 7,
        ]);

        $second->assertRedirect(route('verification.notice'));
        $user->refresh();
        $this->assertNotSame($firstNonce, $user->verification_nonce);
        $this->assertTrue(Hash::check('ClaveSegura2026!', $user->password));
        Mail::assertSent(AccountVerificationMail::class, 2);
    }

    public function test_email_verification_and_admin_reset_invalidate_previous_link(): void
    {
        Mail::fake();

        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'role_id' => 1,
        ]);

        $reader = User::factory()->create([
            'email' => 'lector@example.com',
            'email_verified_at' => null,
            'verification_nonce' => 'nonce-inicial',
        ]);

        $oldUrl = URL::temporarySignedRoute('verification.verify', now()->addHours(24), [
            'id' => $reader->id,
            'hash' => sha1($reader->email),
            'nonce' => 'nonce-inicial',
        ]);

        // El administrador regenera el enlace de verificación
        $this->actingAs($admin)
            ->post(route('admin.users.resend_verification', $reader))
            ->assertRedirect();

        $reader->refresh();
        $this->assertNotSame('nonce-inicial', $reader->verification_nonce);

        // El enlace viejo queda invalidado
        $this->get($oldUrl)->assertRedirect(route('login'));
        $this->assertNull($reader->fresh()->email_verified_at);

        // El nuevo enlace sí verifica la cuenta
        $newUrl = URL::temporarySignedRoute('verification.verify', now()->addHours(24), [
            'id' => $reader->id,
            'hash' => sha1($reader->email),
            'nonce' => $reader->verification_nonce,
        ]);

        $this->get($newUrl)->assertRedirect(route('login'));
        $this->assertNotNull($reader->fresh()->email_verified_at);
    }

    public function test_login_requires_email_two_factor_code_or_magic_link(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'lector2fa@example.com',
            'password' => Hash::make('Secreta2026!'),
            'email_verified_at' => now(),
        ]);

        $loginResp = $this->post('/login', [
            'email' => $user->email,
            'password' => 'Secreta2026!',
        ]);

        $loginResp->assertRedirect(route('two-factor.challenge'));
        $this->assertGuest();

        $sentMail = null;
        Mail::assertSent(TwoFactorCodeMail::class, function (TwoFactorCodeMail $mail) use (&$sentMail) {
            $sentMail = $mail;
            return true;
        });

        $this->assertNotNull($sentMail);

        // Ingreso mediante código XXX - XXX
        $verifyResp = $this->post(route('two-factor.verify'), [
            'code' => $sentMail->formattedCode,
        ]);

        $verifyResp->assertRedirect('/biblia');
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_can_save_favorite_color_note_and_multiple_study_dates_on_cloud_bible(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $payload = [
            'book' => 'isaias',
            'chapter' => 18,
            'verse' => 2,
            'pretty_ref' => 'Isaías 18:2',
            'verse_text' => 'Ve, mensajero ligero...',
            'color' => 'blue',
            'is_favorite' => true,
            'note' => 'Estudio congregacional del sábado',
            'study_dates' => ['2026-12-12', '2026-05-03'],
        ];

        $this->actingAs($user)
            ->postJson('/biblia/api/user-verses', $payload)
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('verse.is_favorite', true)
            ->assertJsonPath('verse.color', 'blue');

        $saved = UserBibleVerse::where('user_id', $user->id)->firstOrFail();
        $this->assertSame(['2026-05-03', '2026-12-12'], $saved->study_dates);
        $this->assertSame('Estudio congregacional del sábado', $saved->note);

        $this->actingAs($user)
            ->getJson('/biblia/api/user-verses')
            ->assertOk()
            ->assertJsonCount(1, 'verses');

        $this->actingAs($user)
            ->get('/mis-versiculos')
            ->assertOk()
            ->assertSee('Isaías 18:2');
    }
}
