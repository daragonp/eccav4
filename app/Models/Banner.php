<?php

namespace App\Models;

use App\Support\YouTube;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Banner extends Model
{
    protected $table = 'carousel_images';

    protected $fillable = [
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
        'image_left',
        'image_right',
        'active',
    ];

    protected $casts = [
        'active'     => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    public function detectMediaType(?string $value): string
    {
        if (empty($value)) {
            return 'image';
        }

        if (Str::contains($value, ['youtube.com', 'youtu.be'])) {
            return 'youtube';
        }

        $path = parse_url($value, PHP_URL_PATH) ?: $value;
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $videoExt = ['mp4', 'webm', 'ogg', 'mov'];

        if (in_array($ext, $videoExt, true)) {
            return 'video';
        }

        return 'image';
    }

    protected function detectMediaSrc(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        if (Str::startsWith($value, ['http://', 'https://'])) {
            return $value;
        }

        if (Str::startsWith($value, ['images/', '/images/'])) {
            return asset(ltrim($value, '/'));
        }

        return asset('images/slider/' . $value);
    }

    protected function detectMediaMime(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        $path = parse_url($value, PHP_URL_PATH) ?: $value;
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($ext) {
            'mp4'  => 'video/mp4',
            'webm' => 'video/webm',
            'ogg'  => 'video/ogg',
            'mov'  => 'video/quicktime',
            default => null,
        };
    }

    protected function detectYoutubeId(?string $value): ?string
    {
        // Fuente única del regex en App\Support\YouTube::extractId().
        return YouTube::extractId($value);
    }

    protected function detectYoutubeEmbedUrl(?string $value): ?string
    {
        $id = $this->detectYoutubeId($value);

        return $id ? 'https://www.youtube.com/embed/' . $id : null;
    }

    /**
     * Indica si el slide usa el formato moderno de un solo medio.
     */
    public function getIsSingleAttribute(): bool
    {
        if ($this->layout === 'dual') {
            return false;
        }

        if ($this->layout === 'single' || ! empty($this->media) || $this->media_type === 'text') {
            return true;
        }

        // Fallback para registros antiguos sin columna layout poblada
        return ! (! empty($this->image_left) && ! empty($this->image_right));
    }

    public function getSingleMediaTypeAttribute(): string
    {
        if (! empty($this->media_type)) {
            return $this->media_type;
        }

        return $this->detectMediaType($this->media ?: $this->image_left);
    }

    public function getSingleMediaSrcAttribute(): ?string
    {
        if ($this->single_media_type === 'text') {
            return null;
        }

        return $this->detectMediaSrc($this->media ?: $this->image_left);
    }

    public function getSingleMediaMimeAttribute(): ?string
    {
        if ($this->single_media_type !== 'video') {
            return null;
        }

        return $this->detectMediaMime($this->media ?: $this->image_left);
    }

    public function getSingleMediaEmbedUrlAttribute(): ?string
    {
        if ($this->single_media_type !== 'youtube') {
            return null;
        }

        return $this->detectYoutubeEmbedUrl($this->media ?: $this->image_left);
    }

    public function getLeftMediaTypeAttribute(): string
    {
        return $this->detectMediaType($this->image_left);
    }

    public function getRightMediaTypeAttribute(): string
    {
        return $this->detectMediaType($this->image_right);
    }

    public function getLeftMediaSrcAttribute(): ?string
    {
        return $this->detectMediaSrc($this->image_left);
    }

    public function getRightMediaSrcAttribute(): ?string
    {
        return $this->detectMediaSrc($this->image_right);
    }

    public function getLeftMediaMimeAttribute(): ?string
    {
        return $this->detectMediaMime($this->image_left);
    }

    public function getRightMediaMimeAttribute(): ?string
    {
        return $this->detectMediaMime($this->image_right);
    }

    public function getLeftMediaEmbedUrlAttribute(): ?string
    {
        return $this->detectYoutubeEmbedUrl($this->image_left);
    }

    public function getRightMediaEmbedUrlAttribute(): ?string
    {
        return $this->detectYoutubeEmbedUrl($this->image_right);
    }

    public function getImageLeftUrlAttribute()
    {
        return $this->getLeftMediaSrcAttribute();
    }

    public function getImageRightUrlAttribute()
    {
        return $this->getRightMediaSrcAttribute();
    }

    /**
     * Obtiene el estado formateado
     */
    public function getStatusFormattedAttribute()
    {
        return $this->active ? 'Activo' : 'Inactivo';
    }
}
