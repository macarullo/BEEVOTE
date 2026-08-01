<?php

namespace App\Http\Controllers;

use App\Models\BlockchainBlock;
use App\Models\Election;
use App\Services\BlockchainService;
use App\Services\PolygonService;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

use Illuminate\View\View;

class BlockchainController extends Controller
{
    public function __construct(
        protected BlockchainService $blockchainService,
        protected PolygonService $polygonService
    ) {}

    /**
     * Show the global blockchain audit log.
     */
    public function index(): View
    {
        $stats = $this->blockchainService->getChainStats();
        $nodeStatus = $this->blockchainService->pingNodes();
        $blocks = BlockchainBlock::with('election')
            ->orderByDesc('block_index')
            ->paginate(15);

        // Fetch Polygon live metrics
        $polygonStatus = $this->polygonService->getNetworkStatus();
        $polygonTransactions = $this->polygonService->getLatestTransactions(5);

        return view('comelec.blockchain', compact(
            'blocks', 
            'stats', 
            'nodeStatus', 
            'polygonStatus', 
            'polygonTransactions'
        ));
    }

    /**
     * Verify the entire chain integrity.
     */
    public function verify()
    {
        $result = $this->blockchainService->verifyChain();
        
        return back()->with('verification_result', $result);
    }

    /**
     * Show the public hash lookup page.
     */
    public function showHashLookup(): View
    {
        return view('hash-lookup');
    }

    /**
     * Process the public hash lookup.
     */
    public function hashLookup(Request $request): RedirectResponse
    {
        $request->validate([
            'hash' => ['required', 'string', 'size:64', 'regex:/^[a-f0-9]{64}$/']
        ], [
            'hash.size' => 'A valid wallet hash must be exactly 64 hexadecimal characters long.',
            'hash.regex' => 'The hash must only contain hexadecimal characters.'
        ]);

        $hash = strtolower(trim($request->input('hash')));
        $user = User::where('voter_hash', $hash)->first();

        if (!$user) {
            return back()->with('error', 'No matching voter identity found for this wallet signature.');
        }

        return back()->with('result', $user);
    }
}
