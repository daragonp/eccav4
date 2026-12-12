<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPasskey extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'credential_id_hash',
        'credential_id',
        'public_key_pem',
        'alg',
        'sign_count',
        'transports',
        'last_used_at',
    ];

    protected $hidden = [
        'public_key_pem',
    ];

    protected $casts = [
        'alg'          => 'integer',
        'sign_count'   => 'integer',
        'transports'   => 'array',
        'last_used_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
