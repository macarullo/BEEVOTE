<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Election extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'id',
        'title',
        'venue',
        'type',
        'description',
        'status',
        'start_date',
        'end_date',
        'created_by',
        'started_by',
        'ended_by',
        'started_at',
        'ended_at',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    // ── Status helpers ─────────────────────────────────────────────

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isEnded(): bool
    {
        return $this->status === 'ended';
    }

    public function canBeStarted(): bool
    {
        return $this->status === 'draft' && $this->candidates()->count() > 0;
    }

    public function hasStarted(): bool
    {
        return $this->status === 'active';
    }

    public function hasEnded(): bool
    {
        return $this->status === 'ended';
    }

    // ── Relationships ──────────────────────────────────────────────

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class)
            ->orderBy('display_order');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(BlockchainBlock::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function criteria(): HasMany
    {
        return $this->hasMany(PageantCriteria::class);
    }

    public function segments(): HasMany
    {
        return $this->hasMany(PageantSegment::class);
    }

    public function pageantScores(): HasMany
    {
        return $this->hasMany(PageantScore::class);
    }

    public function isPageant(): bool
    {
        return $this->type === 'pageant';
    }
}