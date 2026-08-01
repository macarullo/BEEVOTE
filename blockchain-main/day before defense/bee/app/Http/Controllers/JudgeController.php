<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Candidate;
use App\Models\PageantCriteria;
use App\Models\PageantScore;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Traits\ApiResponse;

class JudgeController extends Controller
{
    use ApiResponse;

    /**
     * Display the judge dashboard with active pageants.
     */
    public function dashboard(): View
    {
        $elections = Election::where('type', 'pageant')
            ->where('status', 'active')
            ->latest()
            ->get();

        return view('judge.dashboard', compact('elections'));
    }

    /**
     * Show the scoring sheet for a specific pageant.
     */
    public function showJudgeSheet(Request $request, Election $election): View
    {
        if (!$election->isActive() || !$election->isPageant()) {
            abort(404, 'Judging is only available for active pageant elections.');
        }

        $election->load(['candidates', 'segments.criteria']);
        
        // Handle segment selection
        $segments = $election->segments()->orderBy('sort_order')->get();
        $activeSegmentId = $request->query('segment_id', $segments->first()?->id);
        $activeSegment = $segments->find($activeSegmentId) ?? $segments->first();

        if (!$activeSegment) {
            abort(404, 'No segments defined for this pageant.');
        }

        $segmentCriteria = $activeSegment->criteria;

        // Get existing scores by this judge to pre-fill for this segment
        $existingScores = PageantScore::where('election_id', $election->id)
            ->where('judge_id', auth()->id())
            ->whereIn('criteria_id', $segmentCriteria->pluck('id'))
            ->get()
            ->groupBy('candidate_id');

        // Check locks for this segment
        $lockedCandidates = $existingScores->mapWithKeys(function($scores, $candidateId) {
            return [$candidateId => $scores->first()->is_locked ?? false];
        });

        // Compute current rank per candidate for this segment across ALL judges
        $allScores = PageantScore::where('election_id', $election->id)
            ->whereIn('criteria_id', $segmentCriteria->pluck('id'))
            ->with('criteria')
            ->get();
            
        $candidateRanks = [];
        if ($allScores->isNotEmpty()) {
            $candidateTotals = [];
            foreach ($election->candidates as $c) {
                $cScores = $allScores->where('candidate_id', $c->id);
                if ($cScores->isEmpty()) {
                    $candidateTotals[$c->id] = 0;
                    continue;
                }
                
                // Average weighted score across all judges who have scored
                $judgesWhoScored = $cScores->pluck('judge_id')->unique();
                $totalWeightedScore = 0;
                
                foreach ($judgesWhoScored as $jId) {
                    $jScores = $cScores->where('judge_id', $jId);
                    $jTotal = 0;
                    foreach ($jScores as $js) {
                        $jTotal += ($js->score * ($js->criteria->weight / 100));
                    }
                    $totalWeightedScore += $jTotal;
                }
                
                $candidateTotals[$c->id] = $judgesWhoScored->count() > 0 
                    ? $totalWeightedScore / $judgesWhoScored->count() 
                    : 0;
            }
            
            arsort($candidateTotals); // Sort high to low
            $rank = 1;
            foreach ($candidateTotals as $cId => $total) {
                $candidateRanks[$cId] = $rank++;
            }
        }

        return view('judge.score-sheet', [
            'election' => $election,
            'segments' => $segments,
            'activeSegment' => $activeSegment,
            'segmentCriteria' => $segmentCriteria,
            'existingScores' => $existingScores,
            'lockedCandidates' => $lockedCandidates,
            'candidateRanks' => $candidateRanks
        ]);
    }

    /**
     * Submit or update a score for a candidate.
     */
    public function submitScore(Request $request, Election $election)
    {
        \Log::info('[JudgeController] submitScore hit', [
            'judge_id' => auth()->id(),
            'election_id' => $election->id,
            'payload' => $request->all(),
        ]);

        $validated = $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'scores' => 'required|array',
            'scores.*' => 'required|numeric|min:0|max:100',
        ]);

        foreach ($validated['scores'] as $criteriaId => $scoreValue) {
            // Ensure criteria belongs to the election
            $criteria = PageantCriteria::where('id', $criteriaId)->where('election_id', $election->id)->firstOrFail();
            
            // Check if locked
            $existing = PageantScore::where([
                'election_id' => $election->id,
                'candidate_id' => $validated['candidate_id'],
                'judge_id' => auth()->id(),
                'criteria_id' => $criteriaId,
            ])->first();
            
            if ($existing && $existing->is_locked) {
                return $this->sendError('Scores for this candidate are already locked.', 403);
            }

            PageantScore::updateOrCreate(
                [
                    'election_id' => $election->id,
                    'candidate_id' => $validated['candidate_id'],
                    'judge_id' => auth()->id(),
                    'criteria_id' => $criteriaId,
                ],
                ['score' => $scoreValue]
            );
        }

        return $this->sendSuccess('Scores recorded successfully.');
    }
    
    /**
     * Lock scores for a candidate in a segment.
     */
    public function lockScore(Request $request, Election $election)
    {
        \Log::info('[JudgeController] lockScore hit', [
            'judge_id' => auth()->id(),
            'election_id' => $election->id,
            'payload' => $request->all(),
        ]);

        $validated = $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'segment_id' => 'required|exists:pageant_segments,id',
        ]);
        
        $segmentCriteriaIds = PageantCriteria::where('segment_id', $validated['segment_id'])
            ->pluck('id');
            
        PageantScore::where('election_id', $election->id)
            ->where('candidate_id', $validated['candidate_id'])
            ->where('judge_id', auth()->id())
            ->whereIn('criteria_id', $segmentCriteriaIds)
            ->update(['is_locked' => true]);
            
        return $this->sendSuccess('Scores locked successfully.');
    }
}
