<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBibleVerse extends Model
{
    public const COLORS = [
        'yellow' => 'Cuando Dios habla',
        'green'  => 'Promesa',
        'blue'   => 'Pueblo de tez brillante',
        'red'    => 'Mandato',
        'orange' => 'Se refiere al Mesías',
    ];

    protected $fillable = [
        'user_id',
        'book',
        'chapter',
        'verse',
        'pretty_ref',
        'verse_text',
        'color',
        'is_favorite',
        'note',
        'study_dates',
    ];

    protected $casts = [
        'chapter'     => 'integer',
        'verse'       => 'integer',
        'is_favorite' => 'boolean',
        'study_dates' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getVerseKeyAttribute(): string
    {
        return "{$this->book}-{$this->chapter}-{$this->verse}";
    }
}
