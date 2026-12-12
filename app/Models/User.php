<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'image',
        'verification_nonce',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'verification_nonce',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function bibleVerses(): HasMany
    {
        return $this->hasMany(UserBibleVerse::class);
    }

    public function passkeys(): HasMany
    {
        return $this->hasMany(UserPasskey::class);
    }

    public function twoFactorChallenges(): HasMany
    {
        return $this->hasMany(TwoFactorChallenge::class);
    }

    public function isPanelAdmin(): bool
    {
        if (in_array((int) ($this->role_id ?? 0), [1, 2], true)) {
            return true;
        }

        try {
            $roleNames = $this->roles()->pluck('name')->map(fn ($name) => mb_strtolower((string) $name));

            return $roleNames->contains('admin')
                || $roleNames->contains('administrador')
                || $roleNames->contains('super-admin')
                || $roleNames->contains('superadministrador');
        } catch (\Throwable) {
            return false;
        }
    }

    public function defaultHomePath(): string
    {
        return $this->isPanelAdmin() ? '/dashboard' : '/biblia';
    }

    public function role()
    {
        return $this->roles()->one();
    }

    public function getRoleAttribute()
    {
        return $this->roles->first();
    }

    public function getAvatarUrlAttribute(): string
    {
        $image = trim((string) ($this->image ?? ''));

        if ($image === '' || in_array($image, ['human.png', 'default.png', 'logo.png'], true)) {
            return asset('images/logo/logo.png');
        }

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        if (str_starts_with($image, 'images/') || str_starts_with($image, 'storage/')) {
            return asset($image);
        }

        return asset('images/users/' . $image);
    }
}
