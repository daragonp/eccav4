<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\DonationSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DonationsModuleTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(array $permissionNames = []): User
    {
        $user = new User();
        $user->name = 'Tesorero ECCA';
        $user->email = 'donor_admin_' . uniqid() . '@test.local';
        $user->password = bcrypt('secret');
        $user->image = '';
        $user->role_id = $permissionNames === [] ? 1 : 2;
        $user->save();

        if ($permissionNames !== []) {
            $role = Role::firstOrCreate([
                'name'       => 'tesorero_' . uniqid(),
                'guard_name' => 'web',
            ]);
            foreach ($permissionNames as $permName) {
                $perm = Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
                $role->givePermissionTo($perm);
            }
            $user->assignRole($role);
        }

        return $user->fresh();
    }

    public function test_public_donate_renders_campaign_and_security_headers(): void
    {
        DonationSetting::create([
            'hero_badge'       => 'Campaña Especial Misiones',
            'hero_title'       => 'Sostén la Misión Radial 2026',
            'hero_description' => 'Descripción personalizada desde el panel.',
            'verse_text'       => '“Cada uno dé como propuso en su corazón.”',
            'verse_reference'  => '2 Corintios 9:7',
            'campaign_image'   => 'images/donate/bre-b-emancipacion.jpg',
            'show_report_form' => true,
            'show_payu_form'   => false,
        ]);
        DonationSetting::flushCache();

        $response = $this->get('/donate');

        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertSee('Campaña Especial Misiones')
            ->assertSee('Sostén la Misión Radial 2026')
            ->assertSee('¿Ya realizaste tu aporte por Bre-B?');
    }

    public function test_public_donor_can_report_breb_transfer(): void
    {
        $response = $this->post(route('donate.report_breb'), [
            'name'         => 'Familia Rojas',
            'amount'       => 50000,
            'receipt_code' => 'BRB-99412',
            'email'        => 'rojas@example.com',
            'message'      => 'Oración por mi hogar.',
        ]);

        $response->assertRedirect(route('donate') . '#reportar-breb');

        $donation = Donation::first();
        $this->assertNotNull($donation);
        $this->assertSame('breb', $donation->method);
        $this->assertSame('pending', $donation->status);
        $this->assertSame(50000, $donation->amount);
        $this->assertStringStartsWith('BREB-', $donation->reference);
    }

    public function test_admin_can_manage_donations_campaign_and_export_csv(): void
    {
        $superAdmin = $this->adminUser();

        $donation = Donation::create([
            'reference'    => 'BREB-XYZ123',
            'method'       => 'breb',
            'status'       => 'pending',
            'name'         => 'Hermana Sofía',
            'amount'       => 120000,
            'receipt_code' => '998123',
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.donations.index'))
            ->assertOk()
            ->assertSee('BREB-XYZ123')
            ->assertSee('Integridad QR Bre-B');

        $this->actingAs($superAdmin)
            ->post(route('admin.donations.status', $donation->id), [
                'status'      => 'verified',
                'admin_notes' => 'Confirmado en extracto.',
            ])
            ->assertRedirect();

        $this->assertSame('verified', $donation->fresh()->status);

        $this->actingAs($superAdmin)
            ->post(route('admin.donations.campaign'), [
                'hero_badge'       => 'Siembra Generosa',
                'hero_title'       => 'Título Editado Panel',
                'hero_description' => 'Texto editado desde panel admin.',
                'verse_text'       => '“Dios ama al dador alegre.”',
                'verse_reference'  => '2 Corintios 9:7',
                'show_report_form' => '1',
            ])
            ->assertRedirect(route('admin.donations.index'));

        $this->assertSame('Título Editado Panel', DonationSetting::current()->hero_title);

        $export = $this->actingAs($superAdmin)->get(route('admin.donations.export'));
        $export->assertOk();
        $this->assertStringContainsString('text/csv', (string) $export->headers->get('content-type'));
    }

    public function test_panel_can_blocks_donations_without_view_donations_permission(): void
    {
        Permission::firstOrCreate(['name' => 'view-donations', 'guard_name' => 'web']);
        $editorWithoutPermission = $this->adminUser(['view-news']);

        $this->actingAs($editorWithoutPermission)
            ->get(route('admin.donations.index'))
            ->assertForbidden();
    }
}
