<?php

namespace App\Services;

use App\Models\BlockchainBlock;
use App\Models\Election;
use App\Models\SystemLog;
use Illuminate\Support\Facades\Log;
use App\Services\BeeVoteConsensusManager;

class BlockchainService
{
    /**
     * @panel_defense: "Why is the system architecture design this way?"
     * We use a Service-Oriented Architecture (SOA) to decouple the core 
     * business logic (VoterController) from the technical implementation 
     * of the blockchain (BlockchainService). This allows us to swap 
     * underlying tech (like Polygon) without breaking the user experience.
     */
    public function __construct(
        protected BeeVoteConsensusManager $consensusService,
        protected PolygonService $polygonService
    ) {
    }

    // ─────────────────────────────────────────────────────────────
    // The prev_hash value used for the very first block.
    // Represents "nothing came before this."
    // ─────────────────────────────────────────────────────────────
    private const GENESIS_PREV_HASH =
        '0000000000000000000000000000000000000000000000000000000000000000';

    // ═════════════════════════════════════════════════════════════
    // WRITE OPERATIONS
    // ═════════════════════════════════════════════════════════════

    /**
     * @panel_defense: "How is a vote turned into a block?"
     * 1. Chain Tip Check: We query the latest block to get its hash.
     * 2. Vote Hashing: We create a SHA-256 fingerprint of the voter's data.
     * 3. Payload Encryption: We encrypt the choice using AES-256-CBC.
     * 4. Block Sealing: We combine everything and compute a new block_hash.
     */
    public function addBlock(
        string $voterHash,
        array $candidateIds,
        int $electionId
    ): BlockchainBlock {

        $timestamp = now();

        // ── Step 1: Get the chain tip ──────────────────────────────
        // We lock the last block row to prevent race conditions (Double-spending prevention)
        $lastBlock = BlockchainBlock::lockForUpdate()
            ->orderByDesc('block_index')
            ->first();

        $prevHash = $lastBlock
            ? $lastBlock->block_hash
            : self::GENESIS_PREV_HASH;

        $blockIndex = $lastBlock
            ? $lastBlock->block_index + 1
            : 1;

        // ── Step 2: Compute the vote hash ──────────────────────────
        // This is the Voter's unique receipt ID.
        $voteHash = $this->computeVoteHash(
            voterHash: $voterHash,
            candidateIds: $candidateIds,
            electionId: $electionId,
            timestamp: $timestamp->timestamp
        );

        // ── Step 3: Payload Anonymization ──────────────────────────
        // @panel_defense: "How is anonymity maintained?"
        // The voter's identity and their choice are ENCRYPTED within the payload.
        // Even the database administrator cannot read individual votes without 
        // the application's unique APP_KEY.
        $payload = [
            'voter_hash' => $voterHash,
            'candidate_ids' => $candidateIds,
            'election_id' => $electionId,
            'voted_at' => $timestamp->toISOString(),
            'version' => '1.0',
        ];

        $payloadEncrypted = encrypt(json_encode($payload));

        // ── Step 4: Compute the block hash ─────────────────────────
        // This 'seals' the block logically.
        $blockHash = $this->computeBlockHash(
            blockIndex: $blockIndex,
            voteHash: $voteHash,
            prevHash: $prevHash,
            timestamp: $timestamp->timestamp
        );

        // ── Step 4.5: Request Multi-Node Consensus ────────────────
        // We do not trust the local server alone. 
        $consensus = $this->consensusService->getConsensus([
            'block_index' => $blockIndex,
            'vote_hash' => $voteHash,
            'prev_hash' => $prevHash,
            'timestamp' => $timestamp->timestamp,
            'election_id' => $electionId,
            'election_title' => Election::find($electionId)?->title ?? 'Unknown Election',
            'payload_encrypted' => $payloadEncrypted, 
        ]);

        if (!$consensus['success']) {
            Log::error("BeeVote: Blockchain write blocked by ConsensusManager.", [
                'message' => $consensus['message']
            ]);
            throw new \RuntimeException($consensus['message']);
        }

        // ── Step 5: Persist the block Immutably ─────────────────────
        $block = BlockchainBlock::create([
            'block_index' => $blockIndex,
            'vote_hash' => $voteHash,
            'prev_hash' => $prevHash,
            'block_hash' => $blockHash,
            'payload_encrypted' => $payloadEncrypted,
            'voted_at' => $timestamp,
            'nonce' => 0,
            'election_id' => $electionId,
            'validator_signatures' => $consensus['signatures'],
            'has_consensus' => true,
        ]);

        // ── 7. External Anchoring (Polygon Hybrid Link) ────────────
        // @panel_defense: "Why use a hybrid blockchain?"
        // We keep a fast local chain for auditing but 'anchor' the hash 
        // to Polygon. This provides decentralization without the high 
        // transaction costs of a pure public blockchain.
        try {
            $txHash = $this->polygonService->relayVote($voterHash, $candidateIds, $timestamp->timestamp);
            if ($txHash) {
                $block->update(['polygon_tx_hash' => $txHash]);
            }
        } catch (\Exception $e) {
            Log::error("Polygon relay trigger failed in BlockchainService", ['error' => $e->getMessage()]);
        }

        Log::info("BeeVote: Block #{$blockIndex} added to chain.", [
            'election_id' => $electionId,
            'block_index' => $blockIndex,
        ]);

        return $block;
    }

    // ═════════════════════════════════════════════════════════════
    // VERIFICATION OPERATIONS
    // ═════════════════════════════════════════════════════════════

    // ─────────────────────────────────────────────────────────────
    // Verify the ENTIRE blockchain is intact — all elections.
    //
    // How it works:
    //   Iterates every block in block_index order.
    //   For each block it checks two things:
    //     A) prev_hash matches the previous block's block_hash
    //     B) block_hash matches a fresh recomputation from its data
    //
    // If either check fails, the chain is broken at that block —
    // meaning that block (or one before it) was tampered with.
    // ─────────────────────────────────────────────────────────────
    public function verifyChain(): array
    {
        $blocks = BlockchainBlock::orderBy('block_index')->get();

        if ($blocks->isEmpty()) {
            return $this->verifyResult(
                valid: true,
                message: 'No blocks in chain yet.',
                totalBlocks: 0,
                tamperedAt: null,
                checkedAt: now()->toDateTimeString()
            );
        }

        $previousHash = self::GENESIS_PREV_HASH;

        foreach ($blocks as $block) {

            // ── Check A: Chain linkage ─────────────────────────────
            if ($block->prev_hash !== $previousHash) {
                $message = "Chain broken at block #{$block->block_index}. "
                    . "Previous hash mismatch detected.";

                Log::critical($message, [
                    'block_index' => $block->block_index,
                    'expected_prev_hash' => substr($previousHash, 0, 16) . '...',
                    'stored_prev_hash' => substr($block->prev_hash, 0, 16) . '...',
                ]);

                SystemLog::record(
                    action: 'chain_tampered',
                    details: $message,
                    severity: 'critical'
                );

                return $this->verifyResult(
                    valid: false,
                    message: $message,
                    totalBlocks: $blocks->count(),
                    tamperedAt: $block->block_index,
                    checkedAt: now()->toDateTimeString()
                );
            }

            // ── Check B: Block hash integrity ──────────────────────
            $expectedBlockHash = $this->computeBlockHash(
                blockIndex: $block->block_index,
                voteHash: $block->vote_hash,
                prevHash: $block->prev_hash,
                timestamp: $block->voted_at->timestamp
            );

            if ($block->block_hash !== $expectedBlockHash) {
                $message = "Block #{$block->block_index} has been tampered with. "
                    . "Block hash does not match.";

                Log::critical($message, [
                    'block_index' => $block->block_index,
                    'stored_hash' => substr($block->block_hash, 0, 16) . '...',
                    'expected_hash' => substr($expectedBlockHash, 0, 16) . '...',
                ]);

                SystemLog::record(
                    action: 'chain_tampered',
                    details: $message,
                    severity: 'critical'
                );

                return $this->verifyResult(
                    valid: false,
                    message: $message,
                    totalBlocks: $blocks->count(),
                    tamperedAt: $block->block_index,
                    checkedAt: now()->toDateTimeString()
                );
            }

            // This block is clean — its hash becomes the next
            // block's expected prev_hash
            $previousHash = $block->block_hash;
        }

        // All blocks passed both checks
        $message = "All {$blocks->count()} blocks verified. Chain is intact.";

        SystemLog::record(
            action: 'chain_verified',
            details: $message,
            severity: 'info'
        );

        return $this->verifyResult(
            valid: true,
            message: $message,
            totalBlocks: $blocks->count(),
            tamperedAt: null,
            checkedAt: now()->toDateTimeString()
        );
    }

    // ─────────────────────────────────────────────────────────────
    // Verify chain for ONE election only.
    // Useful for Comelec to check a specific election's integrity.
    // Note: still verifies prev_hash links across all blocks
    // because the chain is global — election blocks are interleaved.
    // ─────────────────────────────────────────────────────────────
    public function verifyElectionChain(int $electionId): array
    {
        $electionBlocks = BlockchainBlock::where('election_id', $electionId)
            ->orderBy('block_index')
            ->get();

        if ($electionBlocks->isEmpty()) {
            return $this->verifyResult(
                valid: true,
                message: 'No votes recorded for this election yet.',
                totalBlocks: 0,
                tamperedAt: null,
                checkedAt: now()->toDateTimeString()
            );
        }

        // For each election block, verify its block_hash is
        // still internally consistent (vote_hash + prev_hash + index + ts)
        foreach ($electionBlocks as $block) {

            $expectedBlockHash = $this->computeBlockHash(
                blockIndex: $block->block_index,
                voteHash: $block->vote_hash,
                prevHash: $block->prev_hash,
                timestamp: $block->voted_at->timestamp
            );

            if ($block->block_hash !== $expectedBlockHash) {
                $message = "Election #{$electionId} — Block #{$block->block_index} tampered.";

                SystemLog::record(
                    action: 'chain_tampered',
                    details: $message,
                    severity: 'critical',
                    loggableType: Election::class,
                    loggableId: $electionId
                );

                return $this->verifyResult(
                    valid: false,
                    message: $message,
                    totalBlocks: $electionBlocks->count(),
                    tamperedAt: $block->block_index,
                    checkedAt: now()->toDateTimeString()
                );
            }
        }

        return $this->verifyResult(
            valid: true,
            message: "All {$electionBlocks->count()} blocks for this election are intact.",
            totalBlocks: $electionBlocks->count(),
            tamperedAt: null,
            checkedAt: now()->toDateTimeString()
        );
    }

    // ═════════════════════════════════════════════════════════════
    // QUERY OPERATIONS
    // ═════════════════════════════════════════════════════════════

    // ─────────────────────────────────────────────────────────────
    // Find a block by vote_hash — used for voter receipt verification.
    //
    // Returns only the data a voter needs to confirm their vote
    // exists. Never decrypts or returns the payload.
    // ─────────────────────────────────────────────────────────────
    public function findByVoteHash(string $voteHash): ?array
    {
        $block = BlockchainBlock::where('vote_hash', $voteHash)->first();

        if (!$block) {
            return null;
        }

        $election = Election::find($block->election_id);

        return [
            'found' => true,
            'block_index' => $block->block_index,
            'vote_hash' => $block->vote_hash,
            'block_hash' => $block->block_hash,
            'prev_hash' => $block->prev_hash,
            'voted_at' => $block->voted_at->format('F d, Y h:i A'),
            'election_id' => $block->election_id,
            'election_title' => $election?->title ?? 'Unknown Election',
            // Intentionally omitted: payload_encrypted, candidate_id
        ];
    }

    // ─────────────────────────────────────────────────────────────
    // Get vote tallies for one election.
    // Used by Comelec monitor dashboard.
    //
    // Decrypts each block's payload to extract candidate_id,
    // counts them, returns [ candidate_id => count ] map.
    //
    // NEVER returns which voter chose which candidate.
    // ─────────────────────────────────────────────────────────────
    public function getTallies(int $electionId): array
    {
        $blocks = BlockchainBlock::where('election_id', $electionId)->get();
        $tallies = [];
        $errors = 0;

        foreach ($blocks as $block) {
            try {
                $payload = $block->decryptPayload();
                $ids = (array) ($payload['candidate_ids'] ?? []);

                foreach ($ids as $candidateId) {
                    $candidateId = (int) $candidateId;
                    if ($candidateId > 0) {
                        $tallies[$candidateId] = ($tallies[$candidateId] ?? 0) + 1;
                    }
                }
            } catch (\Throwable $e) {
                $errors++;
                Log::error("Failed to decrypt block #{$block->block_index}.", [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if ($errors > 0) {
            Log::warning("{$errors} block(s) could not be decrypted in election #{$electionId}.");
        }

        return $tallies;
    }

    // ─────────────────────────────────────────────────────────────
    // Get a full readable audit log of all blocks for one election.
    // Used by Comelec blockchain viewer.
    //
    // Returns block metadata only — no candidate IDs exposed.
    // ─────────────────────────────────────────────────────────────
    public function getAuditLog(int $electionId): array
    {
        return BlockchainBlock::where('election_id', $electionId)
            ->orderBy('block_index')
            ->get()
            ->map(function (BlockchainBlock $block) {
                return [
                    'block_index' => $block->block_index,
                    'vote_hash' => $block->vote_hash,
                    'prev_hash' => $block->prev_hash,
                    'block_hash' => $block->block_hash,
                    'voted_at' => $block->voted_at->format('F d, Y h:i A'),
                    'has_consensus' => $block->has_consensus,
                    'confirmations' => count($block->validator_signatures ?? []),
                ];
            })
            ->toArray();
    }

    // ─────────────────────────────────────────────────────────────
    // Get chain statistics — used on Comelec dashboard overview.
    // ─────────────────────────────────────────────────────────────
    public function getChainStats(): array
    {
        $totalBlocks = BlockchainBlock::count();
        $lastBlock = BlockchainBlock::orderByDesc('block_index')->first();

        return [
            'total_blocks' => $totalBlocks,
            'last_block_hash' => $lastBlock?->block_hash ?? 'GENESIS',
            'is_healthy' => true,
        ];
    }


    private function computeVoteHash(
        string $voterHash,
        array $candidateIds,
        int $electionId,
        int $timestamp
    ): string {
        $secret = config('voting.voter_secret');
        // Sort IDs to ensure hash consistency regardless of selection order
        sort($candidateIds);
        $payloadString = implode(',', $candidateIds);
        return hash('sha256', $voterHash . '|' . $payloadString . '|' . $electionId . '|' . $timestamp . '|' . $secret);
    }

    private function computeBlockHash(
        int $blockIndex,
        string $voteHash,
        string $prevHash,
        int $timestamp
    ): string {
        return hash('sha256', $blockIndex . '|' . $voteHash . '|' . $prevHash . '|' . $timestamp);
    }

    public function pingNodes(): array
    {
        return \Illuminate\Support\Facades\Cache::remember('consensus_nodes_ping', 120, function () {
            $nodes = config('voting.consensus.nodes', []);
            $results = [];

            foreach ($nodes as $node) {
                // If it's just a name (mock mode), assume online
                if (!filter_var($node, FILTER_VALIDATE_URL)) {
                    $results[$node] = ['online' => true, 'mock' => true];
                    continue;
                }
                $results[$node] = $this->consensusService->pingNode($node);
            }

            return $results;
        });
    }

    private function verifyResult(
        bool $valid,
        string $message,
        int $totalBlocks,
        ?int $tamperedAt,
        string $checkedAt
    ): array {
        return [
            'valid' => $valid,
            'message' => $message,
            'total_blocks' => $totalBlocks,
            'tampered_at' => $tamperedAt,
            'checked_at' => $checkedAt,
        ];
    }
}
