<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('blockchain_blocks', function (Blueprint $table) {
            $table->id();

            // Sequential block number — never gaps, never reused
            $table->unsignedBigInteger('block_index')->unique();

            // The hash of this specific vote
            // SHA256(voter_hash + candidate_id + election_id + timestamp + VOTER_SECRET)
            $table->string('vote_hash', 64)->unique();

            // Hash of the previous block — this is what makes it a CHAIN
            // Genesis block (first block) has prev_hash = '0000...0000'
            $table->string('prev_hash', 64);

            // Hash of THIS block = SHA256(block_index + vote_hash + prev_hash + timestamp)
            // Used to verify chain integrity
            $table->string('block_hash', 64)->unique();

            // The actual vote data — encrypted with Laravel's Crypt::encrypt()
            // Contains: candidate_id, election_id, voter_hash (all encrypted together)
            // This way candidate_id is NEVER in plaintext in the DB
            $table->text('payload_encrypted');

            // When this block was created
            $table->timestamp('voted_at');

            // Nonce — reserved for future proof-of-work if needed
            $table->unsignedBigInteger('nonce')->default(0);

            // Which election this block belongs to (for faster chain queries)
            $table->foreignId('election_id')
                ->constrained('elections')
                ->restrictOnDelete(); // never delete election if it has blocks

            // NO created_at/updated_at — blocks are immutable
            // We use voted_at instead as the single timestamp
        });

        // Index for fast chain verification queries
        // (fetching blocks in order by block_index)
        // Already covered by the unique index on block_index,
        // but add election_id composite for per-election queries
        \DB::statement('ALTER TABLE blockchain_blocks 
                        ADD INDEX idx_election_blocks (election_id, block_index)');
    }

    public function down(): void
    {
        Schema::dropIfExists('blockchain_blocks');
    }
};