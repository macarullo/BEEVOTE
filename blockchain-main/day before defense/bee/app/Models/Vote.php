<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    // Votes are immutable — no updates ever allowed
    public $timestamps = false;

    protected $fillable = [
        'voter_hash',
        'election_id',
        'vote_hash',
        'block_index',
        'voted_at',
    ];

    protected $casts = [
        'voted_at' => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    // Note: no candidate relationship here — by design.
    // Candidate choice lives only in blockchain payload, encrypted.

    // ── Helpers ────────────────────────────────────────────────────

    /**
     * Check if a voter has already voted in a given election.
     * This is the double-vote prevention lookup.
     */
    public static function hasVoted(string $voterHash, int $electionId): bool
    {
        return self::where('voter_hash', $voterHash)
            ->where('election_id', $electionId)
            ->exists();
    }
}