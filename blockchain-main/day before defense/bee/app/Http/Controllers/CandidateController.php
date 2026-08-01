<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\SystemLog;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CandidateController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of candidates
     */
    public function index(): View
    {
        $candidates = Candidate::with('election')->latest()->get();
        
        // Only show elections that are not ended for the add-candidate dropdown
        $elections = Election::whereIn('status', ['draft', 'active'])->get();

        return view('candidates.index', compact('candidates', 'elections'));
    }

    /**
     * Store a new candidate (General)
     */
   public function store(Request $request): JsonResponse
{
    // Convert election/pageant fields into common fields
    $request->merge([
        'name' => $request->input('election_name') ?: $request->input('pageant_name'),
        'position' => $request->input('election_position') ?: $request->input('pageant_position'),
        'course' => $request->input('election_course'),
        'college' => $request->input('election_college') ?: $request->input('pageant_college'),
        'partylist' => $request->input('election_partylist'),
        'display_order' => $request->input('pageant_order') ?: $request->input('display_order'),
    ]);

    $this->authorize('create', [
        Candidate::class,
        Election::find($request->election_id)
    ]);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'position' => 'required|string|max:255',
        'course' => 'nullable|string|max:255',
        'partylist' => 'nullable|string|max:255',
        'college' => 'nullable|string|max:255',
        'platform' => 'nullable|string',
        'election_id' => 'required|exists:elections,id',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'display_order' => 'nullable|integer|min:1',
        'age' => 'nullable|integer|min:1',
    ]);

    $photoPath = null;

    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('candidates', 'public');
    }

    try {

        $candidate = Candidate::create([
            'election_id'   => $validated['election_id'],
            'name'          => $validated['name'],
            'course'        => $validated['course'] ?? null,
            'position'      => $validated['position'],
            'college'       => $validated['college'] ?? null,
            'partylist'     => $validated['partylist'] ?? null,
            'bio'           => $validated['platform'] ?? null,
            'display_order' => $validated['display_order'] ?? 0,
            'age'           => $validated['age'] ?? null,
            'photo_path'    => $photoPath,
            'created_by'    => auth()->id(),
            'is_locked'     => false,
        ]);

    } catch (\Illuminate\Database\QueryException $e) {

        \Log::error($e->getMessage());

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ],500);
    }

    SystemLog::record(
        'candidate_added',
        "Candidate '{$candidate->name}' registered.",
        'info',
        $request,
        auth()->id()
    );

    return response()->json([
        'success' => true,
        'message' => 'Candidate registered successfully.',
        'candidate' => [
            'id' => $candidate->id,
            'election_id' => $candidate->election_id,
            'name' => $candidate->name,
            'course' => $candidate->course,
            'position' => $candidate->position,
            'college' => $candidate->college,
            'partylist' => $candidate->partylist,
            'display_order' => $candidate->display_order,
            'photo_url' => $candidate->photo_path
                ? asset('storage/'.$candidate->photo_path)
                : null,
            'election_title' => $candidate->election->title
        ]
    ],201);
}
}