@extends('layouts.dashboard', ['title' => 'Official Ballot - BeeVote'])

@section('content')
<div class="bv-page">
@if(isset($election))
    <div class="bv-page-header">
        <div class="flex items-center gap-3 mb-3">
            <span class="bv-badge bv-badge--outline"><i class="fa-solid fa-lock mr-1.5"></i> AES Encrypted</span>
            <span class="bv-badge bv-badge--green"><i class="fa-solid fa-check mr-1.5"></i> Connected Securely</span>
        </div>
        <h1>{{ $election->title }}</h1>
        <p>{{ \Carbon\Carbon::parse($election->start_date)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y') }}</p>
    </div>

    <div class="bv-card bv-card--accent">
        <div class="bv-card__body" style="padding: 3rem;">
            <div class="text-center mb-10">
                <h2 class="bv-card__title" style="font-size: 24px;">
                    <i class="fa-solid fa-ticket mr-2"></i> Official Digital Ballot
                </h2>
                <p class="bv-card__meta mt-2">Select one candidate per position. Review carefully before submitting.</p>
            </div>

            @if($hasVoted ?? false)
                <div class="bv-card text-center" style="padding: 3rem; background: rgba(0,0,0,0.2);">
                    <i class="fa-solid fa-shield-check mb-4" style="font-size: 4rem; color: #22c55e;"></i>
                    <h3 class="bv-card__title">Vote Successfully Recorded</h3>
                    <p class="bv-card__desc mt-2">You have already cast your ballot for this election. Your vote is recorded.</p>
                    <a href="{{ route('voter.dashboard') }}" class="bv-btn bv-btn--secondary mt-8" style="width: auto;">Return to Dashboard</a>
                </div>
            @else
                <form action="{{ route('votes.store') }}" method="POST" id="voteForm">
                    @csrf
                    <input type="hidden" name="election_id" value="{{ $election->id }}">
                    
                    @php
                        $positions = [];
                        foreach($candidates ?? [] as $c) {
                            $positions[$c->position][] = $c;
                        }
                    @endphp

                    @if(count($positions) > 0)
                        @foreach($positions as $pos => $positionCandidates)
                            <div class="bv-section mb-10">
                                <div class="bv-section__heading" style="display: flex; justify-content: space-between; align-items: center;">
                                    <h3 class="text-white m-0">{{ $pos }}</h3>
                                    <span class="bv-badge bv-badge--outline">SELECT 1</span>
                                </div>

                                <div class="bv-grid-3">
                                    @foreach($positionCandidates as $c)
                                        <label class="group cursor-pointer block relative">
                                            <input type="radio" name="votes[{{ $pos }}]" value="{{ $c->id }}" class="peer hidden" required>
                                            <div class="bv-card h-full peer-checked:border-[#FFB400] peer-checked:bg-[#FFB400]/5 transition-all">
                                                <div class="bv-card__body" style="padding: 1.25rem; flex-direction: row; align-items: center; gap: 1rem;">
                                                    <div class="bv-avatar">
                                                        {{ strtoupper(substr($c->name, 0, 2)) }}
                                                    </div>
                                                    <div>
                                                        <div class="bv-card__title" style="font-size: 15px;">{{ $c->name }}</div>
                                                        <div class="bv-card__meta mt-1">{{ $c->partylist ?? 'Independent' }}</div>
                                                    </div>
                                                    <div class="ml-auto">
                                                        <i class="fa-solid fa-circle-check text-[#FFB400] opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                    
                                    <!-- Abstain -->
                                    <label class="group cursor-pointer block relative">
                                        <input type="radio" name="votes[{{ $pos }}]" value="abstain" class="peer hidden" required>
                                        <div class="bv-card h-full peer-checked:border-[#94a3b8] peer-checked:bg-white/5 transition-all">
                                            <div class="bv-card__body items-center justify-center" style="padding: 1.25rem;">
                                                <span class="bv-card__meta font-black">ABSTAIN</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                        
                        <div class="text-center pt-8 border-t border-white/5 mt-12">
                            <p class="bv-card__meta mb-6" style="color: #f59e0b;">
                                <i class="fa-solid fa-triangle-exclamation mr-2"></i> Voting is final. Once submitted, your vote is recorded permanently.
                            </p>
                            <button type="submit" class="bv-btn bv-btn--primary mx-auto" style="width: auto; padding: 16px 48px;">
                                <i class="fa-solid fa-fingerprint mr-2"></i> Cast Ballot Securely
                            </button>
                        </div>
                    @else
                        <div class="text-center py-12 bv-card__meta">No candidates are registered for this election yet.</div>
                    @endif
                </form>
            @endif
        </div>
    </div>
@else
    <div class="flex flex-col items-center justify-center py-20 text-center">
        <i class="fa-solid fa-lock mb-6 opacity-30" style="font-size: 4rem;"></i>
        <h2 class="bv-card__title" style="font-size: 24px; margin-bottom: 8px;">No Active Election Selected</h2>
        <p class="bv-card__meta">Please select an active election from your dashboard to cast your vote.</p>
        <a href="{{ route('voter.dashboard') }}" class="bv-btn bv-btn--primary mt-10" style="width: auto;">Return to Dashboard</a>
    </div>
@endif
</div>
@endsection