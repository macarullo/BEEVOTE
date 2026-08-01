<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\SystemLog;
use App\Services\BlockchainService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ElectionController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected BlockchainService $blockchainService
    ) {}

    /**
     * Display the COMELEC dashboard with live metrics.
     */
    public function dashboard(): View
    {
        $managedElectionsCount = Election::count();
        $totalCandidatesCount = \App\Models\Candidate::count();
        
        $logs = SystemLog::whereIn('action', ['election_created', 'election_started', 'election_ended', 'candidate_created'])
            ->latest()
            ->limit(8)
            ->get();

        return view('comelec.dashboard', compact(
            'managedElectionsCount',
            'totalCandidatesCount',
            'logs'
        ));
    }

    /**
     * Display real-time election results.
     */
    public function results(Request $request): View
    {
        $elections = Election::whereIn('status', ['active', 'ended'])->latest()->get();
        $selectedElectionId = $request->get('election_id');
        $election = null;
        $candidates = [];

        if ($selectedElectionId) {
            $election = Election::with(['candidates', 'criteria'])->find($selectedElectionId);
            if ($election) {
                if ($election->isPageant()) {
                    $election->load(['pageantScores', 'segments.criteria']);
                    $candidates = $election->candidates->map(function ($candidate) use ($election) {
                        $overallScore = 0;
                        foreach ($election->segments as $segment) {
                            $segmentScore = 0;
                            foreach ($segment->criteria as $criterion) {
                                $scores = $election->pageantScores
                                    ->where('candidate_id', $candidate->id)
                                    ->where('criteria_id', $criterion->id);
                                
                                if ($scores->count() > 0) {
                                    $avgScore = $scores->avg('score');
                                    $weightedScore = ($avgScore * $criterion->weight) / 100;
                                    $segmentScore += $weightedScore;
                                }
                            }
                            $overallScore += ($segmentScore * $segment->weight) / 100;
                        }
                        $candidate->vote_count = round($overallScore, 2);
                        return $candidate;
                    })->sortByDesc('vote_count');
                } else {
                    // Fetch the source of truth tallies from the blockchain for standard elections
                    $tallies = $this->blockchainService->getTallies($election->id);

                    $candidates = $election->candidates->map(function ($candidate) use ($tallies) {
                        $candidate->vote_count = $tallies[$candidate->id] ?? 0;
                        return $candidate;
                    })->sortByDesc('vote_count');
                }
            }
        }

        return view('results.index', compact('elections', 'selectedElectionId', 'election', 'candidates'));
    }
    /**
     * Display a listing of elections
     */
    public function index(): View
    {
        $this->authorize('viewAny', Election::class);

        $elections = Election::latest()->get();

        return view('elections.index', compact('elections'));
    }

    /**
     * Store a new election (AJAX Refactored)
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Election::class);

        $validated = $request->validate([
            'type' => 'required|string|in:standard,pageant',
        ]);

        $type = $validated['type'];

        if ($type === 'standard') {
            $data = $request->validate([
                'title_standard' => 'required|string|max:255',
                'description_standard' => 'nullable|string',
                'start_date_standard' => 'required|date',
                'end_date_standard' => 'required|date|after:start_date_standard',
            ]);
            $title = $data['title_standard'];
            $description = $data['description_standard'];
            $start_date = $data['start_date_standard'];
            $end_date = $data['end_date_standard'];
            $venue = null;
        } else {
            $data = $request->validate([
                'title_pageant' => 'required|string|max:255',
                'venue_pageant' => 'nullable|string|max:255',
                'start_date_pageant' => 'required|date',
                'description_pageant' => 'nullable|string',
            ]);
            $title = $data['title_pageant'];
            $description = $data['description_pageant'];
            $start_date = $data['start_date_pageant'];
            $end_date = \Carbon\Carbon::parse($start_date)->addHours(4); // Default 4 hour duration
            $venue = $data['venue_pageant'];
        }

        $election = Election::create([
            'title' => $title,
            'venue' => $venue,
            'type' => $type,
            'description' => $description,
            'status' => 'draft',
            'start_date' => $start_date,
            'end_date' => $end_date,
            'created_by' => auth()->id(),
        ]);

        // Process Pageant Segments and Criteria
        if ($type === 'pageant' && $request->has('segments')) {
            foreach ($request->input('segments') as $segData) {
                $segment = $election->segments()->create([
                    'name' => $segData['name'],
                    'weight' => $segData['weight'],
                    'sort_order' => $election->segments()->count(),
                ]);

                if (isset($segData['criteria'])) {
                    foreach ($segData['criteria'] as $critData) {
                        $segment->criteria()->create([
                            'election_id' => $election->id,
                            'segment' => $segment->name,
                            'name' => $critData['name'],
                            'weight' => $critData['weight'],
                        ]);
                    }
                }
            }
        }

        SystemLog::record('election_created', "New {$type} election '{$title}' initialized.", 'info', $request, auth()->id());

        $redirectUrl = $type === 'pageant' 
            ? route('comelec.elections.criteria', $election->id) 
            : route('comelec.elections.index');

        return $this->sendSuccess('Election created successfully.', $election, 201, $redirectUrl);
    }

    /**
     * Start an election (AJAX Refactored)
     */
    public function start(Election $election): JsonResponse
    {
        $this->authorize('start', $election);

        if (!$election->canBeStarted()) {
            return $this->sendError('Election cannot be started. Ensure it is in draft mode and has candidates.', 400);
        }

        if ($election->isPageant()) {
            $segments = $election->segments()->with('criteria')->get();
            
            if ($segments->isEmpty()) {
                return $this->sendError('Pageant cannot be started. You must define at least one judging segment.', 400);
            }

            $totalSegWeight = (float) $segments->sum('weight');
            if (round($totalSegWeight, 2) !== 100.00) {
                return $this->sendError('Pageant cannot be started. Total overall segment weight must be exactly 100%. Current: ' . $totalSegWeight . '%', 400);
            }

            foreach ($segments as $segment) {
                $critWeight = (float) $segment->criteria->sum('weight');
                if (round($critWeight, 2) !== 100.00) {
                    return $this->sendError("Pageant cannot be started. Segment '{$segment->name}' criteria weight must be exactly 100%. Current: {$critWeight}%", 400);
                }
            }
        }

        $election->update([
            'status' => 'active',
            'started_by' => auth()->id(),
            'started_at' => now(),
        ]);

        // Lock all candidates so they cannot be edited during live voting
        $election->candidates()->update(['is_locked' => true]);

        SystemLog::record('election_started', "Election #{$election->id} started.", 'info', null, auth()->id());

        return $this->sendSuccess('Election started successfully.', $election, 200, route('comelec.elections.index'));
    }

    /**
     * End an election (AJAX Refactored)
     */
    public function end(Election $election): JsonResponse
    {
        $this->authorize('end', $election);

        if ($election->status !== 'active') {
            return $this->sendError('Only active elections can be ended.', 400);
        }

        $election->update([
            'status' => 'ended',
            'ended_by' => auth()->id(),
            'ended_at' => now(),
        ]);

        SystemLog::record('election_ended', "Election #{$election->id} ended.", 'info', null, auth()->id());

        return $this->sendSuccess('Election ended successfully.', $election, 200, route('comelec.elections.index'));
    }

    /**
     * Update an existing election (AJAX Refactored)
     */
    public function update(Request $request, Election $election): JsonResponse
    {
        $this->authorize('update', $election);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:standard,pageant',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $election->update($validated);

        SystemLog::record('election_updated', "Election #{$election->id} metadata updated.", 'info', $request, auth()->id());

        return $this->sendSuccess('Election registry updated successfully.', $election, 200);
    }

    /**
     * Real-time vote monitor for a specific election.
     */
    public function monitor(Election $election): View
    {
        $this->authorize('monitor', $election);

        // Fetch blockchain-anchored tallies
        $tallies = $this->blockchainService->getTallies($election->id);

        $totalVotes = array_sum($tallies);

        $candidates = $election->candidates->map(function ($candidate) use ($tallies, $totalVotes) {
            $count = $tallies[$candidate->id] ?? 0;
            $candidate->vote_count = $count;
            $candidate->percentage = $totalVotes > 0 ? round(($count / $totalVotes) * 100, 1) : 0;
            return $candidate;
        })->sortByDesc('vote_count');

        return view('comelec.monitor', compact('election', 'candidates', 'totalVotes'));
    }

    /**
     * Delete an election (AJAX Refactored)
     */
    public function destroy(Election $election): JsonResponse
    {
        $this->authorize('delete', $election);

        if ($election->status === 'active') {
            return $this->sendError('Active elections cannot be deleted. End them first.', 400);
        }

        $title = $election->title;
        $election->delete();

        SystemLog::record('election_deleted', "Election '{$title}' removed from registry.", 'warning', null, auth()->id());

        return $this->sendSuccess('Election registry entry deleted.', null, 200);
    }
}
