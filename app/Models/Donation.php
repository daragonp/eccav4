<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    use HasFactory;

    public const METHODS = [
        'breb'   => 'Bre-B / QR',
        'payu'   => 'PayU',
        'manual' => 'Registro manual',
    ];

    public const STATUSES = [
        'pending'  => 'Pendiente',
        'verified' => 'Verificada',
        'rejected' => 'Descartada',
    ];

    protected $fillable = [
        'reference',
        'method',
        'status',
        'name',
        'email',
        'phone',
        'address',
        'amount',
        'receipt_code',
        'message',
        'admin_notes',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'amount'      => 'integer',
        'verified_at' => 'datetime',
    ];

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getMethodLabelAttribute(): string
    {
        return self::METHODS[$this->method ?? 'payu'] ?? ucfirst((string) $this->method);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status ?? 'pending'] ?? ucfirst((string) $this->status);
    }
}
