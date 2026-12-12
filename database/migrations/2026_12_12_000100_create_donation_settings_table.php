<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_badge', 120)->default('Dona para compartir');
            $table->string('hero_title', 255)->default('Intercede, comparte y dona por el Ministerio Emancipación');
            $table->text('hero_description');
            $table->text('verse_text');
            $table->string('verse_reference', 120)->default('Proverbios 3:9-10 • RVR1960');
            $table->string('campaign_image', 255)->default('images/donate/bre-b-emancipacion.jpg');
            $table->boolean('show_report_form')->default(true);
            $table->boolean('show_payu_form')->default(false);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_settings');
    }
};
