<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserActivity extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'session_id',
        'url',
        'action_type',
        'duration_seconds',
        'element_details',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
