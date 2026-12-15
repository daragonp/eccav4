<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('special_events')) {
            Schema::create('special_events', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('subtitle')->nullable();
                $table->string('event_type', 60)->default('culto_especial');
                $table->text('description')->nullable();
                $table->json('hosts')->nullable();

                // Programación y rango de fechas/horas
                $table->string('schedule_mode', 30)->default('daily_range'); // single, daily_range, custom_sessions
                $table->date('start_date')->index();
                $table->date('end_date')->nullable()->index();
                $table->time('daily_start_time')->default('19:00:00');
                $table->time('daily_end_time')->default('20:00:00');
                $table->json('custom_sessions')->nullable();
                $table->string('live_override', 30)->default('auto'); // auto, force_live, paused

                // Medios de emisión
                $table->string('primary_medium', 30)->default('meet'); // radio, meet, youtube, hybrid, presencial
                $table->boolean('use_radio')->default(true);
                $table->string('radio_note')->nullable();
                $table->string('meet_url', 500)->nullable();
                $table->string('youtube_url', 500)->nullable();
                $table->string('facebook_url', 500)->nullable();
                $table->string('instagram_url', 500)->nullable();
                $table->string('location_text')->nullable();
                $table->string('recording_url', 500)->nullable();

                // Flyers y configuración de cortinas/anuncio publicitario
                $table->string('flyer_image', 500)->nullable();
                $table->string('left_curtain_image', 500)->nullable();
                $table->string('right_curtain_image', 500)->nullable();
                $table->boolean('ad_enabled')->default(true);
                $table->string('ad_display_rule', 40)->default('pre_and_live'); // only_live, pre_and_live, custom_window, always_while_published
                $table->unsignedSmallInteger('ad_pre_days')->default(7);
                $table->dateTime('ad_start_at')->nullable();
                $table->dateTime('ad_end_at')->nullable();
                $table->string('ad_layout_mode', 30)->default('curtains_and_ribbon'); // curtains_and_ribbon, curtains_and_card, ribbon_only
                $table->string('ad_click_action', 30)->default('event_page'); // event_page, quick_modal, smart_direct
                $table->string('ad_badge_text', 60)->nullable();
                $table->string('ad_cta_text', 60)->default('Ver evento');
                $table->unsignedBigInteger('ad_views')->default(0);
                $table->unsignedBigInteger('ad_clicks')->default(0);

                // Publicación y auditoría
                $table->boolean('is_published')->default(true)->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        // Registrar permisos granulares de Eventos Especiales en Spatie
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $eventPermissions = [
            'view-events',
            'create-events',
            'edit-events',
            'delete-events',
        ];

        foreach ($eventPermissions as $permName) {
            Permission::findOrCreate($permName, 'web');
        }

        $superAdmin = Role::where('name', 'Superadministrador')->first();
        if ($superAdmin) {
            $superAdmin->givePermissionTo($eventPermissions);
        }

        $admin = Role::where('name', 'Administrador')->first();
        if ($admin) {
            $admin->givePermissionTo($eventPermissions);
        }

        $editor = Role::where('name', 'Editor')->first();
        if ($editor) {
            $editor->givePermissionTo(['view-events', 'create-events', 'edit-events']);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Semilla inicial idempotente del evento actual si la tabla está vacía
        if (DB::table('special_events')->count() === 0) {
            $now = now();
            DB::table('special_events')->insert([
                'title' => 'La Navidad: una celebración de Guerra Espiritual y de Identidad en el pueblo Tezbrillante',
                'slug' => 'la-navidad-guerra-espiritual-identidad-tezbrillante',
                'subtitle' => 'Jornada especial de predicación, oración e identidad en Cristo',
                'event_type' => 'novena',
                'description' => "Acompáñanos en este tiempo especial de adoración, reflexión bíblica y guerra espiritual como pueblo Tezbrillante.\n\nConéctate en vivo a través de nuestra Emisora Tez Brillante 24/7 (vía BUTT) y nuestra sala oficial de Google Meet.",
                'hosts' => json_encode([
                    ['name' => 'Comunidad Cristiana Afro E.C.C.A', 'role' => 'Organiza'],
                ], JSON_UNESCAPED_UNICODE),
                'schedule_mode' => 'daily_range',
                'start_date' => '2026-12-15',
                'end_date' => '2026-12-24',
                'daily_start_time' => '19:00:00',
                'daily_end_time' => '20:00:00',
                'custom_sessions' => null,
                'live_override' => 'auto',
                'primary_medium' => 'hybrid',
                'use_radio' => true,
                'radio_note' => 'Transmisión simultánea por Emisora Tez Brillante 24/7 (BUTT) y Google Meet',
                'meet_url' => 'https://meet.google.com/opq-wtpj-byd',
                'youtube_url' => null,
                'facebook_url' => null,
                'instagram_url' => null,
                'location_text' => 'Virtual · Emisora ECCA & Google Meet',
                'recording_url' => null,
                'flyer_image' => 'images/events/navidad-guerra-espiritual-2026.jpg',
                'left_curtain_image' => null,
                'right_curtain_image' => null,
                'ad_enabled' => true,
                'ad_display_rule' => 'always_while_published',
                'ad_pre_days' => 7,
                'ad_start_at' => null,
                'ad_end_at' => null,
                'ad_layout_mode' => 'curtains_and_ribbon',
                'ad_click_action' => 'event_page',
                'ad_badge_text' => 'EVENTO ESPECIAL',
                'ad_cta_text' => 'Ver programación',
                'ad_views' => 0,
                'ad_clicks' => 0,
                'is_published' => true,
                'created_by' => DB::table('users')->orderBy('id')->value('id'),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('special_events');
    }
};
