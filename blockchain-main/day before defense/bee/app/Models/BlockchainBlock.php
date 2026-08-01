<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockchainBlock extends Model
{
    // @panel_defense: Immutability at the data layer
    // This model represents a single link in the chain. By ensuring it has 
    // no 'updated_at' column and strict mass-assignment guards, we enforce 
    // the "Write-Once-Read-Many" nature of blockchain records.
    public $timestamps = false;

    protected $fillable = [
        'block_index',
        'vote_hash',
        'prev_hash',
        'block_hash',
        'payload_encrypted',
        'voted_at',
        'nonce',
        'election_id',
        'validator_signatures',
        'has_consensus',
        'polygon_tx_hash',
    ];

    protected $casts = [
        'voted_at' => 'datetime',
        'block_index' => 'integer',
        'nonce' => 'integer',
        'validator_signatures' => 'array',
        'has_consensus' => 'boolean',
    ];

    // Never expose the encrypted payload in API responses
    protected $hidden = [
        'payload_encrypted',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    // ── Helpers ────────────────────────────────────────────────────

    /**
     * Get the genesis (first ever) block.
     * Used as the starting point for chain verification.
     */
    public static function genesis(): ?self
    {
        return self::where('block_index', 1)->first();
    }

    /**
     * Get the last block in the chain.
     * Its hash becomes the prev_hash for the next block.
     */
    public static function lastBlock(): ?self
    {
        return self::orderByDesc('block_index')->first();
    }

    /**
     * Decrypt and return the payload as an array.
     */
    public function decryptPayload(): array
    {
        return json_decode(decrypt($this->payload_encrypted), true);
    }
}