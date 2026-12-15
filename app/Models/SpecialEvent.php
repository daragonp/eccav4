<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class SpecialEvent extends Model
{
    public const DEFAULT_MEET_URL = 'https://meet.google.com/opq-wtpj-byd';

    public const EVENT_TYPES = [
        'culto_especial' => 'Culto Especial',
        'novena' => 'Novena / Jornada Especial',
        'vigilia' => 'Vigilia de Oración',
        'campana' => 'Campaña Evangelística',
        'congreso' => 'Congreso / Encuentro',
        'seminario' => 'Seminario / Taller',
        'programa_radial' => 'Especial en Emisora',
    ];

    public const SCHEDULE_MODES = [
        'daily_range' => 'Rango de fechas con horario diario',
        'single' => 'Evento de una sola fecha',
        'custom_sessions' => 'Sesiones con fechas específicas',
    ];

    public const MEDIUMS = [
        'hybrid' => 'Radio Emancipación Cristiana Afro + Google Meet / YouTube',
        'meet' => 'Google Meet',
        'radio' => 'Radio Emancipación Cristiana Afro',
        'youtube' => 'YouTube en Vivo',
        'presencial' => 'Presencial',
    ];

    public const LIVE_OVERRIDES = [
        'auto' => 'Automático según fecha y hora',
        'force_live' => 'Forzar EN VIVO ahora',
        'paused' => 'Pausado / Detenido manualmente',
    ];

    public const AD_DISPLAY_RULES = [
        'only_live' => 'Solo durante la transmisión (en vivo)',
        'pre_and_live' => 'Días previos + durante la transmisión',
        'custom_window' => 'Ventana publicitaria personalizada',
        'always_while_published' => 'Siempre mientras esté publicado',
    ];

    public const AD_LAYOUT_MODES = [
        'curtains_and_ribbon' => 'Cortinas laterales (PC) + Cinta superior (móvil/laptop)',
        'curtains_and_card' => 'Cortinas laterales (PC) + Tarjeta lateral inferior (móvil/laptop)',
        'ribbon_only' => 'Solo cinta superior en todos los dispositivos',
    ];

    public const AD_CLICK_ACTIONS = [
        'event_page' => 'Abrir página completa del evento (/eventos/slug)',
        'quick_modal' => 'Abrir vista rápida en modal sin salir de la página',
        'smart_direct' => 'Directo a Meet / YouTube si está EN VIVO, sino abrir evento',
    ];

    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'event_type',
        'description',
        'hosts',
        'schedule_mode',
        'start_date',
        'end_date',
        'daily_start_time',
        'daily_end_time',
        'date_ranges',
        'custom_sessions',
        'live_override',
        'primary_medium',
        'use_radio',
        'radio_note',
        'meet_url',
        'youtube_url',
        'facebook_url',
        'instagram_url',
        'location_text',
        'recording_url',
        'flyer_image',
        'left_curtain_image',
        'right_curtain_image',
        'ad_enabled',
        'ad_display_rule',
        'ad_pre_days',
        'ad_start_at',
        'ad_end_at',
        'ad_layout_mode',
        'ad_click_action',
        'ad_badge_text',
        'ad_cta_text',
        'is_published',
        'created_by',
    ];

    protected $casts = [
        'hosts' => 'array',
        'date_ranges' => 'array',
        'custom_sessions' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'ad_start_at' => 'datetime',
        'ad_end_at' => 'datetime',
        'use_radio' => 'boolean',
        'ad_enabled' => 'boolean',
        'is_published' => 'boolean',
        'ad_pre_days' => 'integer',
        'ad_views' => 'integer',
        'ad_clicks' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getEventTypeLabelAttribute(): string
    {
        return self::EVENT_TYPES[$this->event_type] ?? 'Evento Especial';
    }

    public function getMediumLabelAttribute(): string
    {
        return self::MEDIUMS[$this->primary_medium] ?? 'Transmisión';
    }

    public function getFlyerUrlAttribute(): ?string
    {
        return $this->resolvePublicAssetUrl($this->flyer_image);
    }

    public function getLeftCurtainUrlAttribute(): ?string
    {
        return $this->resolvePublicAssetUrl($this->left_curtain_image ?: $this->flyer_image);
    }

    public function getRightCurtainUrlAttribute(): ?string
    {
        return $this->resolvePublicAssetUrl($this->right_curtain_image ?: $this->flyer_image);
    }

    protected function resolvePublicAssetUrl(?string $path): ?string
    {
        $clean = trim((string) $path);
        if ($clean === '') {
            return null;
        }

        if (Str::startsWith($clean, ['http://', 'https://', '//'])) {
            return $clean;
        }

        return asset(ltrim($clean, '/'));
    }
}
