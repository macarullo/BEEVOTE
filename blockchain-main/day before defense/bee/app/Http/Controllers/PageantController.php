<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\PageantCriteria;
use App\Models\PageantSegment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Traits\ApiResponse;

class PageantController extends Controller
{
    use ApiResponse;

    /**
     * Display segment + criteria management view for a specific pageant.
     */
    public function manageCriteria(Election $election): View
    {
        if (!$election->isPageant()) {
            abort(404, 'Pageant criteria can only be managed for pageant elections.');
        }

        $segments = $election->segments()->with('criteria')->orderBy('sort_order')->orderBy('id')->get();
        $totalSegmentWeight = (float) $segments->sum('weight');

        return view('comelec.pageants.criteria', compact('election', 'segments', 'totalSegmentWeight'));
    }

    /**
     * Store a new segment for a pageant.
     */
    public function storeSegment(Request $request, Election $election)
    {
        if (!$election->isPageant()) {
            return $this->sendError('This election is not a pageant.', 400);
        }

        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'weight' => 'required|numeric|min:0.01|max:100',
        ]);

        $currentTotal = (float) $election->segments()->sum('weight');
        if (round($currentTotal + $validated['weight'], 2) > 100) {
            return $this->sendError(
                'Total segment weight cannot exceed 100%. Remaining: ' . round(100 - $currentTotal, 2) . '%',
                422
            );
        }

        $segment = $election->segments()->create([
            'name'       => $validated['name'],
            'weight'     => $validated['weight'],
            'sort_order' => $election->segments()->count(),
        ]);

        return $this->sendSuccess('Segment added successfully.', $segment, 201);
    }

    /**
     * Delete a segment (and cascade its criteria).
     */
    public function destroySegment(PageantSegment $segment)
    {
        $segment->delete();
        return $this->sendSuccess('Segment removed successfully.');
    }

    /**
     * Store a new criterion inside a specific segment.
     */
    public function storeCriteria(Request $request, Election $election)
    {
        $validated = $request->validate([
            'segment_id' => 'required|exists:pageant_segments,id',
            'name'       => 'required|string|max:255',
            'weight'     => 'required|numeric|min:0.01|max:100',
        ]);

        // Ensure segment belongs to this election
        $segment = PageantSegment::where('id', $validated['segment_id'])
            ->where('election_id', $election->id)
            ->firstOrFail();

        // Check weight doesn't exceed 100 within the segment
        $currentSegmentWeight = (float) $segment->criteria()->sum('weight');
        if (round($currentSegmentWeight + $validated['weight'], 2) > 100) {
            return $this->sendError(
                'Criteria weights within "' . $segment->name . '" cannot exceed 100%. Remaining: ' . round(100 - $currentSegmentWeight, 2) . '%',
                422
            );
        }

        $criteria = PageantCriteria::create([
            'election_id' => $election->id,
            'segment_id'  => $segment->id,
            'segment'     => $segment->name,
            'name'        => $validated['name'],
            'weight'      => $validated['weight'],
        ]);

        return $this->sendSuccess('Criterion added successfully.', $criteria, 201);
    }

    /**
     * Remove a criterion.
     */
    public function destroyCriteria(PageantCriteria $criteria)
    {
        $criteria->delete();
        return $this->sendSuccess('Criterion removed successfully.');
    }

    /**
     * Display tabulation results for COMELEC.
     */
    public function tabulation(Request $request, Election $election): View
    {
        if (!$election->isPageant()) {
            abort(404, 'Tabulation is only available for pageant elections.');
        }

        $election->load(['candidates', 'criteria', 'segments.criteria']);
        $judges  = \App\Models\User::where('role', 'judge')->get();
        $segments = $election->segments()->with('criteria')->orderBy('sort_order')->get();

        $scores = \App\Models\PageantScore::where('election_id', $election->id)
            ->with('criteria')
            ->get();

        // Compute results using two-tier weighting:
        // Overall Score = Σ (segment_weight/100) * Σ (criterion_weight/100 * avg_judge_score)
        $results = [];
        foreach ($election->candidates as $candidate) {
            $cScores = $scores->where('candidate_id', $candidate->id);
            $overallScore = 0;

            foreach ($segments as $seg) {
                $segWeight = $seg->weight / 100;
                $segScore  = 0;

                foreach ($seg->criteria as $criterion) {
                    $critScores = $cScores->where('criteria_id', $criterion->id);
                    if ($critScores->count() > 0) {
                        $avgRaw      = $critScores->avg('score');
                        $weighted    = ($avgRaw * $criterion->weight) / 100;
                        $segScore   += $weighted;
                    }
                }
                $overallScore += $segWeight * $segScore;
            }

            // Per-judge breakdown
            $judgeTotals = [];
            foreach ($judges as $judge) {
                $jScores = $cScores->where('judge_id', $judge->id);
                if ($jScores->isEmpty()) {
                    $judgeTotals[$judge->id] = null;
                    continue;
                }
                $jTotal = 0;
                foreach ($segments as $seg) {
                    $segWeight = $seg->weight / 100;
                    $segScore  = 0;
                    foreach ($seg->criteria as $criterion) {
                        $js = $jScores->where('criteria_id', $criterion->id)->first();
                        if ($js) {
                            $segScore += ($js->score * $criterion->weight) / 100;
                        }
                    }
                    $jTotal += $segWeight * $segScore;
                }
                $judgeTotals[$judge->id] = round($jTotal, 2);
            }

            $results[$candidate->id] = [
                'candidate'    => $candidate,
                'judge_totals' => $judgeTotals,
                'average'      => round($overallScore, 2),
            ];
        }

        usort($results, fn($a, $b) => $b['average'] <=> $a['average']);
        $rank = 1;
        foreach ($results as &$result) {
            $result['rank'] = $rank++;
        }

        return view('comelec.pageants.tabulation', compact('election', 'judges', 'segments', 'results'));
    }
}
