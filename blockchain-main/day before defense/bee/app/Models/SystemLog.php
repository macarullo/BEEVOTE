<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class SystemLog extends Model
{
    // System logs are append-only — no updates ever
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'action',
        'details',
        'ip_address',
        'user_agent',
        'loggable_type',
        'loggable_id',
        'severity',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // ── Relationships ─────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ── Static helper for quick logging anywhere in the app ───────

    public static function record(
        string $action,
        string $details = '',
        string $severity = 'info',
        ?Request $request = null,
        ?int $userId = null,
        ?string $loggableType = null,
        ?int $loggableId = null,
    ): self {
        return self::create([
            'user_id' => $userId ?? (auth()->check() ? auth()->id() : null),
            'action' => $action,
            'details' => $details,
            'severity' => $severity,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'loggable_type' => $loggableType,
            'loggable_id' => $loggableId,
        ]);
    }
}