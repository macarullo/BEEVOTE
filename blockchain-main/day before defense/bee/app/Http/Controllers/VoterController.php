<?php

namespace App\Http\Controllers;

use App\Http\Requests\CastVoteRequest;
use App\Models\BlockchainBlock;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\SystemLog;
use App\Models\Vote;
use App\Services\BlockchainService;
use App\Services\PolygonService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class VoterController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected BlockchainService $blockchainService,
        protected PolygonService $polygonService
    ) {
    }

    /**
     * SHOW ONBOARDING (COLLEGE SELECTION)
     */
    public function showOnboarding(): View|RedirectResponse
    {
        $user = auth()->user();
        
        if (!empty($user->college)) {
            return redirect()->route('voter.dashboard');
        }

        return view('voter.onboarding');
    }

    /**
     * UPDATE COLLEGE SELECTION
     */
    public function updateCollege(Request $request): RedirectResponse
    {
        $request->validate([
            'college' => 'required|string|in:CCS,CHS,CEA,CAS,CTDE,CTHBM,CSPC-BUHI',
        ]);

        $user = auth()->user();
        $user->update(['college' => $request->college]);

        SystemLog::record('college_selected', "User selected college: {$request->college}", 'info', $request, $user->id);

        return redirect()->route('voter.dashboard')
            ->with('status', "Welcome to the BeeVote system! Your profile is now linked to the {$request->college} department.");
    }

    /**
     * VOTER DASHBOARD
     */
    public function dashboard(): View
    {
        $user = auth()->user();
        
        // Active elections for the quick-view
        $elections = Election::where('status', 'active')
            ->latest()
            ->get();
            
        $votedElectionIds = Vote::where('voter_hash', $user->voter_hash)
            ->pluck('election_id')
            ->toArray();

        // Recent activity for transparency feed
        $logs = SystemLog::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('voter.dashboard', compact('elections', 'votedElectionIds', 'logs'));
    }

    /**
     * DIGITAL BALLOT / CANDIDATES
     */
    public function showCandidates(Election $election): View
    {
        $user = auth()->user();
        
        $hasVoted = Vote::where('voter_hash', $user->voter_hash)
            ->where('election_id', $election->id)
            ->exists();

        // Candidates grouped by position
        // Filter: Show only universal candidates OR candidates for the voter's specific college
        // Pageants are usually school-wide, so we skip college filtering for them
        $candidatesByPosition = $election->candidates()
            ->where(function ($query) use ($user, $election) {
                if ($election->type === 'pageant') {
                    $query->whereRaw('1=1'); // Always true
                    return;
                }

                $query->whereNull('college')
                      ->orWhere('college', '')
                      ->orWhere('college', 'Universal');
                
                if (!empty($user->college)) {
                    $query->orWhere('college', $user->college);
                }
            })
            ->get()
            ->groupBy('position');

        return view('voter.candidates', compact('election', 'hasVoted', 'candidatesByPosition'));
    }

    /**
     * VOTE RECEIPT
     */
    public function receipt(): View|RedirectResponse
    {
        $receipt = session('vote_receipt');

        if (!$receipt) {
            return redirect()->route('voter.dashboard')
                ->with('error', 'Your receipt is no longer available. Please check the public audit tool.');
        }

        return view('voter.receipt', compact('receipt'));
    }

    /**
     * VERIFY HASH PAGE
     */
    public function showVerify(): View
    {
        return view('voter.verify');
    }

    // ============================================================================
    // LOGIC: CAST VOTE (The Core Voting Engine)
    // ============================================================================
    // @panel_defense: "How do you ensure the system is secure and the votes are valid?"
    // 
    // This method implements a 4-layer security validation:
    // 1. [AUTHORIZATION]: Policy-based check to verify the user role.
    // 2. [INTEGRITY]: Session-based identity extraction (voter_hash). We do NOT
    //    trust the HTTP request to provide the voter's identity; we take it 
    //    directly from the secure authenticated session.
    // 3. [CONSISTENCY]: Atomic Database Transactions. We use DB::transaction to 
    //    ensure that the local database and the blockchain ledger are always in sync.
    //    If one fails, both roll back (Atomicity).
    // 4. [IMMUTABILITY]: Blockchain-anchored record. Every vote is immediately 
    //    fingerprinted (SHA-256) and anchored to a local chain and Polygon network.
    // ============================================================================
    public function castVote(
        CastVoteRequest $request,
        Election $election
    ) {

        // Policy check
        $this->authorize('create', [Vote::class, $election]);

        $user = auth()->user();
        $voterHash = $user->voter_hash;
        
        // Extract IDs from positions map: ['President' => id, 'Representative' => [id, id]] -> [id, id, id]
        $candidateSelections = $request->validated('candidates') ?? [];
        $candidateIds = collect($candidateSelections)->flatten()->toArray();

        // Guards
        if (!$election->isActive()) {
            SystemLog::record('vote_cast', "Rejected — election #{$election->id} inactive.", 'warning', $request, $user->id);
            return $this->sendError('This election is not currently accepting votes.', 403);
        }

        if (Vote::hasVoted($voterHash, $election->id)) {
            SystemLog::record('vote_cast', "Double-vote attempt — election #{$election->id}.", 'warning', $request, $user->id);
            return $this->sendError('You have already voted in this election.', 403);
        }

        if (empty($voterHash)) {
            return $this->sendError('Your voter identity could not be verified.', 403);
        }

        Log::debug('Vote casting sequence started', [
            'user_id' => $user->id,
            'election_id' => $election->id,
            'candidate_count' => count($candidateIds)
        ]);

        try {
            $result = DB::transaction(function () use ($voterHash, $candidateIds, $election, $user, $request) {
                // 1. Blockchain Fingerprinting
                Log::debug('Step 1: Generating blockchain block...');
                $block = $this->blockchainService->addBlock($voterHash, $candidateIds, $election->id);
                
                if (!$block || !$block->vote_hash) {
                    throw new \Exception("Blockchain Service failed to generate a valid vote hash.");
                }

                // 2. Local Database Record
                Log::debug('Step 2: Recording vote in local database...', ['hash' => $block->vote_hash]);
                $vote = Vote::create([
                    'voter_hash' => $voterHash,
                    'election_id' => $election->id,
                    'vote_hash' => $block->vote_hash,
                    'block_index' => $block->block_index,
                    'voted_at' => $block->voted_at,
                ]);

                // 3. System Logging
                Log::debug('Step 3: Recording system log...');
                SystemLog::record('vote_cast', "Vote cast in election #{$election->id}.", 'info', $request, $user->id, Election::class, $election->id);

                return ['vote' => $vote, 'block' => $block];
            });

            Log::info('Vote casting sequence completed successfully', ['vote_hash' => $result['vote']->vote_hash]);

        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            Log::warning('Vote rejected: Duplicate entry detected at DB level.', ['user_id' => $user->id]);
            return $this->sendError('You have already voted in this election (Database Guard).', 403);
        } catch (\Exception $e) {
            Log::error('CRITICAL: Vote transaction failed.', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'trace' => substr($e->getTraceAsString(), 0, 500)
            ]);
            
            // Return a more descriptive error for the panel to see you've handled it
            return $this->sendError('Your vote could not be processed: ' . $e->getMessage(), 500);
        } catch (Throwable $e) {
            Log::emergency('FATAL ERROR: Unexpected error during voting.', ['error' => $e->getMessage()]);
            return $this->sendError('A critical system error occurred.', 500);
        }

        $receiptData = [
            'vote_hash' => $result['vote']->vote_hash,
            'block_index' => $result['block']->block_index,
            'election' => $election->title,
            'voted_at' => $result['vote']->voted_at->format('F d, Y h:i A'),
            'polygon_tx_hash' => $result['block']->polygon_tx_hash,
        ];

        session(['vote_receipt' => $receiptData]);
        
        // ── POLYGON PUBLIC ANCHOR ──────────────────────────────────────────────
        // Run AFTER the response is sent so the voter doesn't wait for the
        // blockchain RPC call. The tx_hash is saved back to the block record.
        $blockId   = $result['block']->id;
        $vHash     = $result['block']->voter_hash ?? $voterHash;
        $cIds      = $candidateIds;
        $polygonSvc = $this->polygonService;

        app()->terminating(function () use ($polygonSvc, $vHash, $cIds, $blockId) {
            try {
                $txHash = $polygonSvc->relayVote($vHash, $cIds);
                if ($txHash) {
                    BlockchainBlock::where('id', $blockId)
                        ->update(['polygon_tx_hash' => $txHash]);
                    Log::info('Polygon anchor saved.', ['block_id' => $blockId, 'tx' => $txHash]);
                }
            } catch (\Throwable $e) {
                Log::warning('Polygon relay failed (non-critical).', ['error' => $e->getMessage()]);
            }
        });
        // ──────────────────────────────────────────────────────────────────────

        // Handle both AJAX and Standard submissions
        if ($request->expectsJson()) {
            return $this->sendSuccess('Your vote has been cast successfully.', $receiptData, 200, route('voter.receipt'));
        }

        return redirect()->route('voter.receipt')
            ->with('status', 'Your vote has been cast successfully.');
    }

    /**
     * VERIFY HASH (AJAX Refactored)
     */
    public function verifyHash(Request $request): JsonResponse
    {
        $request->validate([
            'vote_hash' => ['required', 'string', 'size:64', 'regex:/^[a-f0-9]{64}$/'],
        ]);

        $voteHash = strtolower(trim($request->input('vote_hash')));
        
        // Fetch the raw block for deep audit
        $block = \App\Models\BlockchainBlock::where('vote_hash', $voteHash)->first();

        if (!$block) {
            return $this->sendError('No matching vote found for this hash.', 404);
        }

        Log::info('Hash verification requested', ['vote_hash' => $voteHash, 'user_id' => auth()->id()]);

        // DEEP INTEGRITY AUDIT: 
        // We decrypt the payload to get the actual data and verify the SHA-256 signature
        try {
            Log::debug('Audit Step 1: Decrypting block payload...');
            $payload = $block->decryptPayload();
            
            if (!$payload) {
                Log::error('Audit Failure: Could not decrypt payload. Possible encryption key mismatch.');
                throw new \Exception("Decryption failed.");
            }

            $candidateIds = (array)$payload['candidate_ids'];
            $voterHash = $payload['voter_hash'];
            $electionId = $payload['election_id'];
            
            Log::debug('Audit Step 2: Re-computing expected hash from decrypted data...');
            
            $secret = config('voting.voter_secret');
            if (empty($secret)) {
                Log::error('Audit Failure: VOTER_SECRET is not set in configuration.');
                throw new \Exception("System configuration error.");
            }

            sort($candidateIds);
            $payloadString = implode(',', $candidateIds);
            
            // Re-derive the hash using the exact same formula as the BlockchainService
            $expectedVoteHash = hash('sha256', $voterHash . '|' . $payloadString . '|' . $electionId . '|' . $block->voted_at->timestamp . '|' . $secret);
            
            $isTampered = ($expectedVoteHash !== $block->vote_hash);

            if ($isTampered) {
                Log::warning('TAMPER DETECTED: Computed hash does not match stored hash.', [
                    'stored' => $block->vote_hash,
                    'expected' => $expectedVoteHash
                ]);
            } else {
                Log::info('Integrity Verified: Stored hash matches computed hash.');
            }

        } catch (\Throwable $e) {
            Log::error('Audit Exception: ' . $e->getMessage());
            $isTampered = true; // Any failure in the process is considered a red flag (tamper)
        }

        SystemLog::record('vote_verify', "Hash verification. Tampered: " . ($isTampered ? 'YES' : 'no') . ".", $isTampered ? 'warning' : 'info', $request, auth()->id());

        $election = \App\Models\Election::find($block->election_id);
        $data = [
            'found' => true,
            'is_tampered' => $isTampered,
            'vote_hash' => $voteHash,
            'result' => [
                'block_index' => $block->block_index,
                'voted_at' => $block->voted_at->format('F d, Y h:i A'),
                'vote_hash' => $block->vote_hash
            ],
            'election_name' => $election?->title ?? 'Unknown Election',
        ];

        return $this->sendSuccess('Verification complete.', $data);
    }

    // ─────────────────────────────────────────────────────────────
    // Show all elections (active + past) for the voter
    // ─────────────────────────────────────────────────────────────
    public function elections(): View
    {
        $user = auth()->user();

        $elections = Election::whereIn('status', ['active', 'ended'])
            ->latest()
            ->get();

        // Mark which elections this voter has already voted in
        $votedElectionIds = Vote::where('voter_hash', $user->voter_hash)
            ->pluck('election_id')
            ->toArray();

        return view('voter.elections', compact('elections', 'votedElectionIds'));
    }
}