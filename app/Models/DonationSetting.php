<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class DonationSetting extends Model
{
    public const CACHE_KEY = 'donate:settings:v1';

    protected $fillable = [
        'hero_badge',
        'hero_title',
        'hero_description',
        'verse_text',
        'verse_reference',
        'campaign_image',
        'show_report_form',
        'show_payu_form',
        'updated_by',
    ];

    protected $casts = [
        'show_report_form' => 'boolean',
        'show_payu_form'   => 'boolean',
    ];

    public static function defaults(): array
    {
        return [
            'hero_badge'       => 'Dona para compartir',
            'hero_title'       => 'Intercede, comparte y dona por el Ministerio Emancipación',
            'hero_description' => 'Cada aporte voluntario es una semilla que se multiplica en transmisión de culto dominical, palabra diaria de vida, estudio bíblico gratuito y acompañamiento espiritual para nuestra comunidad y oyentes alrededor del mundo.',
            'verse_text'       => '“9 Honra a Jehová con tus bienes, y con las primicias de todos tus frutos; 10 y serán llenos tus graneros con abundancia, y tus lagares rebosarán de mosto.”',
            'verse_reference'  => 'Proverbios 3:9-10 • RVR1960',
            'campaign_image'   => 'images/donate/bre-b-emancipacion.jpg',
            'show_report_form' => true,
            'show_payu_form'   => false,
        ];
    }

    public static function current(): self
    {
        try {
            if (! Schema::hasTable('donation_settings')) {
                return new self(self::defaults());
            }

            return Cache::remember(self::CACHE_KEY, 3600, function () {
                $record = self::query()->latest('id')->first();

                return $record ?? new self(self::defaults());
            });
        } catch (\Throwable) {
            return new self(self::defaults());
        }
    }

    public static function flushCache(): void
    {
        try {
            Cache::forget(self::CACHE_KEY);
        } catch (\Throwable) {
        }
    }
}
