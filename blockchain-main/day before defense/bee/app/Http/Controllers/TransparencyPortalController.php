<?php

namespace App\Http\Controllers;

use App\Models\BlockchainBlock;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransparencyPortalController extends Controller
{
    /**
     * Display the Transparency Portal (Public/Shared Audit Trail)
     */
    public function index(Request $request): View
    {
        if (!in_array(auth()->user()->role, ['admin', 'comelec'])) {
            abort(403, 'Unauthorized access to the internal transparency portal.');
        }

        // 1. Fetch Blockchain Voting Ledger (latest blocks)
        $votingLogs = BlockchainBlock::with('election')
            ->orderByDesc('block_index')
            ->paginate(10, ['*'], 'votes');

        // 2. Fetch Administrative Audit Trail
        // Only show actions that affect the system state (create, update, delete, role change, suspension)
        $adminLogs = SystemLog::with('user')
            ->whereIn('action', [
                'election_created', 'election_updated', 'election_started', 'election_ended',
                'candidate_added', 'candidate_updated', 'candidate_removed',
                'ROLE_ASSIGNMENT', 'USER_SUSPENSION'
            ])
            ->latest()
            ->paginate(10, ['*'], 'admin');

        return view('transparency.portal', compact('votingLogs', 'adminLogs'));
    }
}
