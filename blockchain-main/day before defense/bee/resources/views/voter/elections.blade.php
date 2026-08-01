@extends('layouts.dashboard', ['title' => 'Voting Booth'])

@section('content')
<!-- Custom Styles: Polished Dark Navy & Consistent Design System matching previous views -->
<style>
    .eval-header-card {
        background-color: #101c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
    }

    .bv-voting-card {
        background: #101c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        transition: all 0.2s ease;
    }

    .bv-voting-card:hover {
        border-color: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
    }

    /* Custom style for the primary action button to match the yellow button design */
    .bv-btn-custom-action {
        background: #FFB400 !important;
        border: none !important;
        color: #0b1324 !important;
        border-radius: 12px !important;
        padding: 14px 28px !important;
        font-size: 12px !important;
        font-weight: 900 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        box-shadow: 0 4px 12px rgba(255, 180, 0, 0.2);
        transition: all 0.2s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
    }

    .bv-btn-custom-action:hover {
        background: #e6a200 !important;
        color: #0b1324 !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(255, 180, 0, 0.3);
    }

    /* Disabled button style */
    .bv-btn-custom-disabled {
        background: rgba(255, 255, 255, 0.04) !important;
        color: rgba(255, 255, 255, 0.3) !important;
        border: 1px solid rgba(255, 255, 255, 0.06) !important;
        border-radius: 12px !important;
        padding: 14px 28px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        cursor: not-allowed;
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="bv-page" style="padding: 24px 32px !important; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="flex flex-col gap-6 w-full max-w-[560px]">
        
        <!-- Header Card -->
        <div class="eval-header-card" style="padding: 32px; text-align: center;">
            <h1 style="font-size: 28px; font-weight: 900; color: #ffffff; letter-spacing: -0.5px; margin: 0; line-height: 1.2;">
                Voting Booth
            </h1>
            <p style="font-size: 13px; font-weight: 600; color: rgba(255, 255, 255, 0.45); margin-top: 6px; margin-bottom: 0;">
                Select an active election to cast your secure, encrypted ballot.
            </p>
        </div>

        @forelse ($elections ?? [] as $election)
            @php
                $hasVoted = in_array($election->id ?? $election['id'], $votedElectionIds ?? []);
                $isEnded = ($election->status ?? $election['status']) === 'Ended';
            @endphp
            
            <div class="bv-voting-card {{ ($hasVoted || $isEnded) ? 'opacity-60' : '' }}">
                <div class="bv-card__body" style="padding: 32px;">
                    
                    <!-- Badge Section -->
                    <div class="mb-6">
                        @if ($isEnded)
                            <span class="bv-badge bv-badge--red" style="font-size: 9px; font-weight: 800; text-transform: uppercase;">Concluded</span>
                        @elseif ($hasVoted)
                            <span class="bv-badge--vote-cast" style="font-size: 9px; font-weight: 800; text-transform: uppercase; background: rgba(34, 197, 94, 0.15); color: #22c55e; padding: 4px 10px; border-radius: 6px;">✓ VOTE CAST</span>
                        @elseif (($election->status ?? $election['status']) === 'Active')
                            <span class="bv-badge--active" style="font-size: 9px; font-weight: 800; text-transform: uppercase; background: rgba(59, 130, 246, 0.15); color: #3b82f6; padding: 4px 10px; border-radius: 6px;">ACTIVE</span>
                        @endif
                    </div>

                    <!-- Title & Description -->
                    <h3 class="bv-card__title" style="font-size: 20px; font-weight: 900; color: white; margin-bottom: 8px;">
                        {{ $election->title ?? $election['title'] }}
                    </h3>
                    
                    <p class="bv-card__desc" style="font-size: 13px; color: rgba(255, 255, 255, 0.6); line-height: 1.5; margin-bottom: 24px;">
                        Cast your vote securely. Your identity is cryptographically separated from your ballot in this distributed ledger environment.
                    </p>

                    <!-- Status / Date Indicator -->
                    <div style="margin-bottom: 24px;">
                        @if ($hasVoted)
                            <div class="flex items-center gap-2" style="color: #22c55e; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">
                                <i class="fa-solid fa-circle-check"></i> Ballot Verified & Hash Recorded
                            </div>
                        @elseif ($isEnded)
                            <div class="flex items-center gap-2" style="color: rgba(255, 255, 255, 0.4); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">
                                <i class="fa-solid fa-flag-checkered"></i> Participation Window Closed
                            </div>
                        @else
                            <div class="flex items-center gap-2" style="color: rgba(255, 255, 255, 0.4); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">
                                <i class="fa-solid fa-clock"></i>
                                Ends {{ \Carbon\Carbon::parse($election->end_date ?? $election['endDate'])->format('M d, Y') }}
                            </div>
                        @endif
                    </div>

                    <div style="height: 1px; background: rgba(255, 255, 255, 0.06); margin-bottom: 24px;"></div>

                    <!-- Action Buttons -->
                    <div>
                        @if ($hasVoted || $isEnded)
                            <button class="bv-btn-custom-disabled" disabled>
                                @if($hasVoted) Already Participated @else Election Concluded @endif
                            </button>
                        @else
                            <a href="{{ route('voter.candidates', $election->id ?? $election['id']) }}" class="bv-btn-custom-action">
                                Enter Voting Booth <i class="fa-solid fa-arrow-right ml-2" style="font-size: 12px;"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bv-voting-card" style="text-align: center; padding: 60px 20px; border-style: dashed;">
                <div class="bv-card__body">
                    <i class="fa-solid fa-box-open text-4xl mb-4" style="color: rgba(255, 255, 255, 0.2);"></i>
                    <h3 class="bv-card__title" style="font-size: 18px; font-weight: 800; color: white; margin-bottom: 6px;">No Active Pools</h3>
                    <p class="bv-card__meta" style="font-size: 13px; color: rgba(255, 255, 255, 0.45); margin: 0;">There are currently no elections available for participation.</p>
                </div>
            </div>
        @endforelse
        
    </div>
</div>
@endsection