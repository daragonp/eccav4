<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Actualiza la tabla `carousel_images` para soportar slides de un solo medio
     * (imagen, texto/anuncio, video o YouTube) con título, subtítulo, etiqueta,
     * botón de acción y tema visual, manteniendo compatibilidad con los slides
     * duales heredados.
     */
    public function up(): void
    {
        Schema::table('carousel_images', function (Blueprint $table) {
            $table->string('image_left')->nullable()->change();
            $table->string('image_right')->nullable()->change();

            if (! Schema::hasColumn('carousel_images', 'layout')) {
                $table->string('layout', 20)->default('single')->after('id');
            }
            if (! Schema::hasColumn('carousel_images', 'media_type')) {
                $table->string('media_type', 20)->default('image')->after('layout');
            }
            if (! Schema::hasColumn('carousel_images', 'media')) {
                $table->string('media', 500)->nullable()->after('media_type');
            }
            if (! Schema::hasColumn('carousel_images', 'title')) {
                $table->string('title', 255)->nullable()->after('media');
            }
            if (! Schema::hasColumn('carousel_images', 'subtitle')) {
                $table->text('subtitle')->nullable()->after('title');
            }
            if (! Schema::hasColumn('carousel_images', 'badge')) {
                $table->string('badge', 80)->nullable()->after('subtitle');
            }
            if (! Schema::hasColumn('carousel_images', 'cta_text')) {
                $table->string('cta_text', 80)->nullable()->after('badge');
            }
            if (! Schema::hasColumn('carousel_images', 'cta_url')) {
                $table->string('cta_url', 500)->nullable()->after('cta_text');
            }
            if (! Schema::hasColumn('carousel_images', 'theme')) {
                $table->string('theme', 30)->default('emerald')->after('cta_url');
            }
            if (! Schema::hasColumn('carousel_images', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('theme');
            }
        });

        // Marcar registros existentes con ambos lados poblados como layout dual heredado.
        DB::table('carousel_images')
            ->whereNotNull('image_left')
            ->whereNotNull('image_right')
            ->update(['layout' => 'dual']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carousel_images', function (Blueprint $table) {
            $dropCols = array_values(array_filter([
                'layout',
                'media_type',
                'media',
                'title',
                'subtitle',
                'badge',
                'cta_text',
                'cta_url',
                'theme',
                'sort_order',
            ], fn ($col) => Schema::hasColumn('carousel_images', $col)));

            if (! empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }
};
