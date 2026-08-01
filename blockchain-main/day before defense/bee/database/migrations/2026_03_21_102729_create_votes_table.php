<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();

            // The voter's permanent hash — NOT their user ID
            // This links the vote to a real voter WITHOUT storing their identity
            $table->string('voter_hash', 64);

            $table->foreignId('election_id')
                ->constrained('elections')
                ->restrictOnDelete();

            // The vote's unique hash — matches vote_hash in blockchain_blocks
            // Voter uses this to verify their vote exists on the chain
            $table->string('vote_hash', 64)->unique();

            // Which block in the chain contains this vote
            $table->unsignedBigInteger('block_index');

            // Timestamp of the vote
            $table->timestamp('voted_at');

            // ─── NOTICE: NO candidate_id column ───────────────────────────
            // The actual candidate choice lives ONLY in blockchain_blocks.payload_encrypted
            // Even a DB admin cannot see who the voter chose from this table alone

            // Prevent double voting per election
            $table->unique(['voter_hash', 'election_id'], 'unique_vote_per_election');

            // Fast lookup: "did this voter already vote in this election?"
            $table->index(['voter_hash', 'election_id'], 'idx_voter_election');

            // Link to the blockchain block (not a FK constraint — blocks are immutable)
            $table->index('block_index');
            $table->index('vote_hash');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};