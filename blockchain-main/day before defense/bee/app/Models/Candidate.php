<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'election_id',
        'name',
        'course',
        'age',
        'position',
        'college',
        'partylist',
        'bio',
        'photo_path',
        'display_order',
        'is_locked',
        'created_by',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    // ── Vote count helper ──────────────────────────────────────────
    // Counts how many blockchain blocks reference this candidate
    // by decrypting payloads — done in BlockchainService not here
    // This is just a display helper for comelec monitor
    public function voteCount(): int
    {
        return BlockchainBlock::where('election_id', $this->election_id)
            ->get()
            ->filter(function ($block) {
                try {
                    $payload = json_decode(
                        decrypt($block->payload_encrypted),
                        true
                    );
                    $ids = (array) ($payload['candidate_ids'] ?? []);
                    return in_array($this->id, $ids);
                } catch (\Throwable) {
                    return false;
                }
            })
            ->count();
    }
}